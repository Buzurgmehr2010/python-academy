<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $availableLocales = array_keys(config('app.available_locales', []));
        $defaultLocale = config('app.default_frontend_locale', 'ru');
        $firstSegment = $request->segment(1);

        $locale = $request->session()->get('locale', $defaultLocale);

        if (in_array($firstSegment, $availableLocales, true)) {
            $locale = $firstSegment;
            $request->session()->put('locale', $locale);
        }

        if (! in_array($locale, $availableLocales, true)) {
            $locale = $defaultLocale;
        }

        App::setLocale($locale);

        return $next($request);
    }
}
