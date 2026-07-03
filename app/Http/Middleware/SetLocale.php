<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $available = array_keys(config('app.available_locales'));

        $locale = $request->query('lang');

        if ($locale && in_array($locale, $available, true)) {
            session(['locale' => $locale]);
        } else {
            $locale = session('locale');
        }

        if (! $locale || ! in_array($locale, $available, true)) {
            $locale = substr((string) $request->getPreferredLanguage($available), 0, 2);
        }

        if (! in_array($locale, $available, true)) {
            $locale = config('app.fallback_locale');
        }

        app()->setLocale($locale);

        if ($request->user() && $request->user()->locale !== $locale) {
            $request->user()->forceFill(['locale' => $locale])->saveQuietly();
        }

        return $next($request);
    }
}
