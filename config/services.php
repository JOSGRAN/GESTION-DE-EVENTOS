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
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
        'token' => env('AWS_SESSION_TOKEN'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    // Invitations configuration
    'invitations' => [
        'driver' => env('INVITATIONS_DRIVER', 'whatsapp'), // whatsapp por defecto
        'async' => env('INVITATIONS_ASYNC', false),
        'whatsapp' => [
            'provider' => env('WHATSAPP_PROVIDER', 'meta'), // meta por defecto
            'twilio' => [
                'account_sid' => env('TWILIO_ACCOUNT_SID'),
                'auth_token' => env('TWILIO_AUTH_TOKEN'),
                'from' => env('TWILIO_WHATSAPP_FROM', 'whatsapp:+14155238886'),
            ],
            'meta' => [
                'phone_number_id' => env('META_PHONE_NUMBER_ID'),
                'access_token' => env('META_ACCESS_TOKEN'),
                'use_template' => env('META_USE_TEMPLATE', false),
                'template_name' => env('META_TEMPLATE_NAME', 'event_invite'),
                'template_lang' => env('META_TEMPLATE_LANG', 'es'),
            ],
        ],
        'email' => [
            'provider' => env('EMAIL_PROVIDER', 'mailgun'), // mailgun|sendgrid
            'use_html' => env('EMAIL_USE_HTML', true),
            'mailgun' => [
                'domain' => env('MAILGUN_DOMAIN'),
                'api_key' => env('MAILGUN_API_KEY'),
                'from' => env('MAIL_FROM_ADDRESS'),
                'from_name' => env('MAIL_FROM_NAME'),
            ],
            'sendgrid' => [
                'api_key' => env('SENDGRID_API_KEY'),
                'from' => env('MAIL_FROM_ADDRESS'),
                'from_name' => env('MAIL_FROM_NAME'),
            ],
        ],
    ],

];
