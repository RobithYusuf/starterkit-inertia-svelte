<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

abstract class Controller
{
    use AuthorizesRequests;

    /**
     * Get the requested page size, limited to the configured options.
     */
    protected function perPage(Request $request): int
    {
        /** @var list<int> $options */
        $options = config('starterkit.per_page_options');
        $perPage = $request->integer('per_page');

        return in_array($perPage, $options, true) ? $perPage : $options[0];
    }
}
