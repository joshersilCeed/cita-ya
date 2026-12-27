# Rutas Públicas y Endpoints de Cliente — CitaYa (MVP)

> **Alcance:** Este documento recoge todas las vistas públicas/de cliente accesibles en el navegador y los endpoints backend correspondientes en el MVP de **CitaYa** (agenda pública, inicio/cierre de sesión, activación inicial y reactivación de cuenta, recuperación de contraseña, autogestión de cuenta y dependientes en `/mi-cuenta`, confirmación diferida de cambio de correo, baja RGPD y política de privacidad). **No existe registro público (_sign up_)** en esta primera versión (el alta de clientes corre exclusivamente a cargo de la administradora desde el panel privado).
>
> **Regla transversal de instalación inicial pendiente (`CONFIGURACIONES.instalacion_completada = false`):** Mientras la administradora no haya sustituido su contraseña provisional en `/admin/primer-acceso` (`instalacion_completada = false`), un middleware global bloquea el acceso a toda la aplicación: cualquier petición sin sesión a cualquier ruta pública redirige obligatoriamente a **`GET /login`** (mostrando únicamente el acceso inicial de administración con campos siempre vacíos), y si la administradora ya ha iniciado sesión con sus credenciales provisionales, cualquier ruta redirige a **`GET /admin/primer-acceso`** (salvo `POST /logout`).
>
> **Regla estricta de visibilidad en la zona pública:** En ninguna vista pública (`/`, `/mi-cuenta`, etc.) se exponen ni permiten editar campos administrativos (`notas`, `estado`, `bloqueado`, `rol`, `id`, `fecha_hora_registro`, `fecha_hora_consentimiento`, etc.). Un cliente únicamente puede consultar (y editar en `/mi-cuenta`) `nombre`, `email`, `telefono` y `sexo` propios, y `nombre` y `sexo` de sus perfiles dependientes vinculados.

---

# PARTE I — VISTAS EN EL NAVEGADOR

### Cabecera común (_header_) en todas las vistas públicas

Todas las vistas públicas (`/`, `/login`, `/activacion/{token}`, `/recuperacion/{token}`, `/mi-cuenta`, `/cuenta/cambio-email/{token}`, `/cuenta/baja/{token}` y `/privacidad`) incorporan un **`header` común** (en la zona pública **no existe *sidebar***) con el estado de autenticación del usuario:

- **Usuario no autenticado:** muestra un icono indicador de usuario anónimo (p. ej. una silueta/cara anónima) que **enlaza directamente a `/login`**.
- **Usuario autenticado:** muestra un indicador identificativo de sesión activa correspondiente **siempre al usuario titular logueado** (p. ej. un avatar/círculo con la **inicial de su nombre**; no cambia al seleccionar un dependiente en `/` o `/mi-cuenta`, evitando confusiones) que despliega un ***dropdown* con dos opciones**:
  1. **_"Mi cuenta"_** → navega a **`/mi-cuenta`** (o a `/admin/mi-cuenta` si quien está autenticado es la administradora).
  2. **_"Cerrar sesión"_** → invoca **`POST /logout`**.

---

## Vista 1: `/` (`FQDN`) — Agenda pública y gestión de cita del cliente

La ruta raíz del subdominio de citas adapta su contenido dinámicamente al estado del usuario que accede:

### 1.1. Usuario no autenticado

- Muestra la **agenda vacía** con un **mensaje superpuesto** invitando a iniciar sesión, con un botón/enlace directo a la página independiente **`/login`**.
- Incluye enlace visible a la política de privacidad (`/privacidad`) tanto en el aviso como en el pie de página.

---

### 1.2. Usuario autenticado bloqueado (`USUARIOS.estado = 'activo'` y `USUARIOS.bloqueado = true`)

- **Regla estricta de discreción:** En ningún caso se debe informar ni insinuar al usuario que ha sido bloqueado; este atributo booleano permanece estrictamente interno y secreto (tampoco aparece jamás en `/mi-cuenta`).
- **Alcance sobre dependientes:** El bloqueo del usuario titular (`bloqueado = true`) impide reservar online tanto para sí mismo como para cualquiera de sus perfiles dependientes vinculados (`tutor_id = usuario.id`), aunque sigue pudiendo acceder a `/mi-cuenta`, gestionar sus datos permitidos o solicitar su baja RGPD.
- **Si el titular o alguno de sus dependientes tiene alguna cita activa vigente (`estado = 'activa' AND fecha_hora_fin > NOW()`)** (ya haya sido agendada por el cliente/tutor antes de ser bloqueado o por la administradora en su nombre):
  - Se muestra el **resumen recordatorio** de dicha/s cita/s activa/s (indicando claramente para quién es cada cita, con el mismo formato que el apartado 1.3 y permitiendo anularla/s bajo las reglas habituales de cancelación si aún no ha comenzado).
- **Si ni el titular ni sus dependientes tienen citas activas vigentes:**
  - En lugar de la agenda seleccionable, se muestra un **aviso superpuesto** (estéticamente equivalente al aviso de _login_ del punto 1.1) indicándole que debe **concertar su cita directamente con la profesional por teléfono o WhatsApp**.

---

### Selector de persona destinataria mediante pestañas (usuarios activos con dependientes vinculados)

- Si el usuario titular autenticado (`USUARIOS.estado = 'activo'`, con `bloqueado = false` o `true`) **no tiene perfiles dependientes** (`USUARIOS.tutor_id = auth.id AND deleted_at IS NULL`), la vista opera directamente sobre el propio usuario sin mostrar ninguna barra de pestañas.
- Si **sí tiene uno o más perfiles dependientes** (p. ej. hijos menores), en la parte superior de `/` aparece un **selector en formato de pestañas (_tabs_ / _pills_)** bajo el rótulo _"¿Para quién gestionas la cita?"_ (p. ej. `[ Jose (Yo) ] [ Juan ] [ María ]`), con la pestaña del propio titular seleccionada por defecto y una pestaña por cada dependiente vinculado *(Nota: si `bloqueado = true` y ni el titular ni ninguno de sus dependientes tienen citas activas vigentes, se muestra directamente el aviso discreto del apartado 1.2; si al menos uno tiene cita activa vigente, las pestañas permiten alternar mostrando el resumen 1.3 en quien tenga cita activa y el aviso 1.2 en quien no)*.
- Cada pestaña muestra además un **indicador visual** (p. ej. un punto o icono de calendario) cuando esa persona ya dispone de una cita activa vigente (`estado = 'activa' AND fecha_hora_fin > NOW()`), permitiendo al titular ver el estado de toda la familia de un vistazo y cambiar de destinatario con un clic (manteniendo siempre su propia identidad de sesión en el `header`).
- Los apartados **1.3** y **1.4** se evalúan **de forma independiente para la pestaña seleccionada** (ya que el límite de una cita activa vigente aplica **por persona individual** y los servicios se filtran según el `sexo` de esa persona).

---

### 1.3. Persona seleccionada (titular o dependiente) con una o varias citas activas vigentes (`USUARIOS.estado = 'activo'` en el titular)

- Aplica siempre que la persona seleccionada (el propio titular o el dependiente elegido) tenga al menos una cita vigente (`estado = 'activa' AND fecha_hora_fin > NOW()`, criterio uniforme que incluye el intervalo mientras la cita está en curso; tanto si la reservó el propio cliente/tutor como si la agendó la administradora en su nombre, pudiendo coexistir varias citas activas si fueron agendadas por la profesional).
- **No se muestra la agenda** para esa persona hasta que no le quede ninguna cita activa vigente (`0` citas activas vigentes, al finalizar con `fecha_hora_fin <= NOW()` o cancelarse todas; aunque si el tutor tiene otros perfiles sin cita activa vigente y `bloqueado = false` puede cambiar a ellos desde el selector superior), sino un **resumen recordatorio con todas las citas activas vigentes de ese perfil ordenadas cronológicamente**, indicando en cada una para quién es la cita (cuando corresponde a un dependiente), el día, la hora, la duración, los servicios concertados (mostrando siempre únicamente el `<nombre del servicio>` limpio aunque alguno haya sido eliminado lógicamente del catálogo) y su `precio_total` y `moneda` congelados al reservar (si `mostrar_precio = true`).
- Cada cita mostrada incluye su propio botón independiente para **anular la cita**, que abre una **ventana modal de cancelación**:
  - Si la cita ya se ha iniciado (`fecha_hora_inicio <= NOW()`, incluyendo cuando está en curso) o falta menos tiempo que `CONFIGURACIONES.minutos_antelacion_cancelacion` (120 min por defecto; `0` = sin antelación mínima, permitiendo cancelar hasta el inicio de la cita), se impide la anulación automática y se muestra un mensaje claro instando a contactar directamente con la profesional.
  - Si está dentro de plazo, la modal ofrece un campo de texto opcional para **`motivo_cancelacion`** (si se deja vacío se enviará el texto por defecto) y un botón de confirmación.
  - Al confirmar la anulación, se llama al endpoint de cancelación (actualizando `estado = 'cancelada'`, `cancelada_por = 'cliente'`, `motivo_cancelacion` y `fecha_hora_cancelacion`, y enviando los correos al email del cliente/tutor —indicando para quién era la cita si corresponde a un dependiente— y a la administradora); si quedan otras citas activas vigentes para esa persona se mantienen visibles en el resumen, y únicamente cuando queden `0` citas activas vigentes la vista **vuelve al estado inicial de la agenda semanal** para ese perfil (apartado 1.4, o al aviso de contacto si `bloqueado = true`).

