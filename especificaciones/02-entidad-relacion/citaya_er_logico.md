# Diseño Lógico: CitaYa (MVP — Peluquería Unipersonal)

> ### 🎨 Leyenda de Notación y Colores
> * <u>**Subrayado**</u>: **Clave Primaria (PK)** o componente de la clave.
> * **`*` (Asterisco)**: **Clave Foránea (FK)**.
> * <span style="color: #008000; font-weight: bold;">🟢 Texto Verde</span>: Elementos añadidos o modificados durante el **Paso al Modelo Relacional** (claves foráneas propagadas, tablas intermedias de relaciones N:M, reglas de integridad referencial `UC`, `DC`, `D Set Null`, `D Restrict`, tipos de datos y restricciones `ACEPTA NULOS`).
> * <mark style="background-color: #ffff00; padding: 2px 4px;">Fondo Amarillo</mark>: Restricciones especiales o aspectos singulares destacables (campos `NUMERADO`, restricciones `UNIQUE`, vínculos de negocio con `CONFIGURACIONES`, valores por defecto o reglas legales RGPD).

---

## 📋 Esquema Relacional con Código de Color

<div style="font-family: 'Courier New', monospace; line-height: 1.7; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px; color: #1e293b;">

<p><strong>USUARIOS</strong> (<u>id</u>, nombre, email, password, rol, estado, bloqueado, fecha_hora_registro, telefono, sexo, notas, remember_token, fecha_hora_consentimiento, deleted_at, <span style="color: #008000;">tutor_id*</span>)<br>
<span style="margin-left: 20px; color: #008000;">Donde =&gt;</span><br>
<span style="margin-left: 40px; color: #008000;">email es único <mark style="background-color: #ffff00;">entre usuarios no eliminados (deleted_at IS NULL)</mark> y ACEPTA NULOS (MySQL permite múltiples NULL; nulo en fichas sin acceso web o dependientes; validado en capa de aplicación con posible respaldo en MySQL 8 mediante columna virtual generada <code>activo_flag</code> + <code>UNIQUE(email, activo_flag)</code>)</span><br>
<span style="margin-left: 40px; color: #008000;">password ACEPTA NULOS (hash Bcrypt/Argon2; mínimo 8 caracteres centralizado en archivo de configuración; nulo hasta activar la cuenta; <mark style="background-color: #ffff00;">se conserva intacto si la administradora vacía el email pasando a sin_acceso</mark>)</span><br>
<span style="margin-left: 40px; color: #008000;">rol es un campo <mark style="background-color: #ffff00;">NUMERADO[‘administradora’, ‘cliente’]</mark></span><br>
<span style="margin-left: 40px; color: #008000;">estado es un campo <mark style="background-color: #ffff00;">NUMERADO[‘sin_acceso’, ‘pendiente_activacion’, ‘activo’]</mark> (ciclo de acceso web)</span><br>
<span style="margin-left: 40px; color: #008000;">bloqueado es de tipo BOOLEAN (<mark style="background-color: #ffff00;">por defecto false; independiente de estado; nunca se pierde al vaciar/cambiar email ni al aplicar Soft Delete RGPD</mark>)</span><br>
<span style="margin-left: 40px; color: #008000;">fecha_hora_registro es de tipo DATETIME</span><br>
<span style="margin-left: 40px; color: #008000;">telefono es único <mark style="background-color: #ffff00;">entre usuarios no eliminados (deleted_at IS NULL)</mark> y ACEPTA NULOS (MySQL permite múltiples NULL; normalizado a formato canónico <mark style="background-color: #ffff00;">E.164</mark> aceptando 9 dígitos españoles con prefijo <code>+34</code> por defecto o prefijo internacional <code>+...</code>; validado en capa de aplicación con posible respaldo en MySQL 8 mediante columna virtual generada <code>activo_flag</code> + <code>UNIQUE(telefono, activo_flag)</code>)</span><br>
<span style="margin-left: 40px; color: #008000;">sexo es un campo <mark style="background-color: #ffff00;">NUMERADO[‘hombre’, ‘mujer’]</mark> (obligatorio, NOT NULL; indispensable para la coherencia con SERVICIOS.sexo_aplicable)</span><br>
<span style="margin-left: 40px; color: #008000;">notas ACEPTA NULOS (solo visible y editable por la administradora)</span><br>
<span style="margin-left: 40px; color: #008000;">remember_token ACEPTA NULOS</span><br>
<span style="margin-left: 40px; color: #008000;">fecha_hora_consentimiento es de tipo DATETIME y ACEPTA NULOS (se conserva intacta si la administradora vacía el email pasando a sin_acceso)</span><br>
<span style="margin-left: 40px; color: #008000;">deleted_at es de tipo DATETIME y ACEPTA NULOS (<mark style="background-color: #ffff00;">Soft Delete / baja RGPD: bloqueo legal 4-5 años art. 32 LOPDGDD; se propaga en cascada a dependientes vinculados</mark>)</span><br>
<span style="margin-left: 40px; color: #008000;">tutor_id es FK de USUARIOS(id) UC y D Set Null y ACEPTA NULOS (<mark style="background-color: #ffff00;">relación reflexiva 1:N para perfiles dependientes —p. ej. hijos menores—; un solo nivel: tutor con rol = ‘cliente’ y tutor_id IS NULL; nunca aplica a la administradora</mark>)</span></p>

