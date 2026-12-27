# Rutas Privadas y Endpoints de Administración — CitaYa (MVP)

> **Alcance:** Este documento recoge todas las vistas del panel de administración accesibles en el navegador y los endpoints backend correspondientes en el MVP de **CitaYa** (primer acceso de configuración inicial de contraseña, agenda semanal administrativa, gestión de citas, clientes y perfiles dependientes, horario semanal, excepciones de agenda, catálogo de servicios, consulta de los 11 emails automáticos, reglas de recordatorio, configuración general, incidencias y gestión de cuenta propia en `/admin/mi-cuenta`). **El acceso está restringido exclusivamente a la administradora (`USUARIOS.rol = 'administradora'`)**, operando siempre bajo el prefijo `/admin`. Las referencias a *query strings* para trasladar estado entre vistas se plantean como **posibilidad orientativa de implementación** para un enfoque clásico con Blade y JS nativo, sin carácter vinculante si en la fase de desarrollo se optara por Livewire u otro mecanismo equivalente.

---

# PARTE I — VISTAS EN EL NAVEGADOR

### Elementos comunes en todas las vistas administrativas (`/admin/*`)
Todas las páginas de administración (una vez completada la instalación inicial, `CONFIGURACIONES.instalacion_completada = true`) comparten una estructura común de navegación y sesión:
- **Cabecera común (*header*):** análoga a las vistas públicas, muestra el indicador identificativo de la administradora autenticada (p. ej. avatar/inicial de su nombre) que despliega un ***dropdown* con dos opciones**:
  1. **_"Mi cuenta"_** → navega a **`/admin/mi-cuenta`**.
  2. **_"Cerrar sesión"_** → invoca **`POST /logout`** (compartido con las rutas públicas).
- **Barra lateral izquierda (*sidebar*) colapsable:** contiene los enlaces verticales (de arriba a abajo) a las **10 secciones** del panel administrativo:
  1. Citas (`/admin/citas`)
  2. Clientes (`/admin/clientes`)
  3. Horario semanal (`/admin/horario-semanal`)
  4. Excepciones de agenda (`/admin/excepciones-agenda`)
  5. Servicios (`/admin/servicios`)
  6. Emails automáticos (`/admin/emails`)
  7. Recordatorios (`/admin/recordatorios`)
  8. Configuración (`/admin/configuracion`)
  9. Incidencias (`/admin/incidencias`)
  10. Mi cuenta (`/admin/mi-cuenta`)
  - El enlace activo correspondiente a la sección actual se distingue visualmente mediante estilos diferenciados.
- **Acceso, instalación inicial pendiente y redirección de entrada (`/admin`):**
  - Mientras **`CONFIGURACIONES.instalacion_completada = false`**, cualquier petición a `/admin/*` sin sesión redirige a `/login` y, si la administradora se ha autenticado con su contraseña provisional, cualquier ruta distinta de `/admin/primer-acceso` y `POST /logout` redirige obligatoriamente a **`/admin/primer-acceso`**.
  - Con `instalacion_completada = true`, al iniciar sesión en `/login` con `rol = 'administradora'` (o al acceder directamente a `/admin`), el sistema redirige automáticamente a **`/admin/citas`** (la agenda semanal como vista principal por defecto). Si un usuario no autenticado intenta acceder a cualquier ruta `/admin/*` es redirigido a `/login`; si accede un usuario autenticado con `rol = 'cliente'`, se deniega el acceso (`403 Forbidden` o redirección a `/`).

---

## Vista 0: `/admin/primer-acceso` — Establecimiento inicial obligatorio de contraseña de la administradora

- **Acceso:** Exclusivamente para la cuenta `rol = 'administradora'` autenticada con su contraseña provisional mientras **`CONFIGURACIONES.instalacion_completada = false`**. Una vez establecida su contraseña definitiva (`instalacion_completada = true`), esta vista queda **permanentemente inaccesible** (redirige a `/admin/citas`).
- **Interfaz aislada:** **no muestra el *sidebar* ni enlace a `/admin/mi-cuenta` ni al resto de secciones**; presenta únicamente el botón de *logout* y un formulario obligatorio con `password` (mínimo **8 caracteres**, distinta de la contraseña provisional del `.env`) y `password_confirmation` (coincidente).
- **Resultado:** al enviarse con éxito (`POST /admin/primer-acceso`), guarda el nuevo hash en `USUARIOS.password`, actualiza **`CONFIGURACIONES.instalacion_completada = true`**, regenera la sesión y redirige a `/admin/citas`, desbloqueando todas las vistas públicas y administrativas.

---

## Vista 1: `/admin/citas` — Agenda semanal administrativa y preparación de nueva cita

### 1.A. Agenda semanal y navegación sin restricciones
- Muestra una **agenda semanal** únicamente con los **tramos activos** de cada jornada (`HORARIOS_SEMANALES` + `EXCEPCIONES_AGENDA` de tipo `apertura` − `cierre`), análoga a la vista pública `/`.
- **Sin límites temporales para la administradora:** no rige el horizonte máximo (`CONFIGURACIONES.dias_max_antelacion_reserva`) ni se impide navegar hacia **semanas pasadas**, permitiendo agendar con cualquier antelación y repasar citas anteriores.
- **Tramos ocupados clicables (solo citas `activas`):** la agenda muestra únicamente las citas en `estado = 'activa'` (pasadas o futuras; nunca las citas con `estado = 'cancelada'`, cuyo hueco queda libre y que se consultan en `/admin/incidencias`). A diferencia del cliente (que solo ve bloques grises opacos sin datos), la administradora puede hacer clic sobre cualquier cita activa (pasada o futura) para abrir su detalle en **`/admin/citas/{cita}`**.
- **Sin límite de cita activa ni antelación mínima:** no aplican `minutos_antelacion_reserva` ni el límite de una cita activa por cliente; la administradora puede agendar varias citas activas a nombre de un mismo cliente si lo precisa.
- **Refresco de citas:** cada vez que se cambia de semana o se añade/quita un servicio, se solicitan al servidor las citas actualizadas de la semana visualizada para refrescar la agenda. El cálculo visual de huecos libres (en verde) y tramos seleccionables donde cabe `duracion_total` se realiza en el navegador.

### 1.B. Selección de cliente / sexo y buscador de servicios (en navegador)
Todas las búsquedas en esta vista se ejecutan **en el lado del navegador** sobre los listados precargados por el servidor (excluyendo siempre `USUARIOS.deleted_at IS NOT NULL` y `SERVICIOS.deleted_at IS NOT NULL`) para evitar peticiones continuas mientras se escribe:

1. **Campo `sexo` y buscador de clientes:**
   - Se muestra un **campo `sexo`** (`hombre` / `mujer`) junto al buscador de clientes para garantizar la coherencia con `SERVICIOS.sexo_aplicable`:
     - Si la administradora **selecciona un cliente registrado**, el campo `sexo` se **autorrellena automáticamente con el `sexo` de ese cliente y pasa a modo solo lectura**. Si posteriormente elimina/desvincula al cliente, el campo `sexo` vuelve a ser editable.
     - Si **no selecciona ningún cliente**, deberá elegir manualmente el `sexo` (`hombre` / `mujer`).
   - **Buscador de clientes:** busca por **`id`, `nombre`, `email` y `teléfono`** y despliega los resultados en **formato tabla** con las mismas columnas e información suficiente que `/admin/clientes`.
     - Los **perfiles dependientes** (`tutor_id IS NOT NULL`) no aparecen sueltos en orden alfabético, sino **justo debajo de su nodo tutor, indentados hacia la derecha y en modo acordeón colapsable (desplegados por defecto)**.
     - Cuando una búsqueda coincide con un tutor **o** con cualquiera de sus dependientes, se muestra **el árbol completo** (*tutor + todos sus dependientes*), permitiendo seleccionar con un clic tanto al tutor como a cualquier dependiente.
     - Al hacer clic sobre una fila de resultado, se incorpora al cuadro del buscador un **único *badge* amplio correspondiente solo al cliente seleccionado** (no se incorpora el árbol ni la fila del tutor), mostrando información suficiente para identificarlo sin ambigüedad (`id`, `nombre`, `email`, `teléfono` e indicación de su tutor si es dependiente, p. ej. *"Dependiente de María"*).
     - Mientras exista un *badge* de cliente asignado, **el buscador queda bloqueado y no permite añadir más clientes**; para cambiar o desvincular, debe eliminarse primero ese *badge* (situando el cursor al final y pulsando retroceso, o mediante una **`×`** en su esquina superior derecha), lo cual reactiva el buscador y desbloquea el campo `sexo`.

2. **Buscador de servicios (habilitado solo tras definir cliente o `sexo`):**
   - Hasta que no se haya seleccionado un cliente o elegido un `sexo`, no se habilita la selección de servicios.
   - Una vez definido el `sexo`, despliega los servicios compatibles (`sexo_aplicable` coincidente o `'ambos'`) en **formato tabla** con la información completa de `/admin/servicios` (`nombre`, `sexo_aplicable`, `duracion_minutos`, `precio` y `descripción`, compactables en pantallas pequeñas).
   - Al seleccionar un servicio de la tabla, se añade al cuadro del buscador como un ***badge* con su `nombre`** (inequívoco al ser único entre servicios activos con `deleted_at IS NULL`). Admite **múltiples *badges***, eliminables mediante retroceso al final del *badge* o botón **`×`** en su esquina superior derecha.

3. **Control de cambios de sexo con servicios ya seleccionados:**
   - Si la administradora cambia el `sexo` (o selecciona otro cliente de distinto sexo) teniendo ya servicios añadidos, el sistema comprueba si algún servicio resulta incompatible con el nuevo sexo:
     - Los servicios marcados como **`ambos`** nunca se ven afectados y se conservan intactos.
     - Si existe algún servicio incompatible, el sistema avisa claramente indicando **qué servicios van a eliminarse** y pide **confirmación previa**: si cancela, no se aplica el cambio de sexo/cliente (evitando borrados accidentales); si confirma, elimina únicamente los incompatibles.

4. **Paso a creación de cita (`/admin/citas/create`):**
   - Con el cliente (o solo el `sexo`) y al menos un servicio seleccionados, al pulsar sobre un tramo libre seleccionable se abre **`/admin/citas/create`** pasando el intervalo libre, el `sexo`, los servicios seleccionados y, si se eligió, el cliente *(como posibilidad de implementación en Blade + JS, mediante parámetros de query string; o mediante el mecanismo de estado equivalente si se emplea Livewire u otra solución)*.

### 1.C. Modal opcional de alta rápida tras crear una cita sin cliente registrado
- Cuando se confirma una cita desde `/admin/citas/create` **sin cliente registrado** (con datos de contacto manuales en la cita), al regresar a `/admin/citas` (o tras la confirmación) se muestra una **ventana modal** preguntando a la administradora si desea **registrar a ese usuario en el sistema**:
  - Precarga y permite editar: `nombre`, `teléfono`, `email`, **`sexo` (obligatorio**, precargado desde `CITAS.sexo_contacto`), posible vinculación a un **tutor (`tutor_id`)** (solo clientes titulares con `rol = 'cliente'`, `tutor_id IS NULL` y `deleted_at IS NULL`, respetando un único nivel) y `notas`.
  - Valida unicidad de `email` y `telefono` (normalizado) únicamente entre usuarios no eliminados (`deleted_at IS NULL`).
  - Si la administradora confirma: limpia todos los campos de contacto sueltos de la cita (`sexo_contacto`, `nombre_contacto`, `telefono_contacto`, `email_contacto` pasan a `NULL`), crea el nuevo registro en `USUARIOS` (enviando el correo de activación si es titular con email, o advirtiendo del estado `'sin_acceso'` si no tiene email o es dependiente) y asocia `CITAS.usuario_id` al nuevo usuario.