---

### 1.4. Persona seleccionada (titular o dependiente) sin cita activa vigente (`USUARIOS.estado = 'activo'` y `USUARIOS.bloqueado = false` en el titular)

#### A) Agenda semanal y navegación

- Muestra una **agenda semanal** únicamente con los **tramos activos** de cada jornada, calculados a partir de `HORARIOS_SEMANALES` sumando las `EXCEPCIONES_AGENDA` de tipo `apertura` y restando las de tipo `cierre`.
- La navegación semanal está acotada en ambos sentidos para clientes: **no se permite retroceder a semanas anteriores a la semana actual** (deshabilitando el botón de semana anterior al estar en la semana en curso y dejando no seleccionables los días/franjas ya pasados), **ni avanzar más allá de la semana que contiene `hoy + CONFIGURACIONES.dias_max_antelacion_reserva`** (**30 días naturales completos por defecto, hasta las `23:59` del día `hoy + N`**, permitiendo abrir esa última semana y dejando no seleccionables únicamente los días posteriores a `hoy + N`).
- Sobre los tramos activos, el servidor devuelve también las **citas activas** de la semana visualizada para pintarlas en distinto color (p. ej. gris oscuro) y como **no seleccionables**. Por privacidad RGPD (Principio V), el servidor remite únicamente los intervalos `{ fecha_hora_inicio, fecha_hora_fin }` de las citas de terceros, sin ningún dato personal ni detalle de servicios.
- **Cambio de semana:** Cada vez que el usuario avanza a la semana siguiente (hasta el límite de `dias_max_antelacion_reserva`) o retrocede (hasta la semana actual como mínimo), se lanza una nueva petición al servidor para obtener las citas activas de esa semana y refrescar la agenda.

#### B) Buscador de servicios

- Situado **debajo de la agenda**.
- Los servicios elegibles para la persona seleccionada (`SERVICIOS.deleted_at IS NULL` y `sexo_aplicable` compatible con el `sexo` del titular o del dependiente seleccionado) se **precargan en el navegador** al cargar la página para evitar peticiones continuas mientras se escribe, respetando `CONFIGURACIONES.mostrar_precio` (y mostrando aviso de precio y duración aproximados cuando proceda). Si el tutor cambia de persona en el selector superior, la lista elegible se actualiza automáticamente en el navegador según el `sexo` de la nueva persona (descartando servicios seleccionados que resulten incompatibles).
- Al escribir en el buscador, las coincidencias aparecen debajo en forma de **_badges_ seleccionables**.
- Al seleccionar un _badge_, el servicio se añade al cuadro del buscador (_textarea_ / caja de etiquetas), permitiendo continuar buscando y acumulando más servicios del catálogo (sin poder introducir servicios ajenos a la lista).
- **Refresco de citas:** Cada vez que se añade o quita un servicio, se realiza una nueva petición al servidor para obtener las citas activas actualizadas de la semana visualizada y refrescar la agenda.

#### C) Cálculo visual de disponibilidad en el cliente

- Para evitar procesamiento excesivo en el servidor, este se limita a remitir los datos de configuración, horarios, excepciones y citas activas de la semana; **toda la lógica de cálculo visual y renderizado se ejecuta en el lado del cliente (navegador)**.
- Siempre que haya **al menos un servicio seleccionado**, el navegador calcula `duracion_total` y evalúa cada subintervalo libre `[T_inicio, T_fin]`:
  - Los tramos o porciones de tramo que incumplan `CONFIGURACIONES.minutos_antelacion_reserva` (60 min por defecto) **no se muestran como seleccionables**.
  - Los huecos donde **no cabe** `duracion_total` pasan a un tono **verde más tenue (menor opacidad)** y no son seleccionables.
  - Los huecos donde **sí cabe** `duracion_total` se destacan en **verde más vivo**, con icono `+` y `cursor-pointer`, habilitando su selección.

#### D) Selección de hueco y ventana modal de confirmación (sin bloqueo temporal en BD)

- Al pulsar sobre un hueco seleccionable `[T_inicio, T_fin]`, se abre una **ventana modal en el navegador** (**sin insertar todavía nada en base de datos**):
  - Asigna **por defecto `T_inicio`** como hora de inicio (`[T_inicio, T_inicio + duracion_total]`), permitiendo al usuario **modificar la hora de inicio dentro de ese mismo subintervalo libre** en saltos fijos de **1 minuto** (granularidad mínima hardcodeada en el MVP, sin segundos), validando siempre que `H >= T_inicio`, que respete `minutos_antelacion_reserva` y que `H + duracion_total <= T_fin`.
  - Si el margen hasta `fecha_hora_inicio` es inferior a `CONFIGURACIONES.minutos_antelacion_cancelacion` (120 min por defecto; no aplica si el ajuste está configurado en `0`), muestra una **advertencia clara y explícita** indicando que esa cita **no podrá cancelarse desde la web**.
  - Si la reserva se realiza para un perfil dependiente, la modal muestra claramente en **solo lectura** el **nombre de la persona para quien se concierta la cita** (p. ej. _"Cita para: Juan"_, sin desplegable de cambio dentro de la modal, como verificación visual previa a confirmar).
  - Si el usuario pulsa **Descartar / Cerrar** (o cierra la pestaña), no se ha modificado la base de datos.
  - Al pulsar **Confirmar**, se envía la petición de creación al servidor (incluyendo `usuario_objetivo_id` si corresponde a un dependiente; el servidor revalida todas las reglas en una transacción, registra la cita en estado `'activa'` asociada a esa persona, dispara el correo de confirmación al email del titular/tutor —indicando para quién es la cita— y aviso a la administradora, y habilita los recordatorios automáticos hacia el email del titular/tutor) y la pantalla pasa automáticamente al **apartado 1.3** (resumen de cita activa para la persona seleccionada).
- **Gestión de errores y conflicto de solapamiento (`409 Conflict`):**
  - Si durante la confirmación otro usuario ocupó el hueco (o falla alguna validación de negocio), el servidor devuelve un error claro, se muestra notificación al usuario, se refrescan las citas activas de la semana y **los servicios seleccionados permanecen intactos en el buscador del navegador** para que el cliente pueda elegir otro hueco sin volver a buscarlos.

---

### 1.5. Acciones transversales para usuarios autenticados en `/`

- **Menú de usuario (*dropdown* en el `header` común):** al pulsar sobre el avatar/inicial del titular autenticado se despliegan dos opciones: **_"Mi cuenta"_** (`/mi-cuenta`, donde el cliente edita sus datos permitidos, gestiona sus dependientes, cambia su contraseña o tramita la baja RGPD) y **_"Cerrar sesión"_** (`POST /logout`, devolviendo a `/` en estado no autenticado).
- **Baja completa de la cuenta (RGPD Art. 32 LOPDGDD):** trasladada íntegramente a la **Vista 7 (`/mi-cuenta`)** para mantener la agenda `/` limpia y concentrar la gestión de cuenta en un único lugar (exclusiva para `rol = 'cliente'`, jamás disponible para la administradora).

---

## Vista 2: `/login` — Inicio de sesión

- **Acceso:** Exclusivamente para usuarios no autenticados (middleware `guest`). Si un usuario que ya tiene sesión activa accede a `/login`, se le redirige automáticamente a `/` (si `rol = 'cliente'`) o a `/admin` (que redirige a `/admin/citas`, si `rol = 'administradora'`, o a `/admin/primer-acceso` si `CONFIGURACIONES.instalacion_completada = false`).
- **Modo de instalación inicial pendiente (`CONFIGURACIONES.instalacion_completada = false`):** mientras no se haya establecido la contraseña definitiva de la administradora, cualquier acceso sin sesión a la aplicación redirige aquí mostrando el panel de acceso inicial de administración con **los campos `email` y `password` siempre vacíos (nunca precargados)**, ocultando _"¿Has olvidado tu contraseña?"_ y cualquier enlace a otras vistas públicas.
- **Sin registro público (_sign up_):** Esta página **no ofrece formulario ni enlace de registro**, puesto que en este MVP las altas de usuarios las realiza únicamente la profesional.
- **Contenido del formulario (funcionamiento normal con `instalacion_completada = true`):**
  - Campo **`email`** (obligatorio; único identificador de acceso en el MVP).
  - Campo **`password`** (obligatorio).
  - Casilla opcional **_"Recuérdame"_** (`remember`), para activar la persistencia mediante `USUARIOS.remember_token`.
  - Botón de envío (_Iniciar sesión_).
  - Enlace **"¿Has olvidado tu contraseña?"** en la parte inferior del formulario: abre una **ventana modal** que solicita la dirección de `email` y envía la petición a `POST /recuperacion/solicitar`. Tras el envío, muestra siempre un **mensaje neutro de confirmación** (_"Si esa dirección de correo corresponde a una cuenta válida, recibirás un correo con el enlace de recuperación"_), sin revelar a posibles atacantes si el correo existe o no en el sistema.
  - Enlace a `/privacidad` (abierto en nueva pestaña mediante `target="_blank" rel="noopener noreferrer"` para no perder los campos ya cumplimentados en el formulario).
