<?php

declare(strict_types=1);

/** slug => [nombre visible, color] */
const EMOCIONES = [
    "tristeza" => ["Tristeza", "#4679BD"],
    "alegria" => ["Alegría", "#E6B422"],
    "rabia" => ["Rabia", "#C74440"],
    "calma" => ["Calma", "#319B92"],
    "melancolia" => ["Melancolía", "#83749A"],
    "energia" => ["Energía", "#E87828"],
    "esperanza" => ["Esperanza", "#45965A"],
    "nostalgia" => ["Nostalgia", "#AB7955"],
    "euforia" => ["Euforia", "#C34C98"],
    "tension" => ["Tensión", "#7051A0"],
    "ternura" => ["Ternura", "#D4829C"],
    "sorpresa" => ["Sorpresa", "#2E9EB2"],
];
/**
 * slug => [nombre visible, emociones que agrupa]
 * Agrupadas por valencia y activación (modelo circumplejo de Russell).
 * Una emoción solo con 4-5 canciones no llena un cartón; una familia (~18) sí.
 * Cada emoción de EMOCIONES debe estar exactamente en una familia.
 */
const FAMILIAS = [
    "vitales" => ["Vitales", ["alegria", "euforia", "energia", "sorpresa"]],
    "serenas" => ["Serenas", ["calma", "esperanza", "ternura", "nostalgia"]],
    "intensas" => ["Intensas", ["tristeza", "melancolia", "rabia", "tension"]],
];
const TEMAS = [
    "videojuegos" => "Videojuegos",
    "cine" => "Cine y series",
    "anime" => "Anime",
    "pop" => "Pop",
    "electronica" => "Electrónica",
    "clasicos" => "Clásicos",
];

function es_emocion_valida(mixed $valor): bool
{
    return is_string($valor) && array_key_exists($valor, EMOCIONES);
}

function es_tema_valido(mixed $valor): bool
{
    return is_string($valor) && array_key_exists($valor, TEMAS);
}

function es_familia_valida(mixed $valor): bool
{
    return is_string($valor) && array_key_exists($valor, FAMILIAS);
}

/** Slugs de emoción de una familia ya validada con es_familia_valida(). */
function emociones_de_familia(string $familia): array
{
    return FAMILIAS[$familia][1];
}

/**
 * Lista de temas recibida del cliente: lista de slugs válidos, sin repetir.
 * Vacía significa "todos los temas". 422 si no es una lista o hay uno inventado.
 */
function validar_temas(mixed $temas): array
{
    if (!is_array($temas) || !array_is_list($temas)) {
        throw new ErrorApi(422, "invalid_theme", "Los temas deben ser una lista");
    }
    foreach ($temas as $tema) {
        if (!es_tema_valido($tema)) {
            throw new ErrorApi(422, "invalid_theme", "Tema no permitido");
        }
    }
    return array_values(array_unique($temas));
}
