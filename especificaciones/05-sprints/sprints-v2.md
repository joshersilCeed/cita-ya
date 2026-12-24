# Planificación Secuencial de Sprints — CitaYa (MVP)

> **Propósito de este documento:** Definir la hoja de ruta secuencial de implementación del MVP de **CitaYa**, alineada con la priorización MoSCoW ([`moscow-v2.md`](../04-priorizacion-moscow/moscow-v2.md)) y con la numeración real de ramas Git del repositorio.
>
> **Estrategia de alcance del MVP:**
> - **Para el MVP se implementa obligatoriamente el bloque `M` (_Must have_)** —sprints `03` a `09`— junto con el sprint final de **diseño visual**.
> - **Como ampliación opcional del MVP**, una vez cerrado y validado `M`, se podría añadir **algún sprint del bloque `S` (_Should have_)** en función del tiempo disponible antes de la entrega.
> - **El bloque `C` (_Could have_)** recoge funcionalidad ya especificada en `spec.md`, pero **no tiene sprints asignados en esta planificación**: es **muy improbable** que se aborde en esta entrega y queda documentado como línea de evolución futura post-MVP sin cerrarnos puertas técnicas.
>
> **Relación con la fuente de la verdad:** Este documento **no sustituye ni modifica** las especificaciones del proyecto; actúa como **delimitador secuencial de alcance** sobre:
> - Descripción funcional: [`especificaciones/01-descripcion-proyecto/descripcion-proyecto.md`](../01-descripcion-proyecto/descripcion-proyecto.md)
> - Modelo de datos lógico: [`especificaciones/02-entidad-relacion/citaya_er_logico.md`](../02-entidad-relacion/citaya_er_logico.md)
> - Contratos de rutas privadas: [`especificaciones/03-endponts/rutas_privadas.md`](../03-endponts/rutas_privadas.md)
> - Contratos de rutas públicas: [`especificaciones/03-endponts/rutas_publicas.md`](../03-endponts/rutas_publicas.md)
> - Priorización MoSCoW y RNF: [`especificaciones/04-priorizacion-moscow/moscow-v2.md`](../04-priorizacion-moscow/moscow-v2.md)
> - Constitución del proyecto: [`.specify/memory/constitution.md`](../../.specify/memory/constitution.md)
> - Especificación funcional general: [`specs/001-mvp-citaya/spec.md`](../../specs/001-mvp-citaya/spec.md)

---

## 1. Criterios Arquitectónicos y Reglas de Ejecución Secuencial

1. **Correspondencia directa Sprint ↔ Rama Git:**
   - Cada sprint `NN-<nombre>` se desarrolla en su propia rama homónima partiendo de `main`, se prueba de extremo a extremo desde el navegador y se fusiona con `git merge --no-ff` + etiqueta de cierre antes de abrir el siguiente sprint.
   - La rama `01-especificaciones-generales` ya está cerrada y fusionada en `main` (`01-especificaciones-generales-tag`). Actualmente nos encontramos en **`02-concrecion-especificaciones`**, por lo que la implementación arranca en **`03-configuracion-entorno`**.
2. **Base estructural extensible (`03-configuracion-entorno`) + lógica _just-in-time_:**
   - En **`03-configuracion-entorno`** se dejan creadas las migraciones del esquema lógico base (dejando preparadas columnas clave como `SoftDeletes`, `bloqueado`, `precio_total`, `sexo_contacto`, `notas`, `creada_por`, `cancelada_por` y la posibilidad de añadir `tutor_id`, `incidencia` o tablas de recordatorios sin refactors si se abordan `S` o `C`), el archivo centralizado `config/citaya.php`, el _seeder_ inicial, `es-ES` y los _layouts_ Blade neutros.
   - La lógica de negocio compartida (`DisponibilidadService`, `TelefonoService`, `TokenAccesoService`, `CitaService`, plantillas de correo) nace asociada al primer sprint que la necesita y se reutiliza en los siguientes.
