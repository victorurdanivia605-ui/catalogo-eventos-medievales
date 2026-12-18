# Día 7 — Entrega local con repositorio único

## Decisión de arquitectura

Este proyecto se mantiene en un único repositorio porque la entrega se realizará de forma local. La separación lógica queda documentada así:

- `eventos-medieval/`: API REST Laravel (equivalente a `api/`).
- `frontend/`: SPA Vue 3 (equivalente a `spa/`).
- `index.html`, `evento.html` y `css/`: prototipo web HTML/CSS conservado de días anteriores.
- `.github/workflows/`: integración continua de API y SPA.

No se configuran Render, Supabase ni Vercel: el despliegue externo es opcional en la guía. Docker local sirve para demostrar empaquetado y ejecución de la API.


## Esquema de base de datos en español

Las tablas del proyecto son `usuarios`, `eventos`, `inscripciones` y `tokens_api`. Sus campos de negocio y claves foráneas están nombrados en español; por ejemplo, `correo`, `contrasena`, `fecha_evento`, `hora_inicio`, `lugar`, `capacidad`, `usuario_id` y `evento_id`. Los campos de auditoría son `creado_en` y `actualizado_en`. La API conserva sus nombres JSON actuales para no romper la SPA Vue.

Si ya existía una base de datos de una versión previa, respalda primero los datos y luego ejecuta `php artisan migrate:fresh --seed` desde `eventos-medieval/`. Este comando borra las tablas locales y las crea con el esquema actualizado.

## Requisitos

- PHP 8.3 o superior y extensiones `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo` y `json`.
- Composer 2.
- Node.js 24 y npm compatible con el archivo de bloqueo.
- Git.
- Docker Desktop iniciado para la prueba del contenedor.

## Preparar la API en Windows PowerShell

Desde la raíz del proyecto:

```powershell
Set-Location eventos-medieval
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Force database/database.sqlite
php artisan migrate --seed
php artisan serve --host 127.0.0.1 --port 8000
```

En otra terminal:

```powershell
curl.exe -i http://127.0.0.1:8000/up
curl.exe -i http://127.0.0.1:8000/api/events
```

El primer endpoint debe responder `200`; el segundo debe devolver JSON. Para las pruebas automatizadas:

```powershell
Set-Location eventos-medieval
php artisan test
```

## Preparar la SPA

En otra terminal, desde la raíz:

```powershell
Set-Location frontend
npm ci
Copy-Item .env.example .env
npm run dev
```

Abrir `http://127.0.0.1:5173`. Para validar la compilación de producción:

```powershell
npm run build
```

La variable `VITE_API_URL` debe terminar en `/api`. Es una variable pública que se incorpora al JavaScript del navegador; nunca guardar secretos en variables `VITE_*`.

## Docker local de la API

Desde la carpeta `eventos-medieval`:

```powershell
docker build -t catalogo-medieval-api .
$key = php -r "echo 'base64:'.base64_encode(random_bytes(32));"
docker volume create catalogo-medieval-db
docker run --rm -d --name catalogo-medieval-api -p 8080:10000 -v catalogo-medieval-db:/data -e APP_KEY=$key -e APP_ENV=local -e APP_DEBUG=true -e DB_CONNECTION=sqlite -e DB_DATABASE=/data/database.sqlite -e FRONTEND_URL=http://127.0.0.1:5173 -e RUN_SEED=true catalogo-medieval-api
```

Comprobar:

```powershell
curl.exe -i http://127.0.0.1:8080/up
curl.exe -i http://127.0.0.1:8080/api/events
docker logs catalogo-medieval-api
```

Al terminar:

```powershell
docker rm -f catalogo-medieval-api
```

El volumen `catalogo-medieval-db` conserva la base SQLite entre ejecuciones. Para borrar los datos de prueba de forma deliberada, elimina el volumen con `docker volume rm catalogo-medieval-db` cuando el contenedor esté detenido.

## CORS

Laravel lee `FRONTEND_URL` desde `eventos-medieval/.env`. En local se aceptan por defecto `http://127.0.0.1:5173` y `http://localhost:5173`. No se utiliza el comodín `*`. Si cambia el puerto del frontend, actualizar el origen exacto en `FRONTEND_URL`.

## Integración continua (GitHub Actions)

- `.github/workflows/api.yml`: instala PHP/Composer y ejecuta `php artisan test` con SQLite en memoria.
- `.github/workflows/spa.yml`: instala Node 24, ejecuta `npm ci` y `npm run build`.

Estos workflows verifican el código; no publican ni despliegan la aplicación. Se ejecutan al hacer `push` o abrir `pull_request` con cambios en la carpeta correspondiente, o manualmente desde la pestaña Actions.

## Seguridad

- Los archivos `.env` reales, claves, tokens, bases SQLite y dependencias no deben subirse al repositorio.
- Solo se versionan `.env.example` sin secretos.
- Generar una `APP_KEY` distinta para cada entorno.
- La cuenta de administrador sembrada es solo para demostración local; no reutilizar sus credenciales en un servicio público.

## Evidencias que debe capturar el estudiante

Guardar en `evidencia/` capturas propias de:

1. `php artisan test` con su salida real.
2. `npm ci` y `npm run build` completados.
3. `docker build` finalizado.
4. Respuesta `200` de `/up` y respuesta JSON de `/api/events` dentro del contenedor.
5. Dos workflows ejecutados en GitHub Actions, si el repositorio se subió a GitHub.
6. `git status --short` y revisión de que no se versionaron secretos.

**Estado de verificación en el ZIP:** los archivos de configuración y automatización se entregan preparados. La ejecución en el equipo del estudiante y los resultados de GitHub Actions quedan como `No verificado` hasta realizar los comandos y guardar sus salidas reales. No se incluyen capturas ficticias.
