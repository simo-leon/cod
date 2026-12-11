<?php

return [
    /*
     * Master switch for the widget and the API endpoint. Disable it to
     * hide the chat button and make POST /api/jemla-chat return 404.
     */
    'enabled' => env('JEMLA_CHAT_ENABLED', true),

    /*
     * Gemini API key. Server side only, read here and nowhere else.
     * Set GEMINI_API_KEY in the host .env (never commit it). When it is
     * empty the endpoint still answers with verified product facts and
     * a WhatsApp fallback instead of an AI reply.
     */
    'gemini_api_key' => env('GEMINI_API_KEY'),

    /*
     * Gemini model. gemini-3.5-flash-lite was verified working on
     * 2026-12-11; gemini-2.5-flash returns 404 for new API keys.
     */
    'gemini_model' => env('GEMINI_MODEL', 'gemini-3.5-flash-lite'),

    'gemini_endpoint' => 'https://generativelanguage.googleapis.com/v1beta/models',

    /*
     * Public storefront API used for real product facts (name, price,
     * link, image, availability). The COD product API has no read
     * endpoint, so it is not used here.
     */
    'storefront_base_url' => env('JEMLA_STOREFRONT_URL', 'https://jemlaenligne.com'),

    'whatsapp_number' => env('JEMLA_CHAT_WHATSAPP', '0699659213'),

    'max_message_length' => 500,

    /*
     * Light abuse guard: 1 request per 2 seconds per IP.
     */
    'rate_limit' => [
        'attempts' => 1,
        'decay_seconds' => 2,
    ],
];
