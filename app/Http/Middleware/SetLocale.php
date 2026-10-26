<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->segment(1);

        if (in_array($locale, ['en', 'ar'])) {
            app()->setLocale($locale);
            session(['locale' => $locale, 'dir' => $locale === 'ar' ? 'rtl' : 'ltr']);
        } else {
            $locale = session('locale', 'en');
            app()->setLocale($locale);
            session(['dir' => $locale === 'ar' ? 'rtl' : 'ltr']);
        }

        return $next($request);
    }
}
