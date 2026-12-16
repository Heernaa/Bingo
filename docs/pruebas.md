# Pruebas

## 1. Reglas con arrays (automáticas)

```bash
docker compose exec web php /var/www/tests/reglas_test.php
```

`backend/tests/reglas_test.php` prueba las funciones puras de `lib/partida.php`, `lib/catalogo.php` y `lib/emociones.php` con arrays escritos a mano. No necesita BD ni Supabase. Si alguna prueba falla, el script termina con código de salida 1.

| Bloque | Casos |
|---|---|
| Marcas | Marcar lo que ha sonado · 422 `not_played` antes de sonar · 422 `invalid_cell` (9, -1, `"0"`) · marcar dos veces no cambia nada · orden · no muta la entrada |
| Líneas y bingo | Sin marcas no hay líneas · cada fila es una línea · una columna no · una diagonal no · bingo solo con 9 |
| Bombo | `sacar_cancion` no muta · 409 `bombo_empty` · cartón de 9 distintas dentro de un bombo de 15 · `hay_suficientes` con 14 y 15 |
| Filtros | Por familia · temas OR y familia AND · una familia disponible y otra no · 422 `invalid_theme` |

## 2. Demostración en el navegador (DevTools → Network)

| Qué demostrar | Cómo | Esperado |
|---|---|---|
| GET correcto | Entrar en el catálogo | `catalogo.php` 200 |
| POST con error | En el selector del catálogo, elegir «Calma (provoca un 422)» y comprobar | `disponibilidad.php` 422 `invalid_family` |
| Opción deshabilitada | En «Jugar una partida», marcar todos los temas menos Cine y series | «Intensas (13 canciones, faltan 2)» sale deshabilitada; Vitales y Serenas no |
| Login y logout → 401 | Cerrar sesión y repetir con «Replay» la petición de `catalogo.php` | 401 `not_authenticated` |
| Partida completa | Empezar, sacar canciones, marcar las que han sonado, cantar línea y bingo | 201, 200 …; «¡Línea correcta!» y «¡Bingo!» |
| Marcar antes de sonar | Pulsar una casilla cuya canción no ha salido | `marcar.php` 422 `not_played` |
| Historial | Cerrar sesión, volver a entrar y abrir «Jugar una partida» | Se retoma la partida; «Mis partidas» lista las anteriores |
| Dos pestañas | Abrir la partida en dos pestañas. Sacar una canción en la A y luego en la B | En la B, `bombo.php` 409 `stale_version` y la partida se recarga |
| Partida ajena | Con otra cuenta, abrir `/api/partida.php?id=<id de la primera cuenta>` | 404 `game_not_found` |

## 3. Las mismas comprobaciones con curl

Hace falta una cookie de sesión y su token. Desde el navegador, copia el valor de `JUKEBOXSESSID` y el `csrf` de `GET /api/sesion.php`.

```bash
C="JUKEBOXSESSID=<cookie>"; T="<csrf>"
curl -s -b "$C" http://127.0.0.1:8093/api/partida.php?id=999999                       # 404
curl -s -b "$C" -H "X-CSRF-Token: $T" -H 'Content-Type: application/json' \
     -d '{"partida_id":1,"version":1}' http://127.0.0.1:8093/api/bombo.php            # 409 si la versión es antigua
curl -s -b "$C" -H 'Content-Type: application/json' -d '{}' \
     http://127.0.0.1:8093/api/bombo.php                                              # 403 sin token
```
