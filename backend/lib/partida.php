<?php

declare(strict_types=1);

// Reglas puras del bingo: reciben datos y devuelven datos.
// Sin sesión ni HTTP: guardar el resultado es cosa del endpoint.

const LINEAS = [[0, 1, 2], [3, 4, 5], [6, 7, 8]];

const TAMANO_CARTON = 9;
const TAMANO_BOMBO = 15; // la familia más pequeña tiene 17 canciones

/** ¿Hay canciones para llenar el bombo (y por tanto el cartón)? */
function hay_suficientes(array $canciones): bool
{
    return count($canciones) >= TAMANO_BOMBO;
}

/** Ids barajados de una lista de canciones. */
function ids_barajados(array $canciones): array
{
    $ids = array_column($canciones, "id");
    // Randomizer sin argumentos usa Random\Engine\Secure (no predecible).
    return (new Random\Randomizer())->shuffleArray($ids);
}

/** Los ids de las 9 casillas del cartón, en orden de casilla (0..8). */
function generar_carton(array $canciones): array
{
    return array_slice(ids_barajados($canciones), 0, TAMANO_CARTON);
}

/**
 * Orden de salida de las canciones: las del cartón más relleno, barajado.
 * Contiene siempre las 9 del cartón; si no, el bingo sería imposible.
 */
function preparar_bombo(array $carton, array $canciones): array
{
    $fuera_del_carton = array_filter(
        $canciones,
        fn(array $c): bool => !in_array($c["id"], $carton, true),
    );
    $relleno = array_slice(
        ids_barajados($fuera_del_carton),
        0,
        TAMANO_BOMBO - TAMANO_CARTON,
    );
    // Segunda mezcla: sin ella, las 9 del cartón saldrían siempre primero.
    return (new Random\Randomizer())->shuffleArray([...$carton, ...$relleno]);
}

/**
 * Saca la siguiente canción sin modificar el bombo recibido.
 * Devuelve ["id" => sacada, "bombo" => las que quedan].
 */
function sacar_cancion(array $bombo): array
{
    if ($bombo === []) {
        throw new ErrorApi(409, "bombo_empty", "No quedan canciones en el bombo");
    }
    return ["id" => $bombo[0], "bombo" => array_slice($bombo, 1)];
}

/** Índices de LINEAS cuyas 3 casillas ya han salido del bombo. */
function lineas_completas(array $carton, array $salidas): array
{
    $completas = [];
    foreach (LINEAS as $indice => $casillas) {
        $ids = array_map(fn(int $casilla): int => $carton[$casilla], $casillas);
        if (array_diff($ids, $salidas) === []) {
            $completas[] = $indice;
        }
    }
    return $completas;
}

/** Bingo: han salido todas las canciones del cartón. */
function es_bingo(array $carton, array $salidas): bool
{
    return array_diff($carton, $salidas) === [];
}

/**
 * Lo que el front puede ver de una partida: ids traducidos a canciones
 * y nunca el bombo (solo cuántas canciones quedan).
 */
function vista_partida(array $partida): array
{
    $cancion = fn(int $id): array => $partida["canciones"][$id];
    return [
        "id" => $partida["id"],
        "family" => $partida["familia"],
        "carton" => array_map($cancion, $partida["carton"]),
        "salidas" => array_map($cancion, $partida["salidas"]), // en orden de salida
        "restantes" => count($partida["bombo"]),
        "lineas_cantadas" => $partida["lineas_cantadas"],
        "estado" => $partida["estado"],
    ];
}
