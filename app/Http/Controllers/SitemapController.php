<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class SitemapController extends Controller
{
    public function index()
    {
        $products   = Product::active()->latest('updated_at')->get(['id', 'slug', 'updated_at']);
        $categories = Category::where('is_active', true)->get(['id', 'updated_at']);

        $staticPages = [
            ['url' => route('home'),     'priority' => '1.0',  'changefreq' => 'daily'],
            ['url' => route('services'), 'priority' => '0.9',  'changefreq' => 'daily'],
            ['url' => route('apropos'),  'priority' => '0.5',  'changefreq' => 'monthly'],
        ];

        return response()
            ->view('sitemap', compact('products', 'categories', 'staticPages'))
            ->header('Content-Type', 'application/xml');
    }
}