<p><strong>SESIONES</strong> (<u>id</u>, payload, ultima_actividad, ip, user_agent, <span style="color: #008000;"><u>usuario_id*</u></span>)<br>
<span style="margin-left: 20px; color: #008000;">Donde =&gt;</span><br>
<span style="margin-left: 40px; color: #008000;">usuario_id es FK de USUARIOS(id) UC y DC y <mark style="background-color: #ffff00;">ACEPTA NULOS</mark> (sesiones anónimas previas al login, p. ej. CSRF)</span><br>
<span style="margin-left: 40px; color: #008000;">payload es de tipo LONGTEXT (datos serializados de la sesión)</span><br>
<span style="margin-left: 40px; color: #008000;">ultima_actividad es de tipo INT (<mark style="background-color: #ffff00;">timestamp UNIX; caducidad calculada con SESSION_LIFETIME</mark>)</span><br>
<span style="margin-left: 40px; color: #008000;">ip ACEPTA NULOS (VARCHAR 45, soporta IPv4/IPv6)</span><br>
<span style="margin-left: 40px; color: #008000;">user_agent ACEPTA NULOS</span></p>

<p><strong>TOKENS_ACCESO</strong> (<u>id</u>, token, tipo, nuevo_email, fecha_hora_expiracion, <span style="color: #008000;"><u>usuario_id*</u></span>)<br>
<span style="margin-left: 20px; color: #008000;">Donde =&gt;</span><br>
<span style="margin-left: 40px; color: #008000;">usuario_id es FK de USUARIOS(id) UC y DC</span><br>
<span style="margin-left: 40px; color: #008000;">token es <mark style="background-color: #ffff00;">UNIQUE</mark> (almacenado como hash SHA-256; la fila se elimina físicamente al consumirse el token)</span><br>
<span style="margin-left: 40px; color: #008000;">tipo es un campo <mark style="background-color: #ffff00;">NUMERADO[‘activacion’, ‘recuperacion’, ‘baja’, ‘cambio_email’]</mark></span><br>
<span style="margin-left: 40px; color: #008000;">nuevo_email ACEPTA NULOS (<mark style="background-color: #ffff00;">solo informado cuando tipo = ‘cambio_email’ para mantener intacto USUARIOS.email hasta confirmar el enlace</mark>)</span><br>
<span style="margin-left: 40px; color: #008000;">fecha_hora_expiracion es de tipo DATETIME (<mark style="background-color: #ffff00;">vigencia centralizada en archivo de configuración: 72 h para ‘activacion’; 60 min para ‘recuperacion’, ‘baja’ y ‘cambio_email’</mark>)</span></p>