- **Comportamiento tras la autenticación:**
  - Si `CONFIGURACIONES.instalacion_completada = false`: solo se acepta el acceso de la cuenta con `rol = 'administradora'` mediante sus credenciales provisionales, redirigiendo obligatoriamente a **`/admin/primer-acceso`**.
  - Si `CONFIGURACIONES.instalacion_completada = true` y las credenciales son válidas para una cuenta habilitada (`USUARIOS.deleted_at IS NULL` y `estado = 'activo'`, con `bloqueado = false` o `true`), se redirige de vuelta a **`/`** ya autenticado (si `rol = 'cliente'`) o a **`/admin`** (redirigiendo a `/admin/citas`, si `rol = 'administradora'`).
  - Si la cuenta está en **`estado = 'pendiente_activacion'`**, permanece en `/login` mostrando un **mensaje específico y claro (p. ej. mediante ventana modal) indicándole que debe confirmar su correo electrónico** (tanto si se trata de la activación inicial para establecer contraseña como de la reactivación tras un cambio/reasignación de correo realizado por la profesional). Dicho aviso incluye un **botón para reenviar el correo de confirmación** (`POST /activacion/reenviar`) que envía directamente el `email` ya introducido en el formulario de login, eligiendo el servidor automáticamente la plantilla adecuada según si `USUARIOS.password` es nulo o no.
  - Si las credenciales son incorrectas o la cuenta está eliminada lógicamente (`USUARIOS.deleted_at IS NOT NULL`) o en `sin_acceso`, permanece en `/login` mostrando un mensaje genérico de credenciales incorrectas sin revelar información sensible.

---

## Vista 3: `/activacion/{token}` — Activación inicial de cuenta o reactivación tras cambio de correo por administración

- **Acceso:** Exclusivamente para usuarios no autenticados (middleware `guest`). Si un usuario ya autenticado accede a esta URL, se le redirige a `/` (o a `/admin` si `rol = 'administradora'`). *(Cuando la administradora cambia o reasigna el email de un cliente en `/admin/clientes/{usuario}/edit`, todas sus sesiones activas se cierran de inmediato, por lo que no puede tener sesión abierta).*
- **Validación del enlace (sin mutar estado en `GET`):** El servidor calcula el hash SHA-256 de `{token}` y comprueba si existe en `TOKENS_ACCESO` con `tipo = 'activacion'`, `fecha_hora_expiracion > NOW()` y usuario asociado con `USUARIOS.deleted_at IS NULL` y `USUARIOS.estado = 'pendiente_activacion'`:
  - **Si el enlace es válido y `USUARIOS.password IS NULL` (Activación inicial — Plantilla n.º 2):** muestra un **formulario de activación** que solicita:
    - Campo **`password`** (obligatorio, **mínimo 8 caracteres** según el archivo centralizado de configuración) y confirmación **`password_confirmation`** (obligatorio).
    - Casilla obligatoria de **aceptación de la política de privacidad** (enlazada a `/privacidad` en nueva pestaña mediante `target="_blank" rel="noopener noreferrer"` para no perder la contraseña cumplimentada en el formulario).
    - Botón de envío (_Activar cuenta_).
    - Al completarse con éxito (`POST /activacion/{token}`), se guarda la contraseña hasheada, se pasa el usuario a `estado = 'activo'`, se registra `USUARIOS.fecha_hora_consentimiento = NOW()` _(que coincide exactamente con la fecha y hora de activación, sin necesidad de columna adicional)_, se elimina físicamente el token de `TOKENS_ACCESO`, **se inicia sesión automáticamente** en `SESIONES` y **se redirige al usuario a `/` ya autenticado** con un mensaje de bienvenida.
  - **Si el enlace es válido y `USUARIOS.password IS NOT NULL` (Reactivación tras cambio o reasignación de correo desde `/admin/clientes` — Plantilla n.º 3):**
    - Muestra una **pantalla de confirmación sin campos de contraseña ni casilla RGPD**, indicando que va a confirmar su nuevo correo electrónico y reactivar su cuenta conservando su contraseña habitual, junto con un botón de envío (_Confirmar correo y reactivar cuenta_, `POST /activacion/{token}`, protegido con CSRF para evitar ejecuciones por escáneres de correo en `GET`).
    - Al completarse con éxito (`POST /activacion/{token}`), **conserva intactos `password`, `fecha_hora_consentimiento` y `bloqueado`**, actualiza `estado = 'activo'`, elimina físicamente el token de `TOKENS_ACCESO` y **redirige a `/login` sin iniciar sesión automáticamente** con un mensaje de confirmación para que acceda con su nuevo correo y su contraseña habitual.
  - **Si el enlace es inválido, inexistente o ha caducado:** en lugar de una pantalla en blanco, muestra un **mensaje de error claro** (_"Este enlace de activación no es válido o ha caducado"_) junto con un **formulario sencillo para introducir el `email` y solicitar un nuevo envío** (`POST /activacion/reenviar`), además de un enlace para volver a `/login`.

---

## Vista 4: `/recuperacion/{token}` — Restablecimiento de contraseña

- **Acceso:** Exclusivamente para usuarios no autenticados (middleware `guest`). Si un usuario ya autenticado accede a esta URL, se le redirige a `/` (o a `/admin` si `rol = 'administradora'`).
- **Aplica a:** Cualquier cuenta habilitada (`USUARIOS.deleted_at IS NULL` y `USUARIOS.estado = 'activo'`, con `bloqueado = false` o `true`), tanto para `rol = 'cliente'` como para `rol = 'administradora'`. No aplica a cuentas en `'sin_acceso'`, `'pendiente_activacion'` ni eliminadas lógicamente (`deleted_at IS NOT NULL`).
- **Validación del enlace (sin mutar estado en `GET`):** El servidor calcula el hash SHA-256 de `{token}` y comprueba que existe en `TOKENS_ACCESO` con `tipo = 'recuperacion'`, `fecha_hora_expiracion > NOW()` y usuario asociado con `USUARIOS.deleted_at IS NULL` y `estado = 'activo'`:
  - **Si el enlace es válido:** muestra un **formulario de nueva contraseña** con los campos **`password`** (mínimo 8 caracteres) y **`password_confirmation`** (obligatorios) y botón de envío (_Restablecer contraseña_), protegido con CSRF y _rate limiting_. Al completarse con éxito (`POST /recuperacion/{token}`), se actualiza la contraseña, se invalidan todas las sesiones activas y el `remember_token` del usuario, se elimina físicamente el token y **se redirige a `/login` sin iniciar sesión automáticamente** (con mensaje de confirmación) para que el usuario reintroduzca su nueva contraseña y verifique que la ha registrado correctamente.
  - **Si el enlace es inválido, inexistente o ha caducado:** muestra una pantalla de error clara (_"Este enlace de recuperación no es válido o ha caducado"_) junto con un formulario sencillo de `email` para solicitar un nuevo envío (`POST /recuperacion/solicitar`) y un enlace para volver a `/login`.

---

## Vista 5: `/cuenta/baja/{token}` — Confirmación definitiva de baja de cuenta (RGPD)

- **Acceso:** Público (accesible con o sin sesión activa en el navegador donde se abra el enlace, validando la identidad mediante el token criptográfico de un solo uso enviado al correo del titular cliente; nunca disponible para `rol = 'administradora'`).
- **Validación del enlace (sin mutar estado en `GET`):** El servidor calcula el hash SHA-256 de `{token}` y comprueba que existe en `TOKENS_ACCESO` con `tipo = 'baja'`, `fecha_hora_expiracion > NOW()` y usuario asociado con `rol = 'cliente'`, `USUARIOS.deleted_at IS NULL` y `USUARIOS.estado = 'activo'` (con `bloqueado = false` o `true`):
  - **Si el enlace es válido:** muestra una pantalla de confirmación definitiva recordando que **se va a borrar por completo la cuenta**, que **la acción no se puede recuperar** y el régimen de bloqueo legal de 4 a 5 años (art. 32 LOPDGDD) —advirtiendo expresamente, **si tiene perfiles dependientes vinculados**, de que **estos también se darán de baja en cascada** (art. 7 LOPDGDD), y, **si el titular o alguno de sus dependientes tiene citas activas vigentes (`estado = 'activa' AND fecha_hora_fin > NOW()`)**, de que **dichas citas no se cancelan automáticamente** (debiendo avisar por teléfono o WhatsApp si no van a acudir)—, con un botón de envío (_Confirmar baja definitiva_, `POST /cuenta/baja/{token}`, protegido con CSRF). Al completarse, aplica el borrado lógico (`USUARIOS.deleted_at = NOW()`, **conservando intacto `bloqueado`**) y `remember_token = NULL` al titular **y en cascada** a sus dependientes aún vinculados (`tutor_id = usuario.id AND deleted_at IS NULL`, sin afectar a cuentas ya independizadas), cierra todas las sesiones, elimina los tokens pendientes, **mantiene intactas las posibles citas activas vigentes** del titular y sus dependientes (sin enviar ya recordatorios ni correos al titular, pero mostrándolas a la administradora en su panel mediante `withTrashed()` hasta que finalicen), envía un **correo de aviso a la administradora** informando de la baja (y de los dependientes dados de baja en cascada, detallando cualquier cita activa vigente), envía al titular el correo final de confirmación/bloqueo legal y redirige a `/` en estado no autenticado con mensaje informativo.
  - **Si el enlace es inválido, inexistente o ha caducado:** muestra una pantalla de error clara (_"Este enlace de baja no es válido o ha caducado"_) con un enlace para volver a `/mi-cuenta` o `/` (donde el titular podrá volver a solicitar la baja si lo desea).

