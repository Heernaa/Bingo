<?php

declare(strict_types=1);

require __DIR__ . '/../../lib/bootstrap.php';
require __DIR__ . '/../../lib/sesion.php';
ejecutar_api(function (): void {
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
    $temas = $entrada['themes'] ?? [];
    if (!is_array($temas) || !array_is_list($temas)) {
        throw new ErrorApi(
            422,
            'invalid_theme',
            'Los temas deben ser una lista'
        );
    }
    foreach ($temas as $tema) {
        if (!es_tema_valido($tema)) {
            throw new ErrorApi(
                422,
                'invalid_theme',
                'Tema no permitido'
            );
        }
    }
    responder_json([
        'family' => $familia,
        'emotions' => emociones_de_familia($familia),
        'themes' => array_values(array_unique($temas)),
    ]);
});
