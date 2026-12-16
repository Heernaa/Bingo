# Bingo musical

Práctica RA4 de 0613 DWES. Es un bingo individual de canciones: cada jugador tiene una cuenta, elige una familia de emociones y unos temas, y juega con un cartón de 3×3. El servidor sortea las canciones y valida cada marca, línea y bingo. Las partidas quedan guardadas y se pueden retomar.

- **Frontend:** React + Vite en `http://localhost:5173`.
- **Backend:** PHP 8.5 + Apache en Docker, en `http://127.0.0.1:8093`.
- **Datos:** MariaDB (usuarios y partidas) y Supabase (catálogo de canciones, solo lectura).

Más detalle en [docs/arquitectura.md](docs/arquitectura.md), [docs/api.md](docs/api.md) y [docs/pruebas.md](docs/pruebas.md).

## Requisitos

- Docker Desktop (o Docker Engine con Compose v2).
- Node.js 20 o superior, con npm.
- Un proyecto de Supabase con la tabla `canciones` (ver el paso 2).

## Puesta en marcha

### 1. Variables de entorno

```bash
cp .env.example .env
```

Edita `.env` y rellena:

| Variable | Para qué |
|---|---|
| `DB_PASSWORD` | Contraseña del usuario `bingo_app` de MariaDB |
| `DB_ROOT_PASSWORD` | Contraseña de root de MariaDB |
| `SUPABASE_URL` | URL del proyecto, `https://<proyecto>.supabase.co` |
| `SUPABASE_PUBLISHABLE_KEY` | Clave publishable (nunca la secret) |

`.env` está en `.gitignore`: no se sube nunca.

### 2. Catálogo en Supabase

En el SQL Editor de Supabase, ejecuta en orden:

1. `sql/supabase/01-catalogo.sql`: tabla, RLS, permisos de solo lectura para `anon` y política `active = true`.
2. `sql/supabase/02-datos.sql`: las 55 canciones (54 activas).

### 3. Backend (Docker)

```bash
docker compose up -d --build
```

La primera vez, MariaDB ejecuta todos los `.sql` de `sql/mariadb/` en orden: usuarios, partidas, marcas y versión.

Comprueba que responde:

```bash
curl -i http://127.0.0.1:8093/api/sesion.php
```

> **Si ya tenías el volumen de MariaDB de antes**, los scripts nuevos no se ejecutan solos. Aplícalos a mano, en orden. Así no se borra ningún dato:
>
> ```bash
> for f in sql/mariadb/02-partidas.sql sql/mariadb/03-marcas.sql sql/mariadb/04-version.sql; do docker compose exec -T mariadb sh -c 'mariadb -uroot -p"$MARIADB_ROOT_PASSWORD" bingo' < "$f"; done
> ```
>
> La alternativa es `docker compose down -v`, que **borra todos los usuarios y partidas** y vuelve a crear la base de datos desde cero.

### 4. Frontend (React)

```bash
cd frontend
npm install
npm run dev
```

Abre `http://localhost:5173`. Vite reenvía `/api` y `/audio` al 8093, así que front y API comparten origen: no hay CORS y la cookie de sesión viaja sola.

### 5. Pruebas de reglas

```bash
docker compose exec web php /var/www/tests/reglas_test.php
```

## Estructura

```text
backend/
  lib/      Código que no se sirve por URL: reglas, BD, sesión, HTTP
  public/   Raíz de Apache: api/*.php y audio/
  tests/    Pruebas de reglas con arrays
docker/     Dockerfile de PHP + Apache
frontend/   React + Vite
sql/        Esquemas de MariaDB (initdb) y Supabase
docs/       Arquitectura, API y pruebas
```

## Qué no está en el repositorio

- `.env` y cualquier contraseña o clave.
- `frontend/node_modules/` y `frontend/dist/`.
- Los ficheros de audio de `backend/public/audio/`, que no tienen permiso de distribución. Cada canción guarda su `audio_path`. Para que suenen, copia los ficheros a mano en esa carpeta.
