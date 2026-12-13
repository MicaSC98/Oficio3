<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Disco predeterminado
    |--------------------------------------------------------------------------
    |
    | Aquí se elige dónde se guardan los archivos de forma predeterminada.
    | Laravel permite usar el disco local o distintos servicios de almacenamiento
    | en la nube.
    |
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Discos de almacenamiento
    |--------------------------------------------------------------------------
    |
    | Se pueden configurar tantos discos como se necesiten, incluso varios con el
    | mismo controlador. Se incluyen ejemplos para la mayoría de los
    | controladores compatibles.
    |
    | Controladores disponibles "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => true,
            'throw' => false,
            'report' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => rtrim(env('APP_URL', 'http://localhost'), '/').'/storage',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => false,
            'report' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Enlaces simbólicos
    |--------------------------------------------------------------------------
    |
    | Al ejecutar el comando storage:link de Artisan se crean estos enlaces. Cada
    | clave del arreglo indica dónde se crea el enlace y su valor indica el
    | destino.
    |
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
