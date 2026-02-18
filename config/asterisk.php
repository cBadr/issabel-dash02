<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Asterisk Manager Interface (AMI) Configuration
    |--------------------------------------------------------------------------
    */
    'ami_host' => env('AMI_HOST', '127.0.0.1'),
    'ami_port' => env('AMI_PORT', 5038),
    'ami_user' => env('AMI_USER', 'admin'),
    'ami_secret' => env('AMI_SECRET', 'amp111'),

    /*
    |--------------------------------------------------------------------------
    | Asterisk Configuration Files Path
    |--------------------------------------------------------------------------
    */
    'config_path' => env('ASTERISK_CONFIG_PATH', '/etc/asterisk'),
    
    /*
    |--------------------------------------------------------------------------
    | CDR Database Connection Name
    |--------------------------------------------------------------------------
    */
    'cdr_connection' => 'asterisk_cdr',
];