---

## Vista 1.1: `/admin/citas/create` — Confirmación y alta de nueva cita

- **Datos de entrada:** recibe el tramo libre seleccionado, `sexo`, lista de `servicios` y (opcionalmente) `cliente` desde `/admin/citas` *(orientativamente por query string en Blade + JS)*. Si se accede sin parámetros válidos, redirige a `/admin/citas`.
- **Servicios en modo solo lectura:** los servicios seleccionados y su duración total actúan **estrictamente en modo solo lectura** en esta vista. Para añadir, quitar o cambiar servicios debe regresarse a `/admin/citas` pulsando **Cancelar** (conservando precargados en `/admin/citas` la semana, el cliente/sexo y los servicios previos para ajustar solo lo necesario).
- **Ajuste horario dentro del tramo:** asigna por defecto el inicio del tramo libre seleccionado y permite ajustar `fecha_hora_inicio` dentro de ese mismo intervalo en incrementos fijos de **1 minuto** (sin permitir salirse del tramo). No muestra advertencia de cita no cancelable, pues la administradora no tiene restricción de antelación para cancelar.
- **Asignación o cambio de cliente en esta vista:**
  - **Con cliente registrado:** incorpora el **mismo buscador de clientes** que `/admin/citas` (si llegó con cliente, muestra su único *badge* amplio y el buscador bloqueado hasta borrarlo con retroceso o `×`; al borrarlo, el buscador se reactiva mostrando la tabla jerárquica *tutor + dependientes* e incorporando únicamente el *badge* del cliente seleccionado).
    - **Validación de cambio de sexo:** si el nuevo cliente tiene el mismo `sexo`, siempre se permite. Si tiene un **`sexo` distinto**, el sistema comprueba los servicios asignados: **si todos tienen `sexo_aplicable = 'ambos'` (ninguno afectado), permite cambiar de cliente**; si **al menos un servicio resulta incompatible**, impide la selección (marcando los nodos incompatibles como no seleccionables en la tabla y mostrando aviso claro emplazando a volver a `/admin/citas`).
    - Al seleccionar un cliente válido, sus datos (`nombre`, `teléfono`, `email`, `sexo`, y si es dependiente su condición y el contacto del tutor que recibirá las notificaciones) se muestran en **modo solo lectura** (los datos del cliente solo se editan en `/admin/clientes`).
  - **Sin cliente registrado:** si no hay cliente seleccionado, registra obligatoriamente **`sexo_contacto`** (`hombre`/`mujer`, tomado del `sexo` seleccionado) y permite introducir manualmente los campos opcionales de contacto de la cita (`nombre_contacto`, `telefono_contacto` —validado y normalizado en formato canónico E.164 con `+34` por defecto o `+...`, sin restricción de unicidad en `CITAS`—, `email_contacto`).
- **Resto de campos de la cita:** muestra todos los campos de `CITAS` (editables únicamente los que corresponda, como `notas` de la cita; no editables los automáticos como `creada_por = 'administradora'`, `precio_total` y `moneda` calculados/copiados en servidor y congelados al confirmar).
- **Confirmación y conflicto de solapamiento (`409`):** la cita se inserta únicamente al pulsar **Confirmar** (disparando correos de confirmación y habilitando recordatorios al email del cliente, al email del tutor si es dependiente indicando para quién es la cita, o a `email_contacto` con aviso de ignorar si no concertó el servicio). Si otro usuario ocupó el hueco justo antes, muestra error amigable y vuelve a `/admin/citas` conservando precargados sexo, servicios y cliente para elegir otro tramo sin perder datos.

---

## Vista 1.2: `/admin/citas/{cita}` — Detalle, notas, incidencias y anulación de cita

- **Acceso:** al pulsar sobre una cita (activa o pasada) desde `/admin/citas` o desde `/admin/incidencias` *(orientativamente puede recibir `?semana=YYYY-MM-DD` o `?origen=incidencias` para regresar exactamente al punto de partida)*.
- **Campos visibles y editables:** muestra el detalle completo equivalente a `/admin/citas/create` (incluyendo su `precio_total` y `moneda` congelados al reservar y, si está cancelada, `cancelada_por`, `fecha_hora_cancelacion` y `motivo_cancelacion`), permitiendo editar **únicamente `notas` e `incidencia`**:
  - **`incidencia`** (`'inasistencia'`, `'retraso'` o sin incidencia): solo es editable cuando la cita está en **`estado = 'activa'`** y su momento de inicio ya se ha alcanzado o superado (`estado = 'activa' AND fecha_hora_inicio <= NOW()`, nunca en citas `canceladas`).
  - **Sin edición de fecha/hora, precio, moneda ni servicios:** no se permite modificar el horario, `precio_total`, `moneda` ni los servicios de una cita ya concertada (para cambiar la hora, la administradora debe anularla y concertar una nueva).
- **Reglas de privacidad y visibilidad histórica:**
  - **Cita activa vigente (`estado = 'activa' AND fecha_hora_fin > NOW()`) de usuario con `deleted_at IS NOT NULL`:** muestra sus datos (`withTrashed()`) solo a la administradora hasta que finalice o se cancele, indicando *"Cuenta dada de baja"*, sin enlace editable a `/admin/clientes/{usuario}/edit` y sin envío de recordatorios ni correos.
  - **Cita pasada/finalizada (`fecha_hora_fin <= NOW()`) o cancelada de usuario con `deleted_at IS NOT NULL`:** la cita sigue visible, pero los datos personales del cliente se sustituyen por **`"Usuario borrado"`** (cumplimiento estricto art. 32 LOPDGDD).
  - **Cualquier cita (activa, pasada o cancelada) con servicio eliminado (`SERVICIOS.deleted_at IS NOT NULL`):** el servicio se muestra con el formato **`<nombre del servicio> (eliminado en <fecha/hora>)`** (tanto en `/admin/citas/{cita}` como en los avisos por correo a la administradora n.º 10 y n.º 11), manteniendo íntegras tanto las citas activas ya concertadas como el histórico y diferenciando incluso dos servicios eliminados que hubieran compartido nombre *(en la vista pública `/` y en los correos dirigidos al cliente se muestra únicamente `<nombre del servicio>` limpio)*.
- **Acciones en la parte inferior:**
  - **Cancelar / Volver:** regresa sin guardar cambios a `/admin/citas` (o `/admin/incidencias` si procede de ahí).
  - **Guardar:** guarda cambios en `notas` y/o `incidencia`.
  - **Anular cita:** habilitado **únicamente si `estado = 'activa'` y la cita aún no ha comenzado (`fecha_hora_inicio > NOW()`)** (las citas pasadas o ya iniciadas nunca pueden anularse, pero sí etiquetarse con incidencia). Abre una modal de confirmación con campo opcional `motivo_cancelacion`; al confirmar, marca `estado = 'cancelada'`, `cancelada_por = 'administradora'` y `fecha_hora_cancelacion = NOW()`, y envía correo de anulación si dispone de email destinatario válido (cliente con email y `deleted_at IS NULL`, tutor no eliminado con email o `email_contacto`).

---

## Vista 2: `/admin/clientes` — Listado jerárquico y gestión de bloqueo de clientes

- **Alcance y privacidad RGPD:** muestra únicamente usuarios con `rol = 'cliente'` y `deleted_at IS NULL` (sin paginación en el MVP). Los usuarios con **`deleted_at IS NOT NULL` no aparecen en el listado** ni son accesibles por URL en `/admin/clientes/{usuario}/edit`.
- **Tabla en formato jerárquico árbol/acordeón:**
  - Los clientes titulares aparecen ordenados por `nombre` por defecto; sus **perfiles dependientes (`tutor_id IS NOT NULL`) se muestran justo debajo de su nodo tutor, indentados hacia la derecha y en modo acordeón colapsable (desplegados por defecto)**, heredando la posición de su tutor al ordenar.
  - Columnas: `id`, `nombre`, `email`, `teléfono`, `sexo`, `estado` (`sin_acceso`, `pendiente_activacion`, `activo`), **`bloqueado`** (`sí`/`no`), vínculo de tutor (p. ej. *"Dependiente de María"*) y `notas` (compactables en pantallas pequeñas manteniendo siempre visible `nombre`).
- **Buscador, ordenación y filtros (en el navegador):**
  - Buscador por `id`, `nombre`, `email` y `teléfono` que devuelve **el árbol completo (*tutor + todos sus dependientes*)** cuando coincide cualquiera de ellos.
  - Ordenación ascendente/descendente por `nombre`, `email` o `teléfono` con indicador visual (manteniendo los dependientes agrupados bajo su tutor).
  - Filtro por **`estado`** (`sin_acceso`, `pendiente_activacion`, `activo`) y filtro independiente por **`bloqueado`** (`todos`, `bloqueados`, `no bloqueados`).
- **Acciones:**
  - Botón superior derecho para dar de alta un nuevo cliente (`/admin/clientes/create`, sin botón *"Añadir dependiente"* por fila).
  - A la derecha de cada fila, **dos botones de acción**:
    1. **Editar:** abre `/admin/clientes/{usuario}/edit`.
    2. **Bloquear / Desbloquear:** la administradora **no puede borrar usuarios** (acción reservada al cliente vía baja RGPD desde `/mi-cuenta`). El bloqueo opera sobre el booleano independiente **`USUARIOS.bloqueado`** en cuentas titulares (permitiendo también desbloquear una cuenta con `bloqueado = true` aunque se encuentre en `sin_acceso` o `pendiente_activacion`, ya que el bloqueo jamás se pierde al vaciar o cambiar el email ni al hacer *soft delete*): exige confirmación previa (y doble confirmación al desbloquear), resalta visualmente al cliente bloqueado (p. ej. fondo rojo) y alterna el botón entre *Bloquear* y *Desbloquear*. Un tutor con `bloqueado = true` no puede reservar online ni para sí mismo ni para sus dependientes, aunque sigue plenamente editable para la administradora.

---

## Vista 2.1: `/admin/clientes/create` — Alta de nuevo cliente (titular o dependiente)

- **Formulario estándar** (sin precarga de tutor por *query string*) reservado exclusivamente a la administradora. Incluye un **aviso informativo claro** diferenciando los campos que serán visibles y editables por el propio cliente/tutor en `/mi-cuenta` (`nombre`, `email`, `teléfono`, `sexo` en titular; `nombre` y `sexo` en dependiente) frente a los estrictamente privados (`notas`, `estado`, `bloqueado`).
- **Campos:** `nombre` (obligatorio), **`sexo`** (`hombre` / `mujer`, **obligatorio**), `email` (opcional), `telefono` (opcional, normalizado a formato canónico **E.164** aceptando 9 dígitos españoles con `+34` por defecto o prefijo internacional `+...`), `tutor_id` (opcional: selector de cliente titular elegible con `rol = 'cliente'`, `tutor_id IS NULL` y `deleted_at IS NULL`, en un solo nivel; la `administradora` nunca puede ser tutora ni tener dependientes) y `notas` (opcional).
- **Reglas de negocio y estado inicial:**
  - **Si se vincula a un tutor (`tutor_id IS NOT NULL`):** se crea como perfil dependiente en `estado = 'sin_acceso'`, `bloqueado = false`, con `email = NULL` y `telefono = NULL`.
  - **Si es titular sin email:** se crea en `estado = 'sin_acceso'`, `bloqueado = false`, mostrando advertencia clara a la administradora de que el usuario no tendrá acceso web ni recibirá correos.
  - **Si es titular con email:** se crea en `estado = 'pendiente_activacion'`, `bloqueado = false`, se genera un token aleatorio seguro (hash SHA-256 en `TOKENS_ACCESO`, `tipo = 'activacion'`, vigencia `72 h` desde configuración general) y se envía automáticamente el correo de **Activación inicial (Plantilla n.º 2)** con `/activacion/{token}`.
