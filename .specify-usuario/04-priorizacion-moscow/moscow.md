# Tarea 02 — Definición de requisitos y alcance del MVP (Método MoSCoW)

**Proyecto:** CitaYa — Aplicación web de gestión y reserva de citas online para peluquería unipersonal (_Peluquería Davinia_)  
**Alumno:** Jose Ramón Heredia Silvestre  
**Módulo:** Proyecto Intermodular 2 (PI2) — 2º CFGS Desarrollo de Aplicaciones Web (CEEDCV)  
**Profesor:** Sergi García Barea

---

## Contexto y alcance del MVP

Partiendo del modelo validado en la **Tarea 01 (Lean Canvas)**, **CitaYa** nace para eliminar las constantes interrupciones telefónicas y de WhatsApp en una peluquería atendida por una única profesional (_agenda única_). El sistema automatiza la reserva y anulación de citas online 24/7 para la clientela habitual, manteniendo en todo momento el control exclusivo de la propietaria sobre quién accede a la agenda, los horarios efectivos, el catálogo de servicios y el seguimiento de incidencias.

## Introducción: proceso de elaboración de las especificaciones

Antes de plasmar los requisitos en este entregable, he seguido un proceso iterativo en tres fases progresivas —de lo general a lo concreto— con el objetivo de madurar el alcance del proyecto y cerrar ambigüedades antes de pasar a la fase de desarrollo:

1. **Descripción funcional del proyecto:** Comencé redactando un documento base con las necesidades y funcionalidades que quería implementar. Desde el inicio mantuve un diálogo continuo con la IA para contrastar decisiones, detectar posibles incoherencias y localizar aspectos que convenía matizar o ampliar.
2. **Modelo conceptual y diseño lógico de datos (ER):** A continuación, abordé el diseño del modelo Entidad-Relación conceptual y su correspondiente esquema lógico. Al aterrizar las reglas de negocio en entidades, relaciones y restricciones reales —apoyándome de nuevo en la IA—, afloraron carencias y supuestos que me llevaron a revisar y ajustar la descripción original.
3. **Definición detallada de vistas, URLs y _endpoints_:** Una vez consolidados la descripción y el modelo de datos, abordé el nivel más específico posible documentando textualmente cada ruta, vista y _endpoint_ de la aplicación, tanto en la zona pública como en el panel de administración, detallando al máximo su funcionalidad a partir de los documentos anteriores.

Este conjunto de documentos (descripción del proyecto, modelo ER y contratos de rutas/_endpoints_) actúa como **«fuente de la verdad»** del proyecto. En todo este recorrido, la IA se ha utilizado exclusivamente como **herramienta de apoyo y contraste crítico** para confeccionar las especificaciones —pidiéndole valoraciones, revisión de ambigüedades o detección de incoherencias—, **y en ningún caso para delegar en ella la definición del proyecto**.

El propósito fundamental de alcanzar este grado de detalle previo es doble: por un lado, **evitar iniciar la programación y descubrir a mitad de camino problemas en las especificaciones que obliguen a rehacer partes del sistema**; y, por otro, **garantizar que, al apoyarme en herramientas de IA durante la implementación, estas dispongan de una especificación cerrada y no tomen decisiones ni creen comportamientos por su cuenta por falta de información**.

