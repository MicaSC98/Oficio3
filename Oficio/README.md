# Oficio · Guía para los tres integrantes

## Cómo abrir el proyecto

1. Descompriman el ZIP completo. Usen Windows con PHP 8.5 y las extensiones pdo_sqlite, fileinfo y mbstring habilitadas. El iniciador busca PHP en C:\xampp\php y luego en el PATH.
2. Dentro de Oficio hagan doble clic en iniciar.bat. Mantengan esa ventana abierta y entren a http://127.0.0.1:8765 en el navegador. Para cerrar usen Ctrl+C.
3. Ya están incluidas las dependencias y la base vacía. No hace falta iniciar Apache ni MySQL. Si usan una terminal desde Oficio, el comando equivalente es php -d display_errors=0 -d upload_max_filesize=20M -d post_max_size=24M -S 127.0.0.1:8765 -t public.
4. Usen datos ficticios. Es una copia para demostración local con su propia configuración .env. No la publiquen en internet. Cada copia del ZIP tiene su propia base.

## Ensayo de la presentación

- Integrante 1 abre una ventana normal, crea la cuenta de Julia y explica el propósito, el registro y la sesión.
- Integrante 2 publica como Julia «Diseño de portadas», detalla la entrega, pone 35000 y adjunta un JPG o PNG propio de hasta 20 MB. Explica la relación entre usuario y servicio.
- Integrante 3 abre una ventana privada, crea otra cuenta como Tomás, busca «portadas» y solicita el servicio. Muestra el estado pendiente. Julia abre Solicitudes y acepta. Tomás actualiza para ver la respuesta y el correo.
- Repitan con otro pedido y rechácenlo. Después roten los papeles hasta que cada integrante pueda explicar todo el circuito.

## Dónde mirar el código

Abran la carpeta Oficio en el editor. Empiecen por routes/web.php. Las rutas GET muestran pantallas y las POST procesan formularios. Los controladores están en app/Http/Controllers y las vistas en resources/views. Las tablas se crean en database/migrations. No necesitan estudiar vendor, que contiene las bibliotecas.

Para seguir el botón de solicitud lean inicio.blade.php, la ruta /pedir/{id}, la función pedir de SolicitudController y finalmente panel.blade.php. Si el servicio tiene id 7 y el cliente id 4, el formulario envía el mensaje a /pedir/7. El servidor obtiene el 4 de la sesión y guarda la solicitud. SQLite completa el estado y la fecha.

## Preguntas de defensa

**¿Por qué no guardan un rol fijo?** La misma persona puede ofrecer diseño y contratar fotografía. prestador_id y cliente_id indican qué hace en cada caso.

**¿Qué diferencia hay entre registrarse y entrar?** El registro crea una fila en users. Al entrar se comprueban las credenciales y se inicia una sesión. El modelo User guarda un hash de la contraseña.

**¿Qué hace @csrf?** Agrega al formulario un token que Laravel compara con la sesión para proteger las acciones frente a solicitudes falsificadas.

**¿Por qué controlar el permiso en el servidor?** Ocultar el botón solo cambia la pantalla. responder vuelve a comprobar la identidad del prestador. Un intento ajeno recibe un error 403.

**¿Qué hace JOIN?** Combina filas relacionadas. En el panel se consulta users dos veces con nombres distintos para obtener los datos del cliente y del profesional.

**¿Qué pasa si aceptan dos veces?** El UPDATE solo modifica una fila pendiente. Si ya recibió respuesta, conserva la primera.

**¿Dónde se guarda el trabajo?** La imagen va a public/trabajos y su nombre queda en servicios. Para trasladar datos nuevos hay que conservar tanto esa carpeta como database/database.sqlite.

**¿Qué mejorarían?** Agregar varias imágenes por servicio, filtros por categoría y valoraciones de clientes con solicitudes aceptadas.

## Avisos y navegación

Con la sesión abierta, public/avisos.js consulta GET /avisos cada cinco segundos. La función avisosPendientes de SolicitudController filtra por cuenta y estado. El campo aviso_leido indica si el destinatario ya marcó la novedad como leída. Al responder se vuelve a poner en falso porque el destinatario ahora es el cliente. Así alcanza con un campo por solicitud.

Prueben con dos ventanas. Dejen el catálogo abierto como Julia mientras Tomás solicita el servicio. Al aparecer el aviso, hagan clic en su título para abrir el pedido. Respondan y miren la ventana de Tomás. Repitan con rechazo. Marcar como leída oculta el aviso sin cambiar el pedido.

Volver al catálogo recupera la búsqueda guardada en la sesión. Cancelar cierra el formulario antes de enviarlo. Volver no deshace acciones confirmadas.

## Perfiles y pedidos repetidos

En Mi perfil cada integrante puede editar su presentación pública. Desde el catálogo se abre el perfil del autor. En Solicitudes, el enlace muestra a la otra persona y permite volver al pedido. El perfil incluye el nombre, la fecha de alta y los servicios publicados. Los correos de la cuenta solo se muestran a las partes en el panel después de aceptar.

Para la defensa, prueben solicitar dos veces el mismo servicio. La vista inicio muestra «Servicio ya solicitado» y el estado. SQLite aplica un índice único parcial sobre cliente_id y servicio_id para solicitudes pendientes o aceptadas. Si dos envíos llegan juntos, insertOrIgnore evita duplicar el pedido. Un rechazo conserva el historial y habilita otro intento. Otros clientes pueden contratar el mismo servicio.

La copia nueva ya está migrada. Si actualizan una instalación anterior con datos, hagan una copia de seguridad, conserven su .env, database/database.sqlite y public/trabajos, y ejecuten php artisan migrate desde la carpeta actualizada. Si ya hay pedidos activos duplicados, deben revisar esos registros antes de crear el índice.


## Fotos y diseño

Abrir con iniciar.bat para habilitar hasta 20 MB por imagen JPG, PNG o WebP. PHP admite un formulario de 24 MB para dejar lugar al texto y Laravel valida el archivo en kilobytes (20480). No se recomprime la imagen. Un clic sobre la foto abre el original en otra pestaña. Las fotos grandes pueden hacer más lenta la carga del catálogo.

Los colores se definen al principio de public/estilo.css. Los estados :hover, :active y :disabled controlan cómo cambia el botón con el cursor, al presionar y al deshabilitarlo.