3. **Verificación real por entrega (Principio IV):**
   - Cada sprint funcional se considera terminado solo cuando sus URLs y flujos principales son comprobables desde el navegador por una persona no técnica.
4. **Diseño visual progresivo (estética neutra _Mobile-First_ → diseño visual final):**
   - Durante los sprints funcionales (`03` a `09`, y los `S` que se aborden), se aplica **diseño _responsive Mobile-First_** con estética neutra (texto oscuro sobre fondo claro, bordes grises e indicadores mínimos de estado).
   - Al terminar `M` (y los `S` que haya dado tiempo a añadir), el sprint de cierre **`diseno-visual`** aplica la maquetación definitiva (Figma + CSS/Blade) y el pulido WCAG 2.1 A/AA sobre todas las vistas implementadas.

---

## 2. Mapa Maestro de Sprints

### A. Sprints documentales y base

| Sprint / Rama Git | Estado / Tipo | Alcance principal | Trazabilidad |
| :--- | :---: | :--- | :--- |
| `01-especificaciones-generales` | Cerrada (`main`) | Fuente de la verdad y especificación funcional general (`spec.md`) | Documental |
| `02-concrecion-especificaciones` | **Actual** | Concreción de requisitos (`FR-026`), priorización MoSCoW y planificación secuencial de sprints | Documental |
| `03-configuracion-entorno` | Base | Docker/Sail, Laravel 13, `config/citaya.php`, migraciones del esquema lógico extensible, _seeder_ admin desde `.env`, Fortify (`login`/`logout`), `es-ES` y _layouts_ neutros | `RNF-01..06`, `FR-001..003`, `FR-028` |

### B. Bloque `M` (_Must have_) — MVP obligatorio (`04` a `09`)

| Sprint / Rama Git | Zona | URLs principales | Alcance resumido | Trazabilidad (`FR-*` / Correos) |
| :--- | :---: | :--- | :--- | :--- |
| `04-auth-y-admin-mi-cuenta` | Admin / Auth | `/login`, `/admin`, `/admin/mi-cuenta` | Inicio/cierre de sesión (*Recuérdame*, *rate limiting*, aviso si `pendiente_activacion`), protección `/admin/*`, redirección `/admin` → `/admin/citas` y `/admin/mi-cuenta` (datos básicos + cambio de contraseña, email en solo lectura) | `FR-005..007`, `FR-019` *(base)* |
| `05-admin-servicios` | Admin | `/admin/servicios`, `/create`, `/{servicio}/edit` | CRUD de servicios (`hombre`/`mujer`/`ambos`, duración `1 min`, precio en `CONFIGURACIONES.moneda`, nombre único entre activos) y **`SoftDeletes` permitido incluso con citas activas vigentes** (ocultando el servicio de nuevas reservas y avisando en la modal de confirmación de que no se cancelan las citas afectadas) | `FR-026` *(base)* |
| `06-admin-horarios-y-excepciones` | Admin | `/admin/horario-semanal*`, `/admin/excepciones-agenda*` | Plantilla semanal recurrente + excepciones puntuales (`apertura`/`cierre`) sin solapamientos, `DisponibilidadService` en `Europe/Madrid` y bloqueo frente a cambios que dejen sin cobertura citas activas vigentes | `FR-024`, `FR-025` |
| `07-admin-clientes` | Admin | `/admin/clientes`, `/create`, `/{usuario}/edit` | Listado plano de clientes titulares (búsqueda, ordenación y filtro por `estado`), normalización E.164 (`+34`), alta con/sin email y edición básica | `FR-010`, `FR-011` *(plano)*, `FR-012` *(titulares)*, **Correo n.º 2** *(activación)* |
| `08-admin-citas` | Admin | `/admin/citas`, `/create`, `/{cita}` | Agenda semanal sin horizonte ni límites (solo `estado = activa`), alta para cliente titular o **sin cuenta** (`sexo_contacto` + datos opcionales), `notas` privadas, servicios eliminados como `<nombre> (eliminado en <fecha/hora>)` y anulación manual | `FR-032..035` *(sin modal/depend.)*, `FR-036` *(notas)*, **Correos n.º 5 y n.º 6** |
| `09-publico-acceso-y-reservas` | Público | `/privacidad`, `/activacion/{token}`, `/` | Cláusula pública por capas `/privacidad`, activación inicial con creación de clave y consentimiento RGPD (`POST`, sin mutar en `GET`), y agenda pública `/` para titular (anónimo, servicios compatibles, ajuste `1 min`, límite 1 cita activa, concurrencia `409`, resumen cronológico y anulación en plazo con nombre limpio de servicios) | `FR-009`, `FR-018` *(privacidad)*, `FR-023` *(`/privacidad`)*, `FR-029`, `FR-030` *(titular)*, `FR-032..034`, *(reutiliza n.º 5 y n.º 6)* |

