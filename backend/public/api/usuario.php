<?php

declare(strict_types=1);

require __DIR__ . "/../../lib/bootstrap.php";
require __DIR__ . "/../../lib/sesion.php"; // aquí se ejecuta session_start()
require __DIR__ . "/../../lib/usuario.php";

ejecutar_api(function (): void {
    exigir_metodo("POST");

    // CSRF antes de hacer cualquier otra cosa.
    if (!csrfValidoEnCabecera()) {
        throw new ErrorApi(403, "csrf_invalid", "Token CSRF no válido");
    }

    $datos = leer_json();

    foreach (["email", "alias", "password"] as $campo) {
        if (!is_string($datos[$campo] ?? null)) {
            throw new ErrorApi(
                422,
                "invalid_field",
                "Falta el campo $campo o este no es texto",
            );
        }
    }

    $usuario = crear_usuario(
        $datos["email"],
        $datos["alias"],
        $datos["password"],
    );
    responder_json($usuario, 201);
});
