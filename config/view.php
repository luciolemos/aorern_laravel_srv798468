<?php

return [

    /*
    |--------------------------------------------------------------------------
    | View Storage Paths
    |--------------------------------------------------------------------------
    |
    | Most templating systems load templates from disk. Here you may specify
    | an array of paths that should be checked for your views. Of course
    | the usual Laravel view path has already been registered for you.
    |
    */

    'paths' => [
        resource_path('views'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Compiled View Path
    |--------------------------------------------------------------------------
    |
    | This option determines where all the compiled Blade templates will be
    | stored for your application. Typically, this is within the storage
    | directory. However, as usual, you are free to change this value.
    |
    */

    // Terminal (luciolemos) e Apache (www-data) compilam em pastas separadas: um não consegue
    // ajustar a data (touch) dos arquivos do outro, o que dava erro 500 nas views.
    'compiled' => env(
        'VIEW_COMPILED_PATH',
        storage_path(PHP_SAPI === 'cli' ? 'framework/views-cli' : 'framework/views')
    ),

];
