<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Trusted Proxies
    |--------------------------------------------------------------------------
    |
    | Set this when the app runs behind a load balancer or reverse proxy such
    | as Nginx, Traefik or Cloudflare, so HTTPS and client IPs are detected
    | correctly. Use a comma separated list of IPs / CIDRs, or "*" when the
    | app can only be reached through the proxy.
    |
    */

    'proxies' => env('TRUSTED_PROXIES'),

];
