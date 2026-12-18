# Esquema de la base de datos

La base de datos del Catálogo de Eventos Medievales utiliza nombres de tablas y columnas en español. Se conservan `id` como identificador principal y los campos de auditoría `creado_en` y `actualizado_en`.

## Tabla `usuarios`

| Campo | Descripción |
|---|---|
| `id` | Identificador del usuario. |
| `nombre` | Nombre completo. |
| `correo` | Correo electrónico único. |
| `contrasena` | Contraseña almacenada mediante hash. |
| `rol` | Tipo de usuario (`admin`, `organizer` o `attendee`), conservado por compatibilidad con la API. |
| `token_recordar` | Token de sesión recordada. |
| `creado_en` | Fecha de creación del registro. |
| `actualizado_en` | Fecha de última actualización. |

## Tabla `eventos`

| Campo | Descripción |
|---|---|
| `id` | Identificador del evento. |
| `usuario_id` | Usuario que organiza el evento; referencia a `usuarios.id`. |
| `titulo` | Título del evento. |
| `descripcion` | Descripción del evento. |
| `fecha_evento` | Fecha de realización. |
| `hora_inicio` | Hora de inicio. |
| `hora_fin` | Hora de cierre. |
| `lugar` | Lugar de realización. |
| `tematica` | Temática principal. |
| `vestimenta_sugerida` | Vestimenta recomendada, si corresponde. |
| `capacidad` | Cantidad máxima de asistentes. |
| `creado_en` / `actualizado_en` | Fechas de creación y actualización. |

## Tabla `inscripciones`

| Campo | Descripción |
|---|---|
| `id` | Identificador de la inscripción. |
| `evento_id` | Evento al que corresponde; referencia a `eventos.id`. |
| `usuario_id` | Usuario registrado, cuando inició sesión; referencia a `usuarios.id`. |
| `nombre_asistente` | Nombre de la persona inscrita. |
| `correo_asistente` | Correo del asistente. |
| `telefono` | Teléfono de contacto, opcional. |
| `estado` | Estado de la inscripción (`confirmed`, `cancelled` o `attended`), conservado por compatibilidad con la API. |
| `creado_en` / `actualizado_en` | Fechas de creación y actualización. |

La combinación `evento_id` + `correo_asistente` es única para evitar inscripciones duplicadas al mismo evento.

## Tabla `tokens_api`

| Campo | Descripción |
|---|---|
| `id` | Identificador del token. |
| `usuario_id` | Usuario propietario; referencia a `usuarios.id`. |
| `hash_token` | Hash del token de acceso; no se almacena el token en texto plano. |
| `nombre` | Nombre o dispositivo asociado al token. |
| `ultimo_uso` | Fecha y hora del último uso. |
| `creado_en` / `actualizado_en` | Fechas de creación y actualización. |

## Relaciones

- Un usuario puede organizar muchos eventos.
- Un evento puede tener muchas inscripciones.
- Un usuario puede tener muchas inscripciones asociadas a su cuenta.
- Un usuario puede tener varios tokens de acceso.

> Nota: los nombres de tablas y columnas están en español. Los valores internos de `rol` y `estado` se mantienen como códigos técnicos en inglés para no romper las reglas de permisos ni la comunicación con Vue.
