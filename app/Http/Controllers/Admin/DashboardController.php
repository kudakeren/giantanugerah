<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Brand;
use App\Models\Inquiry;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'counts' => [
                'Permintaan baru' => Inquiry::where('status', 'new')->count(),
                'Total permintaan' => Inquiry::count(),
                'Brand' => Brand::count(),
                'Produk' => Product::count(),
                'Artikel' => Article::count(),
            ],
            'latest' => Inquiry::latest()->limit(8)->get(),
        ]);
    }
}
