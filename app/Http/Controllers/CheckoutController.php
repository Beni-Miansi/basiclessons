<?php

namespace App\Http\Controllers;

use App\Mail\OrderConfirmation;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\StripeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class CheckoutController extends Controller
{
    public function __construct(private StripeService $stripe) {}

    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide.');
        }

        $subtotal     = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity']);
        $shippingCost = $subtotal >= 50 ? 0 : 5.99;
        $discount     = $this->getDiscount($subtotal);
        $total        = max(0, $subtotal + $shippingCost - $discount);
        $coupon       = $this->getActiveCoupon($subtotal);

        return view('checkout.index', compact('cart', 'subtotal', 'shippingCost', 'discount', 'total', 'coupon'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide.');
        }

        $validated = $request->validate([
            'first_name'  => 'required|string|max:100',
            'last_name'   => 'required|string|max:100',
            'email'       => 'required|email|max:255',
            'phone'       => 'nullable|string|max:30',
            'address'     => 'required|string|max:255',
            'address2'    => 'nullable|string|max:255',
            'city'        => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'country'     => 'required|string|size:2',
            'notes'       => 'nullable|string|max:1000',
        ], [
            'first_name.required'  => 'Le prénom est requis.',
            'last_name.required'   => 'Le nom est requis.',
            'email.required'       => 'L\'email est requis.',
            'address.required'     => 'L\'adresse est requise.',
            'city.required'        => 'La ville est requise.',
            'postal_code.required' => 'Le code postal est requis.',
            'country.required'     => 'Le pays est requis.',
        ]);

        $subtotal     = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity']);
        $shippingCost = $subtotal >= 50 ? 0 : 5.99;
        $discount     = $this->getDiscount($subtotal);
        $total        = max(0, $subtotal + $shippingCost - $discount);

        DB::beginTransaction();

        try {
            $couponSession = session('coupon');
            $coupon        = $couponSession ? Coupon::find($couponSession['id']) : null;

            $order = Order::create([
                ...$validated,
                'user_id'        => auth()->id(),
                'subtotal'       => $subtotal,
                'shipping_cost'  => $shippingCost,
                'discount'       => $discount,
                'coupon_code'    => $coupon?->code,
                'total'          => $total,
                'payment_method' => 'stripe',
                'payment_status' => 'unpaid',
                'status'         => 'pending',
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id'      => $order->id,
                    'product_id'    => $item['id'],
                    'product_name'  => $item['name'],
                    'product_price' => $item['price'],
                    'quantity'      => $item['quantity'],
                    'subtotal'      => $item['price'] * $item['quantity'],
                ]);
            }

            // Incrémenter le compteur du coupon
            if ($coupon) {
                $coupon->increment('used_count');
            }

            // Line items Stripe
            $lineItems = collect($cart)->map(fn ($item) => [
                'name'     => $item['name'],
                'price'    => $item['price'],
                'quantity' => $item['quantity'],
            ])->values()->toArray();

            if ($shippingCost > 0) {
                $lineItems[] = ['name' => 'Frais de livraison', 'price' => $shippingCost, 'quantity' => 1];
            }

            if ($discount > 0) {
                $lineItems[] = ['name' => 'Réduction (' . ($coupon?->code ?? 'coupon') . ')', 'price' => -$discount, 'quantity' => 1];
            }

            $session = $this->stripe->createCheckoutSession(
                lineItems: $lineItems,
                metadata:  ['order_id' => $order->id, 'order_number' => $order->order_number],
                successUrl: route('checkout.success') . '?session_id={CHECKOUT_SESSION_ID}',
                cancelUrl:  route('checkout.index'),
            );

            $order->update(['stripe_session_id' => $session['id']]);

            DB::commit();

            return redirect($session['url']);

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors du traitement : ' . $e->getMessage());
        }
    }

    public function success(Request $request)
    {
        $sessionId = $request->query('session_id');

        if (! $sessionId) {
            return redirect()->route('home');
        }

        try {
            $session = $this->stripe->retrieveSession($sessionId);
            $order   = Order::where('stripe_session_id', $sessionId)->firstOrFail();

            if ($session['payment_status'] === 'paid' && ! $order->isPaid()) {
                $order->update([
                    'payment_status'        => 'paid',
                    'stripe_payment_intent' => $session['payment_intent'] ?? null,
                    'paid_at'               => now(),
                    'status'                => 'processing',
                ]);

                session()->forget(['cart', 'coupon']);

                try {
                    Mail::to($order->email)->send(new OrderConfirmation($order));
                } catch (\Throwable) {}
            }

            return view('checkout.success', compact('order'));

        } catch (\Throwable $e) {
            return redirect()->route('home')->with('error', 'Impossible de vérifier la commande.');
        }
    }

    private function getActiveCoupon(float $subtotal): ?Coupon
    {
        $couponSession = session('coupon');
        if (! $couponSession) {
            return null;
        }
        $coupon = Coupon::find($couponSession['id']);
        return ($coupon && $coupon->isValid($subtotal)) ? $coupon : null;
    }

    private function getDiscount(float $subtotal): float
    {
        $coupon = $this->getActiveCoupon($subtotal);
        return $coupon ? $coupon->discountFor($subtotal) : 0;
    }
}
