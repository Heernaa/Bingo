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

/**
 * Marca la casilla y devuelve las marcas nuevas (sin modificar las recibidas).
 * La regla clave: solo se marca lo que ya ha sonado; si no, 422.
 */
function marcar_casilla(array $carton, array $salidas, array $marcas, mixed $casilla): array
{
    if (!is_int($casilla) || $casilla < 0 || $casilla >= TAMANO_CARTON) {
        throw new ErrorApi(422, "invalid_cell", "La casilla debe ser un número de 0 a 8");
    }
    if (!in_array($carton[$casilla], $salidas, true)) {
        throw new ErrorApi(422, "not_played", "Esa canción todavía no ha sonado");
    }
    if (in_array($casilla, $marcas, true)) {
        return $marcas; // marcar dos veces no cambia nada
    }
    $nuevas = [...$marcas, $casilla];
    sort($nuevas);
    return $nuevas;
}

/** Índices de LINEAS cuyas 3 casillas están marcadas. */
function lineas_completas(array $marcas): array
{
    $completas = [];
    foreach (LINEAS as $indice => $casillas) {
        if (array_diff($casillas, $marcas) === []) {
            $completas[] = $indice;
        }
    }
    return $completas;
}

/** Bingo: las 9 casillas del cartón están marcadas. */
function es_bingo(array $marcas): bool
{
    return count(array_unique($marcas)) === TAMANO_CARTON;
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
        "version" => $partida["version"], // el front la devuelve en cada acción
        "family" => $partida["familia"],
        "carton" => array_map($cancion, $partida["carton"]),
        "salidas" => array_map($cancion, $partida["salidas"]), // en orden de salida
        "marcas" => $partida["marcas"], // índices de casilla marcados
        "restantes" => count($partida["bombo"]),
        "lineas_cantadas" => $partida["lineas_cantadas"],
        "estado" => $partida["estado"],
    ];
}
