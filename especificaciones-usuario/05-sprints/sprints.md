# Planificación Secuencial de Sprints — CitaYa (MVP)

> **Propósito de este documento:** Definir la hoja de ruta secuencial de implementación del MVP de **CitaYa** dividida por **URLs navegables en el navegador** (de menor a mayor dependencia funcional y de mayor a menor prioridad **MoSCoW**: `Must` → `Should` → `Could`, comenzando dentro de cada bloque por la **parte administrativa** y continuando por la **parte pública**).
>
> **Relación con la fuente de la verdad:** Este documento **no sustituye ni modifica** las especificaciones del proyecto; actúa como **delimitador secuencial de alcance** sobre la única fuente de la verdad:
>
> - Descripción funcional: [`especificaciones-usuario/01-descripcion-proyecto/descripcion-proyecto.md`](../01-descripcion-proyecto/descripcion-proyecto.md)
> - Modelo de datos lógico: [`especificaciones-usuario/02-entidad-relacion/citaya_er_logico.md`](../02-entidad-relacion/citaya_er_logico.md)
> - Contratos de rutas privadas: [`especificaciones-usuario/03-endponts/rutas_privadas.md`](../03-endponts/rutas_privadas.md)
> - Contratos de rutas públicas: [`especificaciones-usuario/03-endponts/rutas_publicas.md`](../03-endponts/rutas_publicas.md)
> - Priorización MoSCoW y RNF: [`especificaciones-usuario/04-priorizacion-moscow/moscow.md`](../04-priorizacion-moscow/moscow.md)
> - Constitución del proyecto: [`.specify/memory/constitution.md`](../../.specify/memory/constitution.md)
> - Especificación funcional general: [`specs/001-mvp-citaya/spec.md`](../../specs/001-mvp-citaya/spec.md)

---

## 1. Criterios Arquitectónicos y Reglas de Ejecución Secuencial

1. **Ejecución estrictamente secuencial (nunca en paralelo):**
   - Cada sprint `N` se desarrolla en su propia rama independiente partiendo siempre de `main` **una vez que el sprint `N-1` ha sido implementado, verificado en el navegador y fusionado en `main`** mediante `git merge --no-ff` para conservar la trazabilidad de cada entrega.
   - Al abordar el sprint `N`, todo lo construido en los sprints `02..N-1` ya forma parte del código consolidado en `main`, permitiendo reutilizar modelos, _layouts_, middlewares, traducciones y servicios sin duplicar ni contradecir lo anterior.
2. **Base estructural única (`02-configuracion-entorno`) + lógica de negocio _just-in-time_:**
   - En el **Sprint `02-configuracion-entorno`** se dejan creadas las **11 tablas del esquema lógico**, los modelos base, el archivo centralizado de constantes (`config/citaya.php`), el _seeder_ inicial, el soporte de idioma `es-ES` y los _layouts_ Blade comunes. Esto permite que las URLs maestras independientes puedan validar desde el primer día reglas que consultan tablas aún vacías (como `CITAS`).
   - La **lógica de negocio compartida** (disponibilidad efectiva, normalización E.164, tokens SHA-256, motor JS de agenda, plantillas de correo) **no se programa por adelantado**: nace asociada a la **primera URL** que la necesita, encapsulada de forma limpia para que las URLs posteriores la reutilicen.
3. **Verificación real por entrega (Principio IV):**
   - Cada sprint de URL abarca el recurso navegable completo (listado, alta y edición/detalle junto a sus endpoints internos) y se considera terminado únicamente cuando sus criterios de aceptación son comprobables directamente desde el navegador por una persona no técnica.
4. **Estrategia de diseño visual progresivo (estética neutra _Mobile-First_ → diseño visual final):**
   - Durante todos los sprints funcionales (`02` a `21`), la interfaz se implementa siempre con **diseño _responsive_ bajo el paradigma _Mobile-First_** (adaptando correctamente cada elemento a móvil, tableta y escritorio y cuidando el HTML semántico y la accesibilidad básica), pero empleando deliberadamente una **estética neutra** (texto oscuro sobre fondo claro, bordes y sombreados en gris y los mínimos indicadores semánticos necesarios para distinguir estados de la agenda o alertas), evitando invertir tiempo en acabados estéticos mientras la funcionalidad sigue evolucionando.
   - Una vez implementada y probada el 100 % de la funcionalidad (`02` a `21`), el sprint final (**`22-diseno-visual`**) aborda la maquetación visual definitiva (p. ej. en Figma o herramienta equivalente) —**al menos para toda la parte pública**— y su traslado a la aplicación sin alterar la lógica ya validada.

---

## 2. Mapa Maestro de Sprints

| Sprint / Rama Git                         | MoSCoW |      Zona       | URLs de navegador principales                                                                                                   | Vistas / Endpoints (`rutas_*.md`)                                                                                             | Trazabilidad (`spec.md` / RNF)                                                                                              |        Correos (`FR-039`)        |
| :---------------------------------------- | :----: | :-------------: | :------------------------------------------------------------------------------------------------------------------------------ | :---------------------------------------------------------------------------------------------------------------------------- | :-------------------------------------------------------------------------------------------------------------------------- | :------------------------------: |
| `01-especificaciones-generales`           |   —    |      Docs       | _(Rama actual: especificaciones y planificación)_                                                                               | Todos (definición documental)                                                                                                 | `FR-001`..`FR-039`, `RNF-01`..`RNF-06`                                                                                      |                —                 |
| `02-configuracion-entorno`                |  Base  |      Infra      | _(Sin URLs finales: entorno, BD 11 tablas, seeder, layouts)_                                                                    | Base transversal                                                                                                              | `RNF-01`..`RNF-06`, `FR-001`..`FR-003`, `FR-028`                                                                            |                —                 |
| `03-admin-primer-acceso-y-login-base`     | **M**  |  Admin / Auth   | `/admin/primer-acceso`, `/admin`, `/login` _(base)_                                                                             | Priv: V0; Ep `0, 1, 25`<br>Púb: V2 _(parcial)_; Ep `2, 9, 10`                                                                 | `US1.1, US1.2`, `FR-001, FR-003..FR-007` _(parcial)_                                                                        |                —                 |
| `04-admin-configuracion`                  | **M**  |      Admin      | `/admin/configuracion`                                                                                                          | Priv: V8; Ep `22, 49, 50`                                                                                                     | `US1.6`, `FR-001, FR-002, FR-027`                                                                                           |                —                 |
| `05-admin-servicios`                      | **M**  |      Admin      | `/admin/servicios`, `/create`, `/{servicio}`                                                                                    | Priv: V5, 5.1, 5.2; Ep `14..16, 42..44`                                                                                       | `US1.5`, `FR-001, FR-026` _(catálogo)_, `FR-028`                                                                            |                —                 |
| `06-admin-horario-semanal`                | **M**  |      Admin      | `/admin/horario-semanal`, `/create`, `/{horarioSemanal}`                                                                        | Priv: V3, 3.1, 3.2; Ep `8..10, 36..38`                                                                                        | `US1.3, US1.4` _(horario)_, `FR-001, FR-002, FR-024, FR-025, FR-028`                                                        |                —                 |
| `07-admin-excepciones-agenda`             | **M**  |      Admin      | `/admin/excepciones-agenda`, `/create`, `/{excepcionAgenda}`                                                                    | Priv: V4, 4.1, 4.2; Ep `11..13, 39..41`                                                                                       | `US1.3, US1.4` _(excepciones)_, `FR-001, FR-002, FR-024, FR-025, FR-028`                                                    |                —                 |
| `08-admin-clientes-base`                  | **M**  |      Admin      | `/admin/clientes`, `/create`, `/{usuario}` _(titulares y bloqueo)_                                                              | Priv: V2, 2.1, 2.2 _(base)_; Ep `5..7, 33..35`                                                                                | `US2.1, US2.2` _(titular)_, `US4.5` _(admin)_, `US6.2` _(admin)_, `FR-010..FR-014, FR-020`                                  |            **n.º 2**             |
| `09-admin-citas`                          | **M**  |      Admin      | `/admin/citas`, `/create`, `/{cita}` _(agenda, notas, anulación)_                                                               | Priv: V1.A, 1.B, 1.1, 1.2 _(base)_; Ep `2..4, 28, 29, 31` _(notas)_, `32`                                                     | `US4.1, US4.2` _(sin modal)_, `US4.3` _(sin incidencia)_, `US5.2`, `FR-010, FR-023, FR-026, FR-028, FR-032..FR-036, FR-038` |     **n.º 1, n.º 5, n.º 6**      |
| `10-publico-privacidad`                   | **M**  |     Público     | `/privacidad`                                                                                                                   | Púb: V6; Ep `6`                                                                                                               | `FR-001, FR-004, FR-005, FR-023`, `RNF-03`                                                                                  |                —                 |
| `11-publico-activacion-y-recuperacion`    | **M**  |     Público     | `/activacion/{token}` _(inicial)_, `/recuperacion/{token}`, `/login` _(modales)_                                                | Púb: V2 _(completo)_, V3 _(inicial)_, V4; Ep `3, 4, 11..14`                                                                   | `US2.3, US2.4, US2.5`, `FR-002, FR-007..FR-009`, `RNF-02`                                                                   |  **n.º 4** _(+ reenvío n.º 2)_   |
| `12-publico-agenda-reservas`              | **M**  |     Público     | `/` _(titular: anónimo, bloqueado, resumen, reserva y cancelación)_                                                             | Púb: V1 _(titular)_; Ep `1, 16..18` _(titular)_                                                                               | `US3.1..US3.5` _(titular)_, `US4.5`, `FR-005, FR-018, FR-028, FR-029, FR-031..FR-034`                                       |   _(Reutiliza n.º 5 y n.º 6)_    |
| `13-publico-baja-rgpd-base`               | **M**  |     Público     | `/cuenta/baja/{token}`, `/mi-cuenta` _(vista base + baja RGPD)_                                                                 | Púb: V5, V7 _(base baja)_; Ep `5, 7` _(base)_, `22, 23` _(titular)_                                                           | `US6.5` _(titular)_, `FR-005, FR-009, FR-018, FR-022, FR-023`                                                               |         **n.º 7, n.º 8**         |
| `14-admin-incidencias`                    | **S**  |      Admin      | `/admin/incidencias`, `/admin/citas/{cita}` _(campo `incidencia`)_                                                              | Priv: V9, V1.2 _(incidencia)_; Ep `23, 31` _(completo)_                                                                       | `US4.3` _(incidencia)_, `US4.4`, `FR-023, FR-036`                                                                           |                —                 |
| `15-admin-dependientes-y-ciclo-email`     | **S**  |  Admin / Auth   | `/admin/clientes*` _(árbol `tutor_id` + ciclo email)_, `/admin/citas*` _(dependientes)_, `/activacion/{token}` _(reactivación)_ | Priv: V1.B, 1.1, V2..2.2 _(completos)_; Ep `2, 3, 5..7, 29, 32..34`<br>Púb: V3 _(reactivación)_; Ep `3, 11, 12` _(completos)_ | `US2.2, US4.1, US6.4`, `FR-011, FR-012, FR-015..FR-017, FR-038`                                                             |  **n.º 3** _(variante A: 72 h)_  |
| `16-admin-mi-cuenta-y-cambio-email`       | **S**  | Admin / Transv. | `/admin/mi-cuenta`, `/cuenta/cambio-email/{token}`                                                                              | Priv: V10; Ep `24, 26, 27`<br>Púb: V8; Ep `8, 15`                                                                             | `US6.1` _(admin)_, `US6.3` _(admin + token)_, `FR-006, FR-009, FR-010, FR-019, FR-021`                                      | **n.º 3** _(variante B: 60 min)_ |
| `17-publico-mi-cuenta`                    | **S**  |     Público     | `/mi-cuenta` _(autogestión titular/dependientes + cascada baja RGPD)_                                                           | Púb: V7 _(completa)_, V5 _(cascada)_; Ep `7, 19..21, 23` _(completo)_                                                         | `US6.1..US6.3` _(cliente)_, `US6.5` _(cascada)_, `FR-018, FR-020..FR-023, FR-039`                                           |  **n.º 11** _(+ n.º 3 var. B)_   |
| `18-publico-dependientes-agenda-y-avisos` | **S**  |     Público     | `/` _(pestañas de dependientes + avisos proactivos a admin)_                                                                    | Púb: V1 _(completa)_; Ep `1, 17, 18` _(completos)_                                                                            | `US3.2, US3.3, US3.5` _(dependientes)_, `US4.5`, `FR-030, FR-031, FR-039`                                                   |        **n.º 9, n.º 10**         |
| `19-admin-alta-rapida-modal-cita`         | **C**  |      Admin      | `/admin/citas` _(modal alta rápida tras cita sin cuenta)_                                                                       | Priv: V1.C; Ep `30` _(+ flash Ep `29` y `2`)_                                                                                 | `US4.2` _(completo)_, `FR-010, FR-012, FR-035`                                                                              |   _(Reutiliza n.º 2 y n.º 5)_    |
| `20-admin-recordatorios`                  | **C**  |      Admin      | `/admin/recordatorios`, `/create`, `/{reglaRecordatorio}`                                                                       | Priv: V7, 7.1, 7.2; Ep `19..21, 45..48`                                                                                       | `US5.1, US5.2`, `FR-037, FR-038`                                                                                            |       _(Reutiliza n.º 1)_        |
| `21-admin-emails`                         | **C**  |      Admin      | `/admin/emails`, `/admin/emails/{claveEmail}`                                                                                   | Priv: V6, 6.1; Ep `17, 18`                                                                                                    | `US5.3`, `FR-001, FR-039`                                                                                                   |     _(Previsualiza los 11)_      |
| `22-diseno-visual`                        | Diseño | Público _(y opcional Admin)_ | Vistas públicas (`/`, `/login`, `/activacion/*`, `/recuperacion/*`, `/mi-cuenta`, `/cuenta/*`, `/privacidad`) _(y ajuste opcional en `/admin/*`)_ | Púb: V1–V8 _(capa visual y estilos)_                                                                                          | `RNF-04` _(DIW: prototipo visual, responsive Mobile-First y WCAG 2.1 A/AA)_                                                | _(Revisión estética opcional)_   |

