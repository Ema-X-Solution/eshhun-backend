<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetApiLocale
{
    /**
     * Set the locale for an API request from the Accept-Language header, or
     * from the language parameter some of the app's calls already send.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $locale = $this->resolveLocale($request);

        if ($locale !== null) {
            app()->setLocale($locale);
        }

        return $next($request);
    }

    /**
     * The first supported language the request asks for, or null.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    private function resolveLocale(Request $request)
    {
        $candidate = $request->header('Accept-Language');

        if (!is_string($candidate) || trim($candidate) === '') {
            $candidate = $request->input('language');
        }

        if (!is_string($candidate) || trim($candidate) === '') {
            return null;
        }

        // "ar-EG,ar;q=0.9,en;q=0.8" -> "ar"
        $first = strtolower(trim(explode(',', $candidate)[0]));
        $primary = explode('-', $first)[0];

        return in_array($primary, ['en', 'ar'], true) ? $primary : null;
    }
}
