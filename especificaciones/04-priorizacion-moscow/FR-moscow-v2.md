# Requisitos Funcionales del MVP (`Must have` — Bloque `M`)

> **Propósito de este documento:** Ofrecer una visión directa, clara y autocontenida de **lo que se va a implementar en el MVP de CitaYa** (únicamente la prioridad **`M` — _Must have_** definida en [`moscow-v2.md`](moscow-v2.md)).
>
> - Solo se listan los **`25` requisitos funcionales** que intervienen en el bloque **`M`** (de los `39` totales de [`specs/001-mvp-citaya/spec.md`](../../specs/001-mvp-citaya/spec.md)).
> - Cuando un código `FR-*` abarca en la especificación general partes adicionales catalogadas como ampliaciones (`S` o `C`), aquí **se describe exclusivamente la parte que entra en `M`** _(indicado como «alcance MVP»)_, omitiendo el resto para facilitar la lectura.

---

> **Conceptos clave en el MVP (`M`):**
>
> - **Roles:** Existen únicamente dos roles: `administradora` (la propietaria y única profesional del salón) y `cliente` (clientes titulares registrados por la administradora; no existe registro público abierto).
> - **Ciclo de acceso del cliente (`estado`):** Un cliente puede estar `sin_acceso` (ficha interna sin correo electrónico), `pendiente_activacion` (dado de alta con correo pero aún sin completar su enlace de activación) o `activo` (ya creó su contraseña, aceptó la política de privacidad y puede iniciar sesión).
> - **Cita activa vigente:** Cualquier cita con `estado = activa` cuya hora de finalización aún no haya pasado (`fecha_hora_fin > ahora`), incluyendo el tramo en que se está celebrando.

---

## 1. Idioma, Moneda, Configuración Centralizada y Carga Inicial

- **FR-001 — Idioma español, traducciones y euros _(alcance MVP)_:** Todo texto visible de la interfaz, los avisos, los mensajes de validación y los correos automáticos del MVP DEBE presentarse en español de España (`es-ES`), gestionarse desde archivos de traducciones (sin textos fijos dispersos por el código) y expresar cualquier importe económico en euros (`€`).
- **FR-002 — Archivo centralizado de configuración y zona horaria oficial _(alcance MVP)_:** Los valores operativos iniciales del salón (`60 min` de antelación mínima para reservar, `120 min` de antelación mínima para cancelar, `30 días` de horizonte máximo de reserva y `mostrar_precio = falso`), la longitud mínima de contraseña (`8` caracteres), la vigencia del enlace de activación (`72 horas`), el prefijo telefónico por defecto (`+34`), la granularidad horaria fija (`1 minuto`, sin segundos) y la **zona horaria oficial del salón (`Europe/Madrid`, con cambio horario CET/CEST automático)** DEBEN residir en un único archivo centralizado de configuración general. El servidor actúa siempre como autoridad definitiva de validación temporal en dicha zona horaria oficial (con independencia del reloj o huso del servidor o del navegador), aplicándose esa misma hora oficial en toda la interfaz web y en los correos automáticos.
- **FR-003 — Carga inicial de la aplicación _(alcance MVP)_:** La puesta en marcha inicial DEBE aprovisionar una única cuenta de `administradora` en estado `activo` leyendo su nombre, correo, sexo y contraseña inicial desde variables de entorno externas al código fuente (`.env`), junto con el registro inicial de configuración operativa del salón y el horario semanal vacío para que la profesional defina su jornada real.

---

## 2. Navegación Común, Autenticación y Cuenta de Administración