---

## Vista 6: `/privacidad` — Política de privacidad y cláusula informativa por capas (RGPD)

- **Acceso:** Ruta pública estática accesible para cualquier visitante, **esté o no autenticado** (una vez completada la instalación inicial).
- **Navegación:** Enlazada de forma permanente desde el pie de página de la aplicación, el aviso de inicio de sesión de `/`, la vista `/login` y la casilla RGPD de `/activacion/{token}`. En los enlaces ubicados en formularios (`/login`, `/activacion/{token}`, `/mi-cuenta` y el pie de página de vistas con campos en curso como `/recuperacion/{token}` o `/`), se abre en **nueva pestaña (`target="_blank" rel="noopener noreferrer"`)** para evitar perder los datos ya cumplimentados por el usuario.
- **Contenido:** Cláusula informativa de protección de datos por capas conforme al RGPD (UE 2016/679) y la LOPDGDD (3/2018): identidad del responsable (Peluquería Davinia), finalidad del tratamiento, base legitimadora (ejecución del servicio y consentimiento explícito), plazos de conservación y deber de bloqueo de 4 a 5 años (art. 32 LOPDGDD) tras la baja de la cuenta, así como vías de ejercicio de derechos.

---

## Vista 7: `/mi-cuenta` — Autogestión de cuenta del cliente (y perfiles dependientes)

- **Acceso:** Exclusivamente para clientes titulares autenticados (`auth`, `rol = 'cliente'`, `estado = 'activo'`, `deleted_at IS NULL`; accesible tanto si `bloqueado = false` como si `bloqueado = true`, manteniendo el bloqueo estrictamente oculto). Si accede la administradora, redirige a `/admin/mi-cuenta`.
- **Regla estricta de visibilidad:** Muestra y permite editar **exclusivamente** los datos permitidos del titular (`nombre`, `email`, `telefono` y `sexo`) y de sus dependientes (`nombre` y `sexo`). **Nunca** se muestran ni exponen `notas`, `estado`, `bloqueado`, `rol`, `id`, `fecha_hora_registro` ni `fecha_hora_consentimiento`.
- **Selector de pestañas si el titular tiene dependientes vinculados:** análogo al de `/` (p. ej. `[ Jose (Yo) ] [ Juan ] [ María ]`), seleccionando al titular por defecto.
  - **Pestaña del titular:**
    - **Datos personales (`PUT /mi-cuenta`):** `nombre` (obligatorio), `email` (obligatorio, **nunca vaciable**), `telefono` (opcional, normalizado a E.164 aceptando 9 dígitos españoles con `+34` por defecto o prefijo internacional `+...`, único entre `deleted_at IS NULL`) y `sexo` (`hombre`/`mujer`, obligatorio).
      - **Cambio de `sexo`:** si el titular tiene alguna **cita activa vigente (`estado = 'activa' AND fecha_hora_fin > NOW()`)** con servicios incompatibles (`sexo_aplicable != 'ambos'`), **se impide el cambio** avisándole claramente de que debe anularla primero (o contactar con la profesional si está fuera de plazo).
      - **Cambio de `email` (diferido hasta verificación):** si el cliente modifica su `email`, el formulario exige **reintroducir su contraseña actual**. El cambio **no modifica todavía `USUARIOS.email` ni `estado`** (manteniendo operativa la sesión y el correo actual por si hubiera una errata): registra `TOKENS_ACCESO` (`tipo = 'cambio_email'`, `nuevo_email`, vigencia `60 min` centralizada en configuración) y envía la **Plantilla n.º 3** al nuevo correo con el enlace `/cuenta/cambio-email/{token}`, mostrando un aviso claro en pantalla para que revise su nueva bandeja de entrada. Mientras exista un token `cambio_email` vigente sin confirmar, la vista muestra un **indicador informativo** recordando qué `nuevo_email` está pendiente de validación (aclarando por qué en el campo sigue apareciendo su correo actual).
    - **Cambio de contraseña (`PUT /mi-cuenta/password`):** bloque separado que solicita `password_actual`, `password` (mínimo 8 caracteres y distinta de la actual) y `password_confirmation`; al guardar, actualiza el hash, anula `remember_token` y cierra el resto de sesiones activas manteniendo la sesión actual.
    - **Baja definitiva RGPD (_"Darme de baja"_):** sección discreta al final de la pestaña del titular que exige **doble confirmación mediante ventana modal (al menos dos pasos)** advirtiendo explícitamente de que **"se va a borrar por completo su cuenta"** y **"esta acción no se puede recuperar"** (y de la baja en cascada de dependientes vinculados si los tiene), tras lo cual invoca `POST /cuenta/baja/solicitar` para enviar el enlace de verificación `/cuenta/baja/{token}` al correo del titular.
  - **Pestañas de perfiles dependientes (`PUT /mi-cuenta/dependientes/{usuario}`):**
    - Muestran y permiten editar **únicamente `nombre` (obligatorio) y `sexo` (obligatorio)** (los dependientes nunca tienen `email`, `telefono` ni contraseña propios).
    - Aplican el mismo **bloqueo de cambio de `sexo`** si ese dependiente tiene alguna cita activa vigente (`estado = 'activa' AND fecha_hora_fin > NOW()`) con servicios incompatibles (`sexo_aplicable != 'ambos'`).

---

## Vista 8: `/cuenta/cambio-email/{token}` — Confirmación diferida de cambio de correo (cliente y administradora)

- **Acceso:** Público **sin middleware `guest`** (accesible **con o sin sesión abierta** en el navegador, igual que `/cuenta/baja/{token}`, para poder confirmar el correo tanto desde el mismo navegador donde el usuario sigue autenticado como desde otro dispositivo). Aplica tanto a `rol = 'cliente'` (cambios solicitados en `/mi-cuenta`) como a `rol = 'administradora'` (cambios solicitados en `/admin/mi-cuenta`).
- **Validación del enlace (sin mutar estado en `GET`):** El servidor calcula `sha256({token})` y comprueba que existe en `TOKENS_ACCESO` con `tipo = 'cambio_email'`, `nuevo_email IS NOT NULL`, `fecha_hora_expiracion > NOW()`, y usuario asociado con `USUARIOS.deleted_at IS NULL` y `estado = 'activo'`:
  - **Si el enlace es válido:** muestra una pantalla de confirmación indicando el nuevo correo electrónico que pasará a asociarse a la cuenta (sin pedir contraseña ni repetir consentimiento) y un botón de envío (_Confirmar cambio de correo_, `POST /cuenta/cambio-email/{token}`, protegido con CSRF para evitar ejecuciones por escáneres de correo en `GET`). Al confirmarse, revalida que `nuevo_email` sigue libre entre `deleted_at IS NULL`, actualiza **`USUARIOS.email = token.nuevo_email`**, elimina físicamente el token, cierra todas las sesiones activas en `SESIONES` y anula `remember_token = NULL`, y **redirige a `/login`** con mensaje de confirmación para iniciar sesión con el nuevo correo y su contraseña habitual.
  - **Si el enlace es inválido, inexistente o ha caducado:** muestra una pantalla de error clara (_"Este enlace de confirmación de correo no es válido o ha caducado"_) indicando que su correo anterior sigue intacto y que puede volver a solicitar el cambio desde `/mi-cuenta` (o `/admin/mi-cuenta`).

---

# PARTE II — ENDPOINTS A IMPLEMENTAR

_(Rutas orientativas sujetas al enrutado final de la fase de implementación. **Todas las rutas se registran en `routes/web.php`** para compartir el middleware `web`, la sesión en base de datos y la protección CSRF. **Laravel Fortify se emplea exclusivamente para `login` y `logout`** —deshabilitando `Features::registration()`, `Features::resetPasswords()` y `Features::emailVerification()`—, de modo que no existen `GET/POST /register`, y los flujos de activación, recuperación y confirmación de baja por email operan con controlador propio sobre `TOKENS_ACCESO`)._

## A) Endpoints de Vistas (HTML)

### 1. `GET /`

- **Acceso:** Público (adapta la respuesta según haya sesión activa, `USUARIOS.estado` y `USUARIOS.bloqueado`; si `CONFIGURACIONES.instalacion_completada = false`, el middleware global redirige a `/login` o `/admin/primer-acceso`).
- **Respuesta:** Renderiza la vista principal descrita en la **Vista 1**. Cuando el usuario está autenticado (`estado = 'activo'`), inyecta únicamente los datos públicos/operativos necesarios (sin exponer jamás `notas`, `bloqueado` ni campos internos):
  - `CONFIGURACIONES` (`minutos_antelacion_reserva`, `minutos_antelacion_cancelacion`, `dias_max_antelacion_reserva`, `mostrar_precio`, `moneda`; nunca `instalacion_completada`).
  - `HORARIOS_SEMANALES` y `EXCEPCIONES_AGENDA` dentro del horizonte `dias_max_antelacion_reserva` (hasta las `23:59` de `hoy + N`).
  - Lista de perfiles dependientes vinculados al titular (`[{ id, nombre, sexo }]`, donde `tutor_id = auth.id` y `deleted_at IS NULL`).
  - Catálogo de `SERVICIOS` precargados (`deleted_at IS NULL` y `sexo_aplicable` compatible con el `sexo` del titular y, en su caso, el de sus perfiles dependientes para permitir el filtrado instantáneo en el navegador al cambiar de persona; ocultando `precio` si `mostrar_precio = false`).
  - Todas las citas activas vigentes (`estado = 'activa' AND fecha_hora_fin > NOW()`, ordenadas cronológicamente, cargando sus servicios con `withTrashed()` para mostrar el `<nombre del servicio>` limpio si alguno fue retirado del catálogo, e incluyendo `precio_total` y `moneda` congelada si `mostrar_precio = true`) del propio titular y, si procede, de cada uno de sus perfiles dependientes (incluyendo múltiples citas agendadas por la administradora), junto con la zona horaria oficial del salón (`Europe/Madrid`, centralizada en configuración) para el cálculo visual coherente con el servidor.

