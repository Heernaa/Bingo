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

    // sacar_cancion() lanza 409 bombo_empty si ya no quedan canciones.
    $sacada = sacar_cancion($partida["bombo"]);

    $partida["bombo"] = $sacada["bombo"];
    $partida["salidas"][] = $sacada["id"];
    $partida = guardar_partida($partida);

    responder_json([
        "cancion" => $partida["canciones"][$sacada["id"]],
        "partida" => vista_partida($partida),
    ]);
});