---

# FASE 0 — INFRAESTRUCTURA Y BASE TRANSVERSAL

## Sprint `02-configuracion-entorno`

- **Rama Git:** `02-configuracion-entorno` _(creada desde `main` tras fusionar `01-especificaciones-generales`)_
- **Prioridad:** Base transversal
- **Trazabilidad:** `RNF-01`, `RNF-02`, `RNF-03`, `RNF-04`, `RNF-05`, `RNF-06`, `FR-001`, `FR-002`, `FR-003`, `FR-028` y esquema completo de [`citaya_er_logico.md`](../02-entidad-relacion/citaya_er_logico.md).

### Alcance técnico exacto a implementar en `02-configuracion-entorno`

1. **Contenedores y proyecto base (`RNF-01`, `RNF-06`):**
   - Proyecto **Laravel 13** sobre **PHP 8** con **Docker / Laravel Sail** y **MySQL 8** (+ servicio local de captura de correo como Mailpit en Sail para verificar los 11 emails durante el desarrollo).
   - Configuración de `.env.example` (sin secretos reales, Principio V) incluyendo las variables de aprovisionamiento inicial de la administradora (`ADMIN_NOMBRE`, `ADMIN_EMAIL`, `ADMIN_SEXO`, `ADMIN_PASSWORD_PROVISIONAL`), driver de sesiones `SESSION_DRIVER=database` y locale `APP_LOCALE=es`.
2. **Archivo único centralizado de configuración (`config/citaya.php`, `FR-002`):**
   - Zona horaria oficial del salón: `'timezone' => 'Europe/Madrid'` (CET/CEST automático).
   - Valores operativos por defecto del salón: `minutos_antelacion_reserva = 60`, `minutos_antelacion_cancelacion = 120`, `dias_max_antelacion_reserva = 30`, `mostrar_precio = false`.
   - Regla inicial de recordatorio: `recordatorio_inicial_minutos = 120`.
   - Seguridad y formato: `password_min_length = 8`, vigencias de tokens (`activacion => 72` horas; `recuperacion => 60`, `baja => 60`, `cambio_email => 60` minutos), prefijo telefónico por defecto `'+34'` y granularidad horaria fija `1` minuto (sin segundos).
3. **Las 11 tablas del esquema lógico (`citaya_er_logico.md`) y sus Modelos Eloquent base:**
   - Migraciones exactas para: `USUARIOS` (con `SoftDeletes`, `bloqueado` booleano independiente, `tutor_id` reflexivo `ON DELETE SET NULL`, y respaldo de unicidad de `email` y `telefono` entre activos `deleted_at IS NULL`), `SESIONES`, `TOKENS_ACCESO` (con `nuevo_email` nullable y `token` `UNIQUE` SHA-256), `CITAS` (con `precio_total DECIMAL(6,2)`, `sexo_contacto` nullable e índice compuesto `(fecha_hora_inicio, fecha_hora_fin, estado)`), `SERVICIOS` (con `SoftDeletes`), `CITAS_SERVICIOS` (`ON DELETE RESTRICT` en `servicio_id`), `CONFIGURACIONES`, `HORARIOS_SEMANALES`, `EXCEPCIONES_AGENDA`, `REGLAS_RECORDATORIOS` y `RECORDATORIOS_ENVIADOS` (`UNIQUE(cita_id, regla_recordatorio_id)`, `ON DELETE SET NULL` en `regla_recordatorio_id`).
   - Modelos Eloquent con sus relaciones, `$fillable`, `$hidden` (`password`, `remember_token`), `$casts` y el _scope_ transversal `Cita::scopeActivasVigentes()` (`estado = 'activa'` y `fecha_hora_fin > ahora` evaluado en `Europe/Madrid`, `FR-028`).
4. **`DatabaseSeeder` de instalación inicial (`FR-003`):**
   - Crea la cuenta única `rol = 'administradora'` (`estado = 'activo'`, `bloqueado = false`) leyendo sus datos iniciales desde `.env` (fallando con mensaje claro si faltan las variables en `.env`).
   - Crea la fila única de `CONFIGURACIONES` leyendo los valores por defecto de `config/citaya.php` y fijando `instalacion_completada = false`.
   - Crea la regla inicial en `REGLAS_RECORDATORIOS` (`minutos_antelacion = 120`, `activo = true`).
   - Deja `HORARIOS_SEMANALES` vacío.
5. **Laravel Fortify preinstalado y acotado (`RNF-01`):**
   - Instalar Fortify dejando habilitado **únicamente** el motor de autenticación (`login` / `logout`), deshabilitando expresamente `Features::registration()`, `Features::resetPasswords()` y `Features::emailVerification()`. _(Las vistas y reglas de `/login` y `/admin/primer-acceso` se implementan en el Sprint `03`)._
6. **Internacionalización `es-ES` y _layouts_ Blade base (`FR-001`, `FR-005`, `FR-006`, `RNF-04`):**
   - Archivos de traducción base en `lang/es/` y formato de importes en euros (`€`).
   - Tres _layouts_ Blade _responsive Mobile-First_ con Vite (CSS + JS modular por vista), diseñados inicialmente con **tonos neutros** (texto oscuro sobre fondo claro, bordes y sombreados en gris) y variables CSS base (*tokens* de color, tipografía y espaciado) preparadas para aplicar limpiamente el diseño visual final en el Sprint `22-diseno-visual`:
     1. `layouts/publico.blade.php` (_header_ común sin _sidebar_ y pie con enlace a `/privacidad`).
     2. `layouts/admin.blade.php` (_header_ común con _dropdown_ _"Mi cuenta"_ / _"Cerrar sesión"_ + _sidebar_ izquierdo colapsable con las 10 secciones del panel resaltando la ruta activa).
     3. `layouts/aislado.blade.php` (sin _sidebar_ ni enlaces a otras secciones, para `/admin/primer-acceso` y `/login` durante la instalación pendiente).

- **Verificación técnica:** Ejecución limpia de `php artisan migrate:fresh --seed` comprobando las 11 tablas, el registro inicial en `USUARIOS`, `CONFIGURACIONES` y `REGLAS_RECORDATORIOS`, y la compilación sin errores de los _assets_ con Vite.

---

# BLOQUE 1 — PRIORIDAD `MUST HAVE (M)` · PARTE ADMINISTRATIVA

---

## Sprint `03-admin-primer-acceso-y-login-base`

- **Rama Git:** `03-admin-primer-acceso-y-login-base`
- **Prioridad MoSCoW:** **M** (_Must have_)
- **URLs de navegador:** `/admin/primer-acceso`, `/admin` (redirección), `/login` _(modo instalación inicial + inicio/cierre de sesión estándar)_
- **Contratos fuente:**
  - [`rutas_privadas.md`](../03-endponts/rutas_privadas.md): Elementos comunes `/admin/*`, **Vista 0** (`/admin/primer-acceso`), Endpoints **`0`**, **`1`** y **`25`**.
  - [`rutas_publicas.md`](../03-endponts/rutas_publicas.md): Regla transversal `instalacion_completada = false`, Cabecera común, **Vista 2** (`/login`, alcance base), Endpoints **`2`**, **`9`** y **`10`**.
- **Requisitos `spec.md`:** `US1` (escenarios `1` y `2`), `FR-001`, `FR-003` (verificación), `FR-004`, `FR-005`, `FR-006`, `FR-007` _(alcance base de autenticación)_.
- **Dependencias previas:** Sprint `02-configuracion-entorno`.
- **Lógica compartida que inaugura:** Middleware global de bloqueo mientras `instalacion_completada = false`, middleware de restricción exclusiva `rol = 'administradora'`, sesiones persistidas en BD (`SESIONES`) + cookie _Recuérdame_ (`remember_token`) y navegación base de cabeceras/_sidebar_.
- **Alcance funcional:**
  - Bloqueo global mientras `instalacion_completada = false`: cualquier visitante sin sesión es redirigido a `/login` (campos siempre vacíos, sin recuperación ni enlaces públicos, aceptando únicamente a la administradora provisional).
  - Vista aislada `/admin/primer-acceso` (sin _sidebar_ ni enlace a `/admin/mi-cuenta`): exige nueva contraseña (`>= 8` caracteres, confirmación coincidente y distinta de la provisional), actualiza `instalacion_completada = true`, regenera la sesión, inhabilita permanentemente `/admin/primer-acceso` y redirige a `/admin/citas`.
  - Funcionamiento normal de `/login` (email, contraseña, _Recuérdame_, _rate limiting_, mensajes genéricos ante fallo y aviso específico si `pendiente_activacion`), `POST /logout`, protección de `/admin/*` y redirección `/admin` → `/admin/citas`.
  - Vistas contenedor mínimas provisionales en `/admin/citas` y `/` (con sus _layouts_ definitivos) para que las redirecciones post-login sean navegables sin `404` hasta los Sprints `09` y `12`.
