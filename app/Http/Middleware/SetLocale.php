<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($this->isAdminRequest($request)) {
            app()->setLocale('es');

            return $next($request);
        }

        $locale = $request->session()->get('locale', config('app.locale'));
        $available = config('app.available_locales', ['es', 'en']);

        if (! in_array($locale, $available, true)) {
            $locale = config('app.fallback_locale', 'es');
        }

        app()->setLocale($locale);

        return $next($request);
    }

    protected function isAdminRequest(Request $request): bool
    {
        if ($request->is('admin') || $request->is('admin/*')) {
            return true;
        }

        $referer = (string) $request->headers->get('referer', '');

        return $request->headers->has('X-Livewire') && str_contains($referer, '/admin');
    }
}