- **FR-005 — Cabecera común en vistas públicas _(alcance MVP)_:** Todas las vistas públicas (`/`, `/login`, `/activacion/{token}` y `/privacidad`) DEBEN compartir una cabecera común (sin barra lateral) que muestre un acceso directo a `/login` cuando no hay sesión iniciada o, cuando sí la hay, el identificador del cliente autenticado junto con la opción de _«Cerrar sesión»_.
- **FR-006 — Zona administrativa restringida y navegación del panel _(alcance MVP)_:** Todas las vistas administrativas (`/admin/*`) DEBEN estar restringidas exclusivamente al rol `administradora`, redirigir `/admin` automáticamente a `/admin/citas` e incluir la cabecera común con menú desplegable (_«Mi cuenta»_ → `/admin/mi-cuenta` y _«Cerrar sesión»_) y una barra lateral colapsable con las **6 secciones operativas del MVP**: Citas (`/admin/citas`), Clientes (`/admin/clientes`), Horario semanal (`/admin/horario-semanal`), Excepciones de agenda (`/admin/excepciones-agenda`), Servicios (`/admin/servicios`) y Mi cuenta (`/admin/mi-cuenta`).
- **FR-007 — Inicio de sesión privado sin registro público:** El inicio de sesión en `/login` (sin formulario de registro abierto al público) DEBE autenticar únicamente mediante correo electrónico y contraseña, ofrecer sesión persistente (_«Recuérdame»_), limitar intentos repetidos por fuerza bruta, mostrar mensajes genéricos ante credenciales inválidas o cuentas sin acceso web (evitando revelar si un correo existe), y mostrar un aviso específico con opción de reenviar el correo de activación cuando la cuenta aún esté en `pendiente_activacion`.
- **FR-009 — Confirmación explícita en enlaces de un solo uso _(alcance MVP)_:** El enlace temporal de activación enviado por correo (`/activacion/{token}`) NO DEBE activar la cuenta ni modificar datos por el simple hecho de abrir la URL (`GET`, evitando consumos accidentales por analizadores de enlaces); DEBE exigir confirmación explícita mediante formulario en pantalla (`POST`) y eliminarse físicamente al consumirse.
- **FR-019 — Autogestión básica y cambio de contraseña de la administradora (`/admin/mi-cuenta`) _(alcance MVP)_:** La administradora DEBE disponer de `/admin/mi-cuenta` para editar su `nombre`, `teléfono`, `sexo` y `notas` privadas, así como **cambiar su contraseña** en cualquier momento (exigiendo su contraseña actual, nueva clave de al menos 8 caracteres distinta de la actual y confirmación, cerrando el resto de sesiones abiertas en otros dispositivos), mostrando `id`, `rol`, `estado`, `fecha_hora_registro` y `email` en modo solo lectura (sin opción de baja de cuenta).

---

## 3. Gestión Administrativa de Clientes Titulares

- **FR-010 — Normalización telefónica internacional (E.164) y unicidad:** El sistema DEBE normalizar cualquier número de teléfono introducido (en fichas de usuarios o en datos de contacto de citas sin cuenta) al formato internacional canónico **E.164**, aceptando teléfonos españoles de 9 dígitos (`+34` por defecto) y prefijos internacionales explícitos (`+...`), garantizando además la unicidad de correo electrónico y teléfono entre los usuarios activos del sistema.
- **FR-011 — Listado plano de clientes en `/admin/clientes` _(alcance MVP)_:** En `/admin/clientes`, la administradora DEBE visualizar todos los clientes titulares registrados en una tabla plana con búsqueda instantánea en navegador (por `id`, nombre, correo o teléfono), ordenación por columnas y filtro por `estado` (`sin_acceso`, `pendiente_activacion`, `activo`).
- **FR-012 — Alta controlada y edición básica de clientes titulares _(alcance MVP)_:** La administradora DEBE poder dar de alta clientes titulares desde `/admin/clientes/create` (con `nombre` y `sexo` obligatorios, y `email`, `teléfono` E.164 y `notas` opcionales) y editar sus datos básicos en `/admin/clientes/{usuario}`:
  - Si incluye correo electrónico, la cuenta nace en `pendiente_activacion` y envía automáticamente el correo de activación inicial con un enlace `/activacion/{token}` válido durante 72 horas (donde el cliente creará su contraseña, aceptará `/privacidad` y pasará a `activo` iniciando sesión).
  - Si no incluye correo electrónico, la ficha se crea en `sin_acceso` como registro interno de seguimiento mostrando una advertencia informativa (permitiendo asignarle un correo por primera vez más adelante desde su ficha si aún no lo tenía).

---

## 4. Privacidad en Vistas Públicas

- **FR-018 — Ocultación estricta de datos internos en vistas públicas _(alcance MVP)_:** En ninguna vista pública DEBE mostrarse ni enviarse al navegador ningún dato administrativo o interno del usuario (`notas`, `estado`, `bloqueado`, `rol`, `id`, fechas de registro o consentimiento).
- **FR-023 — Cláusula pública permanente de protección de datos (`/privacidad`) _(alcance MVP)_:** La página informativa `/privacidad` DEBE permanecer accesible en todo momento (con o sin sesión iniciada), enlazada desde el pie público, `/login` y la casilla obligatoria de consentimiento en `/activacion/{token}`, presentando en español la información por capas conforme al RGPD y la LOPDGDD (responsable, finalidad, legitimación, conservación y vía de contacto con la propietaria para ejercer derechos).

