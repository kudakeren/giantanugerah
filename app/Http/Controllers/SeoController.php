<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Brand;

class SeoController extends Controller
{
    public function robots()
    {
        $body = "User-agent: *\nDisallow: /admin\nAllow: /\n\nSitemap: ".url('/sitemap.xml')."\n";

        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap()
    {
        $entries = [];
        $add = function (string $name, array $params = [], $lastmod = null) use (&$entries) {
            $alts = [];
            foreach (locales() as $l) {
                $alts[$l] = route($name, ['locale' => $l] + $params);
            }
            foreach ($alts as $l => $loc) {
                $entries[] = ['loc' => $loc, 'alts' => $alts, 'lastmod' => $lastmod?->toAtomString()];
            }
        };

        foreach (['home', 'products', 'services', 'about', 'contact', 'articles'] as $n) {
            $add($n);
        }
        foreach (Brand::visible()->get() as $b) {
            $add('brand', ['brand' => $b->slug], $b->updated_at);
        }
        foreach (Article::published()->get() as $a) {
            $add('article', ['article' => $a->slug], $a->updated_at);
        }

        return response()->view('seo.sitemap', ['entries' => $entries], 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
