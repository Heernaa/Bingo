<?php

declare(strict_types=1);

require __DIR__ . "/../../lib/bootstrap.php";
require __DIR__ . "/../../lib/sesion.php";

ejecutar_api(function (): void {
    // GET: partida en curso (o null), para retomarla al recargar la página.
    if ($_SERVER["REQUEST_METHOD"] === "GET") {
        exigir_sesion();
        $partida = $_SESSION["partida"] ?? null;
        responder_json($partida === null ? null : vista_partida($partida));
    }

    // POST: crear una partida nueva.
    exigir_metodo("POST");

    if (!csrfValidoEnCabecera()) {
        throw new ErrorApi(403, "csrf_invalid", "Token CSRF no válido");
    }

    exigir_sesion();

    $datos = leer_json(); // {"family":"serenas"}
    $familia = $datos["family"] ?? null;
    if (!es_familia_valida($familia)) {
        throw new ErrorApi(
            422,
            "invalid_family",
            "Familia de emociones no permitida",
        );
    }

    $canciones = canciones_de_familia($familia);
    if (!hay_suficientes($canciones)) {
        throw new ErrorApi(
            422,
            "not_enough_songs",
            "No hay canciones suficientes para esta familia",
        );
    }

    $carton = generar_carton($canciones);
    $bombo = preparar_bombo($carton, $canciones);

    // Mapa id => canción solo de las 15 del bombo: con él se traducen los ids
    // en cada turno sin volver a pedir el catálogo a Supabase.
    $porId = array_column($canciones, null, "id");
    $cancionesPartida = [];
    foreach ($bombo as $id) {
        $cancionesPartida[$id] = $porId[$id];
    }

    // Crear una partida nueva sustituye a la anterior, si la había.
    $_SESSION["partida"] = [
        "familia" => $familia,
        "carton" => $carton, // ids en orden de casilla (0..8)
        "bombo" => $bombo, // ids pendientes en orden de salida: secreto
        "salidas" => [], // ids que ya han sonado
        "lineas_cantadas" => [], // índices de LINEAS ya premiados
        "canciones" => $cancionesPartida,
        "estado" => "jugando",
    ];

    // Misma forma que el GET: el front siempre recibe la partida igual.
    responder_json(vista_partida($_SESSION["partida"]), 201);
});