### 2. `GET /login`

- **Acceso:** Público solo para usuarios no autenticados (middleware `guest`).
- **Respuesta:** Renderiza el formulario de inicio de sesión descrito en la **Vista 2** (en modo de acceso inicial de administración con campos siempre vacíos si `CONFIGURACIONES.instalacion_completada = false`, o en modo normal si `true`; redirige a `/` / `/admin` / `/admin/primer-acceso` si ya existe sesión activa).

### 3. `GET /activacion/{token}`

- **Acceso:** Público solo para usuarios no autenticados (middleware `guest`).
- **Validaciones en servidor (solo lectura, sin consumir el token):**
  - Calcula `sha256({token})` y verifica si existe en `TOKENS_ACCESO` con `tipo = 'activacion'`, `fecha_hora_expiracion > NOW()`, `USUARIOS.deleted_at IS NULL` y `USUARIOS.estado = 'pendiente_activacion'`.
- **Respuesta:**
  - Si es válido y `USUARIOS.password IS NULL`: renderiza el formulario de activación inicial (creación de contraseña y aceptación RGPD) de la **Vista 3**.
  - Si es válido y `USUARIOS.password IS NOT NULL`: renderiza la pantalla de confirmación de nuevo correo y reactivación sin contraseña de la **Vista 3**.
  - Si es inválido o caducado: renderiza la pantalla de error amigable con el formulario de reenvío por `email` (`POST /activacion/reenviar`) y enlace a `/login`.

### 4. `GET /recuperacion/{token}`

- **Acceso:** Público solo para usuarios no autenticados (middleware `guest`).
- **Validaciones en servidor (solo lectura, sin consumir el token):**
  - Calcula `sha256({token})` y verifica si existe en `TOKENS_ACCESO` con `tipo = 'recuperacion'`, `fecha_hora_expiracion > NOW()`, `USUARIOS.deleted_at IS NULL` y `USUARIOS.estado = 'activo'` (bloqueado o no).
- **Respuesta:**
  - Si es válido: renderiza el formulario de nueva contraseña descrito en la **Vista 4**.
  - Si es inválido o caducado: renderiza la pantalla de error amigable con el formulario de solicitud por `email` (`POST /recuperacion/solicitar`) y enlace a `/login`.

### 5. `GET /cuenta/baja/{token}`

- **Acceso:** Público (middleware `web`; no exige sesión abierta para permitir confirmar desde otro dispositivo/cliente de correo, validando el token de un solo uso).
- **Validaciones en servidor (solo lectura, sin consumir el token para evitar ejecuciones por escáneres de correo):**
  - Calcula `sha256({token})` y verifica si existe en `TOKENS_ACCESO` con `tipo = 'baja'`, `fecha_hora_expiracion > NOW()` y `USUARIOS` con `rol = 'cliente'`, `deleted_at IS NULL` y `estado = 'activo'` (bloqueado o no).
- **Respuesta:**
  - Si es válido: renderiza la pantalla de confirmación final descrita en la **Vista 5**.
  - Si es inválido o caducado: renderiza la pantalla de error amigable con enlace a `/mi-cuenta` y `/`.

### 6. `GET /privacidad`

- **Acceso:** Público (sin necesidad de autenticación, una vez `CONFIGURACIONES.instalacion_completada = true`).
- **Respuesta:** Renderiza la página estática descrita en la **Vista 6**.

### 7. `GET /mi-cuenta`

- **Acceso:** Cliente titular autenticado (`middleware web, auth`; `rol = 'cliente'`, `estado = 'activo'`, `deleted_at IS NULL`, independientemente de `bloqueado`).
- **Respuesta:** Renderiza la **Vista 7** inyectando únicamente `nombre`, `email`, `telefono` y `sexo` del titular, el `nuevo_email` pendiente de confirmar si existe un token `tipo = 'cambio_email'` vigente (`fecha_hora_expiracion > NOW()`), el listado de sus dependientes vinculados (`[{ id, nombre, sexo }]`, `tutor_id = auth.id AND deleted_at IS NULL`), el formulario de cambio de contraseña y el acceso a baja RGPD.

### 8. `GET /cuenta/cambio-email/{token}`

- **Acceso:** Público **sin middleware `guest`** (accesible con o sin sesión abierta; compartido para `rol = 'cliente'` y `rol = 'administradora'`).
- **Validaciones en servidor (solo lectura, sin consumir el token):**
  - Calcula `sha256({token})` y verifica si existe en `TOKENS_ACCESO` con `tipo = 'cambio_email'`, `nuevo_email IS NOT NULL`, `fecha_hora_expiracion > NOW()`, `USUARIOS.deleted_at IS NULL` y `USUARIOS.estado = 'activo'`.
- **Respuesta:**
  - Si es válido: renderiza la pantalla de confirmación de cambio de correo descrita en la **Vista 8**.
  - Si es inválido o caducado: renderiza la pantalla de error amigable indicando que el correo anterior sigue vigente.

---

## B) Endpoints de Autenticación (Laravel Fortify) y Activación / Recuperación (controlador propio sobre `TOKENS_ACCESO`)

### 9. `POST /login`

- **Acceso:** Público solo para usuarios no autenticados (middleware `guest`, protegido con token CSRF y límite de intentos / _rate limiting_ frente a fuerza bruta).
- **Parámetros de entrada (form / JSON):**
  - `email` (obligatorio, formato email).
  - `password` (obligatorio).
  - `remember` (booleano, **opcional**).
- **Validaciones estrictas en servidor:**
  1. Si `CONFIGURACIONES.instalacion_completada = false`: aceptar únicamente el acceso de la cuenta `rol = 'administradora'` con su correo y contraseña provisional (rechazando cualquier otro intento con mensaje genérico) y redirigir obligatoriamente a **`/admin/primer-acceso`**.
  2. Comprobar si existe un usuario no eliminado (`USUARIOS.deleted_at IS NULL`) con ese `email` y si se encuentra en **`estado = 'pendiente_activacion'`**; en tal caso, rechazar el acceso devolviendo el mensaje específico indicando que **debe confirmar su correo electrónico** (para activar o reactivar su cuenta).
  3. Verificar que la contraseña coincide con el hash almacenado (`Bcrypt` / `Argon2`) y que el usuario no está eliminado lógicamente (`USUARIOS.deleted_at IS NULL`, aplicado automáticamente por `SoftDeletes`) y su estado es **`estado = 'activo'`** (permitiendo acceder tanto si `bloqueado = false` como si `bloqueado = true`).
- **Acciones si es válido (`302 Found`):**
  - Regenera el identificador de sesión en `SESIONES` (prevención de _session fixation_) y asocia `usuario_id`.
  - Si `remember = true` (y `instalacion_completada = true`), genera/almacena el token persistente en `USUARIOS.remember_token` y emite la cookie cifrada `HttpOnly` / `SameSite`.
  - Redirige a **`/admin/primer-acceso`** (si `instalacion_completada = false`), a **`/`** (si `rol = 'cliente'`) o a **`/admin`** (que redirige a `/admin/citas`, si `rol = 'administradora'`).
- **Errores:**
  - Devuelve a `/login` con el aviso específico de confirmación de correo si `estado = 'pendiente_activacion'`, o con mensaje genérico de credenciales incorrectas en el resto de fallos (y `429 Too Many Requests` si se supera el límite de intentos).

### 10. `POST /logout`

- **Acceso:** Usuario autenticado (middleware `auth`, protegido con token CSRF).
- **Acciones en servidor (`302 Found`):**
  - Cierra la sesión actual eliminando/invalidando su registro en `SESIONES`, regenera el token CSRF y limpia la cookie de sesión (y la cookie de _"Recuérdame"_ si estaba presente).
  - Redirige a **`/`** (o a `/login` si `CONFIGURACIONES.instalacion_completada = false`).

### 11. `POST /activacion/{token}`

- **Acceso:** Público solo para usuarios no autenticados (middleware `guest`, protegido con token CSRF).
- **Parámetros de entrada (form):**
  - **Solo cuando `USUARIOS.password IS NULL` (activación inicial):** `password` (obligatorio, mínimo 8 caracteres centralizado en configuración), `password_confirmation` (obligatorio, debe coincidir con `password`) y `acepta_privacidad` (booleano obligatorio, debe ser `true`).
  - **Cuando `USUARIOS.password IS NOT NULL` (reactivación tras cambio/reasignación desde `/admin/clientes`):** sin campos de contraseña ni privacidad (solo confirmación con token CSRF).