<p><strong>CITAS</strong> (<u>id</u>, fecha_hora_inicio, fecha_hora_fin, precio_total, moneda, estado, creada_por, fecha_hora_creacion, sexo_contacto, nombre_contacto, telefono_contacto, email_contacto, notas, cancelada_por, motivo_cancelacion, fecha_hora_cancelacion, incidencia, <span style="color: #008000;"><u>usuario_id*</u></span>)<br>
<span style="margin-left: 20px; color: #008000;">Donde =&gt;</span><br>
<span style="margin-left: 40px; color: #008000;">usuario_id es FK de USUARIOS(id) UC y D Set Null y ACEPTA NULOS (citas sin cliente registrado)</span><br>
<span style="margin-left: 40px; color: #008000;">fecha_hora_inicio es de tipo DATETIME</span><br>
<span style="margin-left: 40px; color: #008000;">fecha_hora_fin es de tipo DATETIME (CHECK fecha_hora_fin &gt; fecha_hora_inicio)</span><br>
<span style="margin-left: 40px; color: #008000;">precio_total es de tipo DECIMAL(6,2) (NOT NULL, CHECK precio_total &gt;= 0; <mark style="background-color: #ffff00;">congelado al confirmar la cita como suma de los servicios seleccionados</mark>)</span><br>
<span style="margin-left: 40px; color: #008000;">moneda es un campo <mark style="background-color: #ffff00;">NUMERADO[‘EUR’, ‘USD’]</mark> (NOT NULL, ISO 4217; <mark style="background-color: #ffff00;">copiada de CONFIGURACIONES.moneda y congelada al confirmar la cita, sin conversión automática si cambia la configuración</mark>)</span><br>
<span style="margin-left: 40px; color: #008000;">estado es un campo <mark style="background-color: #ffff00;">NUMERADO[‘activa’, ‘cancelada’]</mark></span><br>
<span style="margin-left: 40px; color: #008000;">creada_por es un campo <mark style="background-color: #ffff00;">NUMERADO[‘cliente’, ‘administradora’]</mark></span><br>
<span style="margin-left: 40px; color: #008000;">fecha_hora_creacion es de tipo DATETIME</span><br>
<span style="margin-left: 40px; color: #008000;">sexo_contacto es un campo <mark style="background-color: #ffff00;">NUMERADO[‘hombre’, ‘mujer’]</mark> y ACEPTA NULOS (<mark style="background-color: #ffff00;">obligatorio en citas sin cliente registrado, usuario_id IS NULL; NULL cuando existe usuario_id</mark>)</span><br>
<span style="margin-left: 40px; color: #008000;">nombre_contacto ACEPTA NULOS</span><br>
<span style="margin-left: 40px; color: #008000;">telefono_contacto ACEPTA NULOS (normalizado a formato canónico E.164 aceptando 9 dígitos españoles con <code>+34</code> por defecto o prefijo internacional <code>+...</code>, sin restricción de unicidad en CITAS)</span><br>
<span style="margin-left: 40px; color: #008000;">email_contacto ACEPTA NULOS</span><br>
<span style="margin-left: 40px; color: #008000;">notas ACEPTA NULOS (solo visible y editable por la administradora)</span><br>
<span style="margin-left: 40px; color: #008000;">cancelada_por es un campo <mark style="background-color: #ffff00;">NUMERADO[‘cliente’, ‘administradora’]</mark> y ACEPTA NULOS</span><br>
<span style="margin-left: 40px; color: #008000;">motivo_cancelacion ACEPTA NULOS</span><br>
<span style="margin-left: 40px; color: #008000;">fecha_hora_cancelacion es de tipo DATETIME y ACEPTA NULOS</span><br>
<span style="margin-left: 40px; color: #008000;">incidencia es un campo <mark style="background-color: #ffff00;">NUMERADO[‘inasistencia’, ‘retraso’]</mark> y ACEPTA NULOS</span><br>
<span style="margin-left: 40px; color: #008000;">Índice recomendado sobre (fecha_hora_inicio, fecha_hora_fin, estado) para consultas de solapamiento</span></p>