- **Fuera de alcance en este sprint:** Modal _"¿Has olvidado tu contraseña?"_, flujos `/recuperacion/{token}` y botón/endpoint `POST /activacion/reenviar` (Sprint `11`), así como el contenido funcional de `/admin/citas`, `/`, `/privacidad`, `/mi-cuenta` y `/admin/mi-cuenta`.
- **Verificación en navegador:** Con la BD recién sembrada (`instalacion_completada = false`), abrir `/`, `/privacidad` o `/admin/citas` redirige a `/login` con campos vacíos y sin enlaces públicos; iniciar sesión con las credenciales provisionales lleva obligatoriamente a `/admin/primer-acceso` (sin _sidebar_) impidiendo visitar otras rutas ni repetir la clave provisional; al guardar una clave válida (`>= 8` caracteres), `instalacion_completada` pasa a `true`, redirige a `/admin/citas` mostrando el _header_ y _sidebar_ administrativos, `/admin/primer-acceso` queda permanentemente inaccesible y _Cerrar sesión_ cierra la sesión correctamente.

---

## Sprint `04-admin-configuracion`

- **Rama Git:** `04-admin-configuracion`
- **Prioridad MoSCoW:** **M** (_Must have_)
- **URLs de navegador:** `/admin/configuracion`
- **Contratos fuente ([`rutas_privadas.md`](../03-endponts/rutas_privadas.md)):** **Vista 8** (`/admin/configuracion`), Endpoints **`22`** (`GET /admin/configuracion`), **`49`** (`PUT /admin/configuracion`) y **`50`** (`POST /admin/configuracion/restaurar`).
- **Requisitos `spec.md`:** `US1` (escenario `6`), `FR-001`, `FR-002` (lectura de valores por defecto centralizados), `FR-006` (enlace activo en _sidebar_), `FR-027`.
- **Dependencias previas:** Sprint `03` (autenticación y acceso administrativo). **Cero dependencias de otras secciones funcionales.**
- **Lógica compartida que inaugura:** Lectura centralizada del registro único `CONFIGURACIONES`, patrón de formularios sin pérdida de datos ante error y patrón accesible de ventana modal de confirmación en español.
- **Alcance funcional:**
  - Vista única `/admin/configuracion` inicialmente en modo solo lectura con los 4 únicos parámetros editables aplicables a clientes (`minutos_antelacion_reserva = 60`, `minutos_antelacion_cancelacion = 120`, `dias_max_antelacion_reserva = 30`, `mostrar_precio = false`), sin mostrar ni editar `instalacion_completada` ni la zona horaria oficial.
  - Edición en la misma vista mediante botón _Editar_ → _Cancelar_ / _Guardar_ con validaciones estrictas (`>= 0` indicando `0 = sin antelación`, horizonte entre `1` y `365`, booleano `mostrar_precio`) y preservación de valores ante error.
  - Acción _Restaurar valores por defecto_ con ventana modal de confirmación detallando los valores centralizados (`60`, `120`, `30`, `false`) sin alterar jamás `instalacion_completada`.
- **Fuera de alcance en este sprint:** Aplicación de estos parámetros en la agenda pública `/` (Sprint `12`).
- **Verificación en navegador:** Entrar como administradora a `/admin/configuracion`, comprobar que inicia en modo solo lectura sin mostrar `instalacion_completada` ni zona horaria editable; pulsar _Editar_, probar validaciones (`0 = sin antelación`, rango `1..365`, errores sin perder datos), guardar cambios y finalmente pulsar _Restaurar valores por defecto_ verificando la modal con los valores `60`, `120`, `30`, `false` y comprobando que la aplicación sigue desbloqueada (`instalacion_completada = true`).

---

## Sprint `05-admin-servicios`

- **Rama Git:** `05-admin-servicios`
- **Prioridad MoSCoW:** **M** (_Must have_)
- **URLs de navegador:** `/admin/servicios`, `/admin/servicios/create`, `/admin/servicios/{servicio}`
- **Contratos fuente ([`rutas_privadas.md`](../03-endponts/rutas_privadas.md)):** **Vistas 5, 5.1 y 5.2**; Endpoints **`14`**, **`15`**, **`16`**, **`42`**, **`43`** y **`44`**.
- **Requisitos `spec.md`:** `US1` (escenario `5`), `FR-001`, `FR-006`, `FR-026` _(catálogo, edición con protección por sexo y confirmación por duración/precio, borrado lógico con protección de citas activas vigentes y formato histórico preparado)_, `FR-028`.
- **Dependencias previas:** Sprint `03` (y modelos `Servicio` / `Cita` del Sprint `02`). **Independiente del resto de URLs.**
- **Lógica compartida que inaugura:** Patrón JS reutilizable en navegador para búsqueda instantánea, ordenación ascendente/descendente por columnas con indicador visual y filtrado en tablas administrativas (sin paginación), más el formateador en `Servicio` para mostrar servicios eliminados como `<nombre> (eliminado en <fecha/hora>)` (consumido en `/admin/citas/{cita}` en el Sprint `09`).
- **Alcance funcional:**
  - Listado `/admin/servicios` de servicios activos (`deleted_at IS NULL`) ordenados por `nombre`, con columnas compactables (`nombre`, `sexo_aplicable`, `duracion_minutos`, `precio` en `€` y `descripcion`), buscador, ordenación, filtro por `sexo_aplicable` y acciones _Editar_ y _Borrar_.
  - Alta `/admin/servicios/create` validando `nombre` único entre activos (`LOWER(TRIM(nombre))`), `sexo_aplicable`, `duracion_minutos > 0` (precisión 1 min) y `precio >= 0`, sin resetear el formulario ante errores.
  - Edición `/admin/servicios/{servicio}` (`404` si está eliminado): bloquea cambios de `sexo_aplicable` incompatibles con cualquier cita activa vigente (evaluando `USUARIOS.sexo` o `CITAS.sexo_contacto`) detallando las citas afectadas sin otros avisos; superada esa validación, si cambia `duracion_minutos` y/o `precio`, informa y exige confirmación previa de que las citas previas conservarán su duración e importe total anteriores.
  - Borrado lógico (_Soft Delete_): bloqueado si el servicio forma parte de alguna cita activa vigente; en caso contrario aplica `deleted_at = NOW()` sin papelera ni restauración.
- **Fuera de alcance en este sprint:** Visualización del catálogo en vistas de citas (`/admin/citas*` en Sprint `09` y `/` en Sprint `12`).
- **Verificación en navegador:** Crear varios servicios (`hombre`, `mujer`, `ambos`) verificando precios en `€`, búsqueda, ordenación y filtro en `/admin/servicios`; comprobar que no permite nombres duplicados (ignorando mayúsculas y espacios extremos); editar duración/precio verificando el aviso y confirmación previa; borrar un servicio verificando su desaparición del catálogo (_soft delete_) y comprobar que permite volver a crear otro servicio con ese mismo nombre.

---

## Sprint `06-admin-horario-semanal`

- **Rama Git:** `06-admin-horario-semanal`
- **Prioridad MoSCoW:** **M** (_Must have_)
- **URLs de navegador:** `/admin/horario-semanal`, `/admin/horario-semanal/create`, `/admin/horario-semanal/{horarioSemanal}`
- **Contratos fuente ([`rutas_privadas.md`](../03-endponts/rutas_privadas.md)):** **Vistas 3, 3.1 y 3.2**; Endpoints **`8`**, **`9`**, **`10`**, **`36`**, **`37`** y **`38`**.
- **Requisitos `spec.md`:** `US1` (escenarios `3` y `4` en lo relativo a horario semanal), `FR-001`, `FR-002` (granularidad 1 min y `Europe/Madrid`), `FR-006`, `FR-024`, `FR-025`, `FR-028`.
- **Dependencias previas:** Sprint `03` (y tablas `HORARIOS_SEMANALES`, `EXCEPCIONES_AGENDA`, `CITAS` del Sprint `02`). **Independiente del resto de URLs.**
- **Lógica compartida que inaugura:** **Servicio de Disponibilidad Efectiva y Protección de Citas Vigentes** (`DisponibilidadService`: calcula para cualquier fecha o rango los tramos activos resultantes de `HORARIOS_SEMANALES` + `EXCEPCIONES_AGENDA` `apertura` − `cierre` en zona `Europe/Madrid`, y verifica si tras un cambio propuesto alguna cita activa vigente quedaría parcial o totalmente fuera de cobertura). Reutilizado en los Sprints `07`, `09` y `12`.
- **Alcance funcional:**
  - Plantilla visual `/admin/horario-semanal` de lunes a domingo (inicialmente vacía), con huecos inactivos clicables `+` hacia `/admin/horario-semanal/create` trasladando el día y los límites sugeridos por _query string_, y tramos activos clicables hacia `/admin/horario-semanal/{horarioSemanal}`.
  - Alta `/admin/horario-semanal/create`: tramos dentro de `00:00`–`23:59` con granularidad fija de 1 minuto (sin segundos), `hora_fin > hora_inicio` y sin solapamiento con otros tramos del mismo día, preservando datos ante errores.
  - Edición y borrado `/admin/horario-semanal/{horarioSemanal}`: mismas validaciones (excluyendo el propio tramo), confirmación modal al borrar y bloqueo estricto frente a cualquier cita activa vigente que quedaría sin cobertura efectiva tras recortar, desplazar o eliminar el tramo, detallando las citas afectadas.
- **Fuera de alcance en este sprint:** Pantallas CRUD de `/admin/excepciones-agenda*` (Sprint `07`) y agendas de citas (Sprints `09` y `12`).
- **Verificación en navegador:** Abrir `/admin/horario-semanal` comprobando que inicia vacía de lunes a domingo; pulsar `+` en un hueco inactivo para abrir `/admin/horario-semanal/create` con el día precargado, crear tramos de mañana y tarde con precisión de 1 minuto, comprobar que rechaza solapamientos y horas invertidas sin borrar el formulario, y editar/borrar un tramo desde `/admin/horario-semanal/{horarioSemanal}` con confirmación modal.

---

## Sprint `07-admin-excepciones-agenda`

- **Rama Git:** `07-admin-excepciones-agenda`
- **Prioridad MoSCoW:** **M** (_Must have_)
- **URLs de navegador:** `/admin/excepciones-agenda`, `/admin/excepciones-agenda/create`, `/admin/excepciones-agenda/{excepcionAgenda}`
- **Contratos fuente ([`rutas_privadas.md`](../03-endponts/rutas_privadas.md)):** **Vistas 4, 4.1 y 4.2**; Endpoints **`11`**, **`12`**, **`13`**, **`39`**, **`40`** y **`41`**.
- **Requisitos `spec.md`:** `US1` (escenarios `3` y `4` completos con excepciones), `FR-001`, `FR-002`, `FR-006`, `FR-024`, `FR-025`, `FR-028`.
- **Dependencias previas:** Sprint `06` (reutiliza el Servicio de Disponibilidad Efectiva y Protección de Citas Vigentes).
- **Lógica compartida que reutiliza:** `DisponibilidadService` (del Sprint `06`) y patrón JS de filtrado de tablas en navegador (del Sprint `05`).
- **Alcance funcional:**
  - Listado `/admin/excepciones-agenda` (tabla responsive sin paginación ordenada por `fecha_hora_inicio DESC`) mostrando `fecha_hora_inicio`, `fecha_hora_fin`, `tipo` (`apertura` / `cierre`) y `motivo` opcional, con filtro en navegador por `tipo`.
  - Alta `/admin/excepciones-agenda/create` y edición/borrado `/admin/excepciones-agenda/{excepcionAgenda}`: fechas/horas con granularidad fija de 1 minuto en `Europe/Madrid`, `fecha_hora_fin > fecha_hora_inicio`, sin solapamiento entre excepciones y confirmación modal al borrar.
  - Protección frente a citas activas vigentes: impide registrar o ampliar un `cierre` que afecte a citas activas vigentes, así como recortar o borrar una `apertura` excepcional necesaria para cubrir citas activas vigentes, listando las citas que deben anularse antes.
