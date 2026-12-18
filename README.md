# Catálogo de Eventos Medievales

## 1. Descripción del proyecto

El proyecto consiste en una aplicación web para consultar, publicar y administrar eventos relacionados con la temática medieval.

Permite a los visitantes explorar eventos e inscribirse, mientras que los organizadores y administradores pueden gestionar las actividades desde la aplicación.

El sistema está desarrollado con una API REST y una interfaz web independiente.

## 2. Funcionalidades principales

- Visualización del catálogo de eventos.
- Búsqueda y filtrado de eventos.
- Consulta de información detallada de cada evento.
- Registro e inicio de sesión de usuarios.
- Inscripción de participantes en eventos.
- Creación, edición y eliminación de eventos.
- Administración de usuarios y organizadores.
- Gestión de las inscripciones.
- Control de permisos según el tipo de usuario.

## 3. Tecnologías utilizadas

| Tecnología | Función |
|---|---|
| HTML5 | Estructura de las páginas web. |
| CSS3 | Diseño y estilos. |
| JavaScript | Funcionalidad de la interfaz. |
| Vue 3 | Desarrollo de la aplicación frontend. |
| Vite | Ejecución y compilación del frontend. |
| PHP 8.3+ | Desarrollo del backend. |
| Laravel 12 | API REST. |
| SQLite | Base de datos local. |
| Composer | Administración de dependencias PHP. |
| Node.js y npm | Administración de dependencias del frontend. |
| Docker | Preparación y ejecución del backend en un contenedor. |
| Git y GitHub | Control de versiones y almacenamiento del proyecto. |

## 4. Estructura del proyecto

El proyecto se organiza en un único repositorio, manteniendo separadas las partes principales de la aplicación.

```text
Catalogo-Eventos-Medievales/
│
├── .github/
│   └── workflows/
│
├── docs/
│   └── DIA-07-ENTREGA-LOCAL.md
│
├── css/
│   └── eventos.css
│
├── eventos-medieval/
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   │   ├── migrations/
│   │   ├── seeders/
│   │   └── database.sqlite
│   ├── public/
│   ├── routes/
│   ├── tests/
│   ├── Dockerfile
│   ├── composer.json
│   └── artisan
│
├── frontend/
│   ├── src/
│   │   ├── components/
│   │   ├── services/
│   │   ├── App.vue
│   │   └── main.js
│   ├── index.html
│   ├── package.json
│   └── package-lock.json
│
├── evento.html
├── index.html
├── .gitignore
└── README.md
```

### Organización de las partes

- **eventos-medieval:** contiene el backend desarrollado con Laravel y sus rutas de API.
- **frontend:** contiene la aplicación desarrollada con Vue 3.
- **css, index.html y evento.html:** conservan el prototipo web desarrollado anteriormente.
- **.github/workflows:** contiene los archivos de integración continua.
- **docs:** contiene la documentación correspondiente a la entrega.

## 5. Requisitos para ejecutar el proyecto

Para trabajar con el proyecto se necesitan los siguientes programas:

- Visual Studio Code.
- PHP 8.3 o superior.
- Composer 2.
- Node.js 24.
- npm 11 o superior.
- Git.
- Docker Desktop.
- Navegador web actualizado.

También se requieren las extensiones de PHP necesarias para Laravel y SQLite, entre ellas `pdo_sqlite` y `sqlite3`.

## 6. Ejecución del proyecto

### Backend

Desde la carpeta `eventos-medieval`:

```bash
composer install
```

Configurar el archivo `.env` utilizando como referencia `.env.example`.

Después, ejecutar:

```bash
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

El backend estará disponible en:

```text
http://127.0.0.1:8000
```

La API REST se encuentra en:

```text
http://127.0.0.1:8000/api
```

### Frontend

Desde la carpeta `frontend`:

```bash
npm ci
npm run dev
```

La aplicación estará disponible en:

```text
http://127.0.0.1:5173
```

## 7. Base de datos

El proyecto utiliza SQLite para el almacenamiento local de la información.

La base de datos se encuentra dentro de:

```text
eventos-medieval/database/
```

Las migraciones de Laravel permiten definir la estructura de las tablas y sus relaciones. Los seeders permiten cargar datos iniciales para la demostración del sistema.

## 8. API REST

La API permite la comunicación entre el frontend y el backend.

Entre sus principales operaciones se encuentran:

- Registro e inicio de sesión.
- Consulta de eventos.
- Creación y modificación de eventos.
- Eliminación de eventos.
- Registro de participantes.
- Consulta y actualización de inscripciones.
- Administración de organizadores.

Las operaciones utilizan métodos HTTP como `GET`, `POST`, `PUT`, `PATCH` y `DELETE`.

## 9. Docker e integración continua

El proyecto incluye un Dockerfile y un archivo de inicio para preparar la ejecución del backend en un contenedor.

También se incluyen workflows de GitHub Actions:

- **API:** instalación de dependencias y ejecución de pruebas del backend.
- **SPA:** instalación de dependencias y compilación del frontend.

Estos procesos permiten verificar el proyecto durante el desarrollo.

## 10. Modalidad de entrega: opción 1

Para esta entrega se utiliza un único repositorio de GitHub, manteniendo la separación lógica de los componentes del proyecto.

La organización es la siguiente:

| Componente | Ubicación |
|---|---|
| API REST | `eventos-medieval/` |
| Aplicación SPA | `frontend/` |
| Prototipo web | Archivos HTML y CSS de la raíz |
| Docker | Dentro de `eventos-medieval/` |
| Integración continua | `.github/workflows/` |

La separación en tres repositorios independientes se utiliza cuando se realiza el despliegue externo de los componentes.

En esta modalidad se conserva el repositorio único y se documenta la ubicación de cada parte para facilitar su identificación y mantenimiento.

No se requiere publicar la aplicación en servicios externos para esta modalidad de entrega.

## 11. Control de versiones

Para registrar el proyecto en Git se pueden utilizar los siguientes comandos desde la carpeta principal:

```bash
git init
git add .
git commit -m "Entrega del catalogo de eventos medievales"
git branch -M main
git remote add origin URL_DEL_REPOSITORIO
git push -u origin main
```

Se deben mantener fuera del repositorio los archivos que contengan contraseñas, claves privadas, tokens y configuraciones personales.

---

**Proyecto académico: Catálogo de Eventos Medievales**
