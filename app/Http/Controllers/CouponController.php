<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function apply(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $coupon = Coupon::where('code', strtoupper(trim($request->code)))->first();

        if (! $coupon) {
            return back()->with('coupon_error', 'Code promo invalide.');
        }

        $cart     = session('cart', []);
        $subtotal = collect($cart)->sum(fn ($i) => $i['price'] * $i['quantity']);

        if (! $coupon->isValid($subtotal)) {
            $reason = match (true) {
                ! $coupon->is_active                                          => 'Ce code promo n\'est plus actif.',
                $coupon->expires_at && $coupon->expires_at->isPast()         => 'Ce code promo a expiré.',
                $coupon->max_uses !== null && $coupon->used_count >= $coupon->max_uses => 'Ce code promo a atteint sa limite d\'utilisation.',
                $subtotal < $coupon->min_amount                              => 'Minimum de commande : ' . number_format($coupon->min_amount, 2, ',', ' ') . ' € requis.',
                default                                                       => 'Code promo non applicable.',
            };
            return back()->with('coupon_error', $reason);
        }

        session(['coupon' => ['code' => $coupon->code, 'id' => $coupon->id]]);

        return back()->with('success', "Code « {$coupon->code} » appliqué ({$coupon->formatted_value} de réduction).");
    }

    public function remove()
    {
        session()->forget('coupon');
        return back()->with('success', 'Code promo retiré.');
    }
}