- **Fuera de alcance en este sprint:** Vistas de agenda de citas (`/admin/citas*` en Sprint `09` y `/` en Sprint `12`).
- **Verificación en navegador:** En `/admin/excepciones-agenda`, crear excepciones de tipo `apertura` y `cierre` con motivo opcional y precisión de 1 minuto; comprobar que se listan ordenadas por `fecha_hora_inicio DESC`, filtrar en navegador por `tipo` (`todas`, `apertura`, `cierre`), verificar que rechaza solapamientos entre excepciones y editar/borrar desde `/{excepcionAgenda}` con confirmación modal.

---

## Sprint `08-admin-clientes-base`

- **Rama Git:** `08-admin-clientes-base`
- **Prioridad MoSCoW:** **M** (_Must have_)
- **URLs de navegador:** `/admin/clientes`, `/admin/clientes/create`, `/admin/clientes/{usuario}` _(alcance `Must`: clientes titulares y bloqueo discreto)_
- **Contratos fuente ([`rutas_privadas.md`](../03-endponts/rutas_privadas.md)):** **Vistas 2, 2.1 y 2.2** _(en su alcance `Must` de clientes titulares)_; Endpoints **`5`**, **`6`**, **`7`**, **`33`**, **`34`** y **`35`**.
- **Requisitos `spec.md`:** `US2` (escenario `1` y titular sin correo de `2`), `US4` (escenario `5` en `/admin/clientes`: bloqueo/desbloqueo con confirmación y doble confirmación), `US6` (escenario `2` en `/admin/clientes/{usuario}`: bloqueo de cambio de `sexo` ante citas activas vigentes incompatibles), `FR-001`, `FR-002`, `FR-006`, `FR-010`, `FR-011` _(búsqueda, ordenación y filtros base)_, `FR-012` _(titulares)_, `FR-013`, `FR-014`, `FR-020`.
- **Correos que inaugura:** **Plantilla n.º 2** (_Activación inicial de cuenta y creación de contraseña_ con enlace `/activacion/{token}`, vigencia `72 h`).
- **Dependencias previas:** Sprint `03` (y modelos `Usuario`, `TokenAcceso`, `Cita` del Sprint `02`). **Independiente de horarios y servicios.**
- **Lógica compartida que inaugura:**
  1. **Normalizador de teléfonos a E.164 (`+34` por defecto) y validador de unicidad activa (`deleted_at IS NULL`)** (reutilizado en Sprints `09, 15, 16, 17, 19`).
  2. **Servicio de `TOKENS_ACCESO` (hash SHA-256)** para emisión, renovación y consumo de enlaces de un solo uso (reutilizado en Sprints `11, 13, 15, 16, 19`).
  3. **Validador compartido de compatibilidad de cambio de `sexo`** frente a citas activas vigentes (reutilizado en Sprint `17`).
- **Alcance funcional:**
  - Listado `/admin/clientes` de usuarios con `rol = 'cliente'` y `deleted_at IS NULL` (los dados de baja nunca aparecen ni son accesibles por URL en `/{usuario}`, devolviendo `404`), con columnas compactables (`id`, `nombre`, `email`, `teléfono`, `sexo`, `estado`, `bloqueado`, `notas`), buscador instantáneo, ordenación por columnas, filtros independientes por `estado` y `bloqueado`, y acciones _Editar_ y _Bloquear/Desbloquear_ (sin borrado de usuarios).
  - Bloqueo discreto (`PATCH /admin/clientes/{usuario}/bloqueo`): alterna `USUARIOS.bloqueado` sin modificar `estado` ni notificar al cliente, con confirmación modal al bloquear, doble confirmación modal al desbloquear y resaltado visual de bloqueados.
  - Alta `/admin/clientes/create` de titulares: aviso explícito de campos visibles/editables por el cliente en `/mi-cuenta` frente a campos privados; `nombre` y `sexo` obligatorios, `email` y `telefono` E.164 opcionales y únicos entre `deleted_at IS NULL`, y `notas`. Con email nace en `pendiente_activacion` con token SHA-256 (`72 h`) y envío de Plantilla n.º 2 (`/activacion/{token}`); sin email nace en `sin_acceso` con advertencia clara.
  - Edición base `/admin/clientes/{usuario}`: muestra aviso de visibilidad y campos de solo lectura (`id`, `rol`, `estado`, `bloqueado`, `fecha_hora_registro`, `fecha_hora_consentimiento`; nunca `password` ni `remember_token`); permite editar `nombre`, `telefono`, `sexo` (bloqueado ante citas activas vigentes incompatibles) y `notas`, así como asignar `email` por primera vez a un titular en `sin_acceso` sin contraseña previa (pasando a `pendiente_activacion` con Plantilla n.º 2; si el titular ya tiene email asignado, permanece en solo lectura hasta el Sprint `15`).
- **Fuera de alcance en este sprint:** Perfiles dependientes (`tutor_id`) y acordeón jerárquico, vaciado o cambio/reasignación de email existente con Plantilla n.º 3 (Sprint `15`), y la vista pública `/activacion/{token}` (Sprint `11`).
- **Verificación en navegador:** Dar de alta en `/admin/clientes/create` un cliente titular con email (comprobando en Mailpit el envío de la Plantilla n.º 2 en español con enlace `/activacion/{token}` y estado `pendiente_activacion`) y otro sin email (comprobando advertencia y estado `sin_acceso`); verificar normalización `+34` y rechazo de email/teléfono duplicados; probar buscador, ordenación y filtros (`estado` y `bloqueado`) en `/admin/clientes`; editar datos en `/{usuario}` (incluyendo asignar email por primera vez a un titular `sin_acceso` sin contraseña previa) y bloquear/desbloquear un cliente verificando confirmación simple al bloquear y doble confirmación al desbloquear.

---

## Sprint `09-admin-citas`

- **Rama Git:** `09-admin-citas`
- **Prioridad MoSCoW:** **M** (_Must have_)
- **URLs de navegador:** `/admin/citas`, `/admin/citas/create`, `/admin/citas/{cita}` _(sustituyendo la vista contenedor provisional del Sprint `03`)_
- **Contratos fuente ([`rutas_privadas.md`](../03-endponts/rutas_privadas.md)):** **Vistas 1 (`1.A` y `1.B`), 1.1 y 1.2** _(en su alcance `Must`: agenda semanal, alta con cliente titular o sin cuenta, detalle con reglas RGPD/servicios eliminados, edición de `notas` y anulación)_; Endpoints **`2`**, **`3`**, **`4`**, **`28`**, **`29`**, **`31`** _(edición de `notas`)_ y **`32`**.
- **Requisitos `spec.md`:** `US4` (escenario `1`, cita sin cuenta de `2` sin modal post-cita, y escenario `3` salvo selector de `incidencia`), `US5` (escenario `2`: recordatorio programado base activo de `120 min`), `FR-001`, `FR-002`, `FR-006`, `FR-010`, `FR-023` _(reglas `"Cuenta dada de baja"` vs. `"Usuario borrado"` en `/admin/citas/{cita}`)_, `FR-026` _(formato de servicio eliminado en citas no activas)_, `FR-028`, `FR-032`, `FR-033`, `FR-034`, `FR-035` _(salvo modal alta rápida)_, `FR-036` _(solo `notas`)_, `FR-038`.
- **Correos y Scheduler que inaugura:**
  - **Plantilla n.º 5** (_Confirmación de cita concertada_, con variante de aviso para `email_contacto` sin cuenta).
  - **Plantilla n.º 6** (_Cancelación de cita_, con `motivo_cancelacion` o texto por defecto).
  - **Plantilla n.º 1 + Comando programado (Scheduler/Cron) de recordatorios** (`FR-038`: evalúa reglas activas en `REGLAS_RECORDATORIOS` —la regla base de `120 min`—, omite si `fecha_hora_inicio - fecha_hora_creacion <= minutos_antelacion` o si el usuario tiene `deleted_at IS NOT NULL`, y registra en `RECORDATORIOS_ENVIADOS`).
- **Dependencias previas:** Sprints `05` (servicios), `06` y `07` (disponibilidad efectiva) y `08` (clientes y E.164).
- **Lógica compartida que inaugura:** Servicio transaccional de creación/cancelación de citas y control de concurrencia (`409`), más la lógica JS de pintado de agenda semanal y cálculo en navegador de subintervalos libres según `duracion_total` (reutilizable en la agenda pública `/` en el Sprint `12`).
- **Alcance funcional:**
  - Agenda semanal `/admin/citas`: tramos efectivos y únicamente citas en `estado = 'activa'` (pasadas o futuras, clicables hacia `/admin/citas/{cita}`; nunca citas `canceladas`); navegación libre sin horizonte máximo ni límite de citas simultáneas; buscadores precargados en navegador (selector de `sexo` + tabla buscador de clientes con _badge_ único y bloqueo hasta borrarlo + tabla buscador de servicios compatibles con múltiples _badges_ y confirmación al cambiar `sexo` con servicios incompatibles conservando los de `ambos`).
  - Alta `/admin/citas/create`: servicios en modo solo lectura (botón _Cancelar_ vuelve a `/admin/citas` conservando selección), ajuste de `fecha_hora_inicio` en saltos de 1 minuto dentro del tramo libre, cambio de cliente (solo si ningún servicio es incompatible) o cita sin cuenta (`sexo_contacto` obligatorio + `nombre_contacto`, `telefono_contacto` E.164 sin unicidad y `email_contacto` opcionales) y `notas`; validación transaccional en `Europe/Madrid`, congelación de `precio_total`, `creada_por = 'administradora'`, gestión de colisión `409` conservando la selección y envío de Plantilla n.º 5.
  - Detalle `/admin/citas/{cita}`: consulta completa sin edición de fecha/hora, precio ni servicios; privacidad RGPD (`"Cuenta dada de baja"` en activas vigentes vs. `"Usuario borrado"` en finalizadas/canceladas) y servicios eliminados como `<nombre> (eliminado en <fecha/hora>)`; edición de `notas` y anulación manual con modal y `motivo_cancelacion` opcional únicamente si `estado = 'activa'` y `fecha_hora_inicio > NOW()`, enviando Plantilla n.º 6.
  - Envío desatendido de recordatorios programados (`FR-038`, Plantilla n.º 1) iterando dinámicamente sobre todas las reglas activas de `REGLAS_RECORDATORIOS` (inicialmente `120 min`).
- **Fuera de alcance en este sprint:** Modal opcional post-cita de alta rápida (Sprint `19`), edición de `incidencia` en `/admin/citas/{cita}` y `/admin/incidencias` (Sprint `14`), y selección de dependientes `tutor_id` en el buscador (Sprint `15`).
- **Verificación en navegador:** Navegar en `/admin/citas` a semanas pasadas y lejanas verificando los tramos efectivos; seleccionar cliente (viendo `sexo` autorrellenado en solo lectura) o `sexo` manual, buscar/añadir _badges_ de servicios compatibles, probar el aviso al cambiar `sexo` con servicios incompatibles, pulsar un hueco verde seleccionable para ir a `/admin/citas/create`, ajustar el minuto de inicio, confirmar citas con cliente registrado (incluso dos citas activas al mismo cliente) y citas sin cuenta (con `sexo_contacto` y datos de contacto, verificando Plantilla n.º 5 en Mailpit); abrir `/admin/citas/{cita}` para guardar `notas` y anular una cita futura verificando que libera el hueco en `/admin/citas` y envía la Plantilla n.º 6.

---

# BLOQUE 2 — PRIORIDAD `MUST HAVE (M)` · PARTE PÚBLICA Y RGPD BASE

---

## Sprint `10-publico-privacidad`

