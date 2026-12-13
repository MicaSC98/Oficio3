<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Almacenamiento predeterminado de sesiones
    |--------------------------------------------------------------------------
    |
    | Indica cómo conservar los datos de sesión entre solicitudes. Laravel admite
    | varias opciones. La base de datos es una buena opción inicial.
    |
    | Opciones disponibles "file", "cookie", "database", "memcached",
    |            "redis", "dynamodb", "array"
    |
    */

    'driver' => env('SESSION_DRIVER', 'database'),

    /*
    |--------------------------------------------------------------------------
    | Duración de la sesión
    |--------------------------------------------------------------------------
    |
    | Indica cuántos minutos de inactividad se permiten antes de que venza la
    | sesión. Para que termine al cerrar el navegador se puede activar
    | expire_on_close.
    |
    */

    'lifetime' => (int) env('SESSION_LIFETIME', 120),

    'expire_on_close' => env('SESSION_EXPIRE_ON_CLOSE', false),

    /*
    |--------------------------------------------------------------------------
    | Cifrado de la sesión
    |--------------------------------------------------------------------------
    |
    | Si se activa esta opción, Laravel cifra automáticamente todos los datos de
    | sesión antes de guardarlos. La aplicación puede seguir usando la sesión de
    | la misma manera.
    |
    */

    'encrypt' => env('SESSION_ENCRYPT', false),

    /*
    |--------------------------------------------------------------------------
    | Ubicación de los archivos de sesión
    |--------------------------------------------------------------------------
    |
    | Con el controlador "file", las sesiones se guardan en archivos. Aquí se
    | indica la carpeta predeterminada y se puede elegir otra.
    |
    */

    'files' => storage_path('framework/sessions'),

    /*
    |--------------------------------------------------------------------------
    | Conexión para las sesiones
    |--------------------------------------------------------------------------
    |
    | Con los controladores "database" o "redis" se puede elegir la conexión que
    | administra las sesiones. Debe coincidir con una conexión definida en la
    | configuración de la base de datos.
    |
    */

    'connection' => env('SESSION_CONNECTION'),

    /*
    |--------------------------------------------------------------------------
    | Tabla de sesiones
    |--------------------------------------------------------------------------
    |
    | Con el controlador "database" se puede elegir la tabla que almacena las
    | sesiones. Se incluye un valor inicial que se puede cambiar.
    |
    */

    'table' => env('SESSION_TABLE', 'sessions'),

    /*
    |--------------------------------------------------------------------------
    | Caché de sesiones
    |--------------------------------------------------------------------------
    |
    | Si las sesiones se guardan en caché, esta opción indica en qué almacén se
    | conservan los datos entre solicitudes. Debe coincidir con uno de los
    | almacenes configurados.
    |
    | Se aplica a "dynamodb", "memcached", "redis"
    |
    */

    'store' => env('SESSION_STORE'),

    /*
    |--------------------------------------------------------------------------
    | Probabilidad de limpieza de sesiones
    |--------------------------------------------------------------------------
    |
    | Algunos controladores necesitan eliminar periódicamente las sesiones
    | vencidas. Aquí se define la probabilidad de realizar esa limpieza en cada
    | solicitud. El valor inicial es de 2 en 100.
    |
    */

    'lottery' => [2, 100],

    /*
    |--------------------------------------------------------------------------
    | Nombre de la cookie de sesión
    |--------------------------------------------------------------------------
    |
    | Aquí se puede cambiar el nombre de la cookie que crea Laravel. Normalmente
    | se conserva el valor inicial porque cambiarlo apenas mejora la seguridad.
    |
    */

    'cookie' => env(
        'SESSION_COOKIE',
        Str::slug((string) env('APP_NAME', 'laravel')).'-session'
    ),

    /*
    |--------------------------------------------------------------------------
    | Ruta de la cookie de sesión
    |--------------------------------------------------------------------------
    |
    | Determina en qué ruta estará disponible la cookie. Normalmente se usa la
    | raíz de la aplicación, aunque se puede elegir otra.
    |
    */

    'path' => env('SESSION_PATH', '/'),

    /*
    |--------------------------------------------------------------------------
    | Dominio de la cookie de sesión
    |--------------------------------------------------------------------------
    |
    | Determina en qué dominio y subdominios se puede usar la cookie. Por defecto
    | se limita al dominio principal y no se extiende a los subdominios.
    | Normalmente se conserva ese valor.
    |
    */

    'domain' => env('SESSION_DOMAIN'),

    /*
    |--------------------------------------------------------------------------
    | Cookies solo por HTTPS
    |--------------------------------------------------------------------------
    |
    | Si se activa esta opción, el navegador solo envía la cookie de sesión al
    | servidor mediante una conexión HTTPS. Así se evita transmitirla por una
    | conexión sin cifrar.
    |
    */

    'secure' => env('SESSION_SECURE_COOKIE'),

    /*
    |--------------------------------------------------------------------------
    | Acceso a la cookie solo mediante HTTP
    |--------------------------------------------------------------------------
    |
    | Si se activa esta opción, JavaScript no puede leer la cookie. Solo se puede
    | usar mediante el protocolo HTTP. Conviene mantener esta opción activada.
    |
    */

    'http_only' => env('SESSION_HTTP_ONLY', true),

    /*
    |--------------------------------------------------------------------------
    | Cookies y solicitudes entre sitios
    |--------------------------------------------------------------------------
    |
    | El atributo SameSite controla cuándo se envían cookies en solicitudes entre
    | sitios y ayuda a mitigar ataques de falsificación de solicitudes (CSRF). El
    | valor inicial "lax" permite ciertos tipos de navegación segura entre
    | sitios.
    |
    | Más información en https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Set-Cookie#samesitesamesite-value
    | Opciones disponibles "lax", "strict", "none", null
    |
    */

    'same_site' => env('SESSION_SAME_SITE', 'lax'),

    /*
    |--------------------------------------------------------------------------
    | Cookies particionadas
    |--------------------------------------------------------------------------
    |
    | Si se activa esta opción, la cookie queda asociada al sitio principal
    | cuando se usa contenido de otro sitio. Para este uso entre sitios, el
    | navegador requiere el atributo Secure y el valor "none" en SameSite.
    |
    */

    'partitioned' => env('SESSION_PARTITIONED_COOKIE', false),

];