<p><strong>SERVICIOS</strong> (<u>id</u>, nombre, sexo_aplicable, duracion_minutos, precio, descripcion, deleted_at)<br>
<span style="margin-left: 20px; color: #008000;">Donde =&gt;</span><br>
<span style="margin-left: 40px; color: #008000;">nombre es único <mark style="background-color: #ffff00;">entre servicios no eliminados (deleted_at IS NULL)</mark>, insensible a mayúsculas/minúsculas aplicando <code>trim</code> (validado en aplicación para permitir reutilizar nombres de servicios ya eliminados)</span><br>
<span style="margin-left: 40px; color: #008000;">sexo_aplicable es un campo <mark style="background-color: #ffff00;">NUMERADO[‘hombre’, ‘mujer’, ‘ambos’]</mark></span><br>
<span style="margin-left: 40px; color: #008000;">duracion_minutos es de tipo INT (CHECK duracion_minutos &gt; 0; <mark style="background-color: #ffff00;">granularidad mínima fija de 1 minuto en el MVP</mark>)</span><br>
<span style="margin-left: 40px; color: #008000;">precio es de tipo DECIMAL(6,2) (interpretado siempre en la divisa vigente de CONFIGURACIONES.moneda, sin columna propia)</span><br>
<span style="margin-left: 40px; color: #008000;">descripcion ACEPTA NULOS</span><br>
<span style="margin-left: 40px; color: #008000;">deleted_at es de tipo DATETIME y ACEPTA NULOS (<mark style="background-color: #ffff00;">Soft Delete: NULL = activo en catálogo; NOT NULL = retirado de nuevas reservas conservando citas activas ya concertadas e histórico de citas</mark>)</span></p>

<p><span style="color: #008000;"><strong>CITAS_SERVICIOS</strong> (<u>cita_id*</u>, <u>servicio_id*</u>)<br>
<span style="margin-left: 20px;">Donde =&gt;</span><br>
<span style="margin-left: 40px;">cita_id es FK de CITAS(id) UC y DC</span><br>
<span style="margin-left: 40px;">servicio_id es FK de SERVICIOS(id) UC y D Restrict</span></span></p>

<p><strong>CONFIGURACIONES</strong> (<u>id</u>, minutos_antelacion_reserva, minutos_antelacion_cancelacion, dias_max_antelacion_reserva, mostrar_precio, moneda, instalacion_completada)<br>
<span style="margin-left: 20px; color: #008000;">Donde =&gt;</span><br>
<span style="margin-left: 40px; color: #008000;">Tabla de registro único (1 sola fila en el MVP de agenda única; valores por defecto y constantes como la zona horaria oficial <code>Europe/Madrid</code> centralizados en el archivo único de configuración general del proyecto)</span><br>
<span style="margin-left: 40px; color: #008000;">minutos_antelacion_reserva es de tipo INT (CHECK minutos_antelacion_reserva &gt;= 0; <mark style="background-color: #ffff00;">por defecto 60; 0 = sin antelación; solo aplica a clientes</mark>)</span><br>
<span style="margin-left: 40px; color: #008000;">minutos_antelacion_cancelacion es de tipo INT (CHECK minutos_antelacion_cancelacion &gt;= 0; <mark style="background-color: #ffff00;">por defecto 120; 0 = sin antelación; solo aplica a clientes</mark>)</span><br>
<span style="margin-left: 40px; color: #008000;">dias_max_antelacion_reserva es de tipo INT (CHECK dias_max_antelacion_reserva BETWEEN 1 AND 365; <mark style="background-color: #ffff00;">por defecto 30; días naturales completos hasta las 23:59 de hoy + N; solo aplica a clientes</mark>)</span><br>
<span style="margin-left: 40px; color: #008000;">mostrar_precio es de tipo BOOLEAN (<mark style="background-color: #ffff00;">por defecto false</mark>)</span><br>
<span style="margin-left: 40px; color: #008000;">moneda es un campo <mark style="background-color: #ffff00;">NUMERADO[‘EUR’, ‘USD’]</mark> (NOT NULL, ISO 4217; <mark style="background-color: #ffff00;">por defecto ‘EUR’; catálogo cerrado en configuración centralizada; cambiarla o restaurarla no convierte precios ni altera citas previas</mark>)</span><br>
<span style="margin-left: 40px; color: #008000;">instalacion_completada es de tipo BOOLEAN (<mark style="background-color: #ffff00;">por defecto false; pasa permanentemente a true al completar /admin/primer-acceso; campo interno no visible ni restaurado en /admin/configuracion</mark>)</span></p>

