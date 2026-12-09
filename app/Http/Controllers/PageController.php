<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Brand;
use App\Models\Client;
use App\Models\Service;
use App\Models\Slide;
use Illuminate\Http\Response;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'slides' => Slide::visible()->get(),
            'brands' => Brand::visible()->with('products')->get(),
            'services' => Service::visible()->get(),
            'clients' => Client::visible()->get(),
            'articles' => Article::published()->limit(3)->get(),
        ]);
    }

    public function products()
    {
        return view('pages.products', ['brands' => Brand::visible()->with('products')->get()]);
    }

    public function brand(Brand $brand)
    {
        abort_unless($brand->active, 404);

        return view('pages.brand', [
            'brand' => $brand->load('products'),
            'brands' => Brand::visible()->get(),
        ]);
    }

    public function services()
    {
        return view('pages.services', ['services' => Service::visible()->get()]);
    }

    public function about()
    {
        return view('pages.about', ['clients' => Client::visible()->get()]);
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
