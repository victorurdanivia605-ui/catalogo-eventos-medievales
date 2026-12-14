# Crónicas y Encuentros · Catálogo de Eventos Medievales

Aplicación académica para descubrir, publicar y administrar actividades culturales inspiradas en la Edad Media. El proyecto conserva el catálogo y su identidad visual medieval, e incorpora una SPA en Vue conectada a una API REST desarrollada con Laravel.

> Los nombres, lugares y eventos de demostración son ficticios. La cuenta inicial del administrador es únicamente para desarrollo local.

## 1. Funcionalidades

### Catálogo público

- Consulta de eventos publicados desde la API.
- Búsqueda por título, lugar y temática.
- Filtro por temática.
- Ficha de detalle de cada evento.
- Inscripción pública de participantes.
- Vista de las inscripciones propias cuando la persona inicia sesión.

### Cuentas y permisos

- Visitante: puede crear una cuenta, iniciar sesión e inscribirse.
- Organizador: puede publicar, consultar, editar y eliminar sus propios eventos, además de revisar y actualizar el estado de sus inscripciones.
- Administrador: puede gestionar todos los eventos y crear cuentas de organizador.
- La API valida los permisos; ocultar botones en Vue no se utiliza como mecanismo de seguridad.

### Gestión de eventos

- CRUD completo: crear, consultar, editar y eliminar.
- Formulario Vue reutilizable para alta y edición.
- Validación en el servidor con respuestas HTTP `422`.
- Los errores de validación se muestran junto a sus campos.
- Si el servidor rechaza los datos, el formulario conserva lo escrito.
- El botón de guardado se desactiva mientras se espera la respuesta.
- La creación responde `201 Created`; la edición parcial usa `PATCH` y responde `200 OK`.
- La lista se vuelve a consultar después de guardar para mostrar los datos confirmados por Laravel.

### Inscripciones

- Registro de participantes por evento.
- Evita inscripciones activas duplicadas por correo.
- Las inscripciones canceladas no consumen capacidad.
- Una inscripción cancelada puede reactivarse si quedan plazas.
- El panel del organizador permite cambiar el estado a confirmada, asistió o cancelada.

## 2. Tecnologías y requisitos

| Tecnología | Uso |
|---|---|
| HTML5 y CSS3 | Estructura y presentación del catálogo estático original. |
| Vue 3 | Interfaz interactiva y componentes reutilizables. |
| Vite 8 | Servidor de desarrollo y compilación de la SPA. |
| PHP 8.3 o superior | Backend. |
| Laravel 12 | API REST. |
| Composer 2.x | Dependencias PHP. |
| SQLite | Base de datos local y de pruebas. |
| Node.js 24.12 o superior y npm 11 o superior | Dependencias y compilación de Vue. |
| PHPUnit 11 | Pruebas automatizadas del backend. |

Extensiones PHP requeridas: `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo` y `json`.

Comprueba las versiones antes de empezar:

```powershell
php -v
composer --version
php -m
node --version
npm --version
git --version
```

## 3. Estructura

```text
Catalogo-Eventos-Medievales/
├── README.md
├── index.html                 # Página de acceso e instrucciones de inicio
├── evento.html                # Ficha estática de referencia
├── css/eventos.css            # Estilos de la versión HTML original
├── frontend/
│   ├── index.html
│   ├── package.json
│   ├── package-lock.json
│   └── src/
│       ├── App.vue
│       ├── components/
│       │   ├── EventCard.vue
│       │   └── EventForm.vue
│       ├── services/api.js
│       ├── main.js
│       └── style.css
└── eventos-medieval/
    ├── app/
    │   ├── Http/Controllers/Api/
    │   ├── Http/Middleware/
    │   ├── Http/Requests/
    │   └── Models/
    ├── database/migrations/
    ├── database/seeders/DatabaseSeeder.php
    ├── routes/api.php
    ├── tests/Feature/EventApiTest.php
    ├── public/index.php
    ├── artisan
    ├── composer.json
    └── .env.example
```