- **Unicidad sobre registros activos:** tanto `email` como `telefono` (normalizado E.164) deben ser únicos **únicamente entre usuarios con `deleted_at IS NULL`** (validado en backend con posible respaldo físico en MySQL 8 mediante columna virtual generada `activo_flag`). Si coincide con otro usuario activo, se muestra error claro sin resetear el formulario; si solo existía en una cuenta con `deleted_at IS NOT NULL`, se permite el nuevo registro con un nuevo `id` manteniendo intacta y bloqueada la fila histórica.
- Botones inferiores: **Cancelar** (`/admin/clientes`) y **Guardar**.

---

## Vista 2.2: `/admin/clientes/{usuario}/edit` — Detalle y edición de cliente

- **Acceso:** únicamente para usuarios con `rol = 'cliente'` y `deleted_at IS NULL` (`404` si está eliminado o corresponde a la administradora). Incluye un **aviso informativo explícito** recordando a la administradora que `nombre`, `email`, `teléfono` y `sexo` (en titulares) o `nombre` y `sexo` (en dependientes) son visibles y editables por el propio usuario/tutor en `/mi-cuenta`, mientras que `notas`, `estado` y `bloqueado` permanecen estrictamente privados.
- **Campos mostrados:**
  - **Editables:** `nombre`, `email`, `telefono` (normalizado E.164; unicidad de ambos validada únicamente entre `deleted_at IS NULL`, excluyendo al propio cliente), `sexo` (obligatorio), `tutor_id` y `notas`.
  - **Solo lectura:** `id`, `rol`, `estado` (no modificable manualmente desde esta ficha), **`bloqueado`** (se gestiona mediante el botón *Bloquear/Desbloquear*), `fecha_hora_registro`, `fecha_hora_consentimiento` y, si es un cliente titular, el listado informativo de sus dependientes vinculados. Nunca se muestran `password` ni `remember_token`.
- **Reglas de negocio al editar `email` y `sexo`:**
  - **Vaciar `email` (`email = NULL` en cualquier titular `pendiente_activacion` o `activo`, bloqueado o no):** permitido; pasa a `estado = 'sin_acceso'`, cierra sesiones activas en `SESIONES`, anula `remember_token = NULL`, elimina tokens pendientes y **conserva intactos `password`, `fecha_hora_consentimiento` y `bloqueado`**.
  - **Añadir o cambiar `email` en un titular:** se registra inmediatamente en `USUARIOS.email`, cierra sesiones y tokens previos si existían, pasa (o permanece) en `estado = 'pendiente_activacion'` conservando `bloqueado`, genera token `activacion` (`72 h`) y envía enlace `/activacion/{token}` eligiendo automáticamente la **Plantilla n.º 2** (activación inicial + crear contraseña) si `password IS NULL`, o la **Plantilla n.º 3** (reactivación sin contraseña → `/login`) si `password IS NOT NULL`.
  - **Cambio de `sexo`:** si el cliente tiene alguna **cita activa vigente (`estado = 'activa' AND fecha_hora_fin > NOW()`)** con servicios incompatibles con el nuevo sexo (`sexo_aplicable != 'ambos'`), **se bloquea el cambio** avisando de qué citas activas deben cancelarse primero.
- **Gestión de dependencia (`tutor_id`):**
  - **Independizar un dependiente:** al desvincular `tutor_id = NULL` y asignarle `email` y/o `telefono` propios, conserva íntegramente su historial de citas e incidencias y queda desligado de una eventual baja RGPD futura de su antiguo tutor; si se le añade `email`, pasa automáticamente de `'sin_acceso'` a `'pendiente_activacion'` enviándosele el correo con `/activacion/{token}` (Plantilla n.º 2 al tener `password IS NULL`).
  - **Vincular a un tutor:** se permite asignar un `tutor_id` titular válido (`rol = 'cliente'`, `tutor_id IS NULL`, `deleted_at IS NULL`) únicamente a perfiles en estado `'sin_acceso'` sin `email`, sin `telefono` propio, sin dependientes a su cargo, sin contraseña previa (`password IS NULL`) y con `bloqueado = false` (manteniendo estrictamente un único nivel).
- Feedback claro sin resetear el formulario ante errores. Botones inferiores: **Cancelar** (`/admin/clientes`) y **Guardar**.

---

## Vista 3: `/admin/horario-semanal` — Plantilla de horario semanal habitual

- Muestra una **agenda semanal visual de lunes a domingo** con los tramos habituales activos ya configurados (arrancando **inicialmente vacía** tras la instalación para que la profesional defina sus tramos reales, p. ej. martes a viernes `09:00–14:00` y `16:30–19:00`).
- Los tramos inactivos muestran un indicador **`+`** con `cursor-pointer` que abre **`/admin/horario-semanal/create`** pasando el día seleccionado (y opcionalmente los límites del hueco inactivo como sugerencia, orientativamente por *query string* en Blade + JS).
- Hacer clic sobre un tramo activo existente abre su vista de edición en **`/admin/horario-semanal/{horarioSemanal}/edit`**.

## Vista 3.1: `/admin/horario-semanal/create` — Alta de tramo de horario semanal
- Recibe el día de la semana seleccionado *(orientativamente vía `?dia_semana=...&hora_inicio=...&hora_fin=...` en Blade + JS)*.
- Permite elegir `hora_inicio` y `hora_fin` dentro de ese día (`00:00` a `23:59`) con **granularidad fija de 1 minuto** (sin segundos).
- **Validaciones:** 1) íntegramente dentro del día, 2) `hora_fin > hora_inicio`, 3) sin solapamiento con ningún otro tramo activo del mismo día. Feedback claro sin resetear el formulario. Botones: **Cancelar** (`/admin/horario-semanal`) y **Guardar**.

## Vista 3.2: `/admin/horario-semanal/{horarioSemanal}/edit` — Edición y borrado de tramo semanal
- Permite modificar `hora_inicio` y `hora_fin` aplicando las mismas validaciones que en creación (excluyendo el propio tramo editado de la comprobación de solapamiento), así como **borrar el tramo** (previa confirmación modal).
- **Protección frente a citas activas futuras:** si al modificar (recortar/desplazar) o borrar el tramo resulta afectada alguna cita futura en `estado = 'activa'` (no se consideran citas pasadas), el sistema **impide la operación** y avisa claramente a la administradora detallando qué citas activas debe cancelar previamente.
- Botones inferiores: **Cancelar**, **Guardar** y **Borrar**.

---

## Vista 4: `/admin/excepciones-agenda` — Listado de excepciones de agenda

- Tabla responsive (sin paginación en el MVP) ordenada de la **más reciente (arriba) a la más lejana (abajo)** mostrando todos los campos relevantes: `fecha_hora_inicio`, `fecha_hora_fin`, `tipo` (`apertura` excepcional o `cierre` extraordinario) y `motivo` (p. ej. vacaciones).
- Filtro por `tipo` (`todas`, `apertura`, `cierre`) en el navegador.
- Botón superior derecho para crear nueva excepción (`/admin/excepciones-agenda/create`). Pulsar sobre una fila (o botón de editar) abre `/admin/excepciones-agenda/{excepcionAgenda}/edit`.

## Vista 4.1: `/admin/excepciones-agenda/create` — Alta de excepción de agenda
- Campos: `fecha_hora_inicio`, `fecha_hora_fin` (granularidad fija de **1 minuto**, sin segundos), `tipo` (`apertura` / `cierre`) y `motivo` opcional.
- **Validaciones:** `fecha_hora_fin > fecha_hora_inicio`, sin solapamiento con ninguna otra excepción existente, y **protección frente a citas activas futuras** (si un `cierre` deja inactivo un tramo con citas futuras en `estado = 'activa'`, impide la operación indicando las citas que deben anularse previamente). Feedback claro sin resetear el formulario. Botones: **Cancelar** y **Guardar**.

## Vista 4.2: `/admin/excepciones-agenda/{excepcionAgenda}/edit` — Edición y borrado de excepción
- Mismos campos y validaciones que en creación (excluyendo la propia excepción del solapamiento), más botón **Borrar** (con confirmación modal).
- **Protección frente a citas activas futuras:** tanto al editar (p. ej. ampliar un cierre o reducir una apertura excepcional dejando fuera una cita activa futura) como al borrar (p. ej. eliminar una apertura excepcional con citas activas futuras), el sistema bloquea la operación avisando de las citas afectadas. Botones: **Cancelar**, **Guardar** y **Borrar**.

---

## Vista 5: `/admin/servicios` — Catálogo de servicios

- Tabla de servicios activos (**`deleted_at IS NULL`**, sustituyendo `deleted_at` al booleano `activo`), ordenados por `nombre` por defecto, sin paginación en el MVP. Los servicios eliminados (`deleted_at IS NOT NULL`) **no aparecen** ni en esta tabla ni en la vista pública (sin papelera ni restauración).
- Columnas: `nombre`, `sexo_aplicable` (`hombre`, `mujer`, `ambos`), `duracion_minutos`, `precio` (en la `moneda` vigente de `CONFIGURACIONES.moneda`) y `descripcion` (compactables en pantallas pequeñas manteniendo siempre visible `nombre`).
- Buscador en navegador (nombre/descripción), ordenación por columnas (nombre, duración, precio; asc/desc con indicador visual) y filtro por `sexo_aplicable`.
- Botón superior derecho para crear nuevo servicio (`/admin/servicios/create`).
- A la derecha de cada fila, **dos botones de acción**:
  1. **Editar:** abre `/admin/servicios/{servicio}/edit`.
  2. **Borrar:** abre modal de confirmación. Se permite eliminar un servicio **incluso si existen citas activas vigentes (`estado = 'activa' AND fecha_hora_fin > NOW()`) asociadas** (para impedir de inmediato nuevas reservas sin quedar bloqueado): si existen citas activas vigentes asociadas, la modal advierte explícitamente detallando dichas citas y recordando que **no se cancelan automáticamente** (seguirán vigentes salvo anulación manual). Al confirmar, ejecuta **borrado lógico (*soft delete*, `deleted_at = NOW()`)**, retirándolo de inmediato del catálogo para nuevas reservas y preservando intactas tanto las citas activas ya concertadas como el histórico de citas (mostrándose a la administradora como `<nombre del servicio> (eliminado en <fecha/hora>)` en `/admin/citas/{cita}` —para cualquier cita activa, pasada o cancelada— y en los avisos por correo n.º 10 y n.º 11, y al cliente únicamente como `<nombre del servicio>` limpio en `/` y en los correos dirigidos al cliente).

