# Tarea 02 — Definición de requisitos y alcance del MVP (Método MoSCoW)

**Proyecto:** CitaYa — Aplicación web de gestión y reserva de citas online para peluquería unipersonal (_Peluquería Davinia_)  
**Alumno:** Jose Ramón Heredia Silvestre  
**Módulo:** Proyecto Intermodular 2 (PI2) — 2º CFGS Desarrollo de Aplicaciones Web (CEEDCV)  
**Profesor:** Sergi García Barea

---

## Contexto y alcance del MVP

Partiendo del modelo validado en la **Tarea 01 (Lean Canvas)** y de la especificación funcional completa recogida en [`specs/001-mvp-citaya/spec.md`](../../specs/001-mvp-citaya/spec.md), **CitaYa** nace para eliminar las constantes interrupciones telefónicas y de WhatsApp en una peluquería atendida por una única profesional (_agenda única_). El sistema automatiza la reserva y anulación de citas online 24/7 para la clientela habitual, manteniendo en todo momento el control exclusivo de la propietaria sobre quién accede a la agenda, los horarios efectivos y el catálogo de servicios.

### Criterio de priorización MoSCoW

Para asegurar una entrega sólida, acotada y extensible sin renunciar a la especificación completa del sistema:

1. **Ningún requisito funcional (`FR-001` a `FR-039`) se marca como `W`:** todos los requisitos definidos en `spec.md` se clasifican exclusivamente en **`M`**, **`S`** o **`C`**. La categoría **`W` (_Won't have_)** se reserva únicamente para las **11 exclusiones explícitas fuera de `spec.md`**.
2. **`M` (_Must have_ — MVP obligatorio):** núcleo imprescindible y cerrado que se implementará de principio a fin junto con el diseño visual definitivo.
3. **`S` (_Should have_ — ampliaciones opcionales del MVP):** mejoras modulares e independientes que podrían incorporarse tras completar **`M`**, en función del tiempo disponible antes de abordar el diseño visual.
4. **`C` (_Could have_ — especificados, fuera de este MVP):** funcionalidades ya documentadas en `spec.md` para futuras iteraciones post-MVP, cuya implementación no está prevista en esta entrega.
5. **Esquema extensible sin cerrar puertas:** el modelo lógico completo permanece documentado en [`citaya_er_logico.md`](../02-entidad-relacion/citaya_er_logico.md); durante la implementación del bloque **`M`** se dejan preparadas las migraciones y campos clave (p. ej. `SoftDeletes`, `bloqueado`, `precio_total`, `moneda`, `sexo_contacto`, `notas`, `creada_por`, `cancelada_por`) para poder activar cualquier funcionalidad **`S`** o **`C`** mediante ampliaciones aditivas limpias.

---

## 1. Estudio y definición de requisitos

### 1.1. Requisitos Funcionales (RF)

Los **39 requisitos funcionales (`FR-001` a `FR-039`)** coinciden íntegramente con los definidos en [`specs/001-mvp-citaya/spec.md`](../../specs/001-mvp-citaya/spec.md). Consúltese dicho archivo para el detalle completo; en este documento se clasifican y desglosan por nivel de prioridad sin duplicar su redacción íntegra.

### 1.2. Requisitos No Funcionales (RNF)

- **RNF-01 — Arquitectura y stack tecnológico previsto:** Arquitectura web MVC basada de forma orientativa en **PHP 8 y Laravel 13** (Eloquent ORM, Laravel Fortify dedicado únicamente a `login`/`logout`, rutas protegidas con CSRF y _Route Model Binding_), base de datos relacional **MySQL 8**, entorno de desarrollo contenerizado con **Docker / Laravel Sail** y tareas periódicas con **Cron / Laravel Scheduler** _(utilizado por `FR-038` en el bloque `S`)_.
  - _Estrategia de capa de presentación:_ Plantillas **Blade**, JavaScript modular asociado a cada vista y comunicación de estado mediante _query strings_. Como evolución futura opcional, las vistas públicas podrían migrarse a **React con Inertia.js** sin alterar la arquitectura de negocio.
- **RNF-02 — Autenticación y seguridad:** Sesiones persistidas en base de datos mediante cookies cifradas (`HttpOnly` y `SameSite`); contraseñas hasheadas con **Bcrypt/Argon2**; tokens temporales de un solo uso almacenados como hash **SHA-256** con confirmación obligatoria por `POST`; protección **CSRF**; límites de frecuencia (_rate limiting_) contra fuerza bruta y abuso de correos; **respuestas neutras anti-enumeración**; cero secretos en código fuente (externalizados en `.env`); y tráfico cifrado obligatorio mediante **HTTPS/SSL**.
- **RNF-03 — Privacidad y cumplimiento legal (RGPD / LOPDGDD):** Minimización de datos, cláusula pública informativa por capas en `/privacidad` (`M`), ocultación total de datos de terceros en los huecos ocupados de la agenda pública (`M`), ocultación estricta de campos internos en vistas públicas (`M`), y borrado lógico `deleted_at` preparado desde el primer día _(ampliable con el flujo autoservicio de baja y anonimización `"Usuario borrado"` en `S-4`, y con la gestión de menores vía tutor en `C`)_.
- **RNF-04 — Usabilidad, diseño _responsive_, accesibilidad e idioma:** Diseño **responsive con enfoque _Mobile-First_** (estética neutra durante los sprints funcionales y acabado visual definitivo en el sprint final de diseño). Accesibilidad básica alineada con **WCAG 2.1 niveles A/AA**. Interfaz y correos íntegramente en **español de España (`es-ES`)** gestionados desde archivos de traducciones e importes en la **moneda configurada del salón (`EUR` / `€` por defecto; `USD` / `$` seleccionable en `S-1`)**, verificables de extremo a extremo desde el navegador.
- **RNF-05 — Rendimiento y eficiencia en servidor compartido:** Precarga en navegador del catálogo de servicios elegibles y cálculo visual en cliente de huecos libres (solicitando al servidor únicamente intervalos ocupados de la semana visible), respaldado por índices compuestos sobre citas `(fecha_hora_inicio, fecha_hora_fin, estado)`. Meta orientativa de respuesta inferior a **2 segundos**.
- **RNF-06 — Estrategia de despliegue e integración:** Despliegue aislado en un **subdominio independiente** (p. ej. `citas.peluqueriadavinia.com`) sobre **Apache/Nginx con certificado SSL/HTTPS**, enlazado desde el WordPress corporativo mediante un botón _Call to Action_ (_"Pedir Cita Online"_), control de versiones en **Git/GitHub** y planificador **Cron** _(para `FR-038` en `S`)_.

---

## 2. Priorización mediante el Método MoSCoW

### 2.1. Tabla resumen por categoría

| Prioridad | Rol en el proyecto | Alcance / Bloques funcionales | Trazabilidad (`FR-*`) |
| :---: | :--- | :--- | :--- |
| **`M`** | **MVP obligatorio** (sí o sí) | Base `es-ES`, constantes centralizadas (`Europe/Madrid` y catálogo `EUR`/`USD` con `EUR` por defecto), seeder admin desde `.env`, `/login` con _Recuérdame_, `/admin/mi-cuenta` (datos básicos y cambio de contraseña, email en solo lectura), `/admin/servicios*` (CRUD + `SoftDeletes` permitido incluso con citas activas vigentes), `/admin/horario-semanal*`, `/admin/excepciones-agenda*` con protección de citas activas, `/admin/clientes*` (tabla plana de titulares y E.164), `/admin/citas*` (titular o sin cuenta, `precio_total` y `moneda` congelados, notas y anulación), `/privacidad`, `/activacion/{token}`, `/` (agenda titular, ajuste `1 min`, límite 1 cita activa, concurrencia `409` y anulación en plazo) y **3 correos esenciales** (n.º 2, 5 y 6). | `FR-001`, `FR-002`, `FR-003`, `FR-005`, `FR-006`, `FR-007`, `FR-009`, `FR-010`, `FR-011` _(plano)_, `FR-012` _(titulares)_, `FR-018` _(privacidad)_, `FR-019` _(base)_, `FR-023` _(`/privacidad`)_, `FR-024`, `FR-025`, `FR-026` _(base)_, `FR-028`, `FR-029`, `FR-030` _(titular)_, `FR-032`, `FR-033`, `FR-034`, `FR-035` _(sin modal/depend.)_, `FR-036` _(notas)_, `FR-039` _(n.º 2, 5, 6)_ |
| **`S`** | **Ampliaciones opcionales** (según tiempo tras `M`) | **S-1:** Recuperación de contraseña (`/recuperacion/{token}`, n.º 4), `/admin/configuracion` editable, bloqueo de cambio de sexo (`FR-020`) y validaciones/avisos finos de edición de servicios.<br>**S-2:** Recordatorio automático por Cron (`120 min`, n.º 1) y avisos por correo a la administradora (n.º 9 y 10).<br>**S-3:** Incidencias (`inasistencia`/`retraso`), sección `/admin/incidencias` (incl. `canceladas`) y bloqueo discreto de clientes (`bloqueado`) en `/admin/clientes` y `/`.<br>**S-4:** `/mi-cuenta` del titular (edición básica y cambio de clave) y flujo autoservicio de baja RGPD (`/cuenta/baja/{token}`, anonimización `"Usuario borrado"`, n.º 7, 8 y 11). | `FR-008`, `FR-014`, `FR-018` _(titular)_, `FR-020`, `FR-022`, `FR-023` _(baja titular)_, `FR-026` _(avisos edición)_, `FR-027` _(edición)_, `FR-031`, `FR-036` _(incidencias)_, `FR-038`, `FR-039` _(n.º 1, 4, 7, 8, 9, 10, 11)_ |
| **`C`** | **Especificados en `spec.md`, fuera de este MVP** | Wizard obligatorio `/admin/primer-acceso` (`FR-004`), botón restaurar valores por defecto (`FR-027`), perfiles dependientes (`tutor_id`), árbol acordeón, pestañas familiares en `/` y `/mi-cuenta`, avisos de visibilidad, independización/vinculación, vaciado/reasignación de email + Plantilla n.º 3, cambio diferido del propio correo (`/cuenta/cambio-email/{token}`), baja en cascada de dependientes, modal de alta rápida tras cita sin cuenta, CRUD de múltiples reglas `/admin/recordatorios` y catálogo solo lectura `/admin/emails`. | `FR-004`, `FR-011` _(árbol)_, `FR-012` _(depend.)_, `FR-013`, `FR-015`, `FR-016`, `FR-017`, `FR-018` _(depend.)_, `FR-019` _(cambio email)_, `FR-021`, `FR-023` _(cascada)_, `FR-027` _(restaurar)_, `FR-030` _(pestañas depend.)_, `FR-035` _(depend. y modal)_, `FR-037`, `FR-039` _(n.º 3 y `/admin/emails*`)_ |
| **`W`** | **Fuera de alcance de `spec.md`** _(sin ningún `FR`)_ | Las 11 exclusiones explícitas de la especificación (ver apartado 2.3). | Ningún `FR` |

---

### 2.2. Matriz detallada de requisitos funcionales (`FR-001` a `FR-039`)

#### Bloque A — Idioma, configuración e instalación inicial

| FR | Resumen funcional (`spec.md`) | Esfuerzo | Prioridad | Desglose / Criterio de alcance |
| :--- | :--- | :---: | :---: | :--- |
| **`FR-001`** | Interfaz, avisos, validaciones y correos en `es-ES` mediante archivos de traducciones e importes en la moneda aplicable (`CONFIGURACIONES.moneda`, `EUR` / `€` por defecto; `moneda` congelada en citas previas). | Bajo | **`M`** | Base transversal desde el inicio para las vistas y correos implementados. |
| **`FR-002`** | Archivo centralizado `config/citaya.php` con valores por defecto (incl. `moneda = 'EUR'` y catálogo `EUR`/`USD`), vigencias de tokens, longitud de clave, `+34`, granularidad `1 min` y zona `Europe/Madrid`. | Bajo | **`M`** | Mantiene centralizadas las constantes sin acoplarlas al código. |
| **`FR-003`** | Seeder inicial con cuenta `administradora` desde `.env`, fila de `CONFIGURACIONES` y regla inicial de recordatorio (`120 min`). | Bajo | **`M`** | Aprovisiona la cuenta admin y los valores operativos iniciales. |
| **`FR-004`** | Bloqueo global mientras `instalacion_completada = false` y wizard obligatorio `/admin/primer-acceso`. | Medio | **`C`** | Cubierto en la práctica mediante el cambio de contraseña en `/admin/mi-cuenta` (`FR-019`) dentro de `M`. |

#### Bloque B — Navegación común, autenticación y seguridad de acceso

| FR | Resumen funcional (`spec.md`) | Esfuerzo | Prioridad | Desglose / Criterio de alcance |
| :--- | :--- | :---: | :---: | :--- |
| **`FR-005`** | Cabecera pública común (acceso a `/login` o menú desplegable del usuario autenticado). | Bajo | **`M`** | En `M` incluye *Cerrar sesión* (y añade *Mi cuenta* si se implementa `FR-018` en `S`). |
| **`FR-006`** | Panel `/admin/*` exclusivo para `administradora`, redirección `/admin` → `/admin/citas`, cabecera y barra lateral. | Bajo | **`M`** | La barra lateral muestra únicamente las secciones activas en cada entrega. |
| **`FR-007`** | `/login` (email + contraseña, *Recuérdame*, *rate limiting*, mensajes genéricos y aviso/reenvío si `pendiente_activacion`). | Medio | **`M`** | Núcleo de autenticación completo. |
| **`FR-008`** | Recuperación de contraseña desde `/login` vía `/recuperacion/{token}` (`60 min`, respuesta neutra, invalida sesiones). | Medio | **`S`** | Ampliación prioritaria dentro del bloque **`S-1`**. |
| **`FR-009`** | Enlaces por email de un solo uso que no mutan en `GET`, exigen confirmación `POST` y se eliminan al consumirse. | Bajo | **`M`** | Aplicado en `M` a `/activacion/{token}` y reutilizable en `S` y `C`. |

#### Bloque C — Clientes, dependientes, bloqueo y ciclo de correo

| FR | Resumen funcional (`spec.md`) | Esfuerzo | Prioridad | Desglose / Criterio de alcance |
| :--- | :--- | :---: | :---: | :--- |
| **`FR-010`** | Normalización de teléfonos a **E.164** (`+34` por defecto + prefijos internacionales) y unicidad de email y teléfono entre activos. | Bajo | **`M`** | Función corta y reutilizable que garantiza datos limpios desde el inicio. |
| **`FR-011`** | Listado `/admin/clientes`: búsqueda instantánea, ordenación, filtros `estado`/`bloqueado` y árbol acordeón de dependientes. | Medio | **`M` / `C`** | **`M`:** tabla plana de titulares con búsqueda y filtros básicos. **`C`:** acordeón jerárquico de dependientes. |
| **`FR-012`** | Alta `/admin/clientes/create`: clientes titulares (con email → activación; sin email → `sin_acceso`) y perfiles dependientes (`tutor_id`). | Alto | **`M` / `C`** | **`M`:** solo clientes titulares. **`C`:** perfiles dependientes (`tutor_id` nullable preparado en BD). |
| **`FR-013`** | Avisos explícitos en `/admin/clientes/*` distinguiendo campos visibles/editables por el cliente frente a campos internos. | Bajo | **`C`** | Detalle de UX asociado a `/mi-cuenta` y dependientes. |
| **`FR-014`** | Indicador booleano `bloqueado` independiente de `estado`, con confirmación al bloquear y doble confirmación al desbloquear. | Bajo | **`S`** | **`S-3`:** columna `bloqueado` preparada en BD (`false`); interfaz y efecto (`FR-031`) opcionales en `S`. |
| **`FR-015`** | Vaciar el correo de un titular en `/admin/clientes/{usuario}/edit` pasando a `sin_acceso` y conservando clave, consentimiento y `bloqueado`. | Medio | **`C`** | Casuística avanzada reservada para `C`. |
| **`FR-016`** | Añadir o cambiar correo existente en `/admin/clientes/{usuario}/edit` cerrando sesiones y enviando n.º 2 o n.º 3 (reactivación `72 h`). | Medio | **`C`** | Reservado para `C` junto con la Plantilla n.º 3 y la rama de reactivación de `/activacion/{token}`. |
| **`FR-017`** | Independizar un perfil dependiente o vincular una ficha `sin_acceso` existente a un tutor. | Alto | **`C`** | Dependiente de `tutor_id`; reservado para `C`. |

#### Bloque D — Autogestión de cuenta (`/mi-cuenta`, `/admin/mi-cuenta`) y baja RGPD

| FR | Resumen funcional (`spec.md`) | Esfuerzo | Prioridad | Desglose / Criterio de alcance |
| :--- | :--- | :---: | :---: | :--- |
| **`FR-018`** | Ocultación estricta de campos internos en público + vista `/mi-cuenta` (editar datos propios, clave y pestañas de dependientes). | Medio | **`M` / `S` / `C`** | **`M`:** cero exposición de campos internos en público. **`S` (`S-4`):** `/mi-cuenta` del titular (email en solo lectura). **`C`:** pestañas de dependientes. |
| **`FR-019`** | Vista `/admin/mi-cuenta` para la administradora (editar sus datos y cambiar contraseña, sin baja ni dependientes). | Bajo | **`M` / `C`** | **`M`:** edición básica + cambio de contraseña (email en solo lectura). **`C`:** cambio de email diferido (`FR-021`). |
| **`FR-020`** | Impedir cambiar el `sexo` de una persona si tiene alguna cita activa vigente con servicios incompatibles. | Bajo | **`S`** | **`S-1`:** validación en servidor al editar usuario. |
| **`FR-021`** | Cambio diferido del propio correo con contraseña actual y enlace `/cuenta/cambio-email/{token}` (`60 min`, Plantilla n.º 3 var. B). | Medio | **`C`** | Con el email en solo lectura en `M` y `S`, este flujo queda reservado para `C`. |
| **`FR-022`** | Opción *"Darme de baja"* en `/mi-cuenta` con doble confirmación modal y enlace `/cuenta/baja/{token}` (`60 min`). | Medio | **`S`** | **`S-4`:** autoservicio de baja RGPD (en `M`, `/privacidad` indica el canal de contacto con la responsable). |
| **`FR-023`** | Página `/privacidad` permanente + ejecución de `/cuenta/baja/{token}` (borrado lógico, `"Usuario borrado"`, `"Cuenta dada de baja"`, n.º 7/8 y cascada). | Alto | **`M` / `S` / `C`** | **`M`:** `/privacidad` + `SoftDeletes` en BD. **`S` (`S-4`):** baja automatizada y anonimización del titular. **`C`:** cascada a dependientes. |

#### Bloque E — Horarios, excepciones, servicios y configuración

| FR | Resumen funcional (`spec.md`) | Esfuerzo | Prioridad | Desglose / Criterio de alcance |
| :--- | :--- | :---: | :---: | :--- |
| **`FR-024`** | Disponibilidad efectiva diaria: `/admin/horario-semanal` + excepciones `apertura` − `cierre` (`/admin/excepciones-agenda`) sin solapamientos. | Alto | **`M`** | Imprescindible para la agenda real de la peluquería. |
| **`FR-025`** | Impedir recortar horario semanal o crear/editar/borrar excepciones que dejen sin cobertura a citas activas vigentes. | Medio | **`M`** | Protege la integridad de las citas reservadas. |
| **`FR-026`** | Catálogo `/admin/servicios` (CRUD, sexo, duración, precio en la moneda vigente del salón, `SoftDeletes` permitido incluso con citas activas vigentes avisando en modal que no se anulan, bloqueo de cambio de `sexo_aplicable` incompatible, confirmación al cambiar precio/duración, `<nombre> (eliminado en <fecha/hora>)` en `/admin/citas/{cita}` y correos admin n.º 10/11, y `<nombre>` limpio en `/` y correos al cliente). | Medio | **`M` / `S`** | **`M`:** CRUD completo y `SoftDeletes` permitido incluso con citas activas vigentes (oculta el servicio para nuevas reservas, conserva las citas existentes y avisa en la modal de confirmación). **`S` (`S-1`):** bloqueo de cambio de `sexo_aplicable` incompatible y modal de aviso al cambiar duración/precio. |
| **`FR-027`** | Vista `/admin/configuracion` (5 parámetros editables incl. `moneda`: `EUR`/`USD` con confirmación modal de no conversión) y acción *"Restaurar valores por defecto"* con confirmación modal. | Bajo | **`S` / `C`** | **`M`** opera con los valores sembrados en `CONFIGURACIONES`. **`S` (`S-1`):** vista editable de los 5 parámetros (incluida `moneda`). **`C`:** botón restaurar por defecto (los 5, con aviso de no conversión si `moneda != 'EUR'`). |

#### Bloque F — Flujo de reserva, cancelación, gestión de citas e incidencias

| FR | Resumen funcional (`spec.md`) | Esfuerzo | Prioridad | Desglose / Criterio de alcance |
| :--- | :--- | :---: | :---: | :--- |
| **`FR-028`** | Criterio único de **cita activa vigente**: `estado = activa` y `fecha_hora_fin > ahora`. | Bajo | **`M`** | _Scope_ transversal único en el modelo `Cita`. |
| **`FR-029`** | Agenda `/` para cliente titular activo y no bloqueado: horizonte `hoy + N`, huecos ajenos opacos, servicios por sexo y antelación mínima. | Alto | **`M`** | Funcionalidad central de CitaYa. |
| **`FR-030`** | Límite de 1 cita activa vigente al reservar online y resumen cronológico + selector de pestañas para **dependientes** en `/`. | Alto | **`M` / `C`** | **`M`:** límite de 1 cita activa y resumen cronológico para el titular. **`C`:** pestañas familiares de dependientes. |
| **`FR-031`** | Cliente con `bloqueado = true` en `/`: secreto absoluto del bloqueo, resumen si tiene cita activa y aviso cortés de contactar por teléfono/WhatsApp. | Bajo | **`S`** | **`S-3`:** emparejado con `FR-014`. |
| **`FR-032`** | Ajuste de hora de inicio en saltos de `1 min` dentro del hueco, aviso si no será cancelable online y control de concurrencia `409` conservando servicios. | Medio | **`M`** | Experiencia completa de reserva prevista en `spec.md`. |
| **`FR-033`** | Citas inmutables (anular + crear nueva), registro de `creada_por`, `precio_total` y `moneda` congelados al confirmar. | Bajo | **`M`** | Regla simple que evita reprogramaciones complejas. |
| **`FR-034`** | Anulación solo antes de `inicio > ahora` con motivo opcional (sujeta a `minutos_antelacion_cancelacion` en cliente, sin margen en admin). | Bajo | **`M`** | Necesario tanto en `/` como en `/admin/citas/{cita}`. |
| **`FR-035`** | Agenda `/admin/citas` sin límites (solo `estado = activa`), con cliente registrado o **sin cuenta** (`sexo_contacto` + contacto opcional) + modal de alta rápida. | Alto | **`M` / `C`** | **`M`:** agenda completa con titular o cita sin cuenta. **`C`:** selección de dependientes y modal post-cita de alta rápida. |
| **`FR-036`** | Edición de `notas` privadas e `incidencia` (`inasistencia`/`retraso`) en `/admin/citas/{cita}` + sección `/admin/incidencias` con canceladas, filtros y contador. | Medio | **`M` / `S`** | **`M`:** edición de `notas` privadas. **`S` (`S-3`):** selector de `incidencia` y vista `/admin/incidencias`. |

#### Bloque G — Recordatorios y correos automáticos

| FR | Resumen funcional (`spec.md`) | Esfuerzo | Prioridad | Desglose / Criterio de alcance |
| :--- | :--- | :---: | :---: | :--- |
| **`FR-037`** | Panel CRUD `/admin/recordatorios` para gestionar múltiples reglas de recordatorio. | Medio | **`C`** | Reservado para `C` (fuera de la implementación del MVP). |
| **`FR-038`** | Envío automático por Cron/Scheduler del recordatorio base activo (`120 min`) una vez por cita, omitiendo si se creó dentro del umbral. | Medio | **`S`** | **`S-2`:** módulo autocontenido opcional (ideal si hay tiempo para demostrar Cron en DAW). |
| **`FR-039`** | Los **11 correos automáticos** + catálogo informativo solo lectura `/admin/emails` y `/admin/emails/{claveEmail}`. | Alto | **`M` / `S` / `C`** | **`M` (3):** n.º 2 (activación), n.º 5 (confirmación) y n.º 6 (cancelación). **`S`:** n.º 4 (`S-1`), n.º 1, 9 y 10 (`S-2`), n.º 7, 8 y 11 (`S-4`). **`C`:** n.º 3 y vistas `/admin/emails*`. |

---

### 2.3. Bloque `W` — _Won't have_ (exclusiones fuera de `spec.md`, sin ningún `FR`)

1. Registro público abierto (_sign up_) con CAPTCHA y colas de aprobación manual de registros o citas.
2. Integración con WhatsApp (notificaciones, login por teléfono y bot conversacional).
3. Múltiples agendas / soporte multiempleado.
4. Tiempos fraccionados activo/inactivo (secado/exposición con solapamiento) y orden forzado de ejecución entre servicios.
5. Reservas grupales encadenadas en una sola operación y reservas online para terceros adultos no vinculados como dependientes.
6. Bloqueo temporal de huecos (_soft-lock_ con TTL) mientras se confirma la modal.
7. Salto horario mínimo configurable (fijado en 1 minuto).
8. Edición de plantillas de email en base de datos (`PLANTILLAS_EMAIL`).
9. Desglose histórico congelado de precio y duración por servicio en `CITAS_SERVICIOS` y emisión de facturas detalladas.
10. Selección interactiva del huso horario durante la instalación inicial (`Europe/Madrid` centralizado).
11. Filtros avanzados por cancelaciones tardías o autoría de cancelación (`cancelada_por`) en `/admin/incidencias`.

---

## 3. Coherencia curricular (2º DAW)

El bloque **`M` por sí solo** (sin necesidad de completar `S` ni `C`) cubre de forma sólida las competencias principales de 2º DAW:

| Módulo 2º DAW | Cobertura garantizada por los requisitos `M` |
| :--- | :--- |
| **DWES** _(Entorno Servidor)_ y **Bases de Datos** | Arquitectura MVC en Laravel, modelado relacional en MySQL (`1:N`, `N:M`, `SoftDeletes`, índices compuestos), Eloquent ORM, sesiones persistentes en BD (_Remember Me_), control de acceso por roles (`administradora`/`cliente`), tokens SHA-256 de un solo uso con confirmación `POST`, transacciones con control de concurrencia `409`, algoritmo de disponibilidad efectiva y envío automatizado de correos (n.º 2, 5 y 6). _(Con `S-2` se añade Cron/Scheduler)._ |
| **DWEC** _(Entorno Cliente)_ | JavaScript modular por vista para la agenda semanal interactiva (navegación semanal y peticiones AJAX de intervalos ocupados), buscador precargado de servicios compatibles con _badges_, cálculo dinámico de disponibilidad según duración acumulada, ajuste horario al minuto y modales accesibles de confirmación y anulación. |
| **DIW** _(Diseño de Interfaces Web)_ | Maquetación _responsive Mobile-First_ (estética neutra en sprints funcionales y acabado visual definitivo en el sprint final de diseño), jerarquía visual de estados de agenda, tablas compactables, navegación coherente, accesibilidad básica (WCAG 2.1 A/AA) e internacionalización `es-ES`. |
| **DAW** _(Despliegue de Aplicaciones Web)_ | Control de versiones con Git/GitHub (flujo por ramas de sprint con `merge --no-ff` y etiquetas), entorno contenerizado con Docker/Laravel Sail, secretos externalizados en `.env` y despliegue en producción en subdominio independiente con HTTPS/SSL. _(Con `S-2` se suma configuración de tareas programadas Cron)._ |
