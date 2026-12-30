<?php 

    return [
        'do-migration' => false,
        'route-middleware' => ['web'],
        'route-prefix' => 'sonali-payment',
        'route-name-prefix' => 'sonali-payment',
        'test-mode' => env('SONALI_PAYMENT_TEST',true),
        'test-mode-url' => env('SONALI_PAYMENT_TEST_URL','https://spgapiuat.sonalibank.com.bd'),
        'test-mode-token' => env('SONALI_PAYMENT_TEST_TOKEN',''),
        'pord-mode-url' => env('SONALI_PAYMENT_PORD_URL',''),
        'pord-mode-token' => env('SONALI_PAYMENT_PORD_TOKEN',''),
        'connection-timeout' => env('SONALI_CONNECTION_TIMEOUT',5),
        'disable-checkout' => env('SONALI_DISABLE_CHECKOUT',false),
    ];