## Vista 5.1: `/admin/servicios/create` — Alta de servicio
- Campos: `nombre`, `sexo_aplicable` (`hombre`, `mujer`, `ambos`), `duracion_minutos`, `precio` (en la `moneda` vigente de `CONFIGURACIONES.moneda`) y `descripcion` opcional.
- **Validaciones:** 1) `nombre` obligatorio y **único únicamente entre servicios no eliminados (`deleted_at IS NULL`)**, insensible a mayúsculas/minúsculas y aplicando `trim`, 2) `sexo_aplicable` válido, 3) `duracion_minutos` entero positivo (`> 0`, granularidad fija de 1 minuto), 4) `precio` numérico `>= 0` (hasta 2 decimales). Feedback claro sin resetear el formulario. Botones: **Cancelar** y **Guardar**.

## Vista 5.2: `/admin/servicios/{servicio}/edit` — Edición (y borrado) de servicio
- Accesible solo para servicios no eliminados (`deleted_at IS NULL`, `404` en otro caso). Mismos campos y validaciones que en creación (excluyendo el propio servicio al validar la unicidad de `nombre`).
- **Validaciones específicas en edición:** 1) si cambia `sexo_aplicable`, se **bloquea la operación** si existe al menos una cita activa vigente (`estado = 'activa' AND fecha_hora_fin > NOW()`) incompatible —evaluando `USUARIOS.sexo` en citas con cuenta y `CITAS.sexo_contacto` en citas sin cuenta—, detallando las citas afectadas sin mostrar otros avisos; 2) superada la validación de sexo, si se modifica `duracion_minutos` y/o `precio`, el sistema **informa y solicita confirmación previa** advirtiendo de que las citas ya concertadas conservarán su duración (`[fecha_hora_inicio, fecha_hora_fin]`) y su `precio_total` anteriores.
- Botones: **Cancelar**, **Guardar** y opcionalmente **Borrar** (con la misma confirmación modal y aviso explícito si existen citas activas vigentes asociadas).

---

## Vista 6: `/admin/emails` — Catálogo de emails automáticos (solo lectura)

- Sección informativa en modo **estrictamente solo lectura** (sin crear, editar ni borrar) alimentada directamente desde las **plantillas Blade y archivos de traducciones/configuración** del proyecto como única fuente de verdad (sin tabla en BD ni cambios en el ER).
- Tabla sin paginación con los **11 correos del MVP** (**8 a clientes/usuarios** y **3 a administradora**): nombre/tipo, destinatario (cliente / tutor de dependiente / `email_contacto` / administradora), naturaleza (transaccional inmediato o programado por reglas de recordatorio) y resumen de condición de disparo (compactable en pantallas pequeñas manteniendo visible el nombre). Filtro por destinatario en navegador.
  1. Recordatorio de cita próxima (cliente / tutor de dependiente / `email_contacto` — programado; **se omite** si la cita se creó ya dentro de la ventana de antelación, `fecha_hora_inicio - fecha_hora_creacion <= minutos_antelacion`).
  2. Activación inicial de cuenta y creación de contraseña (cliente titular con `password IS NULL` — `/activacion/{token}`, `72 h`).
  3. **Confirmación de nuevo correo y reactivación de cuenta** (cliente titular tras cambio/reasignación de email en `/admin/clientes` con `password IS NOT NULL` — `/activacion/{token}`, `72 h` —, o cliente titular / administradora tras solicitud diferida de cambio del propio correo en `/mi-cuenta` o `/admin/mi-cuenta` — `/cuenta/cambio-email/{token}`, `60 min` —; sin exigir nueva contraseña ni repetir aceptación RGPD).
  4. Recuperación / restablecimiento de contraseña (cliente titular en `estado = 'activo'` —bloqueado o no— o administradora — `/recuperacion/{token}`, `60 min`).
  5. Confirmación de cita concertada (cliente / tutor de dependiente / `email_contacto`).
  6. Cancelación de cita (cliente / tutor de dependiente / `email_contacto`).
  7. Solicitud de baja definitiva RGPD con enlace de verificación (cliente titular — `/cuenta/baja/{token}`, `60 min`; nunca administradora).
  8. Confirmación final de baja y bloqueo legal RGPD — art. 32 LOPDGDD (cliente titular, incluyendo aviso de baja en cascada de dependientes vinculados y citas activas vigentes).
  9. Aviso de nueva cita reservada por cliente/tutor (administradora).
  10. Aviso de cita cancelada por cliente/tutor (administradora; si algún servicio fue eliminado del catálogo, lo muestra como `<nombre del servicio> (eliminado en <fecha/hora>)`).
  11. Aviso de baja RGPD de un cliente y sus dependientes vinculados (administradora; si alguna cita activa vigente incluye un servicio eliminado del catálogo, lo muestra como `<nombre del servicio> (eliminado en <fecha/hora>)`).
- Pulsar sobre cualquier fila (o botón de ver detalle) abre **`/admin/emails/{claveEmail}`**.

## Vista 6.1: `/admin/emails/{claveEmail}` — Detalle y vista previa de email automático (solo lectura)
- Valida que `{claveEmail}` corresponde a uno de los **11 correos** definidos (`404` en caso contrario).
- Muestra nombre/tipo, destinatario, naturaleza del disparo, **condiciones exactas de envío y supuestos de exclusión** (p. ej. usuarios con `deleted_at IS NOT NULL`, citas sin email ni tutor con email, o la omisión de recordatorios en reservas creadas con menos antelación que la regla en el correo n.º 1), asunto y **vista previa completa del cuerpo** generada desde la propia plantilla Blade y archivos de traducciones con marcadores legibles o datos de ejemplo (destacando bloques dinámicos/condicionales).
- Nota aclaratoria de solo lectura en el MVP y botón **Volver** (`/admin/emails`).

---

## Vista 7: `/admin/recordatorios` — Reglas de recordatorios automáticos de citas

- Tabla (sin paginación) con las reglas de `REGLAS_RECORDATORIOS`, ordenadas por `minutos_antelacion` (p. ej. descendente/cronológico de envío: `24 h`, `2 h`, etc.). Por defecto existe **1 regla inicial activa de `120` minutos (2 horas antes de la cita)**.
- Columnas: antelación en formato legible (p. ej. `2 h (120 min)`) y estado (`activo` / `inactivo`, destacando las inactivas con estilo más tenue). Filtro por estado en navegador.
- Botón superior derecho para crear nueva regla (`/admin/recordatorios/create`).
- A la derecha de cada fila, **tres botones de acción**:
  1. **Activar / Desactivar:** alterna `activo` sin perder la configuración, deteniendo o reanudando su aplicación por el planificador (*Cron / Laravel Scheduler*).
  2. **Editar:** abre `/admin/recordatorios/{reglaRecordatorio}/edit`.
  3. **Borrar:** previa confirmación modal, ejecuta borrado físico en `REGLAS_RECORDATORIOS` (preservando intacto el histórico en `RECORDATORIOS_ENVIADOS` gracias a `ON DELETE SET NULL`).

## Vista 7.1: `/admin/recordatorios/create` — Alta de regla de recordatorio
- Campos: `minutos_antelacion` (entero positivo `> 0`, único entre las reglas existentes, con apoyo visual en horas/minutos) y `activo` (booleano, `true` por defecto). Feedback claro sin resetear el formulario. Botones: **Cancelar** y **Guardar**.

## Vista 7.2: `/admin/recordatorios/{reglaRecordatorio}/edit` — Edición (y borrado) de regla de recordatorio
- Permite modificar `minutos_antelacion` (excluyendo la propia regla en la unicidad) y `activo`. Los cambios aplican a futuras ejecuciones del planificador (sin reenviar recordatorios ya registrados en `RECORDATORIOS_ENVIADOS`). Botones: **Cancelar**, **Guardar** y opcionalmente **Borrar**.

---

## Vista 8: `/admin/configuracion` — Configuración general del salón (vista única)

- Vista única correspondiente a la tabla de registro único `CONFIGURACIONES` (sin tabla ni subrutas `/create` o `/{id}`). El campo interno `instalacion_completada` **no se muestra ni se edita aquí**.
- Muestra los 5 parámetros editables del salón inicialmente en **modo solo lectura**:
  - `minutos_antelacion_reserva` (solo clientes; por defecto `60` min).
  - `minutos_antelacion_cancelacion` (solo clientes; por defecto `120` min).
  - `dias_max_antelacion_reserva` (solo clientes; por defecto `30` días naturales completos hasta las `23:59` de `hoy + N`).
  - `mostrar_precio` (booleano; por defecto `false`).
  - `moneda` (selector cerrado ISO 4217 definido en la configuración centralizada: **`EUR`** —Euro, `€`— por defecto o **`USD`** —Dólar estadounidense, `$`—; rige el catálogo de servicios y las nuevas citas).
- **Edición en la misma vista:** botón inferior **"Editar"** que habilita los campos y da paso a los botones **"Cancelar"** (descarta cambios y vuelve a solo lectura) y **"Guardar"** (valida, guarda y vuelve a solo lectura con confirmación). Si se modifica **`moneda`** existiendo servicios activos y/o citas previas (activas, pasadas o canceladas), se muestra una **confirmación modal previa** advirtiendo explícitamente de que los precios numéricos de los servicios **no se convierten automáticamente** y de que las citas ya concertadas conservarán su `precio_total` y su `moneda` originales.
- **Restaurar valores por defecto:** botón que exige **confirmación previa mediante modal** detallando los 5 valores por defecto (`60`, `120`, `30`, `false`, `EUR`), centralizados en el **único archivo de configuración general del proyecto** compartido por el *seeder* inicial, esta acción de restauración y el resto de constantes operativas del MVP (catálogo cerrado de monedas `EUR`/`USD`, regla inicial de recordatorio `120 min`, vigencias de tokens `72 h` / `60 min`, mínimo de contraseña `8`, prefijo `+34`, granularidad `1 min` y **zona horaria oficial del salón `Europe/Madrid`** con cambio CET/CEST automático —no editable en esta vista—). Si la moneda actual era distinta de `EUR` y existen servicios activos o citas previas, la modal incluye igualmente la **advertencia de no conversión**. **Esta acción nunca modifica `instalacion_completada`**.
- **Validaciones:** `minutos_antelacion_reserva` y `minutos_antelacion_cancelacion` enteros `>= 0` (indicando claramente en la interfaz **`0 = sin antelación`** cuando se marque `0`); `dias_max_antelacion_reserva` entero entre `1` y `365` (máximo un año); `mostrar_precio` booleano; `moneda` incluida en el catálogo cerrado de configuración (`EUR`, `USD`). Feedback sin resetear el formulario. Los cambios **no afectan retroactivamente** a citas ya concertadas ni canceladas.

---

## Vista 9: `/admin/incidencias` — Listado de incidencias y citas canceladas

