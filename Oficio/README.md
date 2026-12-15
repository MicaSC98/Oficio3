<!doctype html><html lang="es"><meta charset="utf-8">
<title>Oficio | Análisis y diseño</title>
<style>
body{font:16px/1.45 system-ui;color:#183c34;max-width:830px;margin:4% auto;padding:0 4%}h1{font:54px Georgia;margin:12px 0}h2{margin:24px 0 8px;font-size:22px}small{letter-spacing:2px}table{border-collapse:collapse;width:100%}td,th{padding:9px;border-bottom:1px solid #bcd0c3;text-align:left;vertical-align:top}th,aside{background:#e8f5dc}aside{padding:16px;margin:16px 0}p{margin:8px 0} @media print{body{font-size:11pt;margin:0}section{break-before:page}}
</style>
<small>TRABAJO FINAL · ANÁLISIS Y DISEÑO</small>
<h1>Oficio</h1>
<p>Plataforma de servicios freelance y portafolios digitales</p>
<p contenteditable="true">Integrantes ______________________________________________</p>
<h2>1. Tema y propósito</h2>
<p>Oficio conecta a profesionales independientes con personas que necesitan un trabajo creativo o digital. Quien ofrece un servicio puede mostrar un trabajo anterior, explicar qué incluye su propuesta y fijar un precio. Quien busca contratar puede comparar ejemplos y enviar un pedido concreto.</p>
<aside><b>Ejemplo de uso</b><br>Julia publica «Diseño de portadas» por $35.000 y sube una portada que diseñó. Tomás encuentra la publicación buscando «portadas» y pide una para su primer disco. Julia acepta desde su panel. Ambos ven la confirmación y el correo de la otra persona para coordinar la entrega.</aside>
<h2>2. Usuarios y operaciones</h2>
<table><tr><th>Usuario</th><th>¿Qué puede hacer?</th></tr>
<tr><td>Visitante</td><td>Explorar el catálogo, buscar por título, consultar muestras, precios y descripciones, registrarse e iniciar sesión.</td></tr>
<tr><td>Freelancer</td><td>Publicar un servicio con una imagen, consultar pedidos recibidos y aceptar o rechazar los pendientes.</td></tr>
<tr><td>Cliente</td><td>Solicitar un servicio de otra persona, explicar su necesidad y consultar la respuesta en su panel.</td></tr></table>
<p>Una cuenta puede cumplir ambas funciones. Julia también podría contratar a Tomás. El sistema determina el papel de cada persona según su participación en cada operación.</p>
<h2>3. Reglas de contratación</h2>
<p>Cada persona tiene un perfil público con presentación y servicios. Cada cliente puede tener una sola solicitud pendiente o aceptada por servicio. SQLite lo garantiza mediante un índice único parcial. Un rechazo permite volver a solicitar. La solicitud nace pendiente. Solo el autor del servicio puede responderla una vez. La aceptación registra el acuerdo y habilita el intercambio de correos. El rechazo cierra el pedido. Un usuario no puede contratar su propio servicio.</p>
<p>El autor recibe un aviso interno al llegar un pedido y el cliente cuando obtiene una respuesta. El aviso enlaza al pedido y se puede marcar como leído.</p><p>El alcance termina en la respuesta. El pago, la entrega y las revisiones se coordinan fuera de la plataforma. Cada publicación muestra un trabajo de ejemplo.</p>
<section><small>OFICIO · DISEÑO TÉCNICO</small>
<h2>4. Modelo de datos</h2>
<p>Una clave primaria (PK) identifica una fila. Una clave foránea (FK) apunta a una fila de otra tabla. El diagrama muestra las tres relaciones del negocio.</p>
<aside><b>Usuario</b> 1 ─── publica ─── 0..N <b>Servicios</b><br>
<b>Usuario</b> 1 ─── envía ───── 0..N <b>Solicitudes</b><br>
<b>Servicio</b> 1 ─── recibe ──── 0..N <b>Solicitudes</b></aside>
<table><tr><th>Entidad</th><th>Atributos y restricciones</th></tr>
<tr><td>users<br>Usuarios</td><td><b>id</b> (PK), name (nombre), presentacion (texto público opcional), email (único), password (hash). Laravel agrega email_verified_at, remember_token, created_at y updated_at para verificación, sesión y fechas.</td></tr>
<tr><td>servicios</td><td><b>id</b> (PK), prestador_id (FK a users.id), titulo, descripcion, precio (entero positivo en ARS), imagen (nombre del archivo).</td></tr>
<tr><td>solicitudes</td><td><b>id</b> (PK), servicio_id (FK a servicios.id), cliente_id (FK a users.id), mensaje, estado (pendiente, aceptada o rechazada), fecha (fecha y hora de creación), aviso_leido (booleano).</td></tr></table>
<p>Un usuario puede publicar cero o muchos servicios. Cada servicio tiene un solo autor. Cada solicitud vincula a un cliente con un servicio. Para saber quién debe responder se consulta el prestador del servicio. Así evitamos repetir ese dato en la solicitud.</p>
<p>Laravel también crea tablas auxiliares para sesiones, caché, tareas, recuperación de contraseñas y migraciones.</p>
<h2>5. Motor elegido</h2>
<p>Elegimos SQLite porque guarda los datos en un archivo, admite claves foráneas y permite ejecutar la demostración en varias computadoras sin configurar un servidor de base de datos. Es adecuado para el volumen de una práctica académica. Si creciera la cantidad de escrituras simultáneas, evaluaríamos PostgreSQL.</p>
<h2>6. Organización del código</h2>
<p>Laravel recibe la URL en routes/web.php. El controlador valida el pedido, consulta o modifica SQLite y devuelve una vista Blade o redirige. Usamos el modelo User para las cuentas y el constructor de consultas de Laravel para trabajar con servicios y solicitudes. Las imágenes quedan en public/trabajos.</p></section></html>