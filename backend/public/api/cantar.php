<?php

declare(strict_types=1);

require __DIR__ . "/../../lib/bootstrap.php";
require __DIR__ . "/../../lib/sesion.php";
require __DIR__ . "/../../lib/partidas.php";

ejecutar_api(function (): void {
    exigir_metodo("POST");

    if (!csrfValidoEnCabecera()) {
        throw new ErrorApi(403, "csrf_invalid", "Token CSRF no válido");
    }

    $usuarioId = exigir_sesion();
    $datos = leer_json(); // {"partida_id": 7, ...}
    $partida = buscar_partida($usuarioId, leer_id_partida($datos)); // 404 si no es tuya
    exigir_version($partida, $datos); // 409 si viene de una pestaña antigua
    exigir_en_juego($partida);

    $tipo = $datos["tipo"] ?? null;

    if ($tipo === "linea") {
        // Solo cuentan las líneas marcadas que aún no se habían cantado.
        $nuevas = array_values(array_diff(
            lineas_completas($partida["marcas"]),
            $partida["lineas_cantadas"],
        ));
        if ($nuevas === []) {
            throw new ErrorApi(422, "not_a_line", "No tienes ninguna línea nueva");
        }
        $partida["lineas_cantadas"] = [...$partida["lineas_cantadas"], ...$nuevas];
    } elseif ($tipo === "bingo") {
        if (!es_bingo($partida["marcas"])) {
            throw new ErrorApi(422, "not_a_bingo", "Todavía no tienes bingo");
        }
        $partida["estado"] = "terminada";
    } else {
        throw new ErrorApi(422, "invalid_type", "Solo se puede cantar línea o bingo");
    }

    $partida = guardar_partida($partida);

    responder_json([
        "premio" => $tipo,
        "lineas" => $tipo === "linea" ? $nuevas : [],
        "partida" => vista_partida($partida),
    ]);
});