> _Nota de ejecución:_ Si durante el desarrollo conviene dividir `09-publico-acceso-y-reservas` en dos ramas más pequeñas (`09-publico-privacidad-y-activacion` y `10-publico-agenda-reservas`), puede hacerse manteniendo el mismo alcance total del bloque `M`.

### C. Bloque `S` (_Should have_) — Ampliaciones opcionales del MVP (`10` a `13`)

Estos sprints **no son obligatorios para cerrar el MVP**: podrían abordarse uno a uno **si sobra tiempo** tras validar `M`, eligiendo los que aporten mayor valor. Son en su mayoría independientes entre sí (si se omite alguno, basta asignar el número correlativo que corresponda a la rama creada):

| Sprint / Rama Git sugerida | Prioridad | URLs / Componentes | Qué añade | Trazabilidad (`FR-*` / Correos) |
| :--- | :---: | :--- | :--- | :--- |
| `10-recuperacion-y-configuracion` | **S-1** | `/recuperacion/{token}`, `/admin/configuracion`, mejoras edición servicios/sexo | Recuperación de contraseña desde `/login` (`60 min`), pantalla `/admin/configuracion` editable (5 parámetros, incluida `moneda`: `EUR`/`USD` con confirmación modal de no conversión si existen servicios o citas), bloqueo de cambio de `sexo` incompatible en usuarios (`FR-020`) y validaciones/avisos finos al editar servicios (`FR-026`) | `FR-008`, `FR-020`, `FR-026` *(avisos)*, `FR-027` *(edición)*, **Correo n.º 4** |
| `11-recordatorios-cron-y-avisos-admin` | **S-2** | Scheduler/Cron + emails | Envío automático desatendido del recordatorio base (`120 min`, una vez por cita, omitiendo si se creó dentro del umbral) y avisos por email a la administradora al reservar o cancelar un cliente desde `/` | `FR-038`, **Correos n.º 1, n.º 9 y n.º 10** |
| `12-admin-incidencias-y-bloqueo` | **S-3** | `/admin/incidencias`, `/admin/citas/{cita}` (`incidencia`), `bloqueado` en `/admin/clientes` y `/` | Selector `incidencia` (`inasistencia`/`retraso`) en citas activas iniciadas, listado `/admin/incidencias` (incl. `canceladas`, filtros y contador) y bloqueo discreto de clientes (`bloqueado`) con aviso cortés en `/` | `FR-014`, `FR-031`, `FR-036` *(incidencias)* |
| `13-publico-mi-cuenta-y-baja-rgpd` | **S-4** | `/mi-cuenta`, `/cuenta/baja/{token}` | Autogestión del cliente titular (datos básicos con email en solo lectura y cambio de contraseña) + flujo completo *"Darme de baja"* con doble confirmación, enlace `60 min` y anonimización `"Usuario borrado"` / `"Cuenta dada de baja"` | `FR-018` *(titular)*, `FR-022`, `FR-023` *(baja titular)*, **Correos n.º 7, n.º 8 y n.º 11** |

### D. Cierre obligatorio del proyecto — Diseño Visual (DIW)