- Vista de consulta en formato tabla (sin paginación ni `/create`) con todas las citas que tienen registrada una incidencia (`CITAS.incidencia IS NOT NULL`: `'inasistencia'` o `'retraso'`) **y todas las citas con `CITAS.estado = 'cancelada'`** (diferenciadas visualmente con **estilo más tenue y etiqueta `Cancelada`**). Pulsar sobre una fila (o botón *Ver cita*) abre `/admin/citas/{cita}` *(orientativamente con `?origen=incidencias`, permitiendo consultar ahí los datos de anulación como `cancelada_por`, `fecha_hora_cancelacion` y `motivo_cancelacion`)*.
- **Columnas diferenciadas (compactables en pantallas pequeñas):** fecha y hora de la cita (`fecha_hora_inicio`), identificador del cliente (`id`), nombre del cliente, email del cliente, número de teléfono del cliente y tipo (`inasistencia` / `retraso` / `cancelada`).
- **Ordenación (ascendente y descendente con indicador visual):** por defecto por día y hora de la cita de **más actual (arriba) a más antigua (abajo)**. Siempre ordenable por **día/hora de la cita** y por los **campos únicos del cliente (`id`, `email` y `teléfono`)** (situando al final los registros vacíos, `"Sin cuenta"` o `"Usuario borrado"` cuando se ordena por columnas de cliente).
- **Filtrado en navegador y contador dinámico:** filtrable por **tipo** (`inasistencia` / `retraso` / `cancelada`) y por **`id`, `email` y `teléfono`** del cliente. Siempre que haya un filtro activo, muestra claramente **cuántos registros cumplen dicho filtro** (p. ej. *"Inasistencias de fdahw@gmail.com: existen 7 registros"*). *(Los filtros avanzados por autoría de cancelación `cancelada_por` o cancelaciones tardías quedan fuera del MVP).*
- **Casos especiales:**
  - **Citas sin cliente registrado (`usuario_id IS NULL`):** columna ID = `"Sin cuenta"` y resto de campos de cliente rellenados con los datos opcionales de la cita (`nombre_contacto`, `email_contacto`, `telefono_contacto`).
  - **Citas de clientes dados de baja (`USUARIOS.deleted_at IS NOT NULL`):** la cita con incidencia o cancelada **sí sigue apareciendo** (y computa al filtrar por tipo), pero los campos de cliente muestran **`"Usuario borrado"`** ocultando sus datos personales (art. 32 LOPDGDD) y **no se puede filtrar por cliente borrado** (quedan excluidos de cualquier filtro por cliente al poder pertenecer a personas distintas).

---

## Vista 10: `/admin/mi-cuenta` — Gestión de cuenta propia de la administradora

- **Acceso:** Exclusivamente para la administradora autenticada (`rol = 'administradora'`, `estado = 'activo'`, `CONFIGURACIONES.instalacion_completada = true`), accesible tanto desde el ***dropdown* de la cabecera** como desde la **10.ª sección del *sidebar***.
- **Sin perfiles dependientes ni baja RGPD:** la administradora nunca puede tener perfiles dependientes vinculados ni darse de baja desde la web (no existe ningún botón de *"Darme de baja"* en la zona administrativa).
- **Campos mostrados:**
  - **Editables (`PUT /admin/mi-cuenta`):** `nombre` (obligatorio), `email` (obligatorio, **nunca vaciable**, único entre `deleted_at IS NULL`), `telefono` (opcional, normalizado a E.164 aceptando 9 dígitos españoles con `+34` por defecto o prefijo internacional `+...`, único entre `deleted_at IS NULL`), `sexo` (`hombre`/`mujer`, obligatorio) y `notas` (opcional).
    - **Cambio de `email` diferido hasta verificación:** si la administradora modifica su `email`, el formulario exige **reintroducir su contraseña actual**. **`USUARIOS.email` y `estado = 'activo'` no se modifican todavía** (evitando cualquier autolockeo o pérdida de recuperación de contraseña ante una errata): se crea el token `TOKENS_ACCESO` (`tipo = 'cambio_email'`, `nuevo_email`, vigencia `60 min` desde configuración general) y se envía la **Plantilla n.º 3** al nuevo correo con el enlace `/cuenta/cambio-email/{token}` (accesible con o sin sesión abierta). Mientras exista un token `cambio_email` vigente sin confirmar, la vista muestra un **aviso informativo** indicando qué `nuevo_email` está pendiente de validación.
  - **Cambio de contraseña (`PUT /admin/mi-cuenta/password`):** bloque separado que solicita `password_actual`, `password` (mínimo 8 caracteres y distinta de la actual) y `password_confirmation`; actualiza el hash, anula `remember_token` y cierra el resto de sesiones activas manteniendo la actual.
  - **Solo lectura:** `id`, `rol`, `estado` y `fecha_hora_registro`. Nunca se muestran `password` hasheado ni `remember_token`, ni se permite editar `rol`, `estado`, `bloqueado`, `tutor_id` o `deleted_at`.

---

# PARTE II — ENDPOINTS A IMPLEMENTAR

*(Rutas alineadas con las convenciones estándar de **`Route::resource` en Laravel** —formularios de edición en `GET /admin/{recurso}/{param}/edit` con `->except(['show'])` en `servicios`, `horario-semanal`, `excepciones-agenda` y `recordatorios`; `->except(['show', 'destroy'])` en `clientes`; `->only(['index', 'create', 'store', 'show', 'update'])` en `citas` manteniendo `show` en `GET /admin/citas/{cita}` para detalle, notas y anulación; y rutas explícitas en `/admin/mi-cuenta`—. **Todas las rutas se registran en `routes/web.php` bajo el prefijo `/admin`** con middleware `web`, `auth` y verificación estricta de `USUARIOS.rol = 'administradora'`, protección CSRF en todas las operaciones de escritura y **Route Model Binding** donde corresponda. El inicio/cierre de sesión y la recuperación de contraseña reutilizan los endpoints compartidos `/login`, `POST /logout` y `/recuperacion/*` documentados en `rutas_publicas.md`).*

## A) Endpoints de Vistas (HTML) y Redirección de Entrada

### 0. `GET /admin/primer-acceso`
- **Acceso:** Administradora autenticada únicamente mientras `CONFIGURACIONES.instalacion_completada = false` (en otro caso redirige a `/admin/citas`).
- **Respuesta:** Renderiza la **Vista 0** (establecimiento obligatorio de contraseña propia sin *sidebar* ni acceso al resto del panel).

### 1. `GET /admin`
- **Acceso:** Administradora autenticada.
- **Respuesta (`302 Found`):** Redirige automáticamente a `/admin/primer-acceso` si `instalacion_completada = false`, o a `/admin/citas` si `true`.

### 2. `GET /admin/citas`
- **Acceso:** Administradora autenticada.
- **Parámetros opcionales (query — posibilidad orientativa en Blade + JS para restaurar estado al volver de `/admin/citas/create` o tras un conflicto):** `semana` (`YYYY-MM-DD`), `sexo`, `cliente_id`, `servicios[]`.
- **Respuesta:** Renderiza la **Vista 1**, inyectando los datos iniciales para evitar llamadas redundantes:
  - `HORARIOS_SEMANALES` y `EXCEPCIONES_AGENDA`.
  - Listado completo de `SERVICIOS` activos (`deleted_at IS NULL`).
  - Listado completo de `USUARIOS` clientes activos (`rol = 'cliente'`, `deleted_at IS NULL`) con sus vínculos `tutor_id` para construir el árbol *tutor + dependientes* en el navegador.
  - Citas de la semana inicial visualizada (con anonimización en citas pasadas de usuarios con `deleted_at IS NOT NULL`).
  - Estado precargado (si llega por query) y posible *flash* de sesión para abrir la modal de alta rápida de cliente tras crear una cita sin usuario registrado.

### 3. `GET /admin/citas/create`
- **Acceso:** Administradora autenticada.
- **Parámetros de entrada (query — posibilidad orientativa en Blade + JS):** `tramo_inicio` (`DATETIME`), `tramo_fin` (`DATETIME`), `sexo` (`'hombre'`|`'mujer'`), `servicios[]` (array de IDs, mínimo 1) y `cliente_id` (opcional).
- **Validaciones en servidor:** verifica que los servicios existen (`deleted_at IS NULL`) y son compatibles con `sexo` (y con `cliente_id` si se pasa), recalcula `duracion_total` en servidor y valida que cabe en `[tramo_inicio, tramo_fin]`; si faltan parámetros o son inválidos, redirige a `/admin/citas` con aviso.
- **Respuesta:** Renderiza la **Vista 1.1**, inyectando el tramo, `sexo`, servicios (solo lectura), cliente seleccionado (si lo hay) y el listado de clientes activos con `tutor_id` para el buscador en navegador.

### 4. `GET /admin/citas/{cita}`
- **Acceso:** Administradora autenticada (*Route Model Binding* `Cita $cita`).
- **Parámetros opcionales (query — posibilidad orientativa en Blade + JS):** `semana` (`YYYY-MM-DD`) u `origen` (`'incidencias'`) para el enlace de vuelta.
- **Respuesta:** Renderiza la **Vista 1.2**, cargando relaciones con `withTrashed()` y aplicando las reglas de visualización: datos del cliente borrado visibles solo en citas activas vigentes (`estado = 'activa' AND fecha_hora_fin > NOW()`, etiquetadas como `"Cuenta dada de baja"`), sustituidos por `"Usuario borrado"` en citas pasadas/finalizadas o canceladas, y servicios eliminados formateados como `<nombre del servicio> (eliminado en <fecha/hora>)` en cualquier cita (activa, pasada o cancelada).

### 5. `GET /admin/clientes`
- **Acceso:** Administradora autenticada.
- **Respuesta:** Renderiza la **Vista 2**, inyectando todos los `USUARIOS` con `rol = 'cliente'` y `deleted_at IS NULL` junto con sus vínculos `tutor_id` para renderizar y buscar/ordenar/filtrar el árbol *tutor + dependientes* en el navegador.

### 6. `GET /admin/clientes/create`
- **Acceso:** Administradora autenticada. *(Sin parámetros de query string para precarga de tutor).*
- **Respuesta:** Renderiza la **Vista 2.1**, inyectando el listado de tutores titulares elegibles (`rol = 'cliente'`, `tutor_id IS NULL`, `deleted_at IS NULL`).

### 7. `GET /admin/clientes/{usuario}/edit`
- **Acceso:** Administradora autenticada (*Route Model Binding* `Usuario $usuario`).
- **Validaciones en servidor:** comprueba que `$usuario->rol === 'cliente'` y `$usuario->deleted_at === null` (`404` en caso contrario).
- **Respuesta:** Renderiza la **Vista 2.2** con los datos del cliente (excluyendo `password` y `remember_token`), sus dependientes vinculados (si es titular) y el listado de tutores titulares elegibles.

### 8. `GET /admin/horario-semanal`
- **Acceso:** Administradora autenticada.
- **Respuesta:** Renderiza la **Vista 3** con todos los registros de `HORARIOS_SEMANALES` agrupados por `dia_semana`.

### 9. `GET /admin/horario-semanal/create`
- **Acceso:** Administradora autenticada.
- **Parámetros opcionales (query — posibilidad orientativa en Blade + JS):** `dia_semana`, `hora_inicio`, `hora_fin` (procedentes del hueco `+` pulsado en la Vista 3).
- **Respuesta:** Renderiza la **Vista 3.1** con el día (y franja sugerida) precargados.

### 10. `GET /admin/horario-semanal/{horarioSemanal}/edit`
- **Acceso:** Administradora autenticada (*Route Model Binding* `HorarioSemanal $horarioSemanal`).
- **Respuesta:** Renderiza la **Vista 3.2** con el formulario de edición y opción de borrado del tramo.