---

## 5. Horarios, Excepciones de Agenda y Catálogo de Servicios

- **FR-024 — Cálculo de disponibilidad efectiva mediante horario semanal y excepciones:** El sistema DEBE calcular la disponibilidad real de cada día proyectando los tramos definidos en `/admin/horario-semanal` para ese día de la semana, sumando las excepciones puntuales de tipo `apertura` extraordinaria y restando las de tipo `cierre` (vacaciones, festivos o ausencias) registradas en `/admin/excepciones-agenda`, impidiendo solapamientos entre tramos semanales de un mismo día y solapamientos entre excepciones.
- **FR-025 — Protección de citas activas al modificar horarios o excepciones:** El sistema DEBE impedir recortar o eliminar tramos en `/admin/horario-semanal`, así como crear, editar o borrar excepciones en `/admin/excepciones-agenda`, si con ese cambio alguna cita activa vigente (`estado = activa` y `fecha_hora_fin > ahora`) quedara fuera del horario efectivo o solapada con un cierre, detallando a la administradora las citas activas que debe cancelar previamente.
- **FR-026 — Catálogo de servicios y borrado lógico permitido con citas activas (`/admin/servicios`) _(alcance MVP)_:** La administradora DEBE disponer de alta, listado (con búsqueda, ordenación y filtro por sexo aplicable), edición y baja lógica de servicios con nombre único entre los activos (insensible a mayúsculas y espacios extremos), sexo aplicable (`hombre`, `mujer` o `ambos`), duración continua entera positiva en minutos, precio en euros (`€`) y descripción opcional. El sistema DEBE permitir el **borrado lógico (`SoftDeletes`) de cualquier servicio incluso cuando forme parte de citas activas vigentes**: si existen citas activas vigentes asociadas, la modal de confirmación advierte explícitamente (detallando las citas afectadas) de que dichas citas **no se cancelan automáticamente** y seguirán vigentes salvo anulación manual. Una vez eliminado, el servicio se oculta de inmediato para nuevas reservas conservando intactas las citas activas e históricas (mostrándolo en `/admin/citas/{cita}` como `<nombre del servicio> (eliminado en <fecha/hora>)` y mostrando al cliente únicamente el `<nombre del servicio>` limpio en `/` y en los correos automáticos).

---

## 6. Reserva y Anulación de Citas (Zona Pública y Panel Administrativo)

