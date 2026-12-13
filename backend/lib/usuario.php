<?php
declare(strict_types=1);

require_once __DIR__ . "/db.php";

function normalizar_validar_email(string $email): string
{
    $email = mb_strtolower(trim($email));
    if (
        strlen($email) > 254 ||
        filter_var($email, FILTER_VALIDATE_EMAIL) === false
    ) {
        throw new ErrorApi(422, "invalid_email", "Email no válido");
    }
    return $email;
}

function verificar_credenciales(string $email, string $password): array
{
    // 1. Normalizar y validar el email.
    $email = normalizar_validar_email($email);

    // 2. Buscar el usuario, esta vez con el hash para poder verificarlo.
    $sql =
        "SELECT id, email, alias, password_hash FROM usuarios WHERE email = :email";
    $stmt = db()->prepare($sql);
    $stmt->execute(["email" => $email]);
    $usuario = $stmt->fetch();

    // 3. Misma respuesta si no existe o si la contraseña falla:
    // así no se revela qué emails están registrados.
    if (
        $usuario === false ||
        !password_verify($password, $usuario["password_hash"])
    ) {
        throw new ErrorApi(
            401,
            "invalid_credentials",
            "Email o contraseña incorrectos",
        );
    }

    // Lista blanca: nunca devolver password_hash.
    return [
        "id" => (int) $usuario["id"],
        "email" => $usuario["email"],
        "alias" => $usuario["alias"],
    ];
}

function buscar_usuario_por_id(int $id): ?array
{
    $sql = "SELECT id, email, alias FROM usuarios WHERE id = :id";
    $stmt = db()->prepare($sql);
    $stmt->execute(["id" => $id]);
    $usuario = $stmt->fetch();

    // Sin usuario no es un error: devolvemos null y decide quien llama.
    if ($usuario === false) {
        return null;
    }

    // Lista blanca: nunca devolver password_hash.
    return [
        "id" => (int) $usuario["id"],
        "email" => $usuario["email"],
        "alias" => $usuario["alias"],
    ];
}

function normalizar_validar_usuario(
    string $email,
    string $alias,
    string $password,
): array {
    // 1. Normalizar antes de validar.
    $email = normalizar_validar_email($email);
    $alias = trim($alias);

    // 2. Validar: una guard clause por campo, cada una con su código.
    $aliasLength = mb_strlen($alias); // caracteres, como VARCHAR(30)
    if ($aliasLength < 1 || $aliasLength > 30) {
        throw new ErrorApi(
            422,
            "invalid_alias",
            "El alias debe tener entre 1 y 30 caracteres",
        );
    }
    $passwordLength = strlen($password); // bytes: bcrypt corta en 72
    if ($passwordLength < 8 || $passwordLength > 72) {
        throw new ErrorApi(
            422,
            "invalid_password",
            "La contraseña debe tener entre 8 y 72 caracteres",
        );
    }
    return [
        'email' => $email,
        'alias' => $alias,
        'password' => $password
    ];
}

function crear_usuario(string $email, string $alias, string $password): array
{
    // 1. Normalizar y validar el usuario
    $usuario = normalizar_validar_usuario($email, $alias, $password);

    // 2. Insertar.
    $bbdd = db();
    $sql =
        "INSERT INTO usuarios (email, alias, password_hash) VALUES (:email, :alias, :password_hash)";
    $stmt = $bbdd->prepare($sql);
    try {
        $stmt->execute([
            "email" => $usuario['email'],
            "alias" => $usuario['alias'],
            "password_hash" => password_hash($usuario['password'], PASSWORD_DEFAULT),
        ]);
    } catch (PDOException $e) {
        // 1062 = clave UNIQUE duplicada (uq_usuarios_email).
        if (($e->errorInfo[1] ?? null) === 1062) {
            throw new ErrorApi(
                409,
                "email_taken",
                "Ese email ya está registrado",
            );
        }
        throw $e; // cualquier otro error: ejecutar_api responde 500
    }

    // Lista blanca: nunca devolver password_hash.
    return [
        "id" => (int) $bbdd->lastInsertId(),
        "email" => $usuario['email'],
        "alias" => $usuario['alias'],
    ];
}
