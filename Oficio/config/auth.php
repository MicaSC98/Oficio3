<?php

use App\Models\User;

return [

    /*
    |--------------------------------------------------------------------------
    | Valores predeterminados de autenticación
    |--------------------------------------------------------------------------
    |
    | Se eligen el mecanismo de autenticación (guard) y el gestor de
    | restablecimiento de contraseñas (broker). Los valores iniciales sirven para
    | la mayoría de las aplicaciones y se pueden ajustar.
    |
    */

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Mecanismos de autenticación
    |--------------------------------------------------------------------------
    |
    | Aquí se definen los mecanismos de autenticación (guards). La configuración
    | inicial usa sesiones y el proveedor de usuarios de Eloquent. Cada mecanismo
    | tiene un proveedor que recupera los usuarios de la base de datos o de otro
    | medio de almacenamiento.
    |
    | Opciones disponibles "session"
    |
    */

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Proveedores de usuarios
    |--------------------------------------------------------------------------
    |
    | Cada mecanismo de autenticación necesita un proveedor que indique cómo
    | recuperar usuarios. Habitualmente se usa Eloquent. Si hay varias tablas o
    | modelos de usuario, se puede definir un proveedor para cada uno y asignarlo
    | al mecanismo correspondiente.
    |
    | Opciones disponibles "database", "eloquent"
    |
    */

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_MODEL', User::class),
        ],

        // 'users' => [
        //     'driver' => 'database',
        //     'table' => 'users',
        // ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Restablecimiento de contraseñas
    |--------------------------------------------------------------------------
    |
    | Se eligen la tabla que guarda los códigos de recuperación y el proveedor
    | que busca al usuario. La opción expire indica cuántos minutos es válido
    | cada código. Un plazo breve reduce el tiempo disponible para adivinarlo. La
    | opción throttle indica cuántos segundos hay que esperar antes de pedir otro
    | código y evita que se generen demasiados en poco tiempo.
    |
    */

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Vigencia de la confirmación de contraseña
    |--------------------------------------------------------------------------
    |
    | Indica cuántos segundos transcurren antes de que el usuario deba volver a
    | ingresar su contraseña en la pantalla de confirmación. El plazo inicial es
    | de tres horas.
    |
    */

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
