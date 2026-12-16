<?php

declare(strict_types=1);

require __DIR__ . "/../../lib/bootstrap.php";
require __DIR__ . "/../../lib/sesion.php";
require __DIR__ . "/../../lib/partidas.php";

// GET: historial de partidas del usuario conectado (solo las suyas).
// Para abrir una concreta: GET partida.php?id=N.
ejecutar_api(function (): void {
    exigir_metodo("GET");
    $usuarioId = exigir_sesion();
    responder_json(listar_partidas($usuarioId));
});
