<?php

require_once __DIR__ . "/../../lib/bootstrap.php";
require_once __DIR__ . "/../../lib/sesion.php";

ejecutar_api(function (): void {
    exigir_metodo("POST");

    if (!csrfValidoEnCabecera()) {
        throw new ErrorApi(403, "invalid_csrf_token", "Token CSRF inválido");
    }

    $_SESSION = [];

    $p = session_get_cookie_params();
    setcookie(session_name(), "", [
        "expires" => time() - 3600,
        "path" => $p["path"],
        "domain" => $p["domain"],
        "secure" => $p["secure"],
        "httponly" => $p["httponly"],
        "samesite" => $p["samesite"],
    ]);

    // 3. Borrar el fichero de sesión en el servidor.
    session_destroy();

    responder_json(["message" => "sesión destruida"]);
});
