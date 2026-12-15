<?php

declare(strict_types=1);

require __DIR__ . "/../../lib/bootstrap.php";
require __DIR__ . "/../../lib/sesion.php";

ejecutar_api(function (): void {
    exigir_metodo("POST");

    if (!csrfValidoEnCabecera()) {
        throw new ErrorApi(403, "csrf_invalid", "Token CSRF no válido");
    }

    exigir_sesion();
    $partida = exigir_partida_en_juego();

    // sacar_cancion() lanza 409 bombo_empty si ya no quedan canciones.
    $sacada = sacar_cancion($partida["bombo"]);

    $partida["bombo"] = $sacada["bombo"];
    $partida["salidas"][] = $sacada["id"];
    $_SESSION["partida"] = $partida;

    responder_json([
        "cancion" => $partida["canciones"][$sacada["id"]],
        "partida" => vista_partida($partida),
    ]);
});