### 11. `GET /admin/excepciones-agenda`
- **Acceso:** Administradora autenticada.
- **Respuesta:** Renderiza la **Vista 4** con todas las `EXCEPCIONES_AGENDA` ordenadas por `fecha_hora_inicio DESC`.

### 12. `GET /admin/excepciones-agenda/create`
- **Acceso:** Administradora autenticada.
- **Respuesta:** Renderiza la **Vista 4.1**.

### 13. `GET /admin/excepciones-agenda/{excepcionAgenda}/edit`
- **Acceso:** Administradora autenticada (*Route Model Binding* `ExcepcionAgenda $excepcionAgenda`).
- **Respuesta:** Renderiza la **Vista 4.2**.

### 14. `GET /admin/servicios`
- **Acceso:** Administradora autenticada.
- **Respuesta:** Renderiza la **Vista 5** con todos los `SERVICIOS` activos (`deleted_at IS NULL`) ordenados por `nombre ASC`.

### 15. `GET /admin/servicios/create`
- **Acceso:** Administradora autenticada.
- **Respuesta:** Renderiza la **Vista 5.1**.

### 16. `GET /admin/servicios/{servicio}/edit`
- **Acceso:** Administradora autenticada (*Route Model Binding* `Servicio $servicio`; `404` automático si `deleted_at IS NOT NULL`).
- **Respuesta:** Renderiza la **Vista 5.2**.

### 17. `GET /admin/emails`
- **Acceso:** Administradora autenticada.
- **Respuesta:** Renderiza la **Vista 6** (solo lectura) cargando los **11 correos** desde las definiciones/traducciones del proyecto.

### 18. `GET /admin/emails/{claveEmail}`
- **Acceso:** Administradora autenticada.
- **Validaciones en servidor:** comprueba que `{claveEmail}` existe en el catálogo de 11 correos definido (`404` si no).
- **Respuesta:** Renderiza la **Vista 6.1** (solo lectura) con la vista previa generada a partir de la plantilla Blade y archivos de traducciones correspondientes.

### 19. `GET /admin/recordatorios`
- **Acceso:** Administradora autenticada.
- **Respuesta:** Renderiza la **Vista 7** con todas las filas de `REGLAS_RECORDATORIOS` ordenadas por `minutos_antelacion`.

### 20. `GET /admin/recordatorios/create`
- **Acceso:** Administradora autenticada.
- **Respuesta:** Renderiza la **Vista 7.1**.

### 21. `GET /admin/recordatorios/{reglaRecordatorio}/edit`
- **Acceso:** Administradora autenticada (*Route Model Binding* `ReglaRecordatorio $reglaRecordatorio`).
- **Respuesta:** Renderiza la **Vista 7.2**.

### 22. `GET /admin/configuracion`
- **Acceso:** Administradora autenticada.
- **Respuesta:** Renderiza la **Vista 8** en modo solo lectura con el registro único de `CONFIGURACIONES` y los valores por defecto centralizados (para la modal de confirmación de restauración).

### 23. `GET /admin/incidencias`
- **Acceso:** Administradora autenticada.
- **Respuesta:** Renderiza la **Vista 9** con todas las `CITAS` donde `incidencia IS NOT NULL` **o `estado = 'cancelada'`** ordenadas por `fecha_hora_inicio DESC` (diferenciando las canceladas con estilo más tenue y etiqueta `Cancelada`), aplicando `"Usuario borrado"` (ocultando datos personales y marcando el registro como no filtrable por cliente) cuando `USUARIOS.deleted_at IS NOT NULL`, y `"Sin cuenta"` + datos de contacto de la cita cuando `usuario_id IS NULL`.

### 24. `GET /admin/mi-cuenta`
- **Acceso:** Administradora autenticada (`CONFIGURACIONES.instalacion_completada = true`).
- **Respuesta:** Renderiza la **Vista 10** con los datos editables (`nombre`, `email`, `telefono`, `sexo`, `notas`), el `nuevo_email` pendiente de confirmar si existe un token `tipo = 'cambio_email'` vigente (`fecha_hora_expiracion > NOW()`), formulario de cambio de contraseña y campos de solo lectura (`id`, `rol`, `estado`, `fecha_hora_registro`), sin exponer `password` hasheado ni `remember_token`.

---

## B) Endpoints de Datos (AJAX / JSON) y Acciones de Escritura (`routes/web.php`)

*(Todos los endpoints de escritura están protegidos con CSRF, middleware `web`, `auth` y verificación de `rol = 'administradora'`. Ante errores de validación en envíos de formulario, Laravel conserva los valores introducidos mediante `back()->withInput()->withErrors(...)` para no resetear ningún formulario).*

### Bloque 0 — Instalación Inicial y Cuenta Propia de la Administradora

#### 25. `POST /admin/primer-acceso`
- **Acceso:** Administradora autenticada únicamente mientras `CONFIGURACIONES.instalacion_completada = false` (CSRF).
- **Parámetros de entrada:** `password` (obligatorio, mínimo 8 caracteres centralizado en configuración y **distinta de la contraseña provisional**), `password_confirmation` (obligatorio, coincidente).
- **Acciones (`302 Found`):** guarda `USUARIOS.password = Hash::make(password)`, actualiza **`CONFIGURACIONES.instalacion_completada = true`**, invalida otras posibles sesiones y regenera la sesión actual, y redirige a `/admin/citas` desbloqueando toda la aplicación.

#### 26. `PUT /admin/mi-cuenta`
- **Acceso:** Administradora autenticada (`instalacion_completada = true`, form / JSON, CSRF).
- **Parámetros de entrada:** `nombre` (obligatorio), `email` (obligatorio, **nunca vaciable**), `telefono` (opcional), `sexo` (`'hombre'`|`'mujer'`, obligatorio), `notas` (opcional), `password_actual` (obligatorio **únicamente si `email` difiere del actual**).
- **Validaciones y acciones:**
  1. Ignora/impide cualquier modificación de `rol`, `estado`, `bloqueado`, `tutor_id`, `deleted_at` o `fecha_hora_registro`.
  2. Normaliza `telefono` a E.164 (`+34` por defecto o `+...`) y valida unicidad de `telefono` y `email` entre `deleted_at IS NULL` (excluyéndose a sí misma).
  3. Actualiza `nombre`, `telefono`, `sexo` y `notas`.
  4. **Si `email` difiere del actual:** valida `password_actual`; **no modifica aún `USUARIOS.email` ni `estado = 'activo'`**; elimina tokens previos `tipo = 'cambio_email'` de la administradora, genera token `TOKENS_ACCESO` (`tipo = 'cambio_email'`, `nuevo_email`, vigencia `60 min` desde configuración general) y envía la **Plantilla n.º 3** a `nuevo_email` con el enlace `/cuenta/cambio-email/{token}`.

#### 27. `PUT /admin/mi-cuenta/password`
- **Acceso:** Administradora autenticada (`instalacion_completada = true`, form / JSON, CSRF).
- **Parámetros de entrada:** `password_actual` (obligatorio), `password` (obligatorio, mínimo 8 caracteres centralizado en configuración y distinta de la actual), `password_confirmation` (obligatorio, coincidente).
- **Acciones (`200 OK` / `302 Found`):** actualiza `USUARIOS.password = Hash::make(password)`, anula `remember_token = NULL`, cierra el resto de sesiones activas en `SESIONES` manteniendo/regenerando la actual y devuelve confirmación en `/admin/mi-cuenta`.

---

### Bloque 1 — Agenda y Citas

#### 28. `GET /admin/agenda/citas-semana`
- **Acceso:** Administradora autenticada (AJAX / JSON).
- **Parámetros de entrada (query):** `fecha_inicio` (`YYYY-MM-DD`, lunes de la semana solicitada; sin restricciones de pasado ni de horizonte máximo).
- **Respuesta (`200 OK`):** lista de citas en **`estado = 'activa'`** de esa semana (pasadas o futuras; excluyendo las `canceladas`, que se consultan en `/admin/incidencias`) con `{ id, fecha_hora_inicio, fecha_hora_fin, precio_total, moneda, estado, cliente_resumen, servicios, incidencia }`, cargando `servicios` con `withTrashed()` (formateando los eliminados como `<nombre del servicio> (eliminado en <fecha/hora>)`), aplicando anonimización (`"Usuario borrado"`) en citas pasadas de usuarios con `deleted_at IS NOT NULL` y permitiendo clicar cada cita para abrir `/admin/citas/{id}`.

#### 29. `POST /admin/citas`
- **Acceso:** Administradora autenticada (form / JSON, CSRF).
- **Parámetros de entrada:**
  - `servicios[]`: array de IDs de `SERVICIOS` (mínimo 1).
  - `fecha_hora_inicio` (`DATETIME`), `sexo` (`'hombre'`|`'mujer'`).
  - `usuario_id` (opcional; cliente titular o dependiente con `deleted_at IS NULL`).
  - Si `usuario_id` es nulo: `sexo_contacto` (obligatorio, `'hombre'`|`'mujer'`), `nombre_contacto`, `telefono_contacto` (normalizado en formato canónico E.164, sin restricción de unicidad en `CITAS`), `email_contacto` (opcionales).
  - `notas` (opcional).
- **Validaciones estrictas en servidor (dentro de transacción, sin límites de antelación ni de cita única):**
  1. Todos los `servicios` existen, tienen `deleted_at IS NULL` y su `sexo_aplicable` es compatible con el `sexo` de `usuario_id` (si se aporta) o con `sexo_contacto` (si `usuario_id` es nulo); recalcula `duracion_total`, `fecha_hora_fin` y **`precio_total`** (copiando la `moneda` vigente de `CONFIGURACIONES.moneda`) en servidor.
  2. Si se aporta `usuario_id`, verificar que existe con `rol = 'cliente'` y `deleted_at IS NULL` (nunca clientes borrados) y forzar `sexo_contacto = NULL`.
  3. Precisión en minutos enteros (granularidad fija de 1 minuto, sin segundos) y validaciones temporales en la zona horaria oficial del salón (`Europe/Madrid`).
  4. `[fecha_hora_inicio, fecha_hora_fin]` encaja íntegramente dentro de un tramo activo efectivo (`HORARIOS_SEMANALES` + `EXCEPCIONES_AGENDA` `apertura` − `cierre`).
  5. Ausencia de solapamiento con cualquier otra cita en `estado = 'activa'` (`fecha_hora_inicio < nueva_fin AND fecha_hora_fin > nueva_inicio`).
- **Acciones si es válido (`201 Created` / `302 Found`):**
  - Inserta en `CITAS` (`estado = 'activa'`, `creada_por = 'administradora'`, `fecha_hora_creacion = NOW()`, `precio_total`, `moneda`, y `sexo_contacto` si `usuario_id IS NULL`) y en `CITAS_SERVICIOS`.
  - Dispara el correo de confirmación (y habilita recordatorios automáticos) al destinatario aplicable: email del cliente, email del tutor si es dependiente (indicando para quién es la cita), o `email_contacto` si la cita no tiene cliente registrado.
  - Si se creó **sin `usuario_id`**, devuelve en sesión *flash* (o JSON) los datos de contacto y `cita_id` para abrir en `/admin/citas` la modal opcional de alta rápida de usuario.
- **Errores:** ante conflicto de solapamiento (`409 Conflict` / redirección con flash de error), vuelve a `/admin/citas` conservando precargados `sexo`, `servicios[]` y `usuario_id`.

