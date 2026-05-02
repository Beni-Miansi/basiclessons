<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function home()
    {
        $featuredProducts = Product::active()->featured()->with('category')->latest()->take(4)->get();

        if ($featuredProducts->isEmpty()) {
            $featuredProducts = Product::active()->with('category')->latest()->take(4)->get();
        }

        return view('pages.home', compact('featuredProducts'));
    }

    public function apropos()
    {
        return view('pages.apropos');
    }

    public function services(Request $request)
    {
        $query      = Product::active()->with('category');
        $categories = Category::where('is_active', true)
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        if ($request->filled('search')) {
            $query->where('product_name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('categorie')) {
            $query->where('category_id', $request->categorie);
        }

        if ($request->filled('prix_max')) {
            $query->where('product_price', '<=', $request->prix_max);
        }

        $sort = $request->get('tri', 'nom');
        match ($sort) {
            'prix_asc'  => $query->orderBy('product_price', 'asc'),
            'prix_desc' => $query->orderBy('product_price', 'desc'),
            'recent'    => $query->orderByDesc('created_at'),
            default     => $query->orderBy('product_name', 'asc'),
        };

        $produits = $query->paginate(9)->withQueryString();

        return view('pages.services', compact('produits', 'categories'));
    }

    public function show(int $id)
    {
        $produit          = Product::with('category')->findOrFail($id);
        $produitsRelated  = Product::active()
            ->where('id', '!=', $id)
            ->where('category_id', $produit->category_id)
            ->with('category')
            ->take(4)
            ->get();

        return view('pages.show', compact('produit', 'produitsRelated'));
    }
}
