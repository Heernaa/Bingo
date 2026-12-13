<?php

declare(strict_types=1);

require __DIR__ . "/../../lib/bootstrap.php";
require __DIR__ . "/../../lib/sesion.php"; // aquí se ejecuta session_start()
require __DIR__ . "/../../lib/usuario.php";

ejecutar_api(function (): void {
    exigir_metodo("GET");

    // ¿Hay un usuario conectado en esta sesión?
    $id = $_SESSION["usuario_id"] ?? null;
    $usuario = $id === null ? null : buscar_usuario_por_id($id);

    // Si el usuario se ha borrado de la BD, la sesión ya no sirve.
    if ($id !== null && $usuario === null) {
        unset($_SESSION["usuario_id"]);
    }

    responder_json([
        "csrf" => tokenCsrf(),
        "usuario" => $usuario,
    ]);
});
