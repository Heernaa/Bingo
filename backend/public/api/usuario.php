<?php

declare(strict_types=1);

require __DIR__ . "/../../lib/bootstrap.php";
require __DIR__ . "/../../lib/usuario.php";

ejecutar_api(function (): void {
    exigir_metodo("POST");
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