- **FR-028 — Criterio uniforme de cita activa vigente:** En todo el sistema, una cita se considera **activa vigente** mientras su estado sea `activa` y su hora de finalización sea posterior al instante actual (`fecha_hora_fin > ahora`), incluyendo el intervalo en que se está celebrando.
- **FR-029 — Navegación semanal, privacidad de huecos y márgenes en `/` para clientes:** En la agenda pública `/` (donde un visitante sin sesión solo ve una estructura vacía con invitación a iniciar sesión en `/login`), los clientes autenticados pueden navegar únicamente desde la semana en curso (sin tiempos pasados) hasta la semana que contiene el día natural `hoy + 30` (`dias_max_antelacion_reserva`, hasta las `23:59` de ese día límite, deshabilitando los días posteriores). De las citas de terceros, el servidor devuelve exclusivamente los intervalos ocupados `{inicio, fin}` sin ningún dato personal, y exige en toda reserva cumplir la antelación mínima configurada (`60 min` por defecto).
- **FR-030 — Límite de una única cita activa y resumen cronológico del cliente en `/` _(alcance MVP)_:** En `/`, el buscador solo ofrece servicios activos compatibles con el `sexo` del cliente autenticado (mostrando duración y precio aproximados únicamente si `mostrar_precio` está activo) y aplica el límite de **una única cita activa vigente** para poder reservar online (tanto si la cita previa la reservó el cliente como si la agendó la administradora). Mientras el cliente tenga una o varias citas activas vigentes, `/` oculta la agenda reservable y muestra el resumen recordatorio con todas sus citas activas vigentes ordenadas cronológicamente (cada una con su propia opción de anulación en plazo), volviendo a mostrar la agenda cuando tenga `0` citas activas vigentes.
- **FR-032 — Ajuste horario al minuto, aviso de no cancelable y control de concurrencia:** Al seleccionar un hueco libre donde quepa la suma de duraciones de los servicios elegidos, tanto el cliente en `/` como la administradora en `/admin/citas/create` DEBEN poder ajustar la hora exacta de inicio en incrementos de **1 minuto** dentro del tramo válido (sin bloquear previamente el hueco en base de datos). Para el cliente, si falta menos que el margen mínimo de cancelación (`120 min` por defecto), la modal advierte explícitamente antes de confirmar de que esa cita no podrá anularse online. Si otro usuario ocupa el hueco justo antes de confirmar (`409`), el sistema informa del conflicto, refresca los huecos de la semana y mantiene intactos los servicios seleccionados en pantalla.
- **FR-033 — Inmutabilidad de citas, precio congelado y autoría:** Ninguna cita ya creada permite modificar su fecha, hora, `precio_total` ni servicios asignados (cualquier cambio horario exige anularla y crear una nueva), registrando siempre al confirmarse su autoría (`cliente` o `administradora`) y su `precio_total` en euros (`€`) congelado en servidor como suma de los servicios seleccionados en ese momento.
- **FR-034 — Reglas de anulación de citas activas:** Una cita activa solo puede anularse antes de que alcance su hora de inicio (`fecha_hora_inicio > ahora`), admitiendo un motivo de cancelación opcional (o texto por defecto si se deja vacío). Para el cliente se exige además cumplir el margen `minutos_antelacion_cancelacion`, mientras que la administradora puede anular sin margen mínimo de antelación hasta el inicio de la cita.
- **FR-035 — Agenda administrativa sin restricciones y citas sin cuenta (`/admin/citas`) _(alcance MVP)_:** En `/admin/citas`, la administradora opera sin horizonte máximo, sin antelación mínima, sin límite de citas activas por cliente y pudiendo consultar semanas pasadas —mostrando en el calendario únicamente las citas con `estado = activa`, nunca las `canceladas`—. Puede agendar citas para un cliente titular registrado o bien **sin cliente registrado** (indicando obligatoriamente `sexo_contacto` y opcionalmente nombre, teléfono E.164 y correo de contacto `email_contacto`).
- **FR-036 — Detalle de cita y notas privadas (`/admin/citas/{cita}`) _(alcance MVP)_:** En la ficha `/admin/citas/{cita}`, la administradora puede consultar todos los datos de la cita y editar o guardar en cualquier momento sus `notas` internas privadas.

---

## 7. Comunicaciones Automáticas por Correo del MVP

- **FR-039 — Los 3 correos automáticos esenciales _(alcance MVP)_:** El sistema envía automáticamente en español de España los tres correos transaccionales imprescindibles para operar el MVP:
  1. **Activación inicial y creación de contraseña** _(Correo n.º 2)_: enviado al registrar (o reenviar activación a) un cliente titular con correo electrónico, con enlace `/activacion/{token}` válido durante 72 horas.
  2. **Confirmación de cita concertada** _(Correo n.º 5)_: enviado al cliente con correo (o a `email_contacto` en citas sin cuenta, incluyendo aviso de ignorar si se recibió por error) al confirmarse una reserva desde `/` o desde `/admin/citas/create`.
  3. **Cancelación de cita** _(Correo n.º 6)_: enviado al cliente con correo (o a `email_contacto`) al anularse una cita activa desde `/` o desde `/admin/citas/{cita}`, incluyendo el motivo indicado o un texto por defecto.

---

## Resumen de códigos `FR` excluidos del MVP obligatorio (`M`)

Los **14 requisitos restantes** pertenecen íntegramente a ampliaciones posteriores ([`moscow-v2.md`](moscow-v2.md)) y por eso no aparecen arriba:
- **En `S` (_Should have_ — ampliaciones opcionales si hay tiempo):** `FR-008` (recuperación de contraseña), `FR-014` y `FR-031` (bloqueo discreto de clientes), `FR-020` (bloqueo de cambio de sexo incompatible), `FR-022` (solicitud de baja RGPD), `FR-027` _(edición en `/admin/configuracion`)_ y `FR-038` (recordatorio automático por Cron) —además de las partes `S` de `FR-018`, `FR-023`, `FR-026`, `FR-036` y `FR-039`—.
- **En `C` (_Could have_ — fuera de la planificación de este MVP):** `FR-004` (`/admin/primer-acceso`), `FR-013`, `FR-015`, `FR-016`, `FR-017` (dependientes, visibilidad y vaciado/reasignación de email), `FR-021` (cambio diferido del propio email) y `FR-037` (panel CRUD de reglas de recordatorio) —además de las partes `C` de `FR-011`, `FR-012`, `FR-018`, `FR-019`, `FR-023`, `FR-027`, `FR-030`, `FR-035` y `FR-039`—.
