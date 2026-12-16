<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Number;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale');

        if (! array_key_exists($locale, config('app.available_locales'))) {
            $locale = config('app.locale');
        }

        app()->setLocale($locale);
        Number::useLocale($locale);

        return $next($request);
    }
}
