<?php

declare(strict_types=1);

require __DIR__ . "/../../lib/bootstrap.php";
require __DIR__ . "/../../lib/sesion.php";
ejecutar_api(function (): void {
    exigir_metodo("GET");
    exigir_sesion(); // 401 si no hay usuario conectado
    responder_json(obtener_catalogo());
});
