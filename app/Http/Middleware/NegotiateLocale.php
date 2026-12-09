<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Root redirect: remembered choice, then Accept-Language, then Indonesian. */
class NegotiateLocale
{
    public static function preferred(Request $request): string
    {
        $cookie = $request->cookie('ga_lang');
        if (in_array($cookie, locales(), true)) {
            return $cookie;
        }

        return $request->getPreferredLanguage(['id', 'en']) === 'en' ? 'en' : 'id';
    }

    public function handle(Request $request, Closure $next)
    {
        return redirect('/'.self::preferred($request), 302);
    }
}