- **Validaciones y acciones en servidor (dentro de transacción con bloqueo de fila):**
  1. Calcula `sha256({token})` y comprueba nuevamente que existe en `TOKENS_ACCESO` con `tipo = 'activacion'`, `fecha_hora_expiracion > NOW()`, `USUARIOS.deleted_at IS NULL` y `USUARIOS.estado = 'pendiente_activacion'`.
  2. **Si `USUARIOS.password IS NULL`:** valida `password`, `password_confirmation` y `acepta_privacidad`; actualiza `USUARIOS` (`password = Hash::make(password)`, `estado = 'activo'`, `fecha_hora_consentimiento = NOW()`); **elimina físicamente (`DELETE`)** el token consumido (y cualquier otro token previo de `tipo = 'activacion'` del usuario); **inicia sesión automáticamente** regenerando la sesión en `SESIONES` y redirige (`302 Found`) a **`/`** con mensaje flash de bienvenida.
  3. **Si `USUARIOS.password IS NOT NULL`:** conserva intactos `password`, `fecha_hora_consentimiento` y `bloqueado`; actualiza `USUARIOS.estado = 'activo'`; **elimina físicamente (`DELETE`)** el token consumido (y cualquier otro token previo de `tipo = 'activacion'` del usuario); y **redirige (`302 Found`) a `/login` sin iniciar sesión automáticamente** con mensaje de confirmación para acceder con su nuevo correo y su contraseña habitual.
- **Errores:**
  - Si falla la validación de contraseña o privacidad: devuelve a la vista del formulario con mensajes claros de validación.
  - Si el token ha expirado o dejó de ser válido: muestra la pantalla de error de la **Vista 3** con la opción de reenvío por `email`.

### 12. `POST /activacion/reenviar`

- **Acceso:** Público solo para usuarios no autenticados (middleware `guest`, protegido con token CSRF y **límite de frecuencia / _rate limiting_** para evitar abuso o envíos masivos de correo). Reutilizado tanto desde la modal de aviso en `/login` (enviando el `email` ya tecleado) como desde la pantalla de error de `/activacion/{token}` (mediante su formulario de `email`).
- **Parámetros de entrada (form / JSON):**
  - `email` (obligatorio, formato email).
- **Validaciones estrictas en servidor:**
  1. Verificar que no se ha superado el límite de reenvíos recientes (_rate limit_).
  2. Comprobar si existe un usuario no eliminado (`USUARIOS.deleted_at IS NULL`) con ese `email` en **`USUARIOS.estado = 'pendiente_activacion'`**.
- **Acciones (`200 OK` / `302 Found`):**
  - Si el usuario existe y está en `pendiente_activacion`: elimina físicamente cualquier token previo en `TOKENS_ACCESO` con `tipo = 'activacion'` para ese usuario, genera un nuevo token aleatorio seguro, almacena su hash SHA-256 con nueva `fecha_hora_expiracion = NOW() + 72 h` (valor centralizado en el archivo de configuración general) en `TOKENS_ACCESO` (`tipo = 'activacion'`) y reenvía el correo automático con el enlace `/activacion/{token_claro}`, **seleccionando automáticamente la Plantilla n.º 2 (activación inicial) si `USUARIOS.password IS NULL` o la Plantilla n.º 3 (reactivación sin contraseña) si `USUARIOS.password IS NOT NULL`**.
  - Responde siempre con un **mensaje neutro de confirmación** (_"Si ese correo corresponde a una cuenta pendiente de confirmación, te hemos enviado un nuevo enlace; revisa tu bandeja de entrada y spam"_) para evitar la enumeración de correos registrados.
- **Errores:**
  - `429 Too Many Requests` si solicita demasiados reenvíos seguidos, informándole de que espere unos minutos antes de volver a intentarlo.

### 13. `POST /recuperacion/solicitar`

- **Acceso:** Público solo para usuarios no autenticados (middleware `guest`, protegido con token CSRF y **límite de frecuencia / _rate limiting_**). Invocado desde la modal _"¿Has olvidado tu contraseña?"_ en `/login` y desde la pantalla de error de `/recuperacion/{token}`.
- **Parámetros de entrada (form / JSON):**
  - `email` (obligatorio, formato email).
- **Validaciones estrictas en servidor:**
  1. Verificar que no se ha superado el límite de solicitudes recientes (_rate limit_).
  2. Comprobar si existe un usuario (`rol = 'cliente'` o `rol = 'administradora'`) con ese `email` que tenga **`USUARIOS.deleted_at IS NULL`** (aplicado automáticamente por `SoftDeletes`) y **`USUARIOS.estado = 'activo'`** (con `bloqueado = false` o `true`; excluyendo `'sin_acceso'`, `'pendiente_activacion'` y usuarios eliminados lógicamente).
- **Acciones (`200 OK` / `302 Found`):**
  - Si el usuario existe y cumple las condiciones: elimina físicamente cualquier token previo en `TOKENS_ACCESO` con `tipo = 'recuperacion'` para ese usuario, genera un nuevo token aleatorio seguro, almacena su hash SHA-256 en `TOKENS_ACCESO` (`tipo = 'recuperacion'`) con vigencia de **`60 minutos`** (centralizada en el archivo de configuración general) y envía el correo automático con el enlace `/recuperacion/{token_claro}`.
  - Responde siempre con el **mismo mensaje neutro** (_"Si esa dirección de correo corresponde a una cuenta válida, recibirás un correo con el enlace de recuperación"_), sin revelar si la cuenta existe o su estado interno.
- **Errores:**
  - `429 Too Many Requests` si solicita demasiados envíos seguidos.

### 14. `POST /recuperacion/{token}`

- **Acceso:** Público solo para usuarios no autenticados (middleware `guest`, protegido con token CSRF y _rate limiting_).
- **Parámetros de entrada (form):**
  - `password` (obligatorio, mínimo 8 caracteres centralizado en configuración).
  - `password_confirmation` (obligatorio, debe coincidir con `password`).
- **Validaciones y acciones en servidor (dentro de transacción con bloqueo de fila):**
  1. Calcula `sha256({token})` y comprueba nuevamente que existe en `TOKENS_ACCESO` con `tipo = 'recuperacion'`, `fecha_hora_expiracion > NOW()`, `USUARIOS.deleted_at IS NULL` y `USUARIOS.estado = 'activo'` (bloqueado o no).
  2. Valida `password` y `password_confirmation`.
  3. Actualiza `USUARIOS`: `password = Hash::make(password)` (`Bcrypt` / `Argon2`) y anula/regenera `remember_token` (invalidando cualquier cookie persistente anterior).
  4. **Elimina todas las sesiones activas** del usuario en `SESIONES` (`WHERE usuario_id = ...`), cerrando sesión de inmediato en cualquier otro navegador o dispositivo (conforme al apartado 5 de la especificación).
  5. **Elimina físicamente (`DELETE`)** el token consumido (y cualquier otro token previo de `tipo = 'recuperacion'` del usuario) en `TOKENS_ACCESO`.
  6. Redirige (`302 Found`) a **`/login` sin autenticar automáticamente**, mostrando un mensaje flash confirmando que la contraseña se ha actualizado correctamente para que el usuario inicie sesión con ella.
- **Errores:**
  - Si falla la validación de contraseña: devuelve al formulario con mensajes claros.
  - Si el token ha expirado o dejó de ser válido: muestra la pantalla de error de la **Vista 4** con la opción de solicitar un nuevo enlace.

### 15. `POST /cuenta/cambio-email/{token}`

- **Acceso:** Público **sin middleware `guest`** (middleware `web`, protegido con token CSRF y _rate limiting_; compartido para `rol = 'cliente'` y `rol = 'administradora'`, accesible con o sin sesión abierta).
- **Validaciones y acciones en servidor (dentro de transacción con bloqueo de fila, `302 Found`):**
  1. Calcula `sha256({token})` y comprueba nuevamente que existe en `TOKENS_ACCESO` con `tipo = 'cambio_email'`, `nuevo_email IS NOT NULL`, `fecha_hora_expiracion > NOW()`, `USUARIOS.deleted_at IS NULL` y `USUARIOS.estado = 'activo'`.
  2. Revalida que `token.nuevo_email` sigue siendo único entre usuarios con `deleted_at IS NULL` (excluyendo al propio usuario); si fue ocupado entretanto, rechaza con mensaje claro sin alterar `USUARIOS.email`.
  3. Actualiza `USUARIOS.email = token.nuevo_email` y `USUARIOS.remember_token = NULL` (conservando `password`, `fecha_hora_consentimiento`, `estado = 'activo'` y `bloqueado`).
  4. **Elimina todas las sesiones activas** del usuario en `SESIONES` (`WHERE usuario_id = ...`).
  5. **Elimina físicamente (`DELETE`)** el token consumido (y cualquier otro token previo de `tipo = 'cambio_email'` del usuario) en `TOKENS_ACCESO`.
  6. Redirige (`302 Found`) a **`/login` sin iniciar sesión automáticamente**, mostrando un mensaje flash confirmando el cambio de correo para iniciar sesión con su nuevo email y contraseña habitual.
