<?php

declare(strict_types=1);

// Pruebas de las reglas puras del bingo, con arrays escritos a mano.
// No necesitan BD, sesión ni Supabase.
// Ejecutar: docker compose exec web php /var/www/tests/reglas_test.php

require __DIR__ . "/../lib/http.php";
require __DIR__ . "/../lib/emociones.php";
require __DIR__ . "/../lib/catalogo.php";
require __DIR__ . "/../lib/partida.php";

$fallos = 0;
$total = 0;

function probar(string $nombre, callable $prueba): void
{
    global $fallos, $total;
    $total++;
    try {
        $prueba();
        echo "  ok    $nombre\n";
    } catch (Throwable $e) {
        $fallos++;
        echo "  FALLO $nombre\n        " . $e->getMessage() . "\n";
    }
}

function igual(mixed $esperado, mixed $obtenido): void
{
    if ($esperado !== $obtenido) {
        throw new RuntimeException(
            "esperaba " . json_encode($esperado) . ", obtuve " . json_encode($obtenido),
        );
    }
}

/** La función debe lanzar ErrorApi con ese status y código. */
function rechaza(int $status, string $codigo, callable $accion): void
{
    try {
        $accion();
    } catch (ErrorApi $e) {
        igual("$status $codigo", "$e->status $e->codigo");
        return;
    }
    throw new RuntimeException("esperaba ErrorApi $status $codigo y no lanzó nada");
}

/** Canciones falsas: id, emoción y tema bastan para las reglas. */
function cancion(int $id, string $emocion = "calma", string $tema = "pop"): array
{
    return ["id" => $id, "title" => "C$id", "artist" => "A", "emotion_slug" => $emocion, "theme_slug" => $tema];
}

// Cartón de ejemplo: casilla 0 => id 10, casilla 1 => id 11 ... casilla 8 => id 18.
$carton = [10, 11, 12, 13, 14, 15, 16, 17, 18];

echo "Marcas\n";

probar("marcar una canción que ya ha sonado", function () use ($carton) {
    igual([4], marcar_casilla($carton, [14], [], 4));
});

probar("marcar antes de que suene: 422 not_played", function () use ($carton) {
    rechaza(422, "not_played", fn() => marcar_casilla($carton, [10, 11], [], 4));
});

probar("casilla fuera del cartón o que no es int: 422 invalid_cell", function () use ($carton) {
    rechaza(422, "invalid_cell", fn() => marcar_casilla($carton, [], [], 9));
    rechaza(422, "invalid_cell", fn() => marcar_casilla($carton, [], [], -1));
    rechaza(422, "invalid_cell", fn() => marcar_casilla($carton, [10], [], "0"));
});

probar("marcar dos veces no cambia las marcas", function () use ($carton) {
    igual([2, 5], marcar_casilla($carton, [12, 15], [2, 5], 5));
});

probar("una marca nueva queda en orden de casilla", function () use ($carton) {
    igual([1, 2, 5], marcar_casilla($carton, [11, 12, 15], [2, 5], 1));
});

probar("marcar no modifica el array recibido", function () use ($carton) {
    $marcas = [0];
    marcar_casilla($carton, [10, 11], $marcas, 1);
    igual([0], $marcas);
});

echo "Líneas y bingo\n";

probar("sin marcas no hay líneas", function () {
    igual([], lineas_completas([]));
});

probar("cada fila completa es una línea", function () {
    igual([0], lineas_completas([0, 1, 2]));
    igual([1], lineas_completas([3, 4, 5, 8]));
    igual([0, 2], lineas_completas([0, 1, 2, 6, 7, 8]));
});

probar("una columna no es línea", function () {
    igual([], lineas_completas([0, 3, 6]));
});

probar("una diagonal no es línea", function () {
    igual([], lineas_completas([0, 4, 8]));
    igual([], lineas_completas([2, 4, 6]));
});

probar("bingo solo con las 9 casillas marcadas", function () {
    igual(false, es_bingo([0, 1, 2, 3, 4, 5, 6, 7]));
    igual(true, es_bingo([8, 7, 6, 5, 4, 3, 2, 1, 0]));
});

echo "Bombo\n";

probar("sacar_cancion devuelve la primera y el resto, sin tocar el original", function () {
    $bombo = [7, 3, 9];
    igual(["id" => 7, "bombo" => [3, 9]], sacar_cancion($bombo));
    igual([7, 3, 9], $bombo);
});

probar("bombo vacío: 409 bombo_empty", function () {
    rechaza(409, "bombo_empty", fn() => sacar_cancion([]));
});

probar("cartón de 9 distintas y bombo de 15 que las contiene", function () {
    $canciones = array_map(fn(int $id) => cancion($id), range(1, 20));
    $carton = generar_carton($canciones);
    igual(TAMANO_CARTON, count(array_unique($carton)));
    $bombo = preparar_bombo($carton, $canciones);
    igual(TAMANO_BOMBO, count(array_unique($bombo)));
    igual([], array_values(array_diff($carton, $bombo)));
});

probar("hay_suficientes con 14 y con 15 canciones", function () {
    igual(false, hay_suficientes(array_map(fn(int $id) => cancion($id), range(1, 14))));
    igual(true, hay_suficientes(array_map(fn(int $id) => cancion($id), range(1, 15))));
});

echo "Filtros y disponibilidad\n";

$catalogo = [
    cancion(1, "calma", "pop"),
    cancion(2, "ternura", "cine"),
    cancion(3, "alegria", "pop"), // vitales: no cuenta para serenas
    cancion(4, "nostalgia", "anime"),
];

probar("filtrar por familia", function () use ($catalogo) {
    igual([1, 2, 4], array_column(filtrar_canciones($catalogo, "serenas"), "id"));
});

probar("los temas se suman entre sí (OR) y se cruzan con la familia (AND)", function () use ($catalogo) {
    igual([1, 2], array_column(filtrar_canciones($catalogo, "serenas", ["pop", "cine"]), "id"));
});

probar("disponibilidad: una familia disponible y otra no", function () {
    $catalogo = array_merge(
        array_map(fn(int $id) => cancion($id, "calma"), range(1, 15)),
        array_map(fn(int $id) => cancion($id, "alegria"), range(16, 20)),
    );
    $porFamilia = array_column(disponibilidad_familias($catalogo, []), null, "family");
    igual(true, $porFamilia["serenas"]["available"]);
    igual(false, $porFamilia["vitales"]["available"]);
    igual(5, $porFamilia["vitales"]["songs"]);
});

probar("tema inventado: 422 invalid_theme", function () {
    rechaza(422, "invalid_theme", fn() => validar_temas(["jazz"]));
    rechaza(422, "invalid_theme", fn() => validar_temas("pop"));
    igual(["pop"], validar_temas(["pop", "pop"]));
});

echo "\n" . ($total - $fallos) . "/$total pruebas correctas\n";
exit($fallos === 0 ? 0 : 1);