Asimismo, durante su redacción he puesto especial empeño en **acotar estrictamente el objeto de este MVP**, detallando al máximo la casuística que entra y descartando de forma explícita aquella funcionalidad fuera de alcance. Con esta base previa, estructurar las prioridades del método **MoSCoW** ha resultado muy directo: la lógica imprescindible queda en el bloque **M (_Must have_)**, todo lo descartado fuera de alcance pasa al bloque **W (_Won't have_)**, y el análisis se centra en diferenciar entre **S (_Should have_)** y **C (_Could have_)** lo referente a la lógica no primordial.

Por último, las especificaciones funcionales se han redactado buscando que sean **lo más agnósticas posible**, de manera que puedan implementarse con cualquier tecnología o _framework_. No obstante, en el apartado de **Requisitos No Funcionales (1.2)** sí he incluido las tecnologías previstas inicialmente, orientando prioritariamente mis especificaciones hacia esa forma de trabajar.

Gracias a esta dinámica he podido obtener unas especificaciones, a mi juicio, muy robustas y coherentes, que sirven de base directa para los requisitos y la priorización MoSCoW que se exponen a continuación.

---

## 1. Estudio y definición de requisitos

### 1.1. Requisitos Funcionales (RF)

Los **39 requisitos funcionales (`FR-001` a `FR-039`)** coinciden íntegramente con los definidos en `specs/001-mvp-citaya/spec.md`, por lo que no se duplican aquí. Consúltese dicho archivo para el detalle completo; los códigos `FR-*` de la tabla de priorización MoSCoW enlazan directamente con esa especificación.

---

### 1.2. Requisitos No Funcionales (RNF)

- **RNF-01 — Arquitectura y stack tecnológico previsto:** Arquitectura web MVC basada de forma orientativa en **PHP 8 y Laravel 13** (Eloquent ORM, Laravel Fortify dedicado únicamente a `login`/`logout`, rutas protegidas con CSRF y _Route Model Binding_), base de datos relacional **MySQL 8**, entorno de desarrollo contenerizado con **Docker / Laravel Sail** y tareas periódicas con **Cron / Laravel Scheduler**.
  - _Estrategia de capa de presentación:_ Inicialmente se desarrollará con **plantillas Blade, JavaScript asociado a cada vista y comunicación de estado entre vistas mediante _query strings_**, lo que cubre de forma óptima y sencilla el alcance de este proyecto. No obstante, como **posibilidad de implementación futura**, no se descarta migrar determinadas vistas —especialmente las **vistas públicas**, que concentrarán el mayor tráfico y la interacción más frecuente— a componentes de **React con Inertia.js**. Esto permitiría optimizar la interactividad tipo SPA (evitando recargas completas e intercambiando datos ligeros en JSON tras la carga inicial) sin penalizar el negocio: aunque el renderizado tradicional en servidor con Blade ofrece ventajas de posicionamiento en buscadores (SEO), en una agenda privada tras inicio de sesión el posicionamiento SEO no es determinante.
- **RNF-02 — Autenticación y seguridad:** Sesiones persistidas en base de datos mediante cookies cifradas (`HttpOnly` y `SameSite`) con revocación inmediata en todos los dispositivos ante cambio/recuperación de contraseña, vaciado/cambio de correo o baja RGPD; contraseñas hasheadas con **Bcrypt/Argon2**; tokens temporales de un solo uso almacenados como hash **SHA-256** con confirmación obligatoria por formulario; protección **CSRF**; límites de frecuencia (_rate limiting_) contra fuerza bruta y abuso de correos; **respuestas neutras anti-enumeración** en login, recuperación y reenvío de activación; cero secretos o credenciales en el código fuente (todo externalizado en `.env`); y tráfico cifrado obligatorio mediante **HTTPS/SSL**.
- **RNF-03 — Privacidad y cumplimiento legal (RGPD / LOPDGDD):** Cumplimiento proactivo de los arts. 7 (menores mediante perfiles dependientes vinculados a tutor) y 32 (deber de bloqueo legal de 4–5 años mediante borrado lógico `deleted_at` y anonimización como `"Usuario borrado"` en citas finalizadas/canceladas e incidencias) de la LOPDGDD. Minimización de datos, cláusula pública por capas en `/privacidad`, ocultación total de datos de terceros en los huecos ocupados de la agenda pública y secreto estricto del indicador interno `USUARIOS.bloqueado`.
- **RNF-04 — Usabilidad, diseño _responsive_, accesibilidad e idioma:** Diseño **responsive con enfoque _Mobile-First_** (priorizando el uso desde móvil para clientes y la claridad de agenda/tablas compactables en escritorio y móvil para la administradora). Accesibilidad básica alineada con **WCAG 2.1 niveles A/AA** (etiquetas semánticas `label`, contraste legible, navegación por teclado y mensajes de validación descriptivos). Interfaz y correos redactados íntegramente en **español de España (`es-ES`)** gestionados mediante archivos de traducciones sin literales dispersos, importes en **euros (`€`)**, y flujos verificables de extremo a extremo por una persona no técnica desde el navegador.
- **RNF-05 — Rendimiento y eficiencia en servidor compartido:** Diseñado para operar de forma fluida en un hosting compartido de recursos modestos, precargando en navegador el catálogo de servicios elegibles y realizando en cliente el cálculo visual de huecos libres (solicitando al servidor únicamente los intervalos ocupados de la semana visible), respaldado por índices compuestos en base de datos sobre citas `(fecha_hora_inicio, fecha_hora_fin, estado)`. Meta orientativa de respuesta inferior a **2 segundos** en cargas habituales y cambios de semana.
- **RNF-06 — Estrategia de despliegue e integración:** Despliegue aislado en un **subdominio independiente** (p. ej. `citas.peluqueriadavinia.com`) sobre **Apache/Nginx con certificado SSL/HTTPS**, sin interferir con la base de datos ni las reglas `.htaccess` del WordPress corporativo existente, enlazado desde este mediante un botón _Call to Action_ (_"Pedir Cita Online"_), con control de versiones en **Git/GitHub** y planificador **Cron** para el envío desatendido de recordatorios.

---

## 2. Priorización mediante el Método MoSCoW

La priorización clasifica estrictamente las funcionalidades del alcance del proyecto (manteniéndose agnóstica a decisiones de stack tecnológico) para acotar el núcleo mínimo entregable del MVP y los bloques incrementales posteriores.

### Tabla resumen MoSCoW

| Prioridad | Alcance / Bloque funcional                                                                                                                                                                                          | Trazabilidad                                                                   |
| :-------: | :------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | :----------------------------------------------------------------------------- |
|   **M**   | Instalación inicial segura (`/admin/primer-acceso`) y configuración general (`/admin/configuracion`)                                                                                                                | `FR-001`, `FR-002`, `FR-003`, `FR-004`, `FR-027`                               |
|   **M**   | Horario semanal habitual y excepciones de agenda con protección frente a citas activas                                                                                                                              | `FR-024`, `FR-025`                                                             |
|   **M**   | Catálogo de servicios (CRUD, sexo aplicable, duración en minutos, baja lógica y visibilidad de precios)                                                                                                             | `FR-026`                                                                       |
|   **M**   | Alta controlada de clientes titulares por la administradora, activación (`/activacion/{token}`), `/login` (_Recuérdame_) y recuperación de contraseña                                                               | `FR-005`, `FR-007`, `FR-008`, `FR-009`, `FR-010`, `FR-011`, `FR-012`, `FR-013` |
|   **M**   | Reserva y anulación online en `/` para clientes (cálculo de huecos, ajuste al minuto, límite de 1 cita activa, antelación, horizonte, aviso de no cancelable y control de concurrencia)                             | `FR-028`, `FR-029`, `FR-032`, `FR-033`, `FR-034`                               |
|   **M**   | Gestión administrativa de citas (`/admin/citas`, `/admin/citas/create`, `/admin/citas/{cita}` con cliente o sin cuenta, notas privadas, anulación manual) y bloqueo secreto de clientes                             | `FR-006`, `FR-014`, `FR-031`, `FR-032`, `FR-033`, `FR-034`, `FR-035`, `FR-036` |
|   **M**   | Correos automáticos esenciales (activación, recuperación, confirmación, cancelación y recordatorio base activo de 120 min) y cumplimiento RGPD base (`/privacidad` y baja lógica `/cuenta/baja/{token}`)            | `FR-022`, `FR-023`, `FR-038`, `FR-039`                                         |
|   **S**   | Perfiles dependientes vinculados a tutor (`tutor_id`, pestañas en `/`, límite individual, propagación de baja RGPD e independización)                                                                               | `FR-012`, `FR-017`, `FR-020`, `FR-023`, `FR-030`                               |
|   **S**   | Etiquetado de incidencias (`inasistencia` / `retraso` en citas activas iniciadas) y sección `/admin/incidencias` (incluyendo citas `canceladas` con estilo tenue) con filtros por tipo y cliente, ordenación y contador dinámico | `FR-036`                                                                       |
|   **S**   | Autogestión completa en `/mi-cuenta` y `/admin/mi-cuenta` (edición de perfil, contraseña, cambio diferido de correo `/cuenta/cambio-email/{token}` y gestión de vaciado/reasignación de email en `/admin/clientes`) | `FR-015`, `FR-016`, `FR-018`, `FR-019`, `FR-020`, `FR-021`                     |
|   **S**   | Avisos automáticos por correo electrónico a la administradora (nueva cita reservada, cancelación por cliente y baja RGPD)                                                                                           | `FR-039`                                                                       |
|   **C**   | Catálogo informativo en modo solo lectura de los 11 correos automáticos (`/admin/emails` y `/admin/emails/{claveEmail}`)                                                                                            | `FR-039`                                                                       |
|   **C**   | Alta rápida modal de cliente tras confirmar una cita sin cuenta en `/admin/citas`                                                                                                                                   | `FR-035`                                                                       |
|   **C**   | Panel de gestión de múltiples reglas de recordatorios configurables (`/admin/recordatorios`, crear/editar/activar-desactivar/borrar)                                                                                | `FR-037`                                                                       |
|   **W**   | Registro público abierto (_sign up_) con CAPTCHA y colas de aprobación manual de altas o citas                                                                                                                      | Fuera del MVP                                                                  |
|   **W**   | Integración con WhatsApp (notificaciones, inicio de sesión por teléfono y bot conversacional)                                                                                                                       | Fuera del MVP                                                                  |
|   **W**   | Soporte multiempleado / múltiples agendas en paralelo                                                                                                                                                               | Fuera del MVP                                                                  |
|   **W**   | Tiempos partidos activo/inactivo (secado/tinte con solapamiento de clientes) y orden forzado de ejecución de servicios                                                                                              | Fuera del MVP                                                                  |
|   **W**   | Reservas grupales encadenadas en una sola operación y reservas online para terceros adultos no vinculados como dependientes                                                                                         | Fuera del MVP                                                                  |
|   **W**   | Bloqueo temporal de huecos (_soft-lock_ con TTL) mientras se confirma la modal                                                                                                                                      | Fuera del MVP                                                                  |
|   **W**   | Salto horario mínimo configurable (fijado en 1 minuto)                                                                                                                                                              | Fuera del MVP                                                                  |
|   **W**   | Edición configurable de plantillas de correo en base de datos (`PLANTILLAS_EMAIL`)                                                                                                                                  | Fuera del MVP                                                                  |
|   **W**   | Desglose histórico congelado de precio y duración por servicio en `CITAS_SERVICIOS` y emisión de facturas detalladas                                                                                                | Fuera del MVP                                                                  |
|   **W**   | Selección interactiva del huso horario durante la instalación inicial (zona horaria `Europe/Madrid` fijada en configuración en el MVP)                                                                              | Fuera del MVP                                                                  |
|   **W**   | Filtros avanzados por cancelaciones tardías o autoría de cancelación (`cancelada_por`) en `/admin/incidencias`                                                                                                      | Fuera del MVP                                                                  |

---

### Detalle por categorías MoSCoW

#### M — Must have (Imprescindibles del MVP)

Núcleo mínimo no negociable sin el cual la peluquería no puede operar su agenda digital con seguridad y cumplimiento legal:

1. **Puesta en marcha segura y ajustes base:** Primer acceso obligatorio (`/admin/primer-acceso`) y panel de configuración (`/admin/configuracion`) con márgenes de reserva, cancelación, horizonte y visibilidad de precio.
2. **Disponibilidad real del salón:** Horario semanal habitual (`/admin/horario-semanal`) y excepciones de apertura/cierre (`/admin/excepciones-agenda`) impidiendo cualquier cambio que deje sin cobertura a una cita activa vigente.
3. **Catálogo de servicios:** CRUD completo en `/admin/servicios` con sexo aplicable, duración continua en minutos, precio en euros (`€`) y borrado lógico que preserva el histórico.
4. **Control de acceso e identidad:** Alta exclusiva de clientes por la administradora (`/admin/clientes`), activación con creación de clave y consentimiento RGPD (`/activacion/{token}`), `/login` con _Recuérdame_ y recuperación de contraseña (`/recuperacion/{token}`).
5. **Flujo principal de reserva y anulación online (`/`):** Agenda semanal filtrada por disponibilidad efectiva, buscador de servicios compatibles con suma de duraciones, ajuste al minuto dentro del hueco, límite de 1 cita activa vigente, aviso de cita no cancelable, control de concurrencia y anulación dentro de plazo.
6. **Operativa administrativa de agenda y control de abuso:** Panel `/admin/citas` (sin límites de antelación ni de citas simultáneas, con cliente registrado o sin cuenta, notas privadas y anulación manual) y bloqueo discreto de usuarios (`USUARIOS.bloqueado`) sin revelarlo jamás al cliente.
7. **Comunicaciones esenciales y RGPD base:** Envío automático de activación, recuperación, confirmación, cancelación y recordatorio base activo de `120 minutos` (omitiendo si la cita se creó con menos antelación), página `/privacidad` y baja lógica RGPD (`/cuenta/baja/{token}`).

#### S — Should have (Debería tener)

Funcionalidades de alto valor operativo que se abordan inmediatamente tras validar el bloque _Must_:

1. **Perfiles dependientes (`tutor_id`):** Alta y gestión de menores vinculados a un tutor, selector de pestañas en `/`, límite individual por persona, bloqueo de cambio de sexo ante citas incompatibles, propagación de baja RGPD e independización conservando historial.
2. **Seguimiento de incidencias y citas canceladas (`/admin/incidencias`):** Etiquetado de citas activas ya iniciadas como `inasistencia` o `retraso` en `/admin/citas/{cita}` (nunca en citas canceladas) y consulta en `/admin/incidencias` tanto de incidencias como de citas `canceladas` (con estilo más tenue y etiqueta `Cancelada`), filtrable por tipo (`inasistencia`, `retraso`, `cancelada`) y campos únicos del cliente con contador dinámico.
3. **Autogestión de cuenta y ciclo avanzado de correo:** Vistas `/mi-cuenta` y `/admin/mi-cuenta` con edición de datos permitidos, cambio de contraseña, cambio diferido del propio correo (`/cuenta/cambio-email/{token}`) sin riesgo de autolockeo y vaciado/reasignación de email desde administración conservando credenciales y bloqueo.
4. **Avisos proactivos a la administradora:** Correos automáticos de aviso ante nueva reserva de cliente, anulación por cliente y baja RGPD.

#### C — Could have (Podría tener)

Mejoras de comodidad y transparencia ya contempladas en la especificación que se incorporan si el calendario lo permite tras cerrar `M` y `S`:

1. **Catálogo de emails en solo lectura (`/admin/emails` y `/admin/emails/{claveEmail}`):** Tabla y vistas previas de los 11 correos automáticos con sus destinatarios y reglas exactas de envío u omisión.
2. **Alta rápida modal desde citas sin cuenta:** Modal opcional tras confirmar una cita sin cliente registrado en `/admin/citas` para dar de alta al usuario con los datos precargados y vincular la cita en el acto (sin ella, la ficha siempre puede crearse desde `/admin/clientes/create`).
3. **Gestión de múltiples reglas de recordatorios (`/admin/recordatorios`):** Interfaz CRUD para definir avisos adicionales (p. ej. 24 h y 2 h antes), activar/desactivar reglas o borrarlas preservando el histórico (manteniendo operativo el recordatorio base de 120 min en `Must`).

#### W — Won't have (No tendrá por ahora)

Exclusiones explícitas documentadas para proteger el alcance y los plazos de este curso (reservadas como futuras líneas de evolución):

1. **Registro público abierto (_sign up_) con CAPTCHA y colas de aprobación manual** de registros o de citas.
2. **Integración con WhatsApp** (notificaciones, autenticación por teléfono y bot conversacional automatizado), dejando la base de datos preparada con teléfonos normalizados en E.164 y únicos entre cuentas activas.
3. **Múltiples agendas / soporte multiempleado** (el MVP responde estrictamente a negocios unipersonales de agenda única).
4. **Tiempos fraccionados activo/inactivo** (intercalar clientes durante tiempos de secado/exposición) y **orden forzado de ejecución** entre servicios.
5. **Reservas grupales encadenadas en una sola operación y reservas online para terceros adultos no vinculados como dependientes** (la reserva para hijos menores queda cubierta por separado mediante citas individuales por pestaña en tutor/dependientes).
6. **Bloqueo temporal de huecos (_soft-lock_ con TTL)** mientras el usuario tiene abierta la modal de confirmación.
7. **Salto horario mínimo configurable** (fijado en 1 minuto para evitar inconsistencias retroactivas sobre servicios existentes).
8. **Edición de plantillas de email en base de datos (`PLANTILLAS_EMAIL`)**.
9. **Desglose histórico congelado de precio y duración por servicio individual en `CITAS_SERVICIOS` y emisión de facturas detalladas** (en el MVP cada cita congela su duración total en `[fecha_hora_inicio, fecha_hora_fin]` y su importe en `CITAS.precio_total`).
10. **Selección interactiva del huso horario durante la instalación inicial** (en el MVP la zona horaria oficial del salón `Europe/Madrid` reside en el archivo centralizado de configuración general).
11. **Filtros avanzados por cancelaciones tardías o autoría de cancelación (`cancelada_por`)** en `/admin/incidencias`.

---

## 3. Coherencia curricular (2º DAW)

El conjunto de requisitos clasificados como **`Must have`** garantiza por sí solo la cobertura práctica de los bloques competenciales de los módulos de segundo curso de DAW:

| Módulo 2º DAW                                      | Cobertura garantizada por los requisitos `Must have` del MVP                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| :------------------------------------------------- | :------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| **DWES** _(Entorno Servidor)_ y **Bases de Datos** | Arquitectura MVC, modelado conceptual y lógico en MySQL (relaciones `1:N`, `N:M`, borrado lógico `deleted_at`, índices compuestos), ORM (Eloquent), autenticación y sesiones persistentes en BD (_Remember Me_), control de acceso por roles (`administradora`/`cliente`), tokens temporales SHA-256 de un solo uso, validaciones estrictas en servidor, algoritmo de cálculo de huecos efectivos y concurrencia, y envío automatizado de correos/recordatorios.                                                                                                    |
| **DWEC** _(Entorno Cliente)_                       | Programación en JavaScript nativo integrada en las vistas para la interactividad de la agenda semanal (navegación por semanas y peticiones AJAX de intervalos ocupados), precarga y buscador instantáneo de servicios compatibles con _badges_, cálculo visual dinámico de disponibilidad según duración acumulada, ajuste horario al minuto y diálogos modales de confirmación, advertencia y cancelación. _(Como **ampliación curricular opcional** en una evolución futura, se contempla la migración de vistas públicas a componentes **React + Inertia.js**)._ |
| **DIW** _(Diseño de Interfaces Web)_               | Maquetación _responsive_ con enfoque _Mobile-First_ adaptada a teléfonos móviles y escritorio, jerarquía visual clara de estados en agenda (tramos ocupados, libres no elegibles y libres seleccionables), tablas compactables, diseño consistente mediante cabecera/menú lateral comunes, accesibilidad básica (WCAG 2.1 A/AA) e internacionalización mediante archivos de traducción (`es-ES`).                                                                                                                                                                   |
| **DAW** _(Despliegue de Aplicaciones Web)_         | Control de versiones con Git/GitHub, entorno de desarrollo contenerizado con Docker y Laravel Sail, gestión segura de variables y secretos fuera del repositorio (`.env`), configuración de tareas programadas en servidor (Cron / Scheduler) y despliegue en producción en un subdominio independiente sobre Apache/Nginx con certificado SSL/HTTPS.                                                                                                                                                                                                               |
