<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'culqi' => [
        'fake' => env('PAYMENTS_FAKE', true),
        'public_key' => env('CULQI_PUBLIC_KEY'),
        'secret_key' => env('CULQI_SECRET_KEY'),
    ],

    'paypal' => [
        'fake' => env('PAYMENTS_FAKE', true),
        'client_id' => env('PAYPAL_CLIENT_ID'),
        'secret' => env('PAYPAL_SECRET'),
    ],

    'mercadopago' => [
        'fake' => env('PAYMENTS_FAKE', true),
        'access_token' => env('MERCADOPAGO_ACCESS_TOKEN'),
    ],

    'tienda' => [
        'envio' => env('ENVIO_COSTO', 10.00),
        'pagos' => [
            'yape_numero' => env('PAGO_YAPE_NUMERO', ''),
            'yape_nombre' => env('PAGO_YAPE_NOMBRE', ''),
            'plin_numero' => env('PAGO_PLIN_NUMERO', ''),
            'bancos' => array_values(array_filter([
                env('PAGO_BANCO_BCP'),
                env('PAGO_BANCO_BBVA'),
            ])),
        ],
    ],

];