| Sprint / Rama Git | Tipo | Alcance | Trazabilidad |
| :--- | :---: | :--- | :--- |
| `14-diseno-visual` _(o correlativo tras el último sprint implementado)_ | Diseño | Prototipado visual (p. ej. Figma) y traslado del acabado definitivo _Mobile-First_ y WCAG 2.1 A/AA a todas las vistas implementadas (`M` + los `S` que se hayan completado), prioritariamente en la zona pública y opcionalmente armonizando `/admin/*`. | `RNF-04`, `FR-001`, `FR-005`, `FR-006` |

### E. Bloque `C` (_Could have_) — Fuera de la planificación de este MVP

Los requisitos clasificados como **`C`** en [`moscow-v2.md`](../04-priorizacion-moscow/moscow-v2.md) **no tienen sprint ni rama Git asignados**, ya que es **muy improbable** que se implementen en esta primera entrega. Se detallan en formato tabular como referencia por si finalmente se abordan como post-ampliación al MVP (permanecen documentados íntegramente en `spec.md`):

| Tipo | URLs / Componentes | Alcance | Trazabilidad (`FR-*` / Correos) |
| :---: | :--- | :--- | :--- |
| **Admin / Auth** | `/admin/primer-acceso`, `/login` _(modo instalación)_ | Bloqueo global mientras `instalacion_completada = false` y wizard obligatorio aislado para establecer la contraseña definitiva de la administradora en el primer arranque. | `FR-004` |
| **Admin** | `/admin/configuracion` _(acción restaurar)_ | Botón *"Restaurar valores por defecto"* con ventana modal de confirmación que restablece los 5 parámetros operativos (`60`, `120`, `30`, `false`, `'EUR'`) desde `config/citaya.php` sin alterar `instalacion_completada` (mostrando aviso de no conversión si la moneda actual era distinta de `EUR` y existen servicios o citas). | `FR-027` *(restaurar)* |
| **Admin** | `/admin/clientes*`, `/admin/citas*` _(dependientes)_ | Perfiles dependientes (`tutor_id` en un solo nivel), acordeón jerárquico en `/admin/clientes` y en el buscador de `/admin/citas`, avisos de campos visibles/internos e independización o vinculación a tutor conservando el historial. | `FR-011` *(árbol)*, `FR-012` *(depend.)*, `FR-013`, `FR-017`, `FR-035` *(depend.)* |
| **Público** | `/`, `/mi-cuenta`, `/cuenta/baja/{token}` _(dependientes)_ | Pestañas familiares en `/` y `/mi-cuenta` (límite de 1 cita activa y edición de nombre/sexo por dependiente), junto con propagación de la baja RGPD en cascada a dependientes aún vinculados. | `FR-018` *(depend.)*, `FR-023` *(cascada)*, `FR-030` *(pestañas depend.)* |
| **Admin / Auth** | `/admin/clientes/{usuario}/edit`, `/activacion/{token}` _(reactivación)_ | Vaciado de email desde admin (`sin_acceso` conservando contraseña, consentimiento y `bloqueado`) y cambio/reasignación de email existente con reactivación en un solo clic (`72 h`, sin volver a pedir clave ni RGPD). | `FR-015`, `FR-016`, **Correo n.º 3** *(variante A: 72 h)* |
| **Transversal** | `/admin/mi-cuenta`, `/mi-cuenta`, `/cuenta/cambio-email/{token}` | Cambio diferido del propio correo electrónico exigiendo contraseña actual, manteniendo el correo vigente y la sesión abierta hasta confirmar el enlace de un solo uso (`60 min`). | `FR-019` *(cambio email)*, `FR-021`, **Correo n.º 3** *(variante B: 60 min)* |
| **Admin** | `/admin/citas` _(modal alta rápida)_ | Ventana modal opcional tras confirmar una cita sin cliente registrado para dar de alta al usuario (titular o dependiente) con sus datos precargados, vincular la cita y limpiar los campos `*_contacto`. | `FR-035` *(modal alta rápida)*, *(reutiliza n.º 2 y n.º 5)* |
| **Admin** | `/admin/recordatorios`, `/create`, `/{reglaRecordatorio}/edit` | Panel CRUD para crear, editar, activar/desactivar y eliminar múltiples reglas de recordatorio con antelación única en minutos, preservando el histórico de envíos realizados. | `FR-037` |
| **Admin** | `/admin/emails`, `/admin/emails/{claveEmail}` | Catálogo informativo en modo estrictamente solo lectura con los 11 correos automáticos, filtro por destinatario, reglas exactas de disparo/omisión y vista previa renderizada desde plantillas Blade y traducciones. | `FR-039` *(catálogo)* |