#### 30. `POST /admin/citas/{cita}/registrar-cliente`
- **Acceso:** Administradora autenticada (modal post-cita; form / JSON, CSRF; *Route Model Binding* `Cita $cita`).
- **Parámetros de entrada:** `nombre` (obligatorio), `sexo` (obligatorio), `email` (opcional), `telefono` (opcional), `tutor_id` (opcional), `notas` (opcional).
- **Validaciones y acciones en servidor (dentro de transacción):**
  1. Verificar que `$cita->usuario_id === null`.
  2. Aplicar exactamente las mismas validaciones que en `POST /admin/clientes` (`sexo` obligatorio, `email` y `telefono` normalizado únicos entre `deleted_at IS NULL`, `tutor_id` válido de 1 solo nivel).
  3. Crear el nuevo `USUARIO` (generando token de activación y enviando email si es titular con email, o en estado `'sin_acceso'` si es dependiente o no tiene email).
  4. Actualizar `$cita`: asociar `usuario_id = nuevo_usuario.id` y poner a `NULL` `sexo_contacto`, `nombre_contacto`, `telefono_contacto` y `email_contacto`.
  5. Si el nuevo usuario (o su tutor, si se vinculó como dependiente) dispone de `email` y dicho correo **no recibió ya** la confirmación al crearse la cita (p. ej. porque originalmente no se había introducido `email_contacto` o era distinto), enviar también el correo de **confirmación de la cita programada** (quedando además cubierta por los recordatorios automáticos).

#### 31. `PUT /admin/citas/{cita}`
- **Acceso:** Administradora autenticada (form / JSON, CSRF).
- **Parámetros de entrada:** `notas` (string opcional), `incidencia` (`'inasistencia'` | `'retraso'` | `NULL`).
- **Validaciones estrictas en servidor:**
  1. Ignora/impide cualquier modificación de `fecha_hora_inicio`, `fecha_hora_fin`, `precio_total`, `moneda`, `usuario_id` o `servicios`.
  2. Si `incidencia` no es nula (o se modifica), verificar que **`$cita->estado === 'activa'` y `$cita->fecha_hora_inicio <= NOW()`** (rechazando con `422` si la cita está cancelada o aún no ha comenzado).
- **Acciones (`200 OK` / `302 Found`):** actualiza `notas` e `incidencia` y regresa al origen (`/admin/citas` o `/admin/incidencias`).

#### 32. `POST /admin/citas/{cita}/cancelar`
- **Acceso:** Administradora autenticada (form / JSON, CSRF).
- **Parámetros de entrada:** `motivo_cancelacion` (string, opcional).
- **Validaciones estrictas en servidor:**
  1. Verificar que `$cita->estado === 'activa'` y que **aún no se ha iniciado (`$cita->fecha_hora_inicio > NOW()`)**; rechaza con `422` en citas pasadas o ya iniciadas (no aplica `minutos_antelacion_cancelacion`).
- **Acciones (`200 OK` / `302 Found`):**
  - Actualiza `CITAS`: `estado = 'cancelada'`, `cancelada_por = 'administradora'`, `motivo_cancelacion` (o `NULL` si vacío) y `fecha_hora_cancelacion = NOW()`.
  - Envía correo automático de cancelación (n.º 6, cargando los servicios con `withTrashed()` para mostrar únicamente el `<nombre del servicio>` limpio al cliente) si existe email destinatario válido (cliente con email y `deleted_at IS NULL`, tutor con email y `deleted_at IS NULL` si es dependiente indicando para quién era la cita, o `email_contacto`).

---

### Bloque 2 — Clientes

#### 33. `POST /admin/clientes`
- **Acceso:** Administradora autenticada (form / JSON, CSRF).
- **Parámetros de entrada:** `nombre` (obligatorio), `sexo` (`'hombre'`|`'mujer'`, obligatorio), `email` (opcional), `telefono` (opcional), `tutor_id` (opcional), `notas` (opcional).
- **Validaciones estrictas en servidor:**
  1. Normalizar `telefono` a formato canónico **E.164** (`+34` por defecto para 9 dígitos españoles o prefijo internacional `+...`) y validar unicidad de `email` y `telefono` **únicamente entre usuarios con `deleted_at IS NULL`** *(con posible respaldo físico en MySQL 8 mediante columna virtual generada `activo_flag` + `UNIQUE(email, activo_flag)` y `UNIQUE(telefono, activo_flag)`)*.
  2. Si se informa `tutor_id`, verificar que el tutor existe con `rol = 'cliente'`, `tutor_id IS NULL` y `deleted_at IS NULL` (un solo nivel; nunca `administradora`) y forzar `email = NULL`, `telefono = NULL`, `estado = 'sin_acceso'`, `bloqueado = false`.
- **Acciones (`201 Created` / `302 Found`):**
  - Inserta en `USUARIOS` (`rol = 'cliente'`, `bloqueado = false`, `fecha_hora_registro = NOW()`).
  - Si es titular con `email`: `estado = 'pendiente_activacion'`, genera token aleatorio (SHA-256 en `TOKENS_ACCESO`, `tipo = 'activacion'`, vigencia `72 h` desde configuración general) y envía el correo de **Activación inicial (Plantilla n.º 2)** con `/activacion/{token}`.
  - Si es titular sin `email` o perfil dependiente: `estado = 'sin_acceso'`, devolviendo aviso informativo claro.

#### 34. `PUT /admin/clientes/{usuario}`
- **Acceso:** Administradora autenticada (form / JSON, CSRF; solo `rol = 'cliente'` y `deleted_at IS NULL`).
- **Parámetros de entrada:** `nombre`, `sexo` (obligatorio), `email` (opcional), `telefono` (opcional), `tutor_id` (opcional), `notas` (opcional).
- **Validaciones estrictas en servidor:**
  1. No permite modificar `rol`, `estado` manualmente, `bloqueado` (se gestiona vía Endpoint 35), `fecha_hora_registro` ni `fecha_hora_consentimiento`.
  2. Normalización E.164 de `telefono` y unicidad de `email` y `telefono` entre `deleted_at IS NULL` excluyendo a `$usuario->id`.
  3. **Si cambia `sexo`:** verificar que `$usuario` no tiene ninguna **cita activa vigente (`estado = 'activa' AND fecha_hora_fin > NOW()`)** con servicios incompatibles (`sexo_aplicable != 'ambos'`, cargando los servicios de la cita con `withTrashed()`); si existe alguna, rechazar con `422` detallando qué citas deben cancelarse previamente.
  4. **Reglas de `tutor_id`:**
     - Para vincular a un tutor (`tutor_id != NULL`): el cliente editado debe estar en `estado = 'sin_acceso'`, sin `email`, sin `telefono` propio, sin dependientes a su cargo, con `password IS NULL` y `bloqueado = false`, y el tutor debe cumplir `rol = 'cliente'`, `tutor_id IS NULL` y `deleted_at IS NULL`.
     - Para independizar un dependiente (`tutor_id = NULL`): permite asignar `email` y/o `telefono` propios.
  5. **Reglas de edición/vaciado de `email` en titulares (`tutor_id IS NULL`):**
     - **Vaciar `email` (`email = NULL`):** cierra todas sus sesiones en `SESIONES`, anula `remember_token = NULL`, elimina sus tokens pendientes en `TOKENS_ACCESO`, actualiza `estado = 'sin_acceso'` y **conserva intactos `password`, `fecha_hora_consentimiento` y `bloqueado`**.
     - **Añadir o cambiar `email` por otro distinto:** guarda inmediatamente el nuevo `email` en `USUARIOS.email`, cierra todas sus sesiones en `SESIONES`, anula `remember_token = NULL`, elimina tokens previos en `TOKENS_ACCESO`, actualiza `estado = 'pendiente_activacion'` (conservando `bloqueado`), genera un nuevo token (`tipo = 'activacion'`, vigencia `72 h` desde configuración general) y envía enlace `/activacion/{token}` seleccionando **Plantilla n.º 2** (activación inicial) si `password IS NULL` o **Plantilla n.º 3** (reactivación sin contraseña) si `password IS NOT NULL`.
- **Acciones (`200 OK` / `302 Found`):** guarda los cambios y redirige a `/admin/clientes`.

#### 35. `PATCH /admin/clientes/{usuario}/bloqueo`
- **Acceso:** Administradora autenticada (form / JSON, CSRF; solo `rol = 'cliente'`, `deleted_at IS NULL` y cuentas titulares con `tutor_id IS NULL`).
- **Acciones (`200 OK` / `302 Found`):** alterna el booleano independiente **`USUARIOS.bloqueado`** (`false` ↔ `true`) sin alterar `USUARIOS.estado`, sin borrar nunca al usuario y sin enviar notificación alguna (manteniendo el bloqueo estrictamente secreto). Permite desbloquear una cuenta bloqueada incluso si se encuentra temporalmente en `sin_acceso` o `pendiente_activacion`, y el valor de `bloqueado` se conserva intacto ante cambios/vaciado de correo o baja RGPD (`deleted_at`). Al bloquear a un tutor (`bloqueado = true`), queda automáticamente impedida su reserva online tanto para sí mismo como para sus dependientes.

---

### Bloque 3 — Horario Semanal

#### 36. `POST /admin/horario-semanal`
- **Acceso:** Administradora autenticada (form / JSON, CSRF).
- **Parámetros de entrada:** `dia_semana`, `hora_inicio` (`HH:MM`), `hora_fin` (`HH:MM`).
- **Validaciones:** día válido (`lunes`–`domingo`), formato en minutos exactos (`00:00`–`23:59`, sin segundos), `hora_fin > hora_inicio` y ausencia de solapamiento con otros tramos del mismo `dia_semana`.
- **Acciones (`201 Created` / `302 Found`):** inserta en `HORARIOS_SEMANALES` y redirige a `/admin/horario-semanal`.

#### 37. `PUT /admin/horario-semanal/{horarioSemanal}`
- **Acceso:** Administradora autenticada (form / JSON, CSRF).
- **Parámetros de entrada:** `hora_inicio` (`HH:MM`), `hora_fin` (`HH:MM`).
- **Validaciones:** mismas validaciones que en creación (excluyendo el propio tramo del solapamiento) **+ verificación frente a citas activas futuras**: comprueba si existe alguna `CITA` futura (`estado = 'activa'` y `fecha_hora_fin > NOW()`) que dejaría de estar cubierta por el horario efectivo (`HORARIOS_SEMANALES` + aperturas − cierres) tras la modificación; si existe alguna, rechaza con `422` detallando qué citas deben cancelarse previamente.
- **Acciones (`200 OK` / `302 Found`):** actualiza `HORARIOS_SEMANALES`.

#### 38. `DELETE /admin/horario-semanal/{horarioSemanal}`
- **Acceso:** Administradora autenticada (form / JSON, CSRF).
- **Validaciones:** misma comprobación frente a citas activas futuras que en `PUT`; si alguna queda desprotegida, rechaza con `422` listando las citas afectadas.
- **Acciones (`200 OK` / `302 Found`):** elimina el registro de `HORARIOS_SEMANALES`.

---

### Bloque 4 — Excepciones de Agenda

