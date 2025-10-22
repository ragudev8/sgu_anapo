<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Configuraciones adicionales de seguridad para sesiones
    |--------------------------------------------------------------------------
    */
    
    'secure_cookies' => env('SESSION_SECURE_COOKIE', true),
    'http_only' => env('SESSION_HTTP_ONLY', true), 
    'same_site' => env('SESSION_SAME_SITE', 'strict'),
    'regenerate_on_login' => true,
    'expire_on_browser_close' => true,
    
    /*
    | Rate limiting for session operations
    */
    'max_login_attempts' => 5,
    'lockout_duration' => 15, // minutes
    
    /*
    | Session fingerprinting for additional security
    */
    'fingerprint_sessions' => true,
    'check_ip_changes' => true,
    'check_user_agent_changes' => true,
];