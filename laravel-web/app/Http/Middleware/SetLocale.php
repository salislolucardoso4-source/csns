<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const SUPPORTED = [
        'en' => ['name' => 'English', 'short' => 'EN'],
        'tet' => ['name' => 'Tetun', 'short' => 'TET'],
        'pt' => ['name' => 'Português', 'short' => 'PT'],
        'id' => ['name' => 'Indonesia', 'short' => 'ID'],
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = session('locale', 'en');

        if (! array_key_exists($locale, self::SUPPORTED)) {
            $locale = 'en';
        }

        App::setLocale($locale);

        return $next($request);
    }
}
