<?php

declare(strict_types=1);

require __DIR__ . '/../../lib/bootstrap.php';
require __DIR__ . '/../../lib/sesion.php';
ejecutar_api(function (): void {
    // GET ?themes=cine,pop: qué familias tienen canciones para una partida.
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        exigir_sesion();
        $texto = $_GET['themes'] ?? '';
        $temas = validar_temas(is_string($texto) && $texto !== '' ? explode(',', $texto) : []);
        responder_json([
            'themes' => $temas,
            'families' => disponibilidad_familias(obtener_catalogo(), $temas),
        ]);
    }

    // POST: valida una familia y unos temas concretos.
    exigir_metodo('POST');
    exigir_sesion(); // 401 si no hay usuario conectado
    $entrada = leer_json(); // {"family":"serenas","themes":["cine"]}
    $familia = $entrada['family'] ?? null;
    if (!es_familia_valida($familia)) {
        throw new ErrorApi(
            422,
            'invalid_family',
            'Familia de emociones no permitida'
        );
    }
    $temas = validar_temas($entrada['themes'] ?? []);
    responder_json([
        'family' => $familia,
        'emotions' => emociones_de_familia($familia),
        'themes' => $temas,
    ]);
});
