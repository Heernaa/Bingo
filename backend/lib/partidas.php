<?php

declare(strict_types=1);

// Acceso a la tabla partidas. Las reglas del juego siguen en partida.php;
// aquí solo se lee y se guarda, siempre filtrando por el dueño.

require_once __DIR__ . "/db.php";

const COLUMNAS_JSON = ["carton", "bombo", "salidas", "marcas", "lineas_cantadas", "canciones"];

/** Fila de MariaDB -> partida con los arrays ya decodificados. */
function partida_desde_fila(array $fila): array
{
    foreach (COLUMNAS_JSON as $columna) {
        $fila[$columna] = json_decode($fila[$columna], true, flags: JSON_THROW_ON_ERROR);
    }
    $fila["id"] = (int) $fila["id"];
    $fila["usuario_id"] = (int) $fila["usuario_id"];
    $fila["version"] = (int) $fila["version"];
    return $fila;
}

function json_columna(array $valor): string
{
    return json_encode($valor, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
}

/** Inserta una partida nueva y la devuelve tal como queda en la BD. */
function crear_partida(int $usuarioId, string $familia, array $carton, array $bombo, array $canciones): array
{
    $sql = "INSERT INTO partidas
              (usuario_id, familia, carton, bombo, salidas, lineas_cantadas, canciones)
            VALUES (?, ?, ?, ?, '[]', '[]', ?)";
    db()->prepare($sql)->execute([
        $usuarioId,
        $familia,
        json_columna($carton),
        json_columna($bombo),
        json_columna($canciones),
    ]);
    return buscar_partida($usuarioId, (int) db()->lastInsertId());
}

/**
 * Partida $id del usuario. Si no existe o es de otra cuenta: 404 en ambos
 * casos, para no revelar qué ids existen.
 */
function buscar_partida(int $usuarioId, int $id): array
{
    $consulta = db()->prepare("SELECT * FROM partidas WHERE id = ? AND usuario_id = ?");
    $consulta->execute([$id, $usuarioId]);
    $fila = $consulta->fetch();
    if ($fila === false) {
        throw new ErrorApi(404, "game_not_found", "La partida no existe");
    }
    return partida_desde_fila($fila);
}

/** La última partida en juego del usuario, o null si no tiene ninguna. */
function partida_en_curso(int $usuarioId): ?array
{
    $consulta = db()->prepare(
        "SELECT * FROM partidas
          WHERE usuario_id = ? AND estado = 'jugando'
          ORDER BY actualizada_en DESC, id DESC
          LIMIT 1",
    );
    $consulta->execute([$usuarioId]);
    $fila = $consulta->fetch();
    return $fila === false ? null : partida_desde_fila($fila);
}

/** Resumen de las partidas del usuario, de la más reciente a la más antigua. */
function listar_partidas(int $usuarioId): array
{
    $consulta = db()->prepare(
        "SELECT id, familia, estado,
                JSON_LENGTH(salidas) AS salidas,
                JSON_LENGTH(marcas) AS marcas,
                JSON_LENGTH(lineas_cantadas) AS lineas,
                creada_en, actualizada_en
           FROM partidas
          WHERE usuario_id = ?
          ORDER BY actualizada_en DESC, id DESC
          LIMIT 50",
    );
    $consulta->execute([$usuarioId]);
    return array_map(fn(array $f): array => [
        "id" => (int) $f["id"],
        "family" => $f["familia"],
        "estado" => $f["estado"],
        "salidas" => (int) $f["salidas"],
        "marcas" => (int) $f["marcas"],
        "lineas" => (int) $f["lineas"],
        "creada_en" => $f["creada_en"],
        "actualizada_en" => $f["actualizada_en"],
    ], $consulta->fetchAll());
}

/**
 * Guarda el estado que cambia durante el juego y devuelve la partida con la
 * versión nueva. Comprobar y escribir es UNA sentencia (WHERE version = ?):
 * si otra pestaña guardó en medio, no se actualiza ninguna fila y es 409.
 */
function guardar_partida(array $partida): array
{
    $sql = "UPDATE partidas
               SET bombo = ?, salidas = ?, marcas = ?, lineas_cantadas = ?, estado = ?,
                   version = version + 1
             WHERE id = ? AND usuario_id = ? AND version = ?";
    $consulta = db()->prepare($sql);
    $consulta->execute([
        json_columna($partida["bombo"]),
        json_columna($partida["salidas"]),
        json_columna($partida["marcas"]),
        json_columna($partida["lineas_cantadas"]),
        $partida["estado"],
        $partida["id"],
        $partida["usuario_id"],
        $partida["version"],
    ]);
    if ($consulta->rowCount() === 0) {
        throw new ErrorApi(409, "stale_version", "La partida ha cambiado en otra pestaña");
    }
    $partida["version"]++;
    return $partida;
}

/** Id de partida del body: entero positivo o 422. */
function leer_id_partida(array $datos): int
{
    $id = $datos["partida_id"] ?? null;
    if (!is_int($id) || $id < 1) {
        throw new ErrorApi(422, "invalid_game_id", "Falta el id de la partida");
    }
    return $id;
}

/**
 * La versión que el cliente cree tener debe ser la actual: si no, ha jugado
 * desde una pestaña antigua y se rechaza antes de aplicar ninguna regla.
 */
function exigir_version(array $partida, array $datos): void
{
    $version = $datos["version"] ?? null;
    if (!is_int($version) || $version < 1) {
        throw new ErrorApi(422, "invalid_version", "Falta la versión de la partida");
    }
    if ($version !== $partida["version"]) {
        throw new ErrorApi(409, "stale_version", "La partida ha cambiado en otra pestaña");
    }
}

/** 409 si la partida ya ha terminado: no se puede seguir jugando. */
function exigir_en_juego(array $partida): void
{
    if ($partida["estado"] !== "jugando") {
        throw new ErrorApi(409, "game_over", "La partida ya ha terminado");
    }
}