- **Errores:**
  - Si el token ha expirado o dejó de ser válido: muestra la pantalla de error de la **Vista 8** indicando que su correo anterior permanece intacto.

---

## C) Endpoints de Datos y Acciones del Cliente (JSON / AJAX en `routes/web.php`)

_(Todos los endpoints de este bloque se registran en `routes/web.php` —sin prefijo `/api` ni `routes/api.php` stateless— para aprovechar automáticamente el middleware `web`, la cookie de sesión en BD y la protección CSRF, aplicando **Route Model Binding** donde corresponda)._

### 16. `GET /agenda/citas-semana`

- **Acceso:** Usuario autenticado (middleware `web`, `auth`; `rol = 'cliente'`, `estado = 'activo'` y `bloqueado = false`).
- **Parámetros de entrada (query):**
  - `fecha_inicio` (`YYYY-MM-DD`): lunes (o fecha de inicio) de la semana solicitada.
- **Validaciones en servidor:**
  - Comprobar que la semana solicitada **no es anterior a la semana actual** y que **su inicio no supera `hoy + CONFIGURACIONES.dias_max_antelacion_reserva`** (permitiendo consultar la semana que contiene el día límite `hoy + N` hasta las `23:59`).
- **Respuesta (`200 OK`):**
  - Lista de intervalos ocupados de las `CITAS` con `estado = 'activa'` dentro de esa semana: `[{ fecha_hora_inicio, fecha_hora_fin }]`.
  - _(Privacidad RGPD: nunca devuelve identificadores de usuario, nombres, teléfonos, notas ni servicios de terceros)._

### 17. `POST /citas`

- **Acceso:** Usuario autenticado (middleware `web`, `auth`, protegido con CSRF; `rol = 'cliente'`, `estado = 'activo'` y `bloqueado = false`).
- **Parámetros de entrada (JSON):**
  - `usuario_objetivo_id` (entero, **opcional**; si se omite se asigna al propio usuario autenticado; si se indica, debe corresponder a un perfil dependiente suyo).
  - `servicios`: array de IDs de `SERVICIOS` (mínimo 1).
  - `fecha_hora_inicio`: fecha y hora exacta elegida por el cliente (`DATETIME`).
- **Validaciones estrictas en servidor (dentro de transacción):**
  1. Verificar que el usuario titular autenticado sigue habilitado para reservar (`USUARIOS.deleted_at IS NULL`, `estado = 'activo'` y `bloqueado = false`).
  2. Resolver la persona destinataria (`usuario_objetivo`): comprobar que `usuario_objetivo_id` es el propio `auth.id` o bien un perfil dependiente activo vinculado al titular (`tutor_id = auth.id`, `deleted_at IS NULL`, `rol = 'cliente'`); rechazar con `403 Forbidden` en caso contrario.
  3. Verificar que la **persona destinataria** (`usuario_objetivo`) **no tiene ninguna otra cita activa vigente (`estado = 'activa' AND fecha_hora_fin > NOW()`)** (ya sea creada por el cliente/tutor o por la administradora).
  4. Verificar que todos los `servicios` existen, no están eliminados lógicamente (`SERVICIOS.deleted_at IS NULL`) y su `sexo_aplicable` es compatible con **`usuario_objetivo.sexo`**; recalcular `duracion_total`, `fecha_hora_fin` y `precio_total` (congelando la `moneda` vigente de `CONFIGURACIONES.moneda`) en servidor (nunca confiar en el cálculo del cliente).
  5. Verificar `CONFIGURACIONES.minutos_antelacion_reserva` y `CONFIGURACIONES.dias_max_antelacion_reserva` (hasta las `23:59` de `hoy + N`) usando el servidor como autoridad temporal única en la zona horaria oficial del salón (`Europe/Madrid`, con independencia del huso o reloj del navegador).
  6. Verificar precisión en minutos enteros (granularidad fija de 1 minuto en el MVP, sin segundos).
  7. Verificar que `[fecha_hora_inicio, fecha_hora_fin]` encaja íntegramente dentro de un tramo activo efectivo (`HORARIOS_SEMANALES` + `EXCEPCIONES_AGENDA` `apertura` − `cierre`).
  8. Verificar ausencia de solapamiento con cualquier otra cita en `estado = 'activa'` (`fecha_hora_inicio < nueva_fin AND fecha_hora_fin > nueva_inicio`).
- **Acciones si es válido (`201 Created`):**
  - Inserta en `CITAS` (`estado = 'activa'`, `creada_por = 'cliente'`, `fecha_hora_creacion = NOW()`, `precio_total`, `moneda`, `usuario_id = usuario_objetivo.id`) y sus filas en `CITAS_SERVICIOS`.
  - Dispara el correo de confirmación al email del titular/tutor (indicando el nombre del dependiente si procede) y el correo de notificación a la administradora.
  - Devuelve el detalle completo de la cita creada para mostrar el resumen recordatorio.
- **Errores:**
  - `409 Conflict` si el hueco acaba de ser ocupado por otra cita (el frontend mantiene los servicios seleccionados y refresca la semana).
  - `422 Unprocessable Entity` / `403 Forbidden` con mensaje claro si falla cualquier regla de negocio, si la persona destinataria ya tiene cita activa vigente, si el tutor está bloqueado o si el dependiente no pertenece al titular.

### 18. `POST /citas/{cita}/cancelar`

- **Acceso:** Usuario autenticado (middleware `web`, `auth`, protegido con CSRF; `rol = 'cliente'`, `estado = 'activo'`, con `bloqueado = false` o `true`, siempre que la cita `{cita}` pertenezca al propio usuario autenticado **o a uno de sus perfiles dependientes vinculados** con `tutor_id = auth.id` y `deleted_at IS NULL`; inyectada mediante _Route Model Binding_ `Cita $cita`).
- **Parámetros de entrada (JSON):**
  - `motivo_cancelacion` (string, **opcional**).
- **Validaciones estrictas en servidor:**
  1. Verificar que la cita `{cita}` pertenece al usuario autenticado o a un dependiente suyo no eliminado, está en `estado = 'activa'` y **aún no ha comenzado (`fecha_hora_inicio > NOW()`)**.
  2. Verificar que `fecha_hora_inicio - NOW() >= CONFIGURACIONES.minutos_antelacion_cancelacion` (`0` = sin antelación mínima, permitiendo cancelar hasta justo antes de `fecha_hora_inicio`; si no se cumple, rechazar con `422` y aviso de contactar con la profesional).
- **Acciones si es válido (`200 OK`):**
  - Actualiza `CITAS`: `estado = 'cancelada'`, `cancelada_por = 'cliente'`, `motivo_cancelacion` (o `NULL` si vacío) y `fecha_hora_cancelacion = NOW()`.
  - Envía correo de confirmación de cancelación al email del titular/tutor (cargando servicios con `withTrashed()` para mostrar únicamente el `<nombre del servicio>` limpio al cliente e indicando para quién era la cita si corresponde a un dependiente) y correo de aviso a la administradora (n.º 10, con cliente/dependiente, tramo liberado, servicios —como `<nombre del servicio> (eliminado en <fecha/hora>)` si alguno fue eliminado— y motivo o texto por defecto).

### 19. `PUT /mi-cuenta`

- **Acceso:** Cliente titular autenticado (`middleware web, auth`, CSRF; `rol = 'cliente'`, `estado = 'activo'`, `deleted_at IS NULL`, con `bloqueado = false` o `true`).
- **Parámetros de entrada (form / JSON):**
  - `nombre` (obligatorio), `sexo` (`'hombre'`|`'mujer'`, obligatorio), `telefono` (opcional), `email` (obligatorio, **no vaciable**), `password_actual` (obligatorio **únicamente si `email` difiere del actual**).
- **Validaciones y acciones en servidor:**
  1. Ignora/impide cualquier modificación de `rol`, `estado`, `bloqueado`, `notas`, `tutor_id`, `fecha_hora_registro` o `fecha_hora_consentimiento`.
  2. Normaliza `telefono` a E.164 (`+34` por defecto para 9 dígitos españoles o prefijo internacional `+...`) y valida unicidad de `telefono` y `email` entre usuarios con `deleted_at IS NULL` (excluyéndose a sí mismo).
  3. **Si cambia `sexo`:** comprueba que el titular no tiene ninguna **cita activa vigente (`estado = 'activa' AND fecha_hora_fin > NOW()`)** con servicios incompatibles (`sexo_aplicable != 'ambos'`, cargando los servicios de la cita con `withTrashed()`); si existe alguna, rechaza con `422` indicando que debe anularla primero.
  4. Actualiza `nombre`, `sexo` y `telefono`.
  5. **Si `email` difiere del actual:** valida `password_actual` frente al hash almacenado; **no modifica aún `USUARIOS.email` ni `estado`**; elimina tokens previos `tipo = 'cambio_email'` del usuario, genera un nuevo token (`tipo = 'cambio_email'`, `nuevo_email`, vigencia `60 min` desde configuración general) y envía la **Plantilla n.º 3** a `nuevo_email` con el enlace `/cuenta/cambio-email/{token}`, informando en pantalla de que el cambio no será efectivo hasta confirmarlo desde el nuevo correo.

### 20. `PUT /mi-cuenta/password`