## 4. Instalación en Windows (PowerShell)

Descomprime el ZIP en una carpeta de trabajo personal y abre esa carpeta en Visual Studio Code. No trabajes dentro de una carpeta compartida de solo lectura.

### Terminal 1 · API Laravel

Ejecuta los comandos desde la raíz del proyecto:

```powershell
cd eventos-medieval
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Force database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Laravel queda disponible en `http://127.0.0.1:8000` y la API en `http://127.0.0.1:8000/api`.

Si el archivo `database/database.sqlite` ya existe, no necesitas crearlo otra vez. Si necesitas reconstruir la base de datos local de demostración desde cero, puedes ejecutar `php artisan migrate:fresh --seed`; **esto elimina los datos locales existentes**.

### Terminal 2 · Aplicación Vue

Desde la raíz del proyecto:

```powershell
cd frontend
npm ci
Copy-Item .env.example .env
npm run dev
```

Abre `http://127.0.0.1:5173`. El archivo `frontend/.env.example` apunta a `http://127.0.0.1:8000/api`.

Para detener cualquiera de los servidores, utiliza `Ctrl + C` en su terminal.

## 5. Cuenta inicial de demostración

Después de ejecutar `php artisan migrate --seed`:

| Campo | Valor |
|---|---|
| Correo | `admin@cronicas.test` |
| Contraseña | `Reino2026!` |
| Rol | Administrador |

Cambia la contraseña antes de cualquier despliegue. No reutilices esta cuenta en un entorno público. Los visitantes pueden registrarse desde la interfaz; las cuentas de organizador se crean desde la sesión del administrador.

## 6. API REST

Base URL: `http://127.0.0.1:8000/api`

| Método | Endpoint | Acceso | Respuesta principal |
|---|---|---|---|
| `POST` | `/auth/register` | Público | `201` |
| `POST` | `/auth/login` | Público | `200` |
| `GET` | `/auth/me` | Sesión | `200` |
| `POST` | `/auth/logout` | Sesión | `200` |
| `GET` | `/events` | Público | `200` |
| `GET` | `/events/{id}` | Público | `200`, `404` |
| `POST` | `/events` | Administrador u organizador | `201`, `401`, `403`, `422` |
| `PATCH` | `/events/{id}` | Administrador u organizador propietario | `200`, `401`, `403`, `404`, `422` |
| `PUT` | `/events/{id}` | Administrador u organizador propietario | `200`, `401`, `403`, `404`, `422` |
| `DELETE` | `/events/{id}` | Administrador u organizador propietario | `200`, `401`, `403`, `404` |
| `POST` | `/events/{id}/registrations` | Público | `201`, `200` al reactivar, `422` |
| `GET` | `/events/{id}/registrations` | Administrador u organizador propietario | `200`, `403` |
| `GET` | `/registrations/mine` | Sesión | `200` |
| `PATCH` | `/registrations/{id}` | Administrador u organizador propietario | `200`, `403`, `422` |
| `POST` | `/admin/organizers` | Administrador | `201`, `403`, `422` |

Las rutas protegidas utilizan un token Bearer. La SPA lo guarda en `localStorage` para la sesión de demostración y lo envía en `Authorization`. La ruta pública de inscripción admite el token de forma opcional para asociar una inscripción a una cuenta cuando la persona ya inició sesión.

### Ejemplo de alta válida

`POST /api/events` con encabezados `Accept: application/json`, `Content-Type: application/json` y `Authorization: Bearer <token>`:

```json
{
  "title": "Torneo de arquería medieval",
  "description": "Encuentro cultural ficticio con exhibiciones y actividades recreativas.",
  "event_date": "2027-02-20",
  "start_time": "10:00",
  "end_time": "17:00",
  "location": "Patio del Castillo (lugar ficticio)",
  "theme": "Recreación histórica y oficios",
  "clothing_suggestion": "Vestimenta de inspiración medieval opcional",
  "capacity": 80
}
```

