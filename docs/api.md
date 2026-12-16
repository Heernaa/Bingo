# API

Todas las rutas cuelgan de `/api/` y responden JSON con `Cache-Control: no-store`.

```json
{ "ok": true,  "data": ... }
{ "ok": false, "error": { "code": "not_played", "message": "Esa canción todavía no ha sonado" } }
```

`code` es para el programa y `message` es para la persona.

- **Sesión:** las rutas marcadas con 🔒 exigen haber iniciado sesión. Si no, responden 401 `not_authenticated`.
- **CSRF:** todos los POST exigen la cabecera `X-CSRF-Token` con el token de `GET /api/sesion.php`. Si no, responden 403 `csrf_invalid`.

## Rutas

| Método y ruta | Body / query | Éxito | Errores |
|---|---|---|---|
| `GET sesion.php` | | 200 `{csrf, usuario}` | |
| `POST usuario.php` | `{email, alias, password}` | 201 usuario | 409 email repetido · 422 campo inválido |
| `POST login.php` | `{email, password}` | 200 usuario | 401 credenciales · 422 |
| `POST logout.php` | `{}` | 200 | 403 |
| `GET catalogo.php` 🔒 | | 200 canciones activas | 503 `catalog_*` |
| `GET disponibilidad.php` 🔒 | `?themes=cine,pop` | 200 `{themes, families:[{family, songs, needed, available}]}` | 422 `invalid_theme` |
| `POST disponibilidad.php` 🔒 | `{family, themes}` | 200 `{family, emotions, themes}` | 422 `invalid_family` / `invalid_theme` |
| `GET partidas.php` 🔒 | | 200 historial `[{id, family, estado, salidas, marcas, lineas, …}]` | |
| `GET partida.php` 🔒 | | 200 última partida en juego, o `null` | |
| `GET partida.php` 🔒 | `?id=7` | 200 partida | 404 `game_not_found` · 422 `invalid_game_id` |
| `POST partida.php` 🔒 | `{family, themes}` | 201 partida nueva | 422 `invalid_family` / `invalid_theme` / `not_enough_songs` |
| `POST bombo.php` 🔒 | `{partida_id, version}` | 200 `{cancion, partida}` | 404 · 409 `stale_version` / `game_over` / `bombo_empty` |
| `POST marcar.php` 🔒 | `{partida_id, version, casilla}` | 200 partida | 404 · 409 · 422 `not_played` / `invalid_cell` |
| `POST cantar.php` 🔒 | `{partida_id, version, tipo: "linea" o "bingo"}` | 200 `{premio, lineas, partida}` | 404 · 409 · 422 `not_a_line` / `not_a_bingo` / `invalid_type` |

## Forma de una partida

`vista_partida()` es lo único que ve el front. Nunca incluye el bombo, solo cuántas canciones quedan.

```json
{
  "id": 7,
  "version": 4,
  "family": "serenas",
  "carton": [{ "id": 4, "title": "Aldea tranquila", "artist": "Pixel Orquesta", "...": "..." }],
  "salidas": [{ "id": 27, "title": "Cartucho soplado", "...": "..." }],
  "marcas": [0, 3],
  "restantes": 13,
  "lineas_cantadas": [],
  "estado": "jugando"
}
```

## Códigos de estado

| Código | Significado aquí |
|---|---|
| 200 / 201 | Bien / creado |
| 400 | El body no es un objeto JSON |
| 401 | No hay sesión |
| 403 | Falta el token CSRF o no es válido |
| 404 | La partida no existe o es de otra cuenta, sin distinguir entre los dos casos |
| 405 | Método no admitido (con la cabecera `Allow`) |
| 409 | Choca con el estado actual: versión antigua, partida terminada, bombo vacío, email repetido |
| 422 | Se entiende, pero rompe una regla |
| 500 | Error inesperado (el detalle va a `error_log`) |
| 503 | MariaDB o Supabase no disponibles |
