# Lean Canvas — Modelado de Idea de Proyecto (PI2 - 2º DAW)

> **Módulo:** Proyecto Intermodular 2 (PI2) — CFGS Desarrollo de Aplicaciones Web  
> **Centro:** CEEDCV (Centre Específic d'Educació a Distància de la Comunitat Valenciana)  
> **Profesor:** Sergi García Barea  

---

## 0. Datos del Proyecto y Alumno
* **Título del proyecto:** CitaYa
* **Subtítulo / Lema:** Sistema web a medida para la gestión y automatización de citas en modelos de agenda única.
* **Caso de estudio / Negocio de aplicación:** Peluquería Davinia (salón unipersonal con atención exclusiva bajo cita previa).
* **Autor / Alumno:** Jose Ramón Heredia Silvestre
* **Fecha / Versión:** Diciembre 2026 — Versión 3.0 (Alineada íntegramente con la fuente de la verdad y `spec.md`)

---

## Secuencia Lógica de Modelado (Lean Canvas)

---

### 1. Problema
*(¿Qué necesidad real o frustración existe hoy en día en el negocio?)*
* **1.1. Top 3 problemas principales:**
  * **Problema 1 (Interrupción continua del trabajo profesional):** La dueña trabaja completamente sola en el salón y se ve forzada a interrumpir de forma constante los servicios en curso (cortes, tintes, mechas, peinados) para atender llamadas telefónicas solicitando cita previa, incomodando a los clientes presentes.
  * **Problema 2 (Sobrecarga de gestión manual fuera de jornada):** El proceso actual con WhatsApp Business exige dedicar los descansos y el tiempo libre a revisar mensajes, consultar la agenda física y cruzar huecos disponibles mediante intercambios interminables de mensajes.
  * **Problema 3 (Riesgo de boicot y pérdida de control sobre la agenda):** Temor a abrir la agenda libremente sin filtros, exponiéndose a reservas masivas ficticias (*spam*), clientes conflictivos con ausencias reiteradas o cancelaciones imprevistas a última hora que dejen huecos irrecuperables.
* **1.2. Alternativas actuales y sus carencias:**
  * **WhatsApp Business:** Emite respuestas automatizadas de bienvenida/ausencia, pero no gestiona la reserva; el cruce de horarios sigue siendo 100 % manual.
  * **Llamadas telefónicas y agenda física:** Interrumpen el trabajo en el sillón, propician errores de anotación y no permiten a los clientes solicitar cita 24/7.
  * **Plataformas comerciales de reservas (Booksy, Treatwell, Fresha):** Diseñadas para grandes centros; cobran comisiones elevadas por reserva, imponen flujos rígidos y no se adaptan a la cercanía ni al control de clientela fija de un negocio unipersonal.

---

### 2. Segmento de Clientes
*(¿A quién va dirigido el producto?)*
* **2.1. Segmento de clientes objetivo:**
  * **Cliente B2B (Titular del negocio):** Salones de peluquería unipersonales (caso: *Peluquería Davinia*) que trabajan solos mediante cita previa y buscan eliminar interrupciones sin contratar personal auxiliar.
  * **Extrapolabilidad a supuestos de Agenda Única:** Arquitectura pensada para cualquier profesional independiente que trabaje en solitario con una única agenda (médicos con consulta privada, psicólogos, abogados, fisioterapeutas).
  * **Usuarios finales B2C (Clientela del negocio):** Clientela fija del salón (adultos titulares y perfiles dependientes como hijos menores gestionados por su tutor) que busca inmediatez para consultar huecos y reservar online 24/7 desde el móvil.
* **2.2. Early Adopters (Adoptantes tempranos):**
  * La titular de **Peluquería Davinia**, motivada por trabajar sin interrupciones y digitalizar su agenda con control total.
  * La clientela habitual del salón (frecuencia quincenal o mensual), dispuesta a reservar cómodamente desde la web.

---

### 3. Proposición de Valor Única (UVP)
*(¿Por qué el producto es la mejor solución y qué aporta?)*
* **3.1. Mensaje principal (UVP):**
  * *"Automatiza tu agenda sin perder el control de tu salón: citas automáticas 24/7 para tus clientes de confianza, cero interrupciones mientras trabajas."*
* **3.2. Concepto de alto nivel (High-Level Concept):**
  * *"La tranquilidad de una agenda digital a medida para profesionales que trabajan solos: atiende a tus clientes en el sillón mientras el sistema gestiona tus próximas citas y recordatorios."*

---

### 4. Solución (Producto Mínimo Viable - MVP)
*(¿Qué características resuelven los problemas detectados en esta primera fase?)*
* **4.1. Pilares nucleares del MVP:**
  * **Cálculo inteligente de huecos continuos:** El cliente selecciona uno o varios servicios compatibles con su sexo (`hombre`, `mujer` o `ambos`) y el sistema suma sus duraciones para resaltar únicamente los tramos libres donde cabe la cita, permitiendo ajustar la hora de inicio en saltos de **1 minuto** dentro del hueco.
  * **Acceso privado por invitación y límite anti-boicot:** Sin registro público abierto; solo la administradora da de alta a clientes titulares (con email → activación por enlace `/activacion/{token}`, o ficha `sin_acceso` sin email) y **perfiles dependientes** (`tutor_id`, p. ej. hijos menores con pestañas en `/`). Cada persona individual puede tener **como máximo 1 cita activa vigente** en la agenda online (la administradora está exenta de este límite).
  * **Control administrativo total y bloqueo discreto:** Panel completo (`/admin/*`) para gestionar citas (registradas o sin cuenta con `sexo_contacto` obligatorio, `precio_total` congelado y alta rápida modal opcional), horario semanal y excepciones (apertura/cierre protegidos frente a citas activas), servicios (edición protegida por sexo aplicable y borrado lógico), notas privadas en clientes/citas, **incidencias (`inasistencia` / `retraso` en citas activas iniciadas) y citas `canceladas`** en `/admin/incidencias` y **bloqueo secreto** (`USUARIOS.bloqueado`) para impedir reservas online a clientes conflictivos sin revelarlo jamás.
  * **Márgenes configurables, recordatorios y RGPD:** Parámetros editables por la profesional en `/admin/configuracion` (**`60 min`** de antelación de reserva, **`120 min`** de cancelación, **`30 días`** de horizonte máximo y visibilidad opcional de precios aproximados), **reglas configurables de recordatorios** (`120 min` antes por defecto), **11 correos automáticos** de redacción fija consultables en solo lectura (`/admin/emails`), autogestión segura en `/mi-cuenta` con cambio diferido de email y cumplimiento RGPD/LOPDGDD (baja lógica con bloqueo legal de 4–5 años y anonimización como `"Usuario borrado"`).
* **4.2. Alcance acotado para el MVP:**
  * **Incluido en el MVP:**
    * Despliegue aislado en subdominio propio (`citas.peluqueriadavinia.com`) conectado mediante botón CTA (*"Pedir Cita Online"*) desde la web corporativa en WordPress.
    * Puesta en marcha segura mediante primer acceso obligatorio de la administradora (`/admin/primer-acceso`) antes de habilitar cualquier ruta.
    * Autenticación exclusiva por email y contraseña con sesiones en base de datos (`HttpOnly`, `SameSite`), *Recuérdame* y revocación inmediata ante cambios de clave, correo o baja RGPD.
    * Reserva directa sin colas de aprobación manual y cancelación con motivo opcional (advertencia explícita previa si la cita no será cancelable por quedar dentro del margen).
    * Notificaciones **100 % por correo electrónico** (11 plantillas: 8 para clientes/tutores/citas sin cuenta y 3 avisos a la administradora).
    * Seguimiento de incidencias (`inasistencia` / `retraso` en citas activas ya iniciadas) y consulta de citas `canceladas` en `/admin/incidencias`, además de baja RGPD con propagación en cascada a dependientes vinculados y operación en zona horaria oficial del salón (`Europe/Madrid`).
  * **Fuera de alcance inicial (Evoluciones futuras):**
    * Registro público abierto (*sign up* con CAPTCHA) y colas de aprobación manual de altas o citas.
    * Integración con la API oficial de WhatsApp (notificaciones, acceso por teléfono y bot conversacional automatizado).
    * Múltiples agendas / soporte multiempleado (el MVP es estrictamente de agenda única).
    * Tiempos fraccionados activo/inactivo (intercalar clientes en secado/tinte) y orden forzado de ejecución entre servicios.
    * Reservas grupales encadenadas en una sola operación y reservas online para terceros adultos no vinculados como dependientes.
    * Bloqueo temporal de huecos (*soft-lock* con TTL), salto horario mínimo configurable, edición de plantillas de correo en BD (`PLANTILLAS_EMAIL`), desglose histórico de precio y duración por servicio en `CITAS_SERVICIOS` junto a facturación detallada, selección interactiva del huso horario durante la instalación inicial y filtros avanzados en `/admin/incidencias` por cancelaciones tardías o autoría de cancelación.

---

### 5. Canales
*(¿Cómo conocerán los clientes la herramienta y cómo accederán a ella?)*
* **5.1. Canales de difusión y captación:**
  * **Punto de venta físico:** Cartelería con código QR en mostrador y espejos de Peluquería Davinia enlazando al sistema de citas.
  * **Mensaje de derivación en WhatsApp Business:** Respuesta automática de ausencia/bienvenida con enlace directo al portal de reservas.
  * **Web WordPress y presencia online:** Botón destacado (*"Pedir Cita Online"*) en la web corporativa existente, Google Business y redes sociales.
* **5.2. Canal de acceso y entrega:**
  * Aplicación web *responsive* diseñada con enfoque *Mobile-First* bajo subdominio con certificado SSL/HTTPS.

---

### 6. Flujo de Ingresos
*(¿Cómo se sostiene económicamente el proyecto?)*
* **6.1. Vía de ingresos principal:**
  * **Desarrollo a medida con contrato de servicio profesional:** Retribución acordada con la titular de Peluquería Davinia mediante cuota mensual periódica por implementación, despliegue, hosting/mantenimiento, correo profesional y soporte continuado.
* **6.2. Rentabilidad y valor para el negocio:**
  * Cero comisiones por reserva.
  * Retribución indirecta para la profesional: mayor capacidad de atención y facturación al eliminar interrupciones y ahorrar tiempo de agenda sin contratar personal auxiliar.

---

### 7. Estructura de Costes
*(¿Qué gastos conlleva poner en marcha y mantener la plataforma?)*
* **7.1. Costes de infraestructura y hosting:**
  * Dominio propio ya contratado por el negocio (~12 € – 16 € / año).
  * Hosting compartido Apache/Nginx con PHP 8, base de datos MySQL y correo profesional (~20 € – 30 € / mes), con certificado SSL/HTTPS.
* **7.2. Herramientas y servicios externos:**
  * Repositorio Git/GitHub y envío SMTP/transaccional dentro de planes gratuitos o del propio hosting.
* **7.3. Coste de desarrollo (Proyecto académico):**
  * Análisis, especificación, implementación, pruebas y despliegue realizados en el marco de PI2 de 2º DAW.

---

### 8. Métricas Clave
*(¿Qué indicadores medirán el éxito de la herramienta?)*
* **8.1. Adopción digital:**
  * Porcentaje de citas mensuales reservadas online frente a llamadas/WhatsApp.
  * Número de clientes habituales activados y perfiles dependientes gestionados.
* **8.2. Eficiencia operativa y puntualidad:**
  * Reducción drástica de interrupciones telefónicas y mensajes durante la jornada laboral.
  * Disminución de inasistencias y retrasos (monitorizada en `/admin/incidencias`) gracias a los recordatorios automáticos por correo (`120 min` antes por defecto, con reglas adicionales configurables) y al margen de cancelación de `120 min`.

---

### 9. Ventaja Especial (Unfair Advantage)
*(¿Qué hace única a esta solución frente a otras alternativas?)*
* **Desarrollo a medida para agenda única sin comisiones:** Se adapta exactamente a la operativa real de Peluquería Davinia (alta controlada, notas privadas, límite de 1 cita activa por persona, perfiles dependientes para menores, citas ocasionales sin cuenta, márgenes de 60 min / 120 min y bloqueo secreto).
* **Extrapolabilidad directa:** Reutilizable para cualquier profesional autónomo de agenda única sin la sobrecarga de los sistemas multiempleado.
* **Cercanía y soporte directo:** Adaptación y mantenimiento continuo en contacto directo con la profesional.

---

## 10. Bloque Técnico y Cobertura Curricular (2º DAW)

| Módulo Formativo | Competencias y Tecnologías Aplicadas en CitaYa |
| :--- | :--- |
| **BD** *(Bases de Datos)* | - Diseño conceptual (Diagrama Entidad-Relación) y diseño lógico normalizado en **MySQL 8**.<br>- Relaciones `1:N`, `N:M`, relación reflexiva `tutor_id`, *Soft Delete* RGPD (`deleted_at`), normalización E.164 con unicidad sobre cuentas activas e índices compuestos en citas. |
| **DWES** *(Entorno Servidor)* | - Arquitectura MVC orientativa en **PHP 8 / Laravel 13**, **Eloquent ORM** y migraciones.<br>- Autenticación con **Laravel Fortify** limitado a `login`/`logout`, sesiones persistentes en BD (`HttpOnly`, `SameSite`, *Remember Me*), tokens SHA-256 de un solo uso (`TOKENS_ACCESO`), protección CSRF, *rate limiting* y respuestas neutras anti-enumeración.<br>- Cálculo de disponibilidad efectiva (horario semanal + aperturas − cierres), validación transaccional anti-solapamientos y plantillas **Blade** con *query strings* y archivos de traducción (`es-ES`). |
| **DWEC** *(Entorno Cliente)* | - JavaScript asociado a cada vista para interactividad de la agenda semanal (peticiones AJAX de tramos ocupados por semana), precarga y buscador instantáneo de servicios con *badges*, cálculo visual de huecos libres, ajuste al minuto y ventanas modales.<br>- *(Posible evolución futura de vistas públicas más frecuentadas a **React + Inertia.js**, ampliando cobertura en cliente sin impacto SEO al ser agenda privada).* |
| **DIW** *(Diseño de Interfaces Web)* | - Diseño *responsive* con enfoque **Mobile-First** adaptado a móviles y escritorio, jerarquía visual de estados en agenda, tablas jerárquicas compactables y accesibilidad básica (WCAG 2.1 A/AA). |
| **DAW** *(Despliegue de Aplicaciones Web)* | - Control de versiones con Git/GitHub y entorno de desarrollo con **Docker / Laravel Sail**.<br>- Gestión de credenciales fuera del código (`.env`), tareas programadas **Cron / Laravel Scheduler** para recordatorios y despliegue aislado en subdominio **Apache/Nginx con SSL/HTTPS**. |

---

## 11. Estado del Entregable (Tarea 01)

* [x] **Modelado Lean Canvas completo y actualizado con la fuente de la verdad.**
* [x] **Traspaso a formato visual en 1 página A4 horizontal (`lean-canvas-visual.html`).**