- **Acceso:** Cliente titular autenticado (`middleware web, auth`, CSRF; `rol = 'cliente'`, `estado = 'activo'`, `deleted_at IS NULL`, con `bloqueado = false` o `true`).
- **Parámetros de entrada (form / JSON):** `password_actual` (obligatorio), `password` (obligatorio, mínimo 8 caracteres centralizado en configuración y distinta de la actual), `password_confirmation` (obligatorio, coincidente).
- **Acciones (`200 OK` / `302 Found`):** actualiza `USUARIOS.password = Hash::make(password)`, anula `remember_token = NULL`, elimina el resto de sesiones del usuario en `SESIONES` manteniendo/regenerando la sesión actual y devuelve confirmación en `/mi-cuenta`.

### 21. `PUT /mi-cuenta/dependientes/{usuario}`

- **Acceso:** Cliente titular autenticado (`middleware web, auth`, CSRF; *Route Model Binding* `Usuario $usuario`).
- **Parámetros de entrada (form / JSON):** únicamente `nombre` (obligatorio) y `sexo` (`'hombre'`|`'mujer'`, obligatorio).
- **Validaciones y acciones en servidor:**
  1. Verificar estrictamente que `$usuario->tutor_id === auth.id`, `$usuario->rol === 'cliente'` y `$usuario->deleted_at === null` (`403 Forbidden` en caso contrario).
  2. Ignorar/impedir cualquier intento de enviar `email`, `telefono`, `password`, `notas`, `tutor_id`, `estado` o `bloqueado`.
  3. **Si cambia `sexo`:** comprobar que el dependiente no tiene ninguna **cita activa vigente (`estado = 'activa' AND fecha_hora_fin > NOW()`)** con servicios incompatibles (`sexo_aplicable != 'ambos'`, cargando los servicios de la cita con `withTrashed()`); si existe alguna, rechazar con `422`.
  4. Actualiza `nombre` y `sexo` y devuelve confirmación en `/mi-cuenta`.

### 22. `POST /cuenta/baja/solicitar`

- **Acceso:** Usuario autenticado desde `/mi-cuenta` (middleware `web`, `auth`, protegido con CSRF y _rate limiting_; **exclusivamente `rol = 'cliente'`**, `estado = 'activo'`, con `bloqueado = false` o `true`; prohibido para `rol = 'administradora'`).
- **Parámetros de entrada (JSON):**
  - `confirmacion_doble` (`boolean = true`, como respaldo de la doble confirmación exigida en la modal de `/mi-cuenta`).
- **Acciones en servidor (`200 OK`):**
  1. Elimina físicamente cualquier token previo en `TOKENS_ACCESO` con `tipo = 'baja'` para el usuario autenticado.
  2. Genera un nuevo token aleatorio seguro, almacena su hash SHA-256 en `TOKENS_ACCESO` (`tipo = 'baja'`) con vigencia de **`60 minutos`** (centralizada en el archivo de configuración general) y envía al `USUARIOS.email` del titular un correo electrónico con el enlace de confirmación `/cuenta/baja/{token_claro}`.
  3. **No desactiva todavía la cuenta** ni cierra sesiones hasta que el titular confirme desde dicho enlace, devolviendo confirmación para que revise su bandeja de entrada.

### 23. `POST /cuenta/baja/{token}`

- **Acceso:** Público (middleware `web`, protegido con CSRF y _rate limiting_; valida la autorización mediante el token criptográfico de un solo uso; **exclusivamente `rol = 'cliente'`**).
- **Validaciones y acciones en servidor (dentro de transacción con bloqueo de fila, `302 Found`):**
  1. Calcula `sha256({token})` y comprueba nuevamente que existe en `TOKENS_ACCESO` con `tipo = 'baja'`, `fecha_hora_expiracion > NOW()` y usuario asociado con `rol = 'cliente'`, `USUARIOS.deleted_at IS NULL` y `USUARIOS.estado = 'activo'` (con `bloqueado = false` o `true`).
  2. Aplica **borrado lógico (_Soft Delete_)** en `USUARIOS`: `deleted_at = NOW()` y `remember_token = NULL` al titular (**conservando intacto su atributo `bloqueado`**) **y en cascada** (`deleted_at = NOW()`) a todos sus perfiles dependientes aún vinculados (`WHERE tutor_id = usuario.id AND deleted_at IS NULL`, sin afectar a antiguos dependientes ya independizados con `tutor_id IS NULL`). Al exigirse la unicidad de `email` y `telefono` únicamente entre registros no eliminados (`deleted_at IS NULL`, validada en backend con posible respaldo en MySQL 8 mediante columna virtual generada `activo_flag` e índices `UNIQUE` compuestos), dichos datos quedan libres para eventuales nuevos registros activos sin alterar ni reactivar jamás la fila bloqueada legalmente.
  3. Elimina todas las filas de `SESIONES` asociadas al usuario (cerrando sesión en todos los dispositivos).
  4. **Elimina físicamente (`DELETE`)** todos los tokens pendientes del usuario en `TOKENS_ACCESO` (incluyendo el token consumido de `tipo = 'baja'` y cualquier token de recuperación/activación/cambio de email previo).
  5. **Conserva sin cancelar las posibles citas activas vigentes (`estado = 'activa' AND fecha_hora_fin > NOW()`)** tanto del titular como de sus dependientes dados de baja en cascada en `CITAS`: el sistema **no volverá a enviar recordatorios ni correos automáticos** al titular (excluido por `deleted_at IS NOT NULL`), pero dichas citas activas vigentes (con los datos visibles mediante `withTrashed()`) seguirán siendo visibles únicamente para la administradora en su panel hasta que finalicen o se cancelen.
  6. Envía un **correo electrónico de aviso a la administradora** (n.º 11) informando de la baja de la cuenta (y de los dependientes afectados en cascada, si los hubiera) y detallando, si existen, las citas activas vigentes de ambos (cargando sus servicios con `withTrashed()` y mostrándolos como `<nombre del servicio> (eliminado en <fecha/hora>)` si alguno fue retirado del catálogo) para que decida si las mantiene o las cancela manualmente.
  7. Envía al titular el correo electrónico final confirmando la baja definitiva (y la de sus dependientes vinculados), el bloqueo legal de datos conforme al art. 32 de la LOPDGDD y recordando —en caso de existir citas activas vigentes— que estas no se han cancelado automáticamente.
  8. Redirige a **`/`** en estado no autenticado con mensaje informativo de confirmación.
- **Errores:**
  - Si el token ha expirado o dejó de ser válido: muestra la pantalla de error de la **Vista 5** con enlace a `/mi-cuenta` y `/`.

---

# PARTE III — EVOLUCIONES FUTURAS (FUERA DEL MVP)

- **Bloqueo temporal de huecos mientras el cliente confirma (_soft-lock_ / TTL):** En este MVP se prescinde deliberadamente del bloqueo temporal al hacer clic en un tramo libre (dada la baja concurrencia esperada en una peluquería unipersonal y conforme al Principio I de simplicidad), resolviendo la colisión remota mediante validación transaccional en `POST /citas` y conservando los servicios seleccionados en el navegador. Como evolución futura ante un aumento de tráfico o múltiples agendas, se contempla añadir el estado `'pendiente'` en `CITAS`, un parámetro configurable de duración del bloqueo en `CONFIGURACIONES` (p. ej. 5 minutos) evaluado frente a `CITAS.fecha_hora_creacion`, la actualización de tramo durante la confirmación y el borrado físico si el usuario descarta la modal.
- **Salto horario mínimo configurable (`salto_horario_minutos`):** En este MVP la granularidad mínima se fija (hardcodea) en **1 minuto** en todo el sistema (en coherencia con `HORARIOS_SEMANALES` y `EXCEPCIONES_AGENDA`, sin contemplar segundos), eliminando el atributo `salto_horario_minutos` de `CONFIGURACIONES`. Hacer configurable este parámetro (p. ej. 5 o 15 minutos) se documenta como posible mejora futura para evitar que un cliente desplace manualmente el inicio de su cita a una hora menos redonda dentro de un hueco libre (p. ej. `12:07–12:37` en un hueco `12:00–12:45`, generando pequeños restos de 7–8 minutos difíciles de aprovechar; riesgo muy atenuado en el MVP porque la modal propone `T_inicio` por defecto). Su futura implementación deberá abordar explícitamente la problemática asociada: exigir validaciones de múltiplos tanto al reservar citas como en `SERVICIOS.duracion_minutos`, y gestionar la **inconsistencia retroactiva** que surgiría si la administradora modificara dicho parámetro (p. ej. de 5 a 10 min) cuando ya existieran servicios creados con duraciones que dejarían de ser múltiplos (p. ej. 15 o 25 min).
- **Selección interactiva del huso horario durante la instalación inicial:** En este MVP la zona horaria oficial del salón (`Europe/Madrid`, CET/CEST automático) se fija en el archivo centralizado de configuración general (sin tabla ni edición web). Permitir seleccionarla durante el asistente de instalación inicial (bloqueada después) para despliegues en otras ubicaciones queda reservado como evolución futura.
- **Desglose histórico de precio y duración por servicio en `CITAS_SERVICIOS` y facturación detallada:** En este MVP cada cita congela su duración total en `[fecha_hora_inicio, fecha_hora_fin]` y su importe en `CITAS.precio_total`; guardar `precio` y `duracion_minutos` por línea en `CITAS_SERVICIOS` para emitir facturas detalladas queda reservado como evolución futura.