---

## 3. Ficha operativa de cada sprint del MVP (`03` a `09`)

### Sprint `03-configuracion-entorno` _(Base transversal)_

- **Rama Git:** `03-configuracion-entorno` _(creada desde `main` tras cerrar `02-concrecion-especificaciones`)_
- **Trazabilidad:** `RNF-01`..`RNF-06`, `FR-001`..`FR-003`, `FR-028`.
- **Alcance técnico:**
  1. Proyecto **Laravel 13** sobre **PHP 8** con **Docker / Laravel Sail**, **MySQL 8** y **Mailpit** local para verificar correos.
  2. `.env.example` sin secretos reales (`ADMIN_NOMBRE`, `ADMIN_EMAIL`, `ADMIN_SEXO`, `ADMIN_PASSWORD_PROVISIONAL`, `SESSION_DRIVER=database`, `APP_LOCALE=es`).
  3. Archivo centralizado `config/citaya.php` (`Europe/Madrid`, márgenes `60`/`120`/`30`/`false`, `moneda = 'EUR'` y catálogo cerrado `EUR`/`USD`, `recordatorio_inicial_minutos = 120`, `password_min_length = 8`, vigencias de tokens, `+34`, granularidad `1 min`).
  4. Migraciones y modelos Eloquent del esquema lógico en [`citaya_er_logico.md`](../02-entidad-relacion/citaya_er_logico.md) (incluyendo `USUARIOS` con `SoftDeletes`, `bloqueado` y `tutor_id` nullable; `SESIONES`; `TOKENS_ACCESO`; `CITAS` con `precio_total`, `moneda`, `sexo_contacto` e índice compuesto; `SERVICIOS` con `SoftDeletes`; `CITAS_SERVICIOS`; `CONFIGURACIONES` con `moneda`; `HORARIOS_SEMANALES`; `EXCEPCIONES_AGENDA`; y opcionalmente `REGLAS_RECORDATORIOS` / `RECORDATORIOS_ENVIADOS` para dejar el esquema alineado si entra `S-2`), más el _scope_ `Cita::scopeActivasVigentes()`.
  5. `DatabaseSeeder`: crea la única `administradora` activa desde `.env`, la fila única de `CONFIGURACIONES` (con `instalacion_completada = true` mientras `FR-004` siga en `C`), y `HORARIOS_SEMANALES` vacío (más regla `120 min` si se crea `REGLAS_RECORDATORIOS`).
  6. **Laravel Fortify** acotado únicamente a `login` / `logout`.
  7. Traducciones base `lang/es/` y helper de formato monetario según `CONFIGURACIONES.moneda` / `CITAS.moneda` (`EUR` / `€` por defecto), junto con `layouts/publico.blade.php` y `layouts/admin.blade.php` (_Mobile-First_, tonos neutros y menú lateral dinámico mostrando solo las secciones implementadas).
- **Verificación:** `php artisan migrate:fresh --seed` limpio, arranque en Sail/Mailpit y compilación Vite sin errores.

---

### Sprint `04-auth-y-admin-mi-cuenta` _(`M`)_

