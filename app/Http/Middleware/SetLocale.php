<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locale = session('locale', config('app.locale', 'en'));
        App::setLocale($locale);

        // DEBUG - à retirer après test
        Log::info('Locale actuelle: ' . app()->getLocale());
        Log::info('Session locale: ' . session('locale'));
        Log::info('Traduction test: ' . __('Membres'));

        return $next($request);
    }
}