- **Rama Git:** `10-publico-privacidad`
- **Prioridad MoSCoW:** **M** (_Must have_)
- **URLs de navegador:** `/privacidad`
- **Contratos fuente ([`rutas_publicas.md`](../03-endponts/rutas_publicas.md)):** **Vista 6** (`/privacidad`), Endpoint **`6`** (`GET /privacidad`).
- **Requisitos `spec.md`:** `FR-001`, `FR-004` (bloqueada solo si `instalacion_completada = false`), `FR-005` (cabecera común pública adaptada a visitante anónimo o usuario autenticado), `FR-023` (`/privacidad` permanentemente accesible), `RNF-03`.
- **Dependencias previas:** Sprint `03`. **Va antes del Sprint `11`** porque `/login` y `/activacion/{token}` enlazan obligatoriamente a `/privacidad` en nueva pestaña.
- **Alcance funcional:**
  - Página pública `/privacidad` accesible con o sin sesión activa una vez completada la instalación inicial, usando la cabecera común pública.
  - Cláusula informativa completa por capas en español de España (gestionada mediante archivos de traducciones `lang/es/`) conforme al RGPD (UE 2016/679) y LOPDGDD (3/2018): responsable (Peluquería Davinia), finalidad, base legitimadora, menores vía tutor (art. 7 LOPDGDD), bloqueo legal de 4–5 años tras baja (art. 32 LOPDGDD) y ejercicio de derechos.
  - Activación de los enlaces permanentes a `/privacidad` en el pie público y en `/login` (`target="_blank" rel="noopener noreferrer"`).
- **Fuera de alcance en este sprint:** Flujos de activación, recuperación y baja RGPD (Sprints `11` y `13`).
- **Verificación en navegador:** Acceder a `/privacidad` tanto sin sesión iniciada (viendo en el _header_ el icono de acceso a `/login`) como con sesión iniciada, comprobando la cláusula informativa completa por capas en español y verificando desde `/login` que el enlace abre `/privacidad` en pestaña nueva sin perder lo escrito en el formulario.

---

## Sprint `11-publico-activacion-y-recuperacion`

- **Rama Git:** `11-publico-activacion-y-recuperacion`
- **Prioridad MoSCoW:** **M** (_Must have_)
- **URLs de navegador:** `/activacion/{token}`, `/recuperacion/{token}` y finalización de `/login` _(reenvío de activación + modal "¿Has olvidado tu contraseña?")_
- **Contratos fuente ([`rutas_publicas.md`](../03-endponts/rutas_publicas.md)):** **Vista 2** _(completando reenvío y recuperación)_, **Vista 3** _(flujo de activación inicial `password IS NULL` y pantalla de error/reenvío)_ y **Vista 4** (`/recuperacion/{token}`); Endpoints **`3`**, **`4`**, **`11`** _(rama `password IS NULL`)_, **`12`** _(rama `password IS NULL`)_, **`13`** y **`14`**.
- **Requisitos `spec.md`:** `US2` (escenarios `3`, `4` y `5`), `Edge Cases` (_Enlaces de correo abiertos por escáneres automáticos o caducados_), `FR-001`, `FR-002`, `FR-007` _(completo)_, `FR-008`, `FR-009`, `RNF-02`.
- **Correos que inaugura / reutiliza:** Inaugura **Plantilla n.º 4** (_Recuperación / restablecimiento de contraseña_, vigencia `60 min`) y reutiliza **Plantilla n.º 2** (del Sprint `08`) en el reenvío de activación.
- **Dependencias previas:** Sprints `03` (`/login`), `08` (`TokenAccesoService`, alta de clientes y Plantilla n.º 2) y `10` (`/privacidad`).
- **Alcance funcional:**
  - Enlaces de un solo uso seguros (`FR-009`): acceso exclusivo sin sesión (`guest`), `GET` nunca muta estado ni consume el token, consumo atómico en `POST` con CSRF y borrado físico del token; pantallas de error amigables con opción de reenvío ante enlaces inválidos o caducados.
  - Activación inicial `/activacion/{token}` (`password IS NULL`): solicita contraseña (`>= 8` caracteres), confirmación y aceptación obligatoria de `/privacidad` (nueva pestaña); guarda hash, pasa a `estado = 'activo'`, registra `fecha_hora_consentimiento = NOW()`, inicia sesión automáticamente y redirige a `/`.
  - Reenvío de activación (`POST /activacion/reenviar`): invocable desde el aviso de cuenta `pendiente_activacion` en `/login` y desde la pantalla de error de `/activacion/{token}`, con _rate limiting_ y respuesta neutra anti-enumeración.
  - Recuperación de contraseña (`POST /recuperacion/solicitar` desde modal en `/login` → `/recuperacion/{token}`, `60 min`): válida para cualquier cuenta activa no eliminada (cliente —bloqueado o no— o administradora), respuesta neutra y _rate limiting_; al guardar la nueva clave invalida todas las sesiones activas y `remember_token`, elimina el token y redirige a `/login` sin auto-login.
- **Fuera de alcance en este sprint:** Variante de reactivación sin contraseña en `/activacion/{token}` para `password IS NOT NULL` y Plantilla n.º 3 (Sprint `15`), `/cuenta/cambio-email/{token}` (Sprint `16`) y `/cuenta/baja/{token}` (Sprint `13`).
- **Verificación en navegador:** Tomar el enlace `/activacion/{token}` enviado en Mailpit al crear un cliente en `/admin/clientes/create`, comprobar que abrirlo por `GET` no consume el token, completar contraseña (`>= 8` caracteres) y casilla obligatoria de `/privacidad` verificando el auto-login hacia `/` y registro de `fecha_hora_consentimiento`; probar un token caducado/inválido y el reenvío desde la pantalla de error y desde `/login` (con cliente `pendiente_activacion`); probar _"¿Has olvidado tu contraseña?"_ en `/login` comprobando mensaje neutro, correo n.º 4 en Mailpit, restablecimiento en `/recuperacion/{token}`, cierre de sesiones previas y redirección a `/login` sin auto-login.

---

## Sprint `12-publico-agenda-reservas`

- **Rama Git:** `12-publico-agenda-reservas`
- **Prioridad MoSCoW:** **M** (_Must have_)
- **URLs de navegador:** `/` _(sustituyendo la vista contenedor provisional del Sprint `03` para cubrir el flujo completo de reserva y anulación del cliente titular)_
- **Contratos fuente ([`rutas_publicas.md`](../03-endponts/rutas_publicas.md)):** **Vista 1** (apartados `1.1`, `1.2`, `1.3`, `1.4` y `1.5` operando sobre el propio cliente titular autenticado); Endpoints **`1`** (`GET /`), **`16`** (`GET /agenda/citas-semana`), **`17`** (`POST /citas` para el titular) y **`18`** (`POST /citas/{cita}/cancelar` para el titular).
- **Requisitos `spec.md`:** `US3` (escenarios `1` a `5` para el cliente titular), `US4` (escenario `5` completo en `/`: comportamiento discreto para cliente con `bloqueado = true`), `Edge Cases` (_Reserva dentro del margen de cancelación_, _Cita actualmente en curso_, _Horizonte máximo a mitad de semana_), `FR-001`, `FR-002`, `FR-005`, `FR-018`, `FR-028`, `FR-029`, `FR-030` _(criterio de resumen cronológico de todas las citas activas vigentes del perfil hasta quedar `0`)_, `FR-031`, `FR-032`, `FR-033`, `FR-034`.
- **Correos que reutiliza:** Plantillas **n.º 5** (confirmación al cliente) y **n.º 6** (cancelación al cliente) del Sprint `09`.
- **Dependencias previas:** Sprints `04` (`CONFIGURACIONES`), `05` (`SERVICIOS`), `06`–`07` (`DisponibilidadService`), `09` (`CitaService`, motor JS de agenda y Plantillas n.º 5/6) y `11` (clientes activos con sesión).
- **Alcance funcional:**
  - Visitante no autenticado (`1.1`): agenda vacía con aviso superpuesto hacia `/login` y enlace a `/privacidad`.
  - Privacidad estricta (`FR-018`, `FR-029`, `FR-031`): cero exposición de campos administrativos y remisión exclusiva de intervalos opacos `{fecha_hora_inicio, fecha_hora_fin}` para citas de terceros.
  - Cliente titular con `bloqueado = true` (`1.2`): secreto absoluto del bloqueo; muestra resumen recordatorio si tiene citas activas vigentes (pudiendo anular en plazo) o aviso cortés de pedir cita por teléfono o WhatsApp si tiene `0` citas activas vigentes.
  - Cliente titular con una o varias citas activas vigentes (`1.3`): oculta la agenda hasta quedar `0` citas activas vigentes y muestra el resumen cronológico completo con acción individual de anulación en modal (sujeta a `fecha_hora_inicio > NOW()` y `minutos_antelacion_cancelacion`, con `motivo_cancelacion` opcional y correo n.º 6).
  - Cliente titular activo, no bloqueado y con `0` citas activas vigentes (`1.4`): agenda semanal acotada entre la semana actual y la semana que contiene `hoy + dias_max_antelacion_reserva` (hasta las `23:59` en `Europe/Madrid`); buscador inferior de servicios precargados compatibles por `sexo` (respetando `mostrar_precio` con aviso de valores aproximados); cálculo visual en navegador de huecos donde cabe `duracion_total` cumpliendo `minutos_antelacion_reserva`; modal de confirmación sin bloqueo previo en BD con ajuste de 1 en 1 minuto, advertencia explícita si no será cancelable online (`< minutos_antelacion_cancelacion`), revalidación transaccional en servidor (límite 1 cita activa vigente, conflicto `409` conservando servicios) y envío de correo n.º 5.
- **Fuera de alcance en este sprint:** Selector superior de pestañas para perfiles dependientes (`usuario_objetivo_id`) y correos n.º 9 y n.º 10 de aviso a la administradora (Sprint `18`).
- **Verificación en navegador:** Visitar `/` sin sesión (agenda vacía con aviso a `/login` y `/privacidad`); iniciar sesión como cliente activo no bloqueado, comprobar límites de navegación semanal, verificar que citas ajenas solo pintan bloques opacos sin datos personales, buscar servicios compatibles por su `sexo` (comprobando `mostrar_precio`), abrir modal en un hueco verde seleccionable, ajustar inicio al minuto (comprobando advertencia si falta menos de `minutos_antelacion_cancelacion`), confirmar reserva pasando al resumen recordatorio, probar anulación dentro y fuera de plazo, y bloquear al cliente desde `/admin/clientes` verificando en `/` el aviso cortés sin mencionar jamás el bloqueo.

---

## Sprint `13-publico-baja-rgpd-base`

- **Rama Git:** `13-publico-baja-rgpd-base`
- **Prioridad MoSCoW:** **M** (_Must have_ — **cierra el 100 % del alcance imprescindible `Must` del MVP**)
- **URLs de navegador:** `/cuenta/baja/{token}` y vista inicial base de `/mi-cuenta` _(consulta de los datos permitidos del titular y sección "Darme de baja" con doble confirmación modal)_
- **Contratos fuente ([`rutas_publicas.md`](../03-endponts/rutas_publicas.md)):** **Vista 5** (`/cuenta/baja/{token}`) y **Vista 7** (`/mi-cuenta` en alcance base `Must`: visualización de datos propios permitidos y solicitud de baja RGPD); Endpoints **`5`** (`GET /cuenta/baja/{token}`), **`7`** (`GET /mi-cuenta` base), **`22`** (`POST /cuenta/baja/solicitar`) y **`23`** (`POST /cuenta/baja/{token}` para el titular).
- **Requisitos `spec.md`:** `US6` (escenario `5` aplicado al cliente titular), `Edge Cases` (_Reutilización de correo o teléfono tras baja RGPD_, _Enlaces de correo abiertos por escáneres_), `FR-001`, `FR-002`, `FR-005`, `FR-009`, `FR-018` _(visibilidad estricta en `/mi-cuenta`)_, `FR-022`, `FR-023`.
- **Correos que inaugura:**
  - **Plantilla n.º 7** (_Solicitud de baja definitiva RGPD con enlace `/cuenta/baja/{token}`_, vigencia `60 min`).
  - **Plantilla n.º 8** (_Confirmación final de baja y bloqueo legal RGPD — art. 32 LOPDGDD_).
