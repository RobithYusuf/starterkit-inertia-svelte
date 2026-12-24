<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Branding
    |--------------------------------------------------------------------------
    |
    | The application name comes from APP_NAME. The tagline is displayed below
    | the logo, and the theme is the color preset used until a user picks one.
    |
    | Supported themes: "orange", "blue", "emerald", "purple", "slate"
    |
    */

    'tagline' => env('APP_TAGLINE', 'Laravel Inertia Svelte'),

    'theme' => env('APP_THEME', 'orange'),

    /*
    |--------------------------------------------------------------------------
    | Legal & Support Links
    |--------------------------------------------------------------------------
    |
    | Links shown on the authentication pages. A link that is left empty is
    | hidden, so the starter kit never ships with dead links.
    |
    */

    'links' => [
        'terms' => env('APP_TERMS_URL'),
        'privacy' => env('APP_PRIVACY_URL'),
        'support' => env('APP_SUPPORT_URL'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    |
    | The page sizes users may choose from in data tables. Any other value sent
    | by the client is ignored, and the first option is used instead.
    |
    */

    'per_page_options' => [10, 25, 50, 100],

    /*
    |--------------------------------------------------------------------------
    | Demo Data
    |--------------------------------------------------------------------------
    |
    | Demo accounts use a publicly known password, so they are never seeded in
    | production unless this option is explicitly enabled.
    |
    */

    'seed_demo_users' => (bool) env('SEED_DEMO_USERS', env('APP_ENV', 'production') !== 'production'),

    /*
    |--------------------------------------------------------------------------
    | Content Security Policy
    |--------------------------------------------------------------------------
    |
    | A nonce based policy is sent when debug mode is off and Vite is not
    | running hot. Allow extra origins (CDN, analytics, remote avatars) with
    | a space separated list, e.g. "https://cdn.example.com".
    |
    */

    'csp' => [
        'enabled' => (bool) env('CSP_ENABLED', true),
        'sources' => env('CSP_SOURCES', ''),
    ],

];
