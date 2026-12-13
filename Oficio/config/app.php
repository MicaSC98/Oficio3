<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Nombre de la aplicación
    |--------------------------------------------------------------------------
    |
    | Laravel utiliza este nombre en las notificaciones y en los demás elementos
    | de la interfaz que identifican a la aplicación.
    |
    */

    'name' => env('APP_NAME', 'Laravel'),

    /*
    |--------------------------------------------------------------------------
    | Entorno de ejecución
    |--------------------------------------------------------------------------
    |
    | Indica en qué entorno se ejecuta la aplicación. Algunos servicios pueden
    | configurarse de forma distinta según el entorno. Este valor se define en el
    | archivo .env.
    |
    */

    'env' => env('APP_ENV', 'production'),

    /*
    |--------------------------------------------------------------------------
    | Modo de depuración
    |--------------------------------------------------------------------------
    |
    | Al activarlo, cada error muestra un mensaje detallado y la secuencia de
    | llamadas que lo produjo. Al desactivarlo, se muestra una página de error
    | genérica.
    |
    */

    'debug' => (bool) env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | URL de la aplicación
    |--------------------------------------------------------------------------
    |
    | Artisan usa esta dirección para generar enlaces desde la consola. Debe
    | apuntar a la raíz de la aplicación.
    |
    */

    'url' => env('APP_URL', 'http://localhost'),

    /*
    |--------------------------------------------------------------------------
    | Zona horaria de la aplicación
    |--------------------------------------------------------------------------
    |
    | Las funciones de fecha y hora de PHP usan esta zona horaria. El valor
    | inicial es UTC, adecuado para la mayoría de los casos.
    |
    */

    'timezone' => 'UTC',

    /*
    |--------------------------------------------------------------------------
    | Idioma y región
    |--------------------------------------------------------------------------
    |
    | Los métodos de traducción y localización de Laravel usan esta configuración
    | de forma predeterminada. Se puede elegir cualquier idioma para el que se
    | disponga de traducciones.
    |
    */

    'locale' => env('APP_LOCALE', 'en'),

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),

    'faker_locale' => env('APP_FAKER_LOCALE', 'en_US'),

    /*
    |--------------------------------------------------------------------------
    | Clave de cifrado
    |--------------------------------------------------------------------------
    |
    | Los servicios de cifrado de Laravel usan esta clave para proteger los
    | datos. Antes de publicar la aplicación, se debe generar una clave aleatoria
    | de 32 caracteres.
    |
    */

    'cipher' => 'AES-256-CBC',

    'key' => env('APP_KEY'),

    'previous_keys' => [
        ...array_filter(
            explode(',', (string) env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    /*
    |--------------------------------------------------------------------------
    | Controlador del modo de mantenimiento
    |--------------------------------------------------------------------------
    |
    | Estas opciones indican cómo consultar y administrar el modo de
    | mantenimiento. Con "cache" se puede controlar el estado de varios equipos a
    | la vez.
    |
    | Controladores disponibles "file", "cache"
    |
    */

    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],

];