- **Dependencias previas:** Sprints `08` (`TokenAccesoService`), `09` (visualización de bajas en `/admin/citas/{cita}` y exclusión en recordatorios), `11` y `12`.
- **Alcance funcional:**
  - Vista base `/mi-cuenta` (exclusiva para clientes titulares activos, bloqueados o no): muestra únicamente `nombre`, `email`, `telefono` y `sexo` (sin ningún campo interno) e incluye al final la sección _"Darme de baja"_ (inexistente para la administradora).
  - Solicitud `POST /cuenta/baja/solicitar` con doble confirmación modal (mínimo dos pasos), _rate limiting_, token SHA-256 (`tipo = 'baja'`, `60 min`) y envío de Plantilla n.º 7 sin cerrar todavía la sesión.
  - Pantalla `/cuenta/baja/{token}` (accesible con o sin sesión abierta; `GET` sin mutar estado): recuerda irreversibilidad, bloqueo legal de 4–5 años (art. 32 LOPDGDD) y, si hay citas activas vigentes, que no se cancelan automáticamente; pantalla amigable si caducó.
  - Confirmación `POST /cuenta/baja/{token}`: aplica borrado lógico (`deleted_at = NOW()`) conservando intacto `bloqueado`, anula `remember_token`, cierra todas las sesiones activas, elimina todos los tokens pendientes, libera email y teléfono para futuros registros activos sin alterar la fila bloqueada, mantiene sin cancelar las citas activas vigentes (sin recordatorios), envía Plantilla n.º 8 y redirige a `/` sin sesión.
- **Fuera de alcance en este sprint:** Edición de perfil, cambio diferido de email, cambio de contraseña, pestañas de dependientes, baja en cascada de dependientes y correo n.º 11 a la administradora (Sprint `17`).
- **Verificación en navegador:** Iniciar sesión como cliente titular (con una cita pasada y una cita activa vigente), pulsar _"Mi cuenta"_ en el _header_ para abrir `/mi-cuenta` (comprobando que solo muestra `nombre`, `email`, `telefono` y `sexo`, sin campos internos), pulsar _"Darme de baja"_, superar la doble confirmación modal, abrir el enlace `/cuenta/baja/{token}` recibido en Mailpit, confirmar la baja definitiva y verificar: cierre de sesión, correo final n.º 8 recibido, desaparición en `/admin/clientes`, cita activa vigente mostrada en `/admin/citas/{cita}` como _"Cuenta dada de baja"_, cita pasada anonimizada como `"Usuario borrado"`, y posibilidad de registrar un nuevo cliente en `/admin/clientes/create` reutilizando ese mismo correo y teléfono.

---

# BLOQUE 3 — PRIORIDAD `SHOULD HAVE (S)` · ADMIN PRIMERO → PÚBLICO DESPUÉS

---

## Sprint `14-admin-incidencias`

- **Rama Git:** `14-admin-incidencias`
- **Prioridad MoSCoW:** **S** (_Should have_)
- **URLs de navegador:** `/admin/incidencias` y ampliación del campo `incidencia` en `/admin/citas/{cita}`
- **Contratos fuente ([`rutas_privadas.md`](../03-endponts/rutas_privadas.md)):** **Vista 9** (`/admin/incidencias`) y **Vista 1.2** _(habilitando edición de `incidencia` y retorno `?origen=incidencias`)_; Endpoint **`23`** (`GET /admin/incidencias`) y Endpoint **`31`** (`PUT /admin/citas/{cita}` completo con `incidencia`).
- **Requisitos `spec.md`:** `Clarifications` (_consulta de citas canceladas y restricción de incidencias_), `US4` (escenario `3` completo con incidencias y escenario `4` completo), `Edge Cases` (_Cita actualmente en curso_), `FR-001`, `FR-006`, `FR-023` _(anonimización `"Usuario borrado"` en `/admin/incidencias`)_, `FR-036`.
- **Dependencias previas:** Sprints `09` (`/admin/citas/{cita}`) y `13` (baja RGPD para verificar clientes borrados).
- **Alcance funcional:**
  - Edición de `incidencia` (`inasistencia`, `retraso` o nula) en `/admin/citas/{cita}` únicamente cuando `estado = 'activa'` y `fecha_hora_inicio <= NOW()` (rechazada en citas futuras no iniciadas y en citas canceladas), respetando el retorno `?origen=incidencias`.
  - Listado `/admin/incidencias` (sin paginación) unificando citas con `incidencia IS NOT NULL` y citas con `estado = 'cancelada'` (estilo más tenue y etiqueta `Cancelada`), clicables hacia `/admin/citas/{cita}`.
  - Columnas compactables (fecha/hora, `id`, nombre, email, teléfono y tipo), ordenación asc/desc por fecha/hora (defecto descendente) y campos únicos del cliente, filtros por tipo (`inasistencia`, `retraso`, `cancelada`) y por `id`/`email`/`teléfono` con contador dinámico exacto de resultados filtrados.
  - Tratamiento de `"Sin cuenta"` (con datos de contacto opcionales de la cita) y `"Usuario borrado"` (computa en filtro por tipo pero nunca filtrable por cliente, ocultando datos personales desde servidor).