- **Rama Git:** `04-auth-y-admin-mi-cuenta`
- **URLs:** `/login`, `POST /logout`, `POST /activacion/reenviar`, `/admin` (redirección), `/admin/mi-cuenta`.
- **Contratos:** [`rutas_publicas.md`](../03-endponts/rutas_publicas.md) (V2 parcial, Ep `2, 9, 10`, más base `4`), [`rutas_privadas.md`](../03-endponts/rutas_privadas.md) (V10 parcial, Ep `24, 26, 27`).
- **Requisitos:** `FR-005`, `FR-006`, `FR-007`, `FR-019` _(email en solo lectura)_.
- **Alcance:**
  - `/login` (email, contraseña, _Recuérdame_, _rate limiting_, mensajes genéricos ante fallo y aviso específico si `pendiente_activacion`), `POST /logout`, middleware exclusivo `rol = 'administradora'` y redirección `/admin` → `/admin/citas`.
  - Vistas contenedor mínimas provisionales para `/admin/citas` y `/` (evitando `404` hasta los sprints `08` y `09`).
  - `/admin/mi-cuenta` (accesible desde el _dropdown_ del _header_ y la barra lateral): `id`, `rol`, `estado`, `fecha_hora_registro` y `email` en solo lectura; edición de `nombre`, `telefono`, `sexo`, `notas` y cambio de contraseña (exige contraseña actual, mínimo `8` caracteres, distinta de la actual y confirmación; cierra el resto de sesiones).
- **Fuera de alcance:** `/admin/primer-acceso` (`C`), `/recuperacion/{token}` (`S-1`), cambio diferido de email (`C`).
- **Verificación en navegador:** Entrar con las credenciales del `.env`, comprobar redirección a `/admin/citas`, ir a `/admin/mi-cuenta`, editar datos y cambiar la contraseña verificando que mantiene la sesión actual y exige la nueva clave al volver a entrar.

---

### Sprint `05-admin-servicios` _(`M`)_

- **Rama Git:** `05-admin-servicios`
- **URLs:** `/admin/servicios`, `/admin/servicios/create`, `/admin/servicios/{servicio}/edit`.
- **Contratos:** [`rutas_privadas.md`](../03-endponts/rutas_privadas.md) (V5, V5.1, V5.2; Ep `14..16, 42..44`).
- **Requisitos:** `FR-001`, `FR-006`, `FR-026` _(base)_, `FR-028`.
- **Alcance:**
  - Listado con buscador instantáneo, ordenación por columnas y filtro por `sexo_aplicable` (patrón JS reutilizable en tablas admin).
  - Alta y edición (`nombre` único entre activos `LOWER(TRIM(nombre))`, `sexo_aplicable`, `duracion_minutos > 0`, `precio >= 0`, `descripcion` opcional).
  - **Borrado lógico (`SoftDeletes`) permitido incluso si existen citas activas vigentes:** si hay citas activas vigentes asociadas, la modal de confirmación informa explícitamente (detallando las citas afectadas) de que **no se cancelan automáticamente** y seguirán vigentes salvo anulación manual. El servicio desaparece al instante del catálogo y de nuevas reservas; las citas existentes se leen con `withTrashed()`.
  - Formateador en `Servicio` para mostrar `<nombre> (eliminado en <fecha/hora>)` en `/admin/citas/{cita}` (consumido en Sprint `08`).
- **Fuera de alcance en `M`:** Bloqueo de cambio de `sexo_aplicable` incompatible y modal de aviso al cambiar duración/precio (`S-1`).
- **Verificación en navegador:** Crear, buscar, filtrar, ordenar, editar y eliminar servicios (comprobando `SoftDeletes` y reutilización del nombre), incluyendo la verificación de la modal de confirmación cuando el servicio tiene citas activas.

---

### Sprint `06-admin-horarios-y-excepciones` _(`M`)_

