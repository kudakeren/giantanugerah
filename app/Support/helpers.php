<?php

use App\Models\Setting;
use App\Support\Markdown;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

if (! function_exists('locales')) {
    function locales(): array
    {
        return ['id', 'en'];
    }
}

if (! function_exists('lroute')) {
    /** Named route with an explicit locale segment. */
    function lroute(string $name, array $params = [], ?string $locale = null, bool $absolute = true): string
    {
        return route($name, ['locale' => $locale ?? app()->getLocale()] + $params, $absolute);
    }
}

if (! function_exists('switch_url')) {
    /** Same page in another locale; falls back to that locale's home. */
    function switch_url(string $locale): string
    {
        $route = request()->route();
        if ($route && $route->getName() && array_key_exists('locale', $route->parameters())) {
            $params = [];
            foreach ($route->parameters() as $k => $v) {
                $params[$k] = is_object($v) && method_exists($v, 'getRouteKey') ? $v->getRouteKey() : $v;
            }
            $params['locale'] = $locale;

            return route($route->getName(), $params);
        }

        return route('home', ['locale' => $locale]);
    }
}

if (! function_exists('setting')) {
    function setting(string $key, string $default = ''): string
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('media_url')) {
    function media_url(?string $path): ?string
    {
        return $path ? Storage::disk('public')->url($path) : null;
    }
}

if (! function_exists('md')) {
    /** Markdown to safe HTML (raw HTML is escaped, unsafe links dropped). */
    function md(?string $text): string
    {
        return Markdown::toHtml((string) $text);
    }
}

if (! function_exists('valid_phone_href')) {
    function valid_phone_href(string $phone): ?string
    {
        $digits = preg_replace('/[^\d+]/', '', $phone) ?? '';

        return preg_match('/^\+?\d{6,16}$/', $digits) ? 'tel:'.$digits : null;
    }
}

if (! function_exists('wa_href')) {
    function wa_href(?string $message = null): ?string
    {
        $n = preg_replace('/\D/', '', setting('whatsapp')) ?? '';
        if (strlen($n) < 8 || strlen($n) > 15) {
            return null;
        }

        return 'https://wa.me/'.$n.($message ? '?text='.rawurlencode($message) : '');
    }
}

if (! function_exists('safe_internal_url')) {
    /** Allow only same-site paths or http(s) URLs for CMS-entered links. */
    function safe_internal_url(?string $url, string $locale = 'id'): string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return route('home', ['locale' => $locale]);
        }
        if (str_starts_with($url, '/') && ! str_starts_with($url, '//') && ! str_contains($url, '\\')) {
            return url('/'.$locale.$url);
        }
        if (preg_match('#^https?://#i', $url) && filter_var($url, FILTER_VALIDATE_URL)) {
            return $url;
        }

        return route('home', ['locale' => $locale]);
    }
}