- **Fuera de alcance en este sprint:** Filtros avanzados por autoría de cancelación (`cancelada_por`) o por cancelaciones tardías (_Won't have_).
- **Verificación en navegador:** Abrir en `/admin/citas/{cita}` una cita futura (comprobando que `incidencia` no es editable), una cita cancelada (comprobando que `incidencia` nunca es editable) y una cita activa ya iniciada o pasada (etiquetándola como `inasistencia` o `retraso`); entrar a `/admin/incidencias`, verificar que muestra tanto incidencias como citas `canceladas`, clicar hacia `/admin/citas/{cita}?origen=incidencias` y volver, ordenar por fecha y campos únicos del cliente, filtrar por tipo y por `id`/`email`/`teléfono` verificando el contador dinámico exacto y los casos `"Sin cuenta"` y `"Usuario borrado"`.

---

## Sprint `15-admin-dependientes-y-ciclo-email`

- **Rama Git:** `15-admin-dependientes-y-ciclo-email`
- **Prioridad MoSCoW:** **S** (_Should have_)
- **URLs de navegador:** Ampliación completa de `/admin/clientes`, `/admin/clientes/create`, `/admin/clientes/{usuario}`, `/admin/citas`, `/admin/citas/create` y `/activacion/{token}` _(variante de reactivación)_
- **Contratos fuente:**
  - [`rutas_privadas.md`](../03-endponts/rutas_privadas.md): **Vistas 2, 2.1, 2.2, 1.B y 1.1** completas; Endpoints **`2`**, **`3`**, **`5`**, **`6`**, **`7`**, **`29`**, **`32`**, **`33`** y **`34`** completos.
  - [`rutas_publicas.md`](../03-endponts/rutas_publicas.md): **Vista 3** (`/activacion/{token}`, rama `USUARIOS.password IS NOT NULL`); Endpoints **`3`**, **`11`** y **`12`** completos.
- **Requisitos `spec.md`:** `Clarifications` (_Plantilla n.º 3_), `US2` (escenario `2` completo), `US4` (escenario `1` completo con árbol jerárquico), `US6` (escenario `4` completo), `Edge Cases` (_Independización de un menor que pasa a adulto_), `FR-001`, `FR-009`, `FR-011`, `FR-012`, `FR-013`, `FR-015`, `FR-016`, `FR-017`, `FR-035` _(dependientes en `/admin/citas`)_, `FR-038` _(correo del tutor en recordatorios de dependientes)_.
- **Correos que inaugura / adapta:** Inaugura **Plantilla n.º 3 — variante A** (_Confirmación de nuevo correo y reactivación de cuenta_ vía `/activacion/{token}` a `72 h`), y adapta **Plantillas n.º 1, n.º 5 y n.º 6** para enviar las notificaciones de citas de dependientes al correo de su tutor no eliminado indicando claramente para quién es la cita.
- **Dependencias previas:** Sprints `08`, `09` y `11`.
- **Alcance funcional:**
  - Gestión de perfiles dependientes (`tutor_id`) en `/admin/clientes*`: alta vinculada en un solo nivel a un titular elegible (`sin_acceso`, `bloqueado = false`, sin email ni teléfono propios), visualización jerárquica en árbol/acordeón desplegado por defecto devolviendo el árbol familiar completo en las búsquedas, listado de dependientes en la ficha del titular, independización conservando historial (y enviando Plantilla n.º 2 si se le añade email) y vinculación a tutor únicamente para fichas `sin_acceso` sin email, teléfono, dependientes, contraseña previa ni bloqueo.
  - Soporte de dependientes en `/admin/citas` y `/admin/citas/create`: buscador jerárquico acordeón _tutor + dependientes_ (incorporando solo el _badge_ del cliente seleccionado con indicación de su tutor), contacto del tutor en solo lectura en `/create` y envío de confirmaciones, cancelaciones y recordatorios al tutor.
  - Ciclo avanzado de `email` en titulares desde `/admin/clientes/{usuario}` (`FR-015`, `FR-016`): vaciar `email` pasa a `sin_acceso` cerrando sesiones/tokens pero conservando `password`, `fecha_hora_consentimiento` y `bloqueado`; añadir o cambiar `email` actualiza `USUARIOS.email`, cierra sesiones, pasa a `pendiente_activacion` conservando `bloqueado` y envía Plantilla n.º 2 (`password IS NULL`) o Plantilla n.º 3 (`password IS NOT NULL`, igual en `POST /activacion/reenviar`).
  - Rama de reactivación en `/activacion/{token}` cuando `password IS NOT NULL`: pantalla con un único botón de confirmación (sin contraseña ni casilla RGPD) que vuelve a `estado = 'activo'` conservando credenciales/consentimiento/bloqueo y redirige a `/login` sin auto-login.
- **Fuera de alcance en este sprint:** Cambio diferido del propio correo en `/admin/mi-cuenta` y `/mi-cuenta` (Sprints `16` y `17`), pestañas públicas de dependientes (Sprints `17` y `18`) y modal de alta rápida en `/admin/citas` (Sprint `19`).
- **Verificación en navegador:** Crear en `/admin/clientes/create` un dependiente vinculado a un tutor titular, comprobar el árbol acordeón indentado en `/admin/clientes` y en el buscador de `/admin/citas` (devolviendo el árbol completo al buscar tutor o hijo), agendar una cita al dependiente verificando que el correo n.º 5 llega al tutor indicando el nombre del dependiente; en `/admin/clientes/{usuario}`, vaciar el email de un titular ya activado y bloqueado (comprobando que pasa a `sin_acceso` cerrando su sesión pero conservando `bloqueado` y contraseña), reasignarle un nuevo email (comprobando envío de Plantilla n.º 3 y reactivación en `/activacion/{token}` con un solo botón hacia `/login` sin pedir contraseña ni RGPD), e independizar al dependiente quitándole el tutor y asignándole email propio.

---

## Sprint `16-admin-mi-cuenta-y-cambio-email`

- **Rama Git:** `16-admin-mi-cuenta-y-cambio-email`
- **Prioridad MoSCoW:** **S** (_Should have_)
- **URLs de navegador:** `/admin/mi-cuenta` y `/cuenta/cambio-email/{token}` _(ruta pública transversal compartida por administradora y clientes)_
- **Contratos fuente:**
  - [`rutas_privadas.md`](../03-endponts/rutas_privadas.md): **Vista 10** (`/admin/mi-cuenta`); Endpoints **`24`** (`GET /admin/mi-cuenta`), **`26`** (`PUT /admin/mi-cuenta`) y **`27`** (`PUT /admin/mi-cuenta/password`).
  - [`rutas_publicas.md`](../03-endponts/rutas_publicas.md): **Vista 8** (`/cuenta/cambio-email/{token}`); Endpoints **`8`** (`GET /cuenta/cambio-email/{token}`) y **`15`** (`POST /cuenta/cambio-email/{token}`).
- **Requisitos `spec.md`:** `US6` (escenario `1` para administradora y escenario `3` para cambio diferido del propio correo), `Edge Cases` (_Errata al cambiar el propio correo_), `FR-001`, `FR-002`, `FR-006`, `FR-009`, `FR-010`, `FR-019`, `FR-021`.
- **Correos que completa:** **Plantilla n.º 3 — variante B** (_Confirmación diferida de cambio del propio correo_ con enlace `/cuenta/cambio-email/{token}`, vigencia `60 min`).
- **Dependencias previas:** Sprints `03`, `08` (`TelefonoService`, `TokenAccesoService`) y `15` (Plantilla n.º 3).
- **Lógica compartida que inaugura:** Acción compartida de solicitud y confirmación diferida de cambio de correo propio (`TOKENS_ACCESO` `tipo = 'cambio_email'`, `nuevo_email`) y acción compartida de cambio de contraseña autenticada cerrando el resto de sesiones sin cerrar la sesión actual (reutilizadas directamente por `/mi-cuenta` en el Sprint `17`).
- **Alcance funcional:**
  - Vista `/admin/mi-cuenta` (accesible desde el _dropdown_ del _header_ y como 10.ª sección del _sidebar_; sin dependientes ni baja RGPD; redirección desde `/mi-cuenta` si accede la administradora): campos de solo lectura (`id`, `rol`, `estado`, `fecha_hora_registro`), edición de `nombre`, `email` (nunca vaciable), `telefono` E.164 único entre activos, `sexo` y `notas`, más bloque separado de cambio de contraseña (`password_actual`, nueva `>= 8` distinta de la actual y confirmación, manteniendo la sesión actual y cerrando el resto).
  - Cambio diferido del propio email (`FR-021`): exige `password_actual`, mantiene intactos `USUARIOS.email` y la sesión abierta, guarda token `cambio_email` con `nuevo_email` (`60 min`), muestra aviso informativo del correo pendiente en la vista y envía Plantilla n.º 3 (variante `60 min`) hacia `/cuenta/cambio-email/{token}`.
  - Confirmación `/cuenta/cambio-email/{token}` (accesible con o sin sesión abierta; `GET` sin mutar estado): muestra el nuevo correo a confirmar; en `POST` revalida unicidad activa, actualiza `USUARIOS.email`, anula `remember_token`, cierra todas las sesiones activas, elimina el token y redirige a `/login`.
- **Fuera de alcance en este sprint:** Integración en la vista pública `/mi-cuenta` para clientes (Sprint `17`).
- **Verificación en navegador:** Entrar a `/admin/mi-cuenta` desde el _dropdown_ del _header_ y desde la 10.ª sección del _sidebar_; comprobar que no existe opción de baja ni dependientes; editar `nombre`, `telefono` E.164, `sexo` y `notas`; cambiar contraseña verificando que mantiene la sesión actual; solicitar cambio de `email` introduciendo una dirección errónea y comprobando que la administradora conserva su correo actual, su sesión abierta y ve el aviso del `nuevo_email` pendiente; solicitar otro cambio de `email` válido, abrir `/cuenta/cambio-email/{token}` con la sesión abierta, confirmar y comprobar que actualiza el correo, cierra todas las sesiones y redirige a `/login`.

---

## Sprint `17-publico-mi-cuenta`

- **Rama Git:** `17-publico-mi-cuenta`
- **Prioridad MoSCoW:** **S** (_Should have_)
- **URLs de navegador:** `/mi-cuenta` _(autogestión completa del cliente titular y sus dependientes)_ y ampliación de `/cuenta/baja/{token}` _(baja en cascada de dependientes y aviso a administradora)_
- **Contratos fuente ([`rutas_publicas.md`](../03-endponts/rutas_publicas.md)):** **Vista 7** (`/mi-cuenta` completa) y **Vista 5** (`/cuenta/baja/{token}` completa con cascada de dependientes); Endpoints **`7`** (`GET /mi-cuenta` completo), **`19`** (`PUT /mi-cuenta`), **`20`** (`PUT /mi-cuenta/password`), **`21`** (`PUT /mi-cuenta/dependientes/{usuario}`), **`5`** y **`23`** (completos con cascada y correo a administradora).
- **Requisitos `spec.md`:** `US6` (escenarios `1`, `2`, `3` y `5` completos para clientes y dependientes), `FR-001`, `FR-010`, `FR-018`, `FR-020`, `FR-021`, `FR-022`, `FR-023`, `FR-039` _(correo n.º 11)_.
- **Correos que inaugura / completa:** Inaugura **Plantilla n.º 11** (_Aviso a la administradora de baja RGPD de un cliente y sus dependientes vinculados, detallando posibles citas activas vigentes_), actualiza **Plantilla n.º 8** para reflejar dependientes dados de baja en cascada si los hubiera, y reutiliza **Plantilla n.º 3 — variante B** (`/cuenta/cambio-email/{token}`).
- **Dependencias previas:** Sprints `08`, `13` (base `/mi-cuenta` y baja RGPD), `15` (dependientes `tutor_id`) y `16` (acciones compartidas de contraseña y `/cuenta/cambio-email/{token}`).
- **Alcance funcional:**
  - Vista `/mi-cuenta` completa (accesible para titulares activos, bloqueados o no, sin exponer jamás campos internos): barra superior de pestañas solo si tiene dependientes vinculados (titular por defecto + cada dependiente).
  - Pestaña del titular: edición de `nombre`, `email` (no vaciable, cambio diferido reutilizando `/cuenta/cambio-email/{token}` y aviso de correo pendiente), `telefono` E.164 único entre activos y `sexo` (bloqueado ante citas activas vigentes incompatibles), cambio de contraseña cerrando otras sesiones y sección _"Darme de baja"_.
  - Pestañas de dependientes (`PUT /mi-cuenta/dependientes/{usuario}`): verificación estricta de pertenencia (`tutor_id = auth.id`, `403` en otro caso), edición exclusiva de `nombre` y `sexo` (con idéntico bloqueo ante citas activas vigentes incompatibles).
  - Baja RGPD en cascada (art. 7 LOPDGDD): avisos explícitos de baja en cascada de dependientes vinculados y citas activas vigentes de ambos en la modal y en `/cuenta/baja/{token}`; propagación de `deleted_at = NOW()` a dependientes aún vinculados (sin afectar a antiguos dependientes independizados), actualización de Plantilla n.º 8 y envío de Plantilla n.º 11 a la administradora.
- **Fuera de alcance en este sprint:** Pestañas de dependientes y avisos de reserva/cancelación (correos n.º 9 y n.º 10) en la agenda pública `/` (Sprint `18`).
- **Verificación en navegador:** Entrar en `/mi-cuenta` como cliente titular con un dependiente vinculado: comprobar que muestra pestañas `[ Titular (Yo) ]` y `[ Dependiente ]` sin exponer ningún campo interno; editar datos del titular, comprobar bloqueo al intentar cambiar `sexo` con cita activa incompatible (tanto en titular como en dependiente), editar `nombre` del dependiente, cambiar contraseña propia, solicitar y confirmar cambio diferido de `email` en `/cuenta/cambio-email/{token}`, y tramitar la baja RGPD verificando los avisos de baja en cascada del dependiente y la recepción en Mailpit de los correos n.º 8 (al cliente) y n.º 11 (a la administradora).

---

## Sprint `18-publico-dependientes-agenda-y-avisos`

- **Rama Git:** `18-publico-dependientes-agenda-y-avisos`
- **Prioridad MoSCoW:** **S** (_Should have_ — **cierra el 100 % de los bloques `Must` + `Should` y deja creadas las 11 plantillas de correo**)
- **URLs de navegador:** `/` _(ampliación completa con selector de pestañas para perfiles dependientes y avisos proactivos por correo a la administradora)_
- **Contratos fuente ([`rutas_publicas.md`](../03-endponts/rutas_publicas.md)):** **Vista 1** completa (incluyendo _"Selector de persona destinataria mediante pestañas"_, `1.2`, `1.3` y `1.4` evaluados por persona seleccionada); Endpoints **`1`** (`GET /`), **`17`** (`POST /citas` con `usuario_objetivo_id`) y **`18`** (`POST /citas/{cita}/cancelar` para dependientes) completos.
- **Requisitos `spec.md`:** `Clarifications` (_varias citas activas vigentes por pestaña_), `US3` (escenarios `2`, `3` y `5` completos con dependientes), `US4` (escenario `5` completo con familia bloqueada), `Edge Cases` (_Cambio de sexo al cambiar de pestaña familiar en `/`_), `FR-001`, `FR-030`, `FR-031`, `FR-039` _(correos n.º 9 y n.º 10)_.
- **Correos que inaugura:**
  - **Plantilla n.º 9** (_Aviso a la administradora de nueva cita reservada por cliente/tutor_).
  - **Plantilla n.º 10** (_Aviso a la administradora de cita cancelada por cliente/tutor_).
- **Dependencias previas:** Sprints `12` (agenda pública `/`), `15` (dependientes y destinatario tutor en Plantillas n.º 5 y 6) y `17`.
- **Alcance funcional:**
  - Selector superior de pestañas _"¿Para quién gestionas la cita?"_ en `/` cuando el titular tiene dependientes activos vinculados (con indicador visual de cita activa vigente en cada pestaña, manteniendo siempre la identidad del titular en el _header_).
  - Evaluación independiente por pestaña del límite de 1 cita activa vigente, el resumen cronológico vs. agenda reservable, el filtrado instantáneo de servicios por `sexo` (descartando incompatibles al cambiar de pestaña y conservando los de `ambos`), el rótulo de destinatario en solo lectura en la modal de confirmación y el comportamiento discreto por pestañas si el titular está bloqueado.
  - Validación de `usuario_objetivo_id` en `POST /citas` (`403` si no pertenece al titular) y cancelación en plazo de citas de dependientes en `POST /citas/{cita}/cancelar`.
  - Envío a la administradora de Plantilla n.º 9 ante cada reserva desde `/` y de Plantilla n.º 10 ante cada cancelación desde `/`.
- **Fuera de alcance en este sprint:** Reservas grupales encadenadas en una sola operación o reservas para terceros adultos no vinculados (_Won't have_).
- **Verificación en navegador:** Iniciar sesión en `/` como cliente titular con dependientes de distinto sexo: comprobar barra de pestañas _"¿Para quién gestionas la cita?"_ con indicador visual en quien tenga cita activa vigente; cambiar de pestaña verificando que actualiza el catálogo elegible por `sexo` descartando servicios incompatibles; abrir modal de reserva para un dependiente comprobando el rótulo en solo lectura _"Cita para: <Nombre>"_, confirmar y comprobar que ese dependiente pasa a ver su resumen mientras el titular puede cambiar a su propia pestaña y reservar su propia cita; verificar en Mailpit la llegada de los correos n.º 5 y n.º 9 al reservar y n.º 6 y n.º 10 al cancelar; y comprobar el comportamiento discreto por pestañas cuando el tutor está `bloqueado = true` teniendo un hijo una cita activa vigente y otro no.

---

# BLOQUE 4 — PRIORIDAD `COULD HAVE (C)` · PARTE ADMINISTRATIVA

---

## Sprint `19-admin-alta-rapida-modal-cita`

- **Rama Git:** `19-admin-alta-rapida-modal-cita`
- **Prioridad MoSCoW:** **C** (_Could have_)
- **URLs de navegador:** `/admin/citas` _(apartado `1.C`: ventana modal opcional de alta rápida tras confirmar en `/admin/citas/create` una cita sin cliente registrado)_
- **Contratos fuente ([`rutas_privadas.md`](../03-endponts/rutas_privadas.md)):** **Vista 1.C**; Endpoint **`30`** (`POST /admin/citas/{cita}/registrar-cliente`) y datos _flash_ tras confirmar sin `usuario_id` en Endpoints **`29`** y **`2`**.
- **Requisitos `spec.md`:** `US4` (escenario `2` completo), `FR-001`, `FR-010`, `FR-012`, `FR-035` _(modal de alta rápida completa)_.
- **Correos que reutiliza:** Plantillas **n.º 2** (activación inicial) y **n.º 5** (confirmación de cita si el nuevo destinatario no la recibió ya al crearse la cita).
- **Dependencias previas:** Sprints `09` (`/admin/citas`) y `15` (alta de titulares y dependientes con `tutor_id`).
- **Alcance funcional:**
  - Tras confirmar en `/admin/citas/create` una cita sin cliente registrado (`usuario_id IS NULL`), al volver a `/admin/citas` se abre una modal opcional preguntando si se desea dar de alta al usuario (descartable manteniendo la cita sin cuenta).
  - Precarga `nombre`, `telefono`, `email` y `sexo` obligatorio (desde `CITAS.sexo_contacto`), permite vincular opcionalmente a un `tutor_id` elegible (un solo nivel) y añadir `notas`, aplicando exactamente las mismas validaciones de alta y unicidad activa que `/admin/clientes/create`.
  - Al confirmar (`POST /admin/citas/{cita}/registrar-cliente` en transacción): verifica `usuario_id IS NULL`, crea el usuario (Plantilla n.º 2 si es titular con email, o `sin_acceso` con aviso), asocia `CITAS.usuario_id`, limpia a `NULL` todos los campos `*_contacto` (incluido `sexo_contacto`) y envía Plantilla n.º 5 si el nuevo destinatario no recibió ya la confirmación al crearse la cita.
- **Fuera de alcance en este sprint:** Altas rápidas fuera del flujo post-confirmación de citas sin cuenta en `/admin/citas`.
- **Verificación en navegador:** Agendar desde `/admin/citas` → `/admin/citas/create` una cita sin cliente registrado aportando datos de contacto; comprobar que al regresar a `/admin/citas` se abre la modal opcional preguntando si desea registrar a ese usuario con sus datos y `sexo` precargados; probar a descartarla (quedando la cita sin cuenta) y probar en otra cita a confirmar el alta (como titular con email o como dependiente de un tutor), verificando que crea el usuario, limpia todos los campos `*_contacto` de la cita (incluido `sexo_contacto`), asocia `usuario_id` y envía los correos de activación y confirmación pertinentes.

---

## Sprint `20-admin-recordatorios`

- **Rama Git:** `20-admin-recordatorios`
- **Prioridad MoSCoW:** **C** (_Could have_)
- **URLs de navegador:** `/admin/recordatorios`, `/admin/recordatorios/create`, `/admin/recordatorios/{reglaRecordatorio}`
- **Contratos fuente ([`rutas_privadas.md`](../03-endponts/rutas_privadas.md)):** **Vistas 7, 7.1 y 7.2**; Endpoints **`19`**, **`20`**, **`21`**, **`45`**, **`46`**, **`47`** y **`48`**.
- **Requisitos `spec.md`:** `US5` (escenarios `1` y `2`), `FR-001`, `FR-006`, `FR-037`, `FR-038`.
- **Dependencias previas:** Sprint `09` (donde ya quedó implementado el comando Scheduler iterando sobre las reglas activas de `REGLAS_RECORDATORIOS` y registrando en `RECORDATORIOS_ENVIADOS`).
- **Alcance funcional:**
  - Listado `/admin/recordatorios` (sin paginación, ordenado por `minutos_antelacion`) mostrando antelación legible en horas/minutos (`2 h (120 min)`) y estado (`activo` / `inactivo` con estilo tenue), filtro por estado en navegador y acciones _Activar/Desactivar_, _Editar_ y _Borrar_.
  - Alta `/admin/recordatorios/create` y edición `/admin/recordatorios/{reglaRecordatorio}`: `minutos_antelacion` entero positivo `> 0` y único (apoyo visual en horas/minutos) y booleano `activo`, sin resetear el formulario ante errores.
  - Conmutación (`PATCH /toggle`) sin perder configuración y borrado físico con confirmación modal preservando intacto el histórico en `RECORDATORIOS_ENVIADOS` (`ON DELETE SET NULL`), sin reenviar avisos ya emitidos.
- **Fuera de alcance en este sprint:** Canales distintos al correo electrónico (WhatsApp es _Won't have_).
- **Verificación en navegador:** Abrir `/admin/recordatorios` comprobando la regla inicial activa de `2 h (120 min)`; crear una segunda regla en `/create` (p. ej. `1440 min` / `24 h`) verificando el apoyo visual en horas/minutos y rechazo de antelación duplicada; alternar _Activar/Desactivar_ comprobando el estilo tenue de reglas inactivas; editar en `/{reglaRecordatorio}` y borrar una regla con confirmación modal comprobando que `RECORDATORIOS_ENVIADOS` conserva intacta su traza histórica (`regla_recordatorio_id = NULL`).

---

## Sprint `21-admin-emails`

- **Rama Git:** `21-admin-emails`
- **Prioridad MoSCoW:** **C** (_Could have_ — **cierre funcional del 100 % de los bloques `M`, `S` y `C` del MVP**)
- **URLs de navegador:** `/admin/emails`, `/admin/emails/{claveEmail}`
- **Contratos fuente ([`rutas_privadas.md`](../03-endponts/rutas_privadas.md)):** **Vistas 6 y 6.1**; Endpoints **`17`** (`GET /admin/emails`) y **`18`** (`GET /admin/emails/{claveEmail}`).
- **Requisitos `spec.md`:** `Clarifications` (_dos variantes de disparo en correo n.º 3_), `US5` (escenario `3`), `SC-008`, `FR-001`, `FR-006`, `FR-039`.
- **Dependencias previas:** Sprints `08, 09, 11, 13, 15, 16, 17` y `18` (los **11 correos automáticos** ya están implementados y operativos en el proyecto).
- **Alcance funcional:**
  - Listado en modo estrictamente solo lectura `/admin/emails` (sin tablas en BD ni alta/edición/borrado) alimentado directamente desde las plantillas Blade y archivos de traducciones reales del sistema con los **11 correos automáticos** (8 a clientes/usuarios y 3 a administradora), mostrando nombre/tipo, destinatario, naturaleza y resumen de condición de disparo, con filtro por destinatario en navegador.
  - Detalle y vista previa `/admin/emails/{claveEmail}` (`404` si la clave no es válida): nota de solo lectura, destinatario, naturaleza, condiciones exactas de envío y exclusión (incluyendo omisión del correo n.º 1 dentro del umbral y documentación/vista previa explícita de las dos variantes del correo n.º 3: `/activacion/{token}` a `72 h` y `/cuenta/cambio-email/{token}` a `60 min`), asunto y cuerpo renderizados directamente desde las plantillas y traducciones reales con datos de ejemplo legibles.
- **Fuera de alcance en este sprint:** Edición de plantillas de correo en base de datos (`PLANTILLAS_EMAIL` es _Won't have_).
- **Verificación en navegador:** Comprobar que las **10 secciones del _sidebar_ administrativo** están ya 100 % activas y operativas; entrar a `/admin/emails`, filtrar en navegador por destinatario, abrir `/admin/emails/{claveEmail}` para cada uno de los **11 correos** (comprobando `404` ante una clave inexistente), verificar en español destinatarios, naturaleza, condiciones exactas de envío y exclusión, asunto real y vista previa completa generada directamente desde las plantillas Blade y traducciones reales del sistema.

---

# FASE FINAL — DISEÑO VISUAL Y MAQUETACIÓN (DIW)

---

## Sprint `22-diseno-visual`

- **Rama Git:** `22-diseno-visual`
- **Prioridad:** Transversal de acabado visual (`RNF-04` — DIW; **cierre definitivo del proyecto CitaYa**)
- **URLs de navegador:** Prioritariamente todas las **vistas públicas** (`/`, `/login`, `/activacion/{token}`, `/recuperacion/{token}`, `/mi-cuenta`, `/cuenta/cambio-email/{token}`, `/cuenta/baja/{token}` y `/privacidad`), y de forma opcional armonización visual del panel administrativo (`/admin/*`) y de las plantillas HTML de los correos automáticos.
- **Contratos fuente:** [`rutas_publicas.md`](../03-endponts/rutas_publicas.md) (**Vistas 1 a 8**) y, en caso de armonización opcional, [`rutas_privadas.md`](../03-endponts/rutas_privadas.md) (elementos comunes `/admin/*`).
- **Requisitos `spec.md` / RNF:** `RNF-04` (diseño _responsive_ con enfoque _Mobile-First_, accesibilidad básica WCAG 2.1 niveles A/AA, jerarquía visual clara de estados en agenda, idioma `es-ES`), `FR-001`, `FR-005`, `FR-006`, `SC-008`.
- **Dependencias previas:** Todos los sprints funcionales completados, probados y fusionados en `main` (`02` a `21`).
- **Alcance visual y de maquetación:**
  - **Diseño previo en herramienta de prototipado (Figma o equivalente):** a partir de las pantallas funcionales ya cerradas y estables, maquetar el diseño visual definitivo —**al menos para toda la zona pública**— definiendo identidad visual para _Peluquería Davinia / CitaYa_ (paleta cromática, tipografía, espaciado, cabecera y pie comunes, botones, formularios, pestañas familiares, ventanas modales y jerarquía cromática clara de los estados de la agenda: tramos ocupados, libres no elegibles y libres seleccionables).
  - **Traslado a la capa de presentación (CSS / Blade):** sustituir los tonos neutros provisionales (letras oscuras sobre fondo claro y sombreados en gris utilizados en los sprints `02`–`21`) aplicando el diseño definitivo sobre los _layouts_, variables CSS y vistas públicas (y, opcionalmente, retoques estéticos coherentes en el panel administrativo y correos HTML), manteniendo intacta toda la lógica de negocio, rutas, validaciones y reglas de privacidad.
  - **Pulido _responsive_ y accesibilidad (WCAG 2.1 A/AA):** revisar el comportamiento _Mobile-First_ en móvil, tableta y escritorio, contrastes de color suficientes, estados de foco visibles, navegación por teclado, etiquetas semánticas (`label`, atributos ARIA en modales y pestañas) y legibilidad de mensajes de validación.
- **Fuera de alcance en este sprint:** Introducir nuevas funcionalidades, modificar el modelo de datos o los contratos de endpoints, o incorporar requisitos descartados en `Won't have`.
- **Verificación en navegador:** Recorrer de principio a fin todas las vistas públicas (y administrativas, si se han estilizado) en distintos tamaños de pantalla (móvil, tableta y escritorio), comprobando la fidelidad visual respecto al diseño maquetado en Figma, la claridad visual de los estados de la agenda, el cumplimiento de contraste y foco accesible, y la ausencia total de regresiones en reservas, cancelaciones, modales y formularios.
