# Arquitectura

> La interfaz pide, el servidor decide.

```text
Navegador (React, :5173)
   │  fetch /api/...  (misma origen gracias al proxy de Vite; cookie JUKEBOXSESSID)
   ▼
Apache + PHP (Docker, 127.0.0.1:8093)
   ├── PDO ──────────▶ MariaDB   usuarios, partidas
   └── cURL HTTPS ───▶ Supabase  canciones (RLS, solo SELECT)
```

- React nunca habla con MariaDB ni ve las claves de Supabase. Todo lo que llega al navegador es público, así que las credenciales viven en el `.env` del servidor.
- Toda regla se decide en PHP: qué familia es válida, qué casilla se puede marcar, si hay línea o bingo. El front puede pedir cosas inválidas y el servidor las rechaza.

## Capas del backend

| Fichero | Papel |
|---|---|
| `lib/http.php` | Contrato JSON: `ErrorApi`, `responder_json`, `responder_error`, `exigir_metodo`, `leer_json`, `ejecutar_api` |
| `lib/sesion.php` | Cookie de sesión, token CSRF y `exigir_sesion()` (401) |
| `lib/db.php` | Una conexión PDO por petición (503 si MariaDB no responde) |
| `lib/usuario.php` | Registro y login con `password_hash` / `password_verify` |
| `lib/emociones.php` | Emociones, familias y temas; `validar_temas()` |
| `lib/catalogo.php` | Catálogo de Supabase y filtros: `filtrar_canciones()` y `disponibilidad_familias()` |
| `lib/partida.php` | **Reglas puras** del juego: cartón, bombo, marcas, líneas, bingo y `vista_partida()` |
| `lib/partidas.php` | Tabla `partidas`: buscar por dueño (404), listar y guardar con versión (409) |
| `public/api/*.php` | Endpoints: leen la petición, llaman a las reglas y guardan el resultado |

Las reglas de `partida.php` reciben arrays y devuelven arrays. No tocan la sesión, la BD ni HTTP. Por eso se prueban sin Docker ni datos reales (ver [pruebas.md](pruebas.md)).

## Tabla `partidas`

| Columna | Contenido |
|---|---|
| `usuario_id` | Dueño (FK a `usuarios`). Todas las consultas filtran por él |
| `carton` | 9 ids de canción, en orden de casilla 0..8 |
| `bombo` | Ids pendientes, en orden de salida. **Nunca sale al front** |
| `salidas` | Ids que ya han sonado |
| `marcas` | Índices de casilla que el jugador ha marcado |
| `lineas_cantadas` | Índices de fila ya premiados |
| `canciones` | Mapa id → canción de las 15 del bombo, para no volver a pedir Supabase en cada turno |
| `estado` | `jugando` o `terminada` |
| `version` | Sube en cada cambio |

## Reglas del juego

- Una partida usa una familia de emociones y, si se eligen, unos temas. Los temas se suman entre sí (OR) y se cruzan con la familia (AND).
- Hacen falta al menos 15 canciones (`TAMANO_BOMBO`). El selector deshabilita las familias que no llegan.
- El cartón tiene 9 canciones distintas. El bombo tiene 15: las 9 del cartón más 6 de relleno, barajadas con `Random\Randomizer` (motor seguro).
- Solo se puede marcar una casilla cuya canción ya ha sonado (422 `not_played`).
- Las líneas son las filas `0-1-2`, `3-4-5` y `6-7-8`. Columnas y diagonales no cuentan.
- El bingo exige las 9 casillas marcadas y termina la partida: después ya no se puede jugar (409 `game_over`).

## Seguridad

| Protección | Dónde |
|---|---|
| Contraseñas con `password_hash` | `lib/usuario.php` |
| Cookie `HttpOnly` + `SameSite=Lax`, `use_strict_mode` y `session_regenerate_id(true)` tras el login | `lib/sesion.php`, `api/login.php` |
| Token CSRF en `$_SESSION`, enviado en la cabecera `X-CSRF-Token` y comparado con `hash_equals` (403) | `lib/sesion.php` y cada POST |
| Comprobación de dueño: otra cuenta recibe 404, igual que si la partida no existiera | `buscar_partida()` en `lib/partidas.php` |
| Sentencias preparadas y `EMULATE_PREPARES = false` | `lib/db.php` y todas las consultas |
| `.env` fuera de Git; `lib/` fuera de la raíz web y montado `:ro` | `.gitignore`, `compose.yaml` |

## Dos pestañas a la vez

Cada respuesta de partida incluye `version`, y cada acción (`bombo`, `marcar`, `cantar`) la devuelve.

1. `exigir_version()` rechaza enseguida, con 409 `stale_version`, una versión que no sea la actual.
2. `guardar_partida()` hace `UPDATE … SET version = version + 1 WHERE id = ? AND usuario_id = ? AND version = ?`. Comprobar y escribir es una sola sentencia. Si otra petición guardó en medio, no se actualiza ninguna fila y también es 409.

Cuando el front recibe un 409, recarga la partida y sigue desde el estado real.