- **Rama Git:** `06-admin-horarios-y-excepciones`
- **URLs:** `/admin/horario-semanal*`, `/admin/excepciones-agenda*`.
- **Contratos:** [`rutas_privadas.md`](../03-endponts/rutas_privadas.md) (V3..3.2, V4..4.2; Ep `8..13, 36..41`).
- **Requisitos:** `FR-001`, `FR-002`, `FR-006`, `FR-024`, `FR-025`, `FR-028`.
- **Alcance:**
  - Inaugura **`DisponibilidadService`**: proyecta `HORARIOS_SEMANALES` + `EXCEPCIONES_AGENDA` (`apertura` − `cierre`) en `Europe/Madrid` con granularidad `1 min`, impide solapamientos y protege citas activas vigentes ante cualquier cambio que las deje sin cobertura.
  - Plantilla semanal de lunes a domingo con huecos `+` clicables hacia `/create` y edición/borrado con modal.
  - Listado de excepciones ordenado por `fecha_hora_inicio DESC` con filtro por `tipo`, alta, edición y borrado con modal.
- **Verificación en navegador:** Configurar tramos de mañana y tarde, añadir excepciones de cierre y apertura, comprobar rechazo de solapamientos y verificar que no se pierden datos del formulario ante error.

---

### Sprint `07-admin-clientes` _(`M`)_

- **Rama Git:** `07-admin-clientes`
- **URLs:** `/admin/clientes`, `/admin/clientes/create`, `/admin/clientes/{usuario}/edit`.
- **Contratos:** [`rutas_privadas.md`](../03-endponts/rutas_privadas.md) (V2..2.2 base; Ep `5..7, 33, 34` sin `35`).
- **Requisitos:** `FR-001`, `FR-002`, `FR-006`, `FR-010`, `FR-011` _(plano)_, `FR-012` _(titulares)_, **Correo n.º 2**.
- **Alcance:**
  - Inaugura **`TelefonoService`** (normalización E.164 `+34` y unicidad entre `deleted_at IS NULL`) y **`TokenAccesoService`** (tokens SHA-256).
  - Listado **plano** de clientes titulares activos (`deleted_at IS NULL`) con búsqueda, ordenación y filtro por `estado`.
  - Alta de titulares: con email (`pendiente_activacion` + envío de **Plantilla n.º 2** con enlace `/activacion/{token}`, `72 h`); sin email (`sin_acceso` con advertencia).
  - Edición de titular: `nombre`, `telefono`, `sexo`, `notas` y asignación inicial de `email` si estaba en `sin_acceso` (enviando Plantilla n.º 2).
- **Fuera de alcance en `M`:** Perfiles dependientes y árbol acordeón (`C`), bloqueo discreto `bloqueado` (`S-3`), vaciado/reasignación de email (`C`), bloqueo de cambio de sexo incompatible (`S-1`).
- **Verificación en navegador:** Dar de alta titular con email (comprobar **Correo n.º 2** en Mailpit) y sin email, probar normalización `+34`, unicidad, buscador y edición.

---

### Sprint `08-admin-citas` _(`M`)_

- **Rama Git:** `08-admin-citas`
- **URLs:** `/admin/citas`, `/admin/citas/create`, `/admin/citas/{cita}`.
- **Contratos:** [`rutas_privadas.md`](../03-endponts/rutas_privadas.md) (V1.A, V1.B, V1.1, V1.2 base; Ep `2..4, 28, 29, 31` solo `notas`, `32`).
- **Requisitos:** `FR-001`, `FR-002`, `FR-006`, `FR-010`, `FR-026` _(formato eliminado en admin)_, `FR-028`, `FR-032..035` *(sin modal/depend.)*, `FR-036` *(notas)*, **Correos n.º 5 y n.º 6**.
- **Alcance:**
  - Inaugura **`CitaService`** (creación/cancelación transaccional, congelación de `precio_total` y `moneda`, control de concurrencia `409`) y motor JS reutilizable de agenda semanal y subintervalos libres.
  - Agenda semanal `/admin/citas`: muestra únicamente citas con `estado = activa`, sin horizonte ni límite por cliente; buscador precargado de titulares y servicios compatibles con _badges_.
  - Alta `/admin/citas/create`: ajuste `1 min`, cliente titular o cita **sin cuenta** (`sexo_contacto` obligatorio + contacto opcional), `notas` y envío de **Plantilla n.º 5**.
  - Detalle `/admin/citas/{cita}`: consulta inmutable, servicios eliminados mostrados como `<nombre> (eliminado en <fecha/hora>)` (en cualquier cita, activa o pasada), edición de `notas` y anulación manual (`inicio > ahora`) con modal y **Plantilla n.º 6**.