Respuesta esperada: `201 Created` con el evento dentro de `data`.

### Ejemplo de edición parcial

`PATCH /api/events/{id}`:

```json
{
  "location": "Plaza Mayor (lugar ficticio)"
}
```

Respuesta esperada: `200 OK` con los datos actualizados dentro de `data`.

### Ejemplo de validación

Envía `POST /api/events` con un título vacío o una hora de cierre anterior a la hora de inicio. La API responde `422 Unprocessable Entity` con un objeto `errors` por campo. La SPA conserva los valores ingresados y muestra los mensajes correspondientes.

## 7. Pruebas y compilación

### Pruebas Laravel

Desde `eventos-medieval/`:

```powershell
php artisan test
```

Las pruebas automatizadas cubren consulta de eventos, alta `201`, edición parcial `PATCH` `200`, validación `422`, horarios coherentes, eliminación, `404`, permisos por rol, inscripciones duplicadas, capacidad y reactivación de inscripciones canceladas.

### Compilación Vue

Desde `frontend/`:

```powershell
npm run build
```

La compilación debe terminar sin errores y generar la carpeta `frontend/dist/`. Para probar la compilación localmente:

```powershell
npm run preview
```

No se afirma que las pruebas o la compilación estén aprobadas hasta ejecutarlas en el equipo de entrega. Guarda capturas de los resultados reales.

## 8. Lista de verificación para la presentación

- [ ] `npm ci` finaliza correctamente.
- [ ] `npm run build` termina con código 0 y crea `dist/`.
- [ ] `php artisan migrate --seed` termina correctamente.
- [ ] `php artisan test` termina correctamente.
- [ ] La página inicial muestra los eventos devueltos por la API.
- [ ] Un administrador u organizador crea un evento y la API devuelve `201`.
- [ ] Se envía un evento inválido y la API devuelve `422`.
- [ ] Los errores aparecen junto a sus campos y el formulario conserva el contenido.
- [ ] El botón de guardar queda desactivado mientras se procesa la solicitud.
- [ ] Se edita un evento mediante `PATCH` y la API devuelve `200`.
- [ ] La lista muestra la versión confirmada por el servidor.
- [ ] Se comprueban permisos de administrador, organizador y visitante.
- [ ] Se prueba una inscripción, una cancelación y la capacidad del evento.
- [ ] Se revisa el diseño en móvil y escritorio.
- [ ] Se verifica que `.env`, tokens y contraseñas no estén en Git.

## 9. Evidencias de la entrega

Crea una carpeta `evidencia/` y guarda capturas tomadas en tu propio equipo. Se recomienda incluir:

1. Catálogo público en navegador.
2. Inicio de sesión con la cuenta de administrador de demostración.
3. Formulario de alta de evento.
4. Respuesta `201` y evento visible en la lista.
5. Formulario con errores `422`, mostrando los mensajes y los valores conservados.
6. Edición de evento con respuesta `200` de `PATCH`.
7. Panel de inscripciones y cambio de estado.
8. Terminal con `php artisan test`.
9. Terminal con `npm run build` y carpeta `dist/` generada.

No utilices capturas ilustrativas como evidencia de ejecución. Registra únicamente resultados que hayas obtenido realmente.

## 10. Git y protección de datos

Desde la raíz del proyecto:

```powershell
git init
git status
git add .
git commit -m "Integrar catálogo medieval con API y Vue"
```

No agregues `.env`, tokens, contraseñas, bases de datos locales ni `node_modules/` al repositorio. El proyecto incluye archivos `.env.example` para documentar la configuración sin exponer secretos.

---

**Proyecto académico · Crónicas y Encuentros · Catálogo de Eventos Medievales**