#### 39. `POST /admin/excepciones-agenda`
- **Acceso:** Administradora autenticada (form / JSON, CSRF).
- **Parámetros de entrada:** `fecha_hora_inicio` (`DATETIME` precisión 1 min), `fecha_hora_fin` (`DATETIME` precisión 1 min), `tipo` (`'apertura'`|`'cierre'`), `motivo` (opcional).
- **Validaciones:** `fecha_hora_fin > fecha_hora_inicio`, sin segundos, sin solapamiento con otra excepción en `EXCEPCIONES_AGENDA`, y si `tipo = 'cierre'` **verificar que no solapa con ninguna cita activa futura** (`estado = 'activa' AND fecha_hora_fin > NOW() AND fecha_hora_inicio < cierre_fin AND fecha_hora_fin > cierre_inicio`), rechazando con `422` detallando las citas a cancelar si existe conflicto.
- **Acciones (`201 Created` / `302 Found`):** inserta en `EXCEPCIONES_AGENDA`.

#### 40. `PUT /admin/excepciones-agenda/{excepcionAgenda}`
- **Acceso:** Administradora autenticada (form / JSON, CSRF).
- **Validaciones:** mismas que en creación (excluyendo la propia excepción del solapamiento) **+ comprobación de impacto sobre citas activas futuras** tanto si se crea/amplía un cierre como si se reduce o cambia una apertura excepcional dejando fuera alguna cita activa futura (`422` con las citas afectadas).
- **Acciones (`200 OK` / `302 Found`):** actualiza `EXCEPCIONES_AGENDA`.

#### 41. `DELETE /admin/excepciones-agenda/{excepcionAgenda}`
- **Acceso:** Administradora autenticada (form / JSON, CSRF).
- **Validaciones:** si la excepción era de `tipo = 'apertura'`, comprobar que su eliminación no deja fuera del horario efectivo a ninguna cita activa futura (`422` detallando las citas a cancelar primero).
- **Acciones (`200 OK` / `302 Found`):** elimina el registro de `EXCEPCIONES_AGENDA`.

---

### Bloque 5 — Servicios

#### 42. `POST /admin/servicios`
- **Acceso:** Administradora autenticada (form / JSON, CSRF).
- **Parámetros de entrada:** `nombre`, `sexo_aplicable` (`'hombre'`|`'mujer'`|`'ambos'`), `duracion_minutos` (entero `> 0`), `precio` (decimal `>= 0`), `descripcion` (opcional).
- **Validaciones:** aplicar `trim` a `nombre` y comprobar unicidad insensible a mayúsculas/minúsculas **únicamente entre registros con `deleted_at IS NULL`** (`LOWER(TRIM(nombre))`); `duracion_minutos` entero positivo (granularidad 1 min); `precio >= 0`.
- **Acciones (`201 Created` / `302 Found`):** inserta en `SERVICIOS` (con `deleted_at = NULL`).

#### 43. `PUT /admin/servicios/{servicio}`
- **Acceso:** Administradora autenticada (form / JSON, CSRF; solo `deleted_at IS NULL`).
- **Validaciones:**
  1. Mismas que en creación, excluyendo `$servicio->id` al validar la unicidad de `nombre` entre servicios no eliminados.
  2. **Si cambia `sexo_aplicable`:** comprobar que no existe ninguna cita activa vigente (`estado = 'activa' AND fecha_hora_fin > NOW()`) vinculada a `$servicio` cuyo sexo destinatario (`USUARIOS.sexo` si `usuario_id IS NOT NULL`, o `CITAS.sexo_contacto` si `usuario_id IS NULL`) resulte incompatible con el nuevo `sexo_aplicable`; si existe alguna, rechazar con `422` detallando qué citas deben anularse antes (sin mostrar avisos adicionales).
  3. **Si supera la validación de sexo y modifica `duracion_minutos` y/o `precio`:** requerir confirmación explícita de la administradora tras informarle de que las citas ya concertadas conservarán su duración (`[fecha_hora_inicio, fecha_hora_fin]`) y su `precio_total` anteriores.
- **Acciones (`200 OK` / `302 Found`):** actualiza el servicio (sin alterar las fechas/horas ni el `precio_total` de citas ya concertadas).

#### 44. `DELETE /admin/servicios/{servicio}`
- **Acceso:** Administradora autenticada (form / JSON, CSRF; solo `deleted_at IS NULL`).
- **Comportamiento y confirmación previa:** se permite el borrado lógico aunque existan citas activas vigentes (`estado = 'activa' AND fecha_hora_fin > NOW()`) vinculadas a `$servicio` en `CITAS_SERVICIOS`; antes de invocar este endpoint, la interfaz muestra en la modal de confirmación las citas activas vigentes afectadas advirtiendo explícitamente de que **no se cancelan automáticamente** y seguirán vigentes salvo anulación manual.
- **Acciones (`200 OK` / `302 Found`):** aplica **borrado lógico (*soft delete*)** actualizando `SERVICIOS.deleted_at = NOW()`, retirando el servicio de inmediato del catálogo para nuevas reservas y conservando intactas tanto las citas activas ya concertadas como el histórico en `CITAS_SERVICIOS` (mostrándose a la administradora como `<nombre del servicio> (eliminado en <fecha/hora>)` en `/admin/citas/{cita}` y en los avisos por correo n.º 10 y n.º 11, y al cliente únicamente como `<nombre del servicio>` limpio en `/` y en los correos dirigidos al cliente).

---

### Bloque 6 — Reglas de Recordatorios

#### 45. `POST /admin/recordatorios`
- **Acceso:** Administradora autenticada (form / JSON, CSRF).
- **Parámetros de entrada:** `minutos_antelacion` (entero `> 0`), `activo` (booleano, por defecto `true`).
- **Validaciones:** `minutos_antelacion` entero positivo y único en `REGLAS_RECORDATORIOS`; `activo` booleano.
- **Acciones (`201 Created` / `302 Found`):** inserta en `REGLAS_RECORDATORIOS`.

#### 46. `PUT /admin/recordatorios/{reglaRecordatorio}`
- **Acceso:** Administradora autenticada (form / JSON, CSRF).
- **Validaciones:** mismas que en creación, excluyendo `$reglaRecordatorio->id` al comprobar la unicidad de `minutos_antelacion`.
- **Acciones (`200 OK` / `302 Found`):** actualiza la regla (efectivo para futuras ejecuciones del planificador).

#### 47. `PATCH /admin/recordatorios/{reglaRecordatorio}/toggle`
- **Acceso:** Administradora autenticada (form / JSON, CSRF).
- **Acciones (`200 OK` / `302 Found`):** alterna `REGLAS_RECORDATORIOS.activo` (`true` ↔ `false`) sin alterar `minutos_antelacion`.

#### 48. `DELETE /admin/recordatorios/{reglaRecordatorio}`
- **Acceso:** Administradora autenticada (form / JSON, CSRF).
- **Acciones (`200 OK` / `302 Found`):** elimina físicamente la fila de `REGLAS_RECORDATORIOS` (conservándose el histórico en `RECORDATORIOS_ENVIADOS` mediante `ON DELETE SET NULL`).

---

### Bloque 7 — Configuración General

#### 49. `PUT /admin/configuracion`
- **Acceso:** Administradora autenticada (form / JSON, CSRF).
- **Parámetros de entrada:** `minutos_antelacion_reserva`, `minutos_antelacion_cancelacion`, `dias_max_antelacion_reserva`, `mostrar_precio`, `moneda`.
- **Validaciones estrictas en servidor:**
  1. `minutos_antelacion_reserva`: entero `>= 0` (`0` = sin antelación mínima).
  2. `minutos_antelacion_cancelacion`: entero `>= 0` (`0` = sin antelación mínima).
  3. `dias_max_antelacion_reserva`: entero `>= 1` y `<= 365` (máximo un año).
  4. `mostrar_precio`: booleano.
  5. `moneda`: código ISO 4217 incluido en el catálogo cerrado de configuración centralizada (`EUR` o `USD`). Si difiere de la moneda actual y existen servicios activos o citas previas, exige confirmación previa en cliente advirtiendo de que los precios no se convierten automáticamente y las citas ya creadas conservan su `precio_total` y su `moneda` originales.
- **Acciones (`200 OK` / `302 Found`):** actualiza el registro único de `CONFIGURACIONES` (sin afectar retroactivamente a reservas ya concertadas ni canceladas, ni convertir los precios numéricos de `SERVICIOS`).

#### 50. `POST /admin/configuracion/restaurar`
- **Acceso:** Administradora autenticada (form / JSON, CSRF).
- **Acciones (`200 OK` / `302 Found`):** lee los valores por defecto centralizados en el archivo de configuración general único del proyecto (`minutos_antelacion_reserva = 60`, `minutos_antelacion_cancelacion = 120`, `dias_max_antelacion_reserva = 30`, `mostrar_precio = false`, `moneda = 'EUR'`, compartido con el *seeder* inicial y el resto de constantes operativas del MVP —catálogo de monedas `EUR`/`USD` y zona horaria oficial del salón `Europe/Madrid`—), actualiza únicamente esos 5 campos del registro único de `CONFIGURACIONES` (**sin modificar jamás `instalacion_completada`** ni convertir precios existentes; si la moneda actual era distinta de `EUR` y existen servicios o citas, la interfaz muestra previamente la advertencia de no conversión en la modal de confirmación) y devuelve a `/admin/configuracion` en modo solo lectura con mensaje de confirmación.

---

# PARTE III — EVOLUCIONES FUTURAS (FUERA DEL MVP)

- **Edición configurable de emails automáticos en base de datos (`PLANTILLAS_EMAIL`):** En este MVP la sección `/admin/emails` opera en modo solo lectura alimentada directamente desde las plantillas Blade y archivos de traducciones (evitando complejidad de motores de *placeholders* y bloques condicionales en BD). Como mejora futura, se contempla migrar el catálogo a una tabla `PLANTILLAS_EMAIL` editable por la administradora con validación estricta de variables permitidas.
- **Ampliación de `/admin/incidencias` con filtros avanzados por cancelaciones:** En el MVP `/admin/incidencias` muestra y permite filtrar por `inasistencia`, `retraso` y `cancelada`. En versiones futuras se contempla incorporar filtros avanzados por autoría de cancelación (`cancelada_por`) y por cancelaciones tardías con margen configurable.
- **Desglose histórico de precio y duración por servicio en `CITAS_SERVICIOS` y facturación detallada:** En el MVP cada cita congela su duración total en `[fecha_hora_inicio, fecha_hora_fin]` y su importe en `CITAS.precio_total`. Guardar copias de precio y duración por línea en `CITAS_SERVICIOS` para emitir facturas detalladas queda reservado para futuras versiones.
- **Selección interactiva del huso horario durante la instalación inicial:** En el MVP la zona horaria oficial del salón (`Europe/Madrid`) reside en el archivo centralizado de configuración general; permitir elegirla durante la instalación inicial (bloqueada tras completarse) para despliegues en otras localizaciones queda reservado como evolución futura.
- **Salto horario mínimo configurable (`salto_horario_minutos`):** Fijado en 1 minuto en este MVP; reservado para futuras versiones junto con la gestión de su problemática de validaciones de múltiplos e inconsistencia retroactiva sobre servicios ya creados (detallada en `rutas_publicas.md`).
- **Integración con WhatsApp, múltiples agendas y tiempos partidos de servicios:** Envío de notificaciones/recordatorios y bot conversacional por WhatsApp (aprovechando la unicidad y normalización ya prevista en `USUARIOS.telefono`), soporte multiempleado con agendas paralelas, y desglose de tiempos activos/inactivos u orden de ejecución de servicios.