- **Fuera de alcance en `M`:** Selector de `incidencia` y `/admin/incidencias` (`S-3`), modal de alta rápida (`C`), dependientes (`C`), recordatorios Cron (`S-2`).
- **Verificación en navegador:** Agendar citas con cliente y sin cuenta, probar colisión `409`, guardar `notas`, eliminar un servicio usado en una cita activa comprobando que sigue viéndose con etiqueta `(eliminado en ...)`, y anular una cita verificando correo n.º 6 y liberación del hueco.

---

### Sprint `09-publico-acceso-y-reservas` _(`M` — cierra el 100 % del MVP obligatorio)_

- **Rama Git:** `09-publico-acceso-y-reservas`
- **URLs:** `/privacidad`, `/activacion/{token}`, `/`.
- **Contratos:** [`rutas_publicas.md`](../03-endponts/rutas_publicas.md) (V6, V3 inicial, V1 titular; Ep `1, 3, 6, 11, 12, 16..18`).
- **Requisitos:** `FR-001`, `FR-002`, `FR-005`, `FR-007` *(reenvío si procede)*, `FR-009`, `FR-018` *(privacidad)*, `FR-023` *(`/privacidad`)*, `FR-026` *(nombre limpio en `/` y correos)*, `FR-028`, `FR-029`, `FR-030` *(titular)*, `FR-032..034`.
- **Alcance:**
  - `/privacidad`: cláusula informativa por capas (`es-ES`), enlazada desde pie público y `/login`.
  - `/activacion/{token}`: acceso solo sin sesión (`guest`), `GET` sin mutar estado, confirmación `POST` con creación de contraseña (`>= 8`), aceptación obligatoria de `/privacidad`, `fecha_hora_consentimiento = NOW()`, auto-login a `/`, y pantalla de error/reenvío si caducó (`POST /activacion/reenviar`).
  - Agenda pública `/` (titular): visitante anónimo ve agenda vacía + aviso a `/login`; cliente activo sin cita ve agenda acotada (`hoy + dias_max_antelacion_reserva`), intervalos ajenos opacos sin datos personales, servicios compatibles por `sexo`, modal con ajuste `1 min`, advertencia si no será cancelable online y control `409` conservando servicios; cliente con cita(s) activa(s) vigente(s) ve su resumen cronológico (servicios con **nombre limpio**, sin etiqueta de eliminado) y opción de anulación en plazo con motivo opcional.
  - Reutiliza **Plantillas n.º 5 y n.º 6**.
- **Verificación en navegador:** Activar un cliente desde Mailpit, revisar `/privacidad`, iniciar sesión, comprobar límites de horizonte y ocultación de datos ajenos, reservar una cita ajustando el minuto, comprobar resumen y correo n.º 5, probar cancelación dentro y fuera de plazo (y correo n.º 6), y confirmar que si la administradora elimina un servicio de una cita activa el cliente sigue viendo su nombre limpio.

---

### Ampliaciones opcionales (`S-1` a `S-4`) y cierre visual (`diseno-visual`)

Si tras fusionar **`09-publico-acceso-y-reservas`** hay margen de calendario, se pueden abrir en el orden que resulte más útil cualquiera de los sprints **`S`** descritos en el **Apartado 2.C** (`10-recuperacion-y-configuracion`, `11-recordatorios-cron-y-avisos-admin`, `12-admin-incidencias-y-bloqueo`, `13-publico-mi-cuenta-y-baja-rgpd`).

Al finalizar el último sprint funcional elegido (sea el `09` o alguno de los `S`), se abre el sprint final **`diseno-visual`** para aplicar la identidad visual definitiva (*Figma* → CSS/Blade, *Mobile-First* y WCAG 2.1 A/AA) sin tocar la lógica ya validada.
