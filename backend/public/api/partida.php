<?php

declare(strict_types=1);

require __DIR__ . "/../../lib/bootstrap.php";
require __DIR__ . "/../../lib/sesion.php";
require __DIR__ . "/../../lib/partidas.php";

ejecutar_api(function (): void {
    // GET ?id=N: esa partida (404 si no es tuya).
    // GET sin id: la última en juego (o null), para retomarla al entrar.
    if ($_SERVER["REQUEST_METHOD"] === "GET") {
        $usuarioId = exigir_sesion();
        if (isset($_GET["id"])) {
            $id = filter_var($_GET["id"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
            if ($id === false) {
                throw new ErrorApi(422, "invalid_game_id", "Id de partida no válido");
            }
            responder_json(vista_partida(buscar_partida($usuarioId, $id)));
        }
        $partida = partida_en_curso($usuarioId);
        responder_json($partida === null ? null : vista_partida($partida));
    }

    // POST: crear una partida nueva.
    exigir_metodo("POST");

    if (!csrfValidoEnCabecera()) {
        throw new ErrorApi(403, "csrf_invalid", "Token CSRF no válido");
    }

    $usuarioId = exigir_sesion();

    $datos = leer_json(); // {"family":"serenas","themes":["cine"]}
    $familia = $datos["family"] ?? null;
    if (!es_familia_valida($familia)) {
        throw new ErrorApi(
            422,
            "invalid_family",
            "Familia de emociones no permitida",
        );
    }

    $temas = validar_temas($datos["themes"] ?? []); // [] = todos los temas

    // El selector ya deshabilita las familias sin canciones, pero quien
    // decide es el servidor: se vuelve a comprobar aquí.
    $canciones = canciones_de_familia($familia, $temas);
    if (!hay_suficientes($canciones)) {
        throw new ErrorApi(
            422,
            "not_enough_songs",
            "No hay canciones suficientes para esta familia y estos temas",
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

    // Cada partida es una fila nueva: las anteriores quedan en el historial.
    $partida = crear_partida($usuarioId, $familia, $carton, $bombo, $cancionesPartida);

    // Misma forma que el GET: el front siempre recibe la partida igual.
    responder_json(vista_partida($partida), 201);
});
