<?php

declare(strict_types=1);

require __DIR__ . "/../../lib/bootstrap.php";
require __DIR__ . "/../../lib/sesion.php";
require __DIR__ . "/../../lib/partidas.php";

// POST {"partida_id": 7, "version": 3, "casilla": 4}: el jugador marca una casilla.
// React solo pide; la regla (¿ha sonado ya?) la decide marcar_casilla().
ejecutar_api(function (): void {
    exigir_metodo("POST");

    if (!csrfValidoEnCabecera()) {
        throw new ErrorApi(403, "csrf_invalid", "Token CSRF no válido");
    }

    $usuarioId = exigir_sesion();
    $datos = leer_json();
    $partida = buscar_partida($usuarioId, leer_id_partida($datos)); // 404 si no es tuya
    exigir_version($partida, $datos); // 409 si viene de una pestaña antigua
    exigir_en_juego($partida);

    // 422 invalid_cell / not_played si la marca no es válida.
    $partida["marcas"] = marcar_casilla(
        $partida["carton"],
        $partida["salidas"],
        $partida["marcas"],
        $datos["casilla"] ?? null,
    );
    $partida = guardar_partida($partida);

    responder_json(vista_partida($partida));
});
