<?php

declare(strict_types=1);

ini_set("session.use_strict_mode", "1");
session_name("JUKEBOXSESSID");
session_set_cookie_params([
    "lifetime" => 0,
    "path" => "/",
    "httponly" => true,
    "samesite" => "Lax",
    "secure" => false, // HTTP local; pasar a true cuando exista HTTPS.
]);
session_start();

function tokenCsrf(): string
{
    if (!isset($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

function csrfValido(): bool
{
    // El token recibido viene del formulario, no de la propia sesión.
    $recibido = $_POST["csrf"] ?? null;
    return is_string($recibido) &&
        isset($_SESSION["csrf"]) &&
        is_string($_SESSION["csrf"]) &&
        hash_equals($_SESSION["csrf"], $recibido);
}

function csrfValidoEnCabecera(): bool
{
    $recibido = $_SERVER["HTTP_X_CSRF_TOKEN"] ?? null;
    return is_string($recibido) &&
        isset($_SESSION["csrf"]) &&
        is_string($_SESSION["csrf"]) &&
        hash_equals($_SESSION["csrf"], $recibido);
}

function exigir_sesion(): int
{
    $id = $_SESSION["usuario_id"] ?? null;
    if (!is_int($id)) {
        throw new ErrorApi(
            401,
            "not_authenticated",
            "Tienes que iniciar sesión",
        );
    }
    return $id;
}
