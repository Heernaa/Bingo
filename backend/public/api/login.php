<?php

declare(strict_types=1);

require __DIR__ . "/../../lib/bootstrap.php";
require __DIR__ . "/../../lib/usuario.php";

ejecutar_api(function (): void {
    exigir_metodo("POST");
    $datos = leer_json();

    foreach (["email", "password"] as $campo) {
        if (!is_string($datos[$campo] ?? null)) {
            throw new ErrorApi(
                422,
                "invalid_field",
                "Falta el campo $campo o este no es texto",
            );
        }
    }

    // Si fallan, verificar_credenciales lanza 401 invalid_credentials.
    $usuario = verificar_credenciales($datos["email"], $datos["password"]);
    responder_json($usuario);
});