<p><strong>HORARIOS_SEMANALES</strong> (<u>id</u>, dia_semana, hora_inicio, hora_fin)<br>
<span style="margin-left: 20px; color: #008000;">Donde =&gt;</span><br>
<span style="margin-left: 40px; color: #008000;">dia_semana es un campo <mark style="background-color: #ffff00;">NUMERADO[‘lunes’, ‘martes’, ‘miercoles’, ‘jueves’, ‘viernes’, ‘sabado’, ‘domingo’]</mark></span><br>
<span style="margin-left: 40px; color: #008000;">hora_inicio es de tipo TIME</span><br>
<span style="margin-left: 40px; color: #008000;">hora_fin es de tipo TIME (CHECK hora_fin &gt; hora_inicio)</span></p>

<p><strong>EXCEPCIONES_AGENDA</strong> (<u>id</u>, fecha_hora_inicio, fecha_hora_fin, tipo, motivo)<br>
<span style="margin-left: 20px; color: #008000;">Donde =&gt;</span><br>
<span style="margin-left: 40px; color: #008000;">fecha_hora_inicio es de tipo DATETIME</span><br>
<span style="margin-left: 40px; color: #008000;">fecha_hora_fin es de tipo DATETIME (CHECK fecha_hora_fin &gt; fecha_hora_inicio)</span><br>
<span style="margin-left: 40px; color: #008000;">tipo es un campo <mark style="background-color: #ffff00;">NUMERADO[‘cierre’, ‘apertura’]</mark></span><br>
<span style="margin-left: 40px; color: #008000;">motivo ACEPTA NULOS</span></p>

<p><strong>REGLAS_RECORDATORIOS</strong> (<u>id</u>, minutos_antelacion, activo)<br>
<span style="margin-left: 20px; color: #008000;">Donde =&gt;</span><br>
<span style="margin-left: 40px; color: #008000;">minutos_antelacion es de tipo INT y <mark style="background-color: #ffff00;">UNIQUE</mark> (CHECK minutos_antelacion &gt; 0; <mark style="background-color: #ffff00;">regla inicial por defecto: 120</mark>)</span><br>
<span style="margin-left: 40px; color: #008000;">activo es de tipo BOOLEAN</span></p>

<p><span style="color: #008000;"><strong>RECORDATORIOS_ENVIADOS</strong> (<u>id</u>, <u>cita_id*</u>, <u>regla_recordatorio_id*</u>, fecha_hora_envio)<br>
<span style="margin-left: 20px;">Donde =&gt;</span><br>
<span style="margin-left: 40px;">cita_id es FK de CITAS(id) UC y DC</span><br>
<span style="margin-left: 40px;">regla_recordatorio_id es FK de REGLAS_RECORDATORIOS(id) UC y D Set Null y ACEPTA NULOS</span><br>
<span style="margin-left: 40px;">fecha_hora_envio es de tipo DATETIME</span><br>
<span style="margin-left: 40px;">(cita_id, regla_recordatorio_id) es <mark style="background-color: #ffff00;">UNIQUE</mark></span></span></p>

</div>
