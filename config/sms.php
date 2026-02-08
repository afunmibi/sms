<?php

return [
    // Default SMS gateway
    'default_gateway' => env('SMS_DEFAULT_GATEWAY', 'twilio'),

    // Fallback gateway for failed deliveries
    'fallback_gateway' => env('SMS_FALLBACK_GATEWAY'),

    // Cost per SMS segment
    'cost_per_segment' => (float) env('SMS_COST_PER_SEGMENT', 0.01),

    // Maximum message length per segment
    'max_message_length' => (int) env('SMS_MAX_MESSAGE_LENGTH', 160),

    // Allowed sender IDs (alphnumeric sender IDs)
    'allowed_sender_ids' => array_filter(array_map('trim', explode(',', env('SMS_ALLOWED_SENDER_IDS', '')))),

    // Default sender ID
    'default_sender_id' => env('SMS_DEFAULT_SENDER_ID', 'SMS'),

    // Default country code for phone number formatting
    'default_country_code' => env('SMS_DEFAULT_COUNTRY_CODE', '1'),

    // Low balance threshold for notifications
    'low_balance_threshold' => (int) env('SMS_LOW_BALANCE_THRESHOLD', 10),

    // Enable/disable scheduled SMS
    'enable_scheduling' => env('SMS_ENABLE_SCHEDULING', true),

    // Maximum recipients per bulk SMS
    'max_bulk_recipients' => (int) env('SMS_MAX_BULK_RECIPIENTS', 1000),

    // Gateway configurations
    'gateways' => [
        'twilio' => [
            'sid' => env('TWILIO_ACCOUNT_SID'),
            'token' => env('TWILIO_AUTH_TOKEN'),
            'from' => env('TWILIO_FROM'),
            'verify_webhook' => env('TWILIO_VERIFY_WEBHOOK', true),
        ],
        'vonage' => [
            'api_key' => env('VONAGE_KEY'),
            'api_secret' => env('VONAGE_SECRET'),
            'from' => env('VONAGE_FROM'),
        ],
        'aws_sns' => [
            'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'from' => env('AWS_SNS_SENDER_ID'),
        ],
    ],

    // Webhook settings
    'webhooks' => [
        'twilio' => [
            'url' => env('TWILIO_WEBHOOK_URL'),
            'token' => env('TWILIO_WEBHOOK_TOKEN'),
        ],
        'vonage' => [
            'url' => env('VONAGE_WEBHOOK_URL'),
        ],
        'aws_sns' => [
            'url' => env('AWS_SNS_WEBHOOK_URL'),
        ],
    ],

    // Rate limiting
    'rate_limit' => [
        'max_per_minute' => (int) env('SMS_RATE_LIMIT_MAX_PER_MINUTE', 60),
        'max_per_hour' => (int) env('SMS_RATE_LIMIT_MAX_PER_HOUR', 1000),
    ],

    // Character set detection
    'character_sets' => [
        'gsm_7bit' => '@£$¥èéùìòÇ\nØø\rÅåΔ_ΦΓΛΩΠΨΣΘΞÆæßÉ!"#%&\'()*+,-./0123456789:;<=>?¡ABCDEFGHIJKLMNOPQRSTUVWXYZÄÖÑÜ§¿abcdefghijklmnopqrstuvwxyzäöñüà',
        'gsm_7bit_exte' => '^{|}\\[~]€',
    ],
];
