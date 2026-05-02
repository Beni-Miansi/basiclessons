<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Récupère le panier depuis la session
    private function getCart(): array
    {
        return session()->get('cart', []);
    }

    // Sauvegarde le panier en session
    private function saveCart(array $cart): void
    {
        session()->put('cart', $cart);
    }

    public function index()
    {
        $cart  = $this->getCart();
        $total = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity']);
        $count = collect($cart)->sum('quantity');

        return view('cart.index', compact('cart', 'total', 'count'));
    }

    public function add(Request $request, int $id)
    {
        $product = Product::active()->findOrFail($id);

        if ($product->stock === 0) {
            return back()->with('error', 'Ce produit est en rupture de stock.');
        }

        $qty  = max(1, (int) $request->input('quantity', 1));
        $cart = $this->getCart();

        if (isset($cart[$id])) {
            $newQty = $cart[$id]['quantity'] + $qty;
            // Ne pas dépasser le stock disponible
            $cart[$id]['quantity'] = min($newQty, $product->stock);
        } else {
            $cart[$id] = [
                'id'        => $product->id,
                'name'      => $product->product_name,
                'price'     => (float) $product->product_price,
                'quantity'  => min($qty, $product->stock),
                'image_url' => $product->image_url,
                'slug'      => $product->slug,
            ];
        }

        $this->saveCart($cart);

        return back()->with('success', '"' . $product->product_name . '" ajouté au panier.');
    }

    public function update(Request $request, int $id)
    {
        $qty  = max(1, (int) $request->input('quantity', 1));
        $cart = $this->getCart();

        if (isset($cart[$id])) {
            $product = Product::find($id);
            $cart[$id]['quantity'] = $product ? min($qty, $product->stock) : $qty;
            $this->saveCart($cart);
        }

        return redirect()->route('cart.index')->with('success', 'Quantité mise à jour.');
    }

    public function remove(int $id)
    {
        $cart = $this->getCart();
        $name = $cart[$id]['name'] ?? 'Produit';

        unset($cart[$id]);
        $this->saveCart($cart);

        return redirect()->route('cart.index')->with('success', '"' . $name . '" retiré du panier.');
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Panier vidé.');
    }
}
