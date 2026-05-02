<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation de commande</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #f9fafb; margin: 0; padding: 0; }
        .wrapper { max-width: 600px; margin: 32px auto; background: #fff; border-radius: 16px; overflow: hidden; border: 1px solid #e5e7eb; }
        .header { background: linear-gradient(135deg, #2563eb, #4f46e5); padding: 36px 32px; text-align: center; }
        .header h1 { color: #fff; font-size: 22px; font-weight: 800; margin: 12px 0 4px; }
        .header p { color: #bfdbfe; font-size: 14px; margin: 0; }
        .check { width: 52px; height: 52px; background: rgba(255,255,255,0.2); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; }
        .body { padding: 32px; }
        .order-number { background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; padding: 14px 20px; text-align: center; margin-bottom: 28px; }
        .order-number span { display: block; color: #6b7280; font-size: 12px; margin-bottom: 4px; }
        .order-number strong { color: #1d4ed8; font-size: 20px; font-family: monospace; }
        h2 { font-size: 15px; font-weight: 700; color: #111827; border-bottom: 1px solid #f3f4f6; padding-bottom: 10px; margin: 0 0 16px; }
        .item { display: flex; justify-content: space-between; padding: 8px 0; font-size: 14px; border-bottom: 1px solid #f9fafb; }
        .item-name { color: #374151; font-weight: 500; }
        .item-meta { color: #9ca3af; font-size: 12px; margin-top: 2px; }
        .item-price { color: #111827; font-weight: 700; white-space: nowrap; margin-left: 12px; }
        .totals { background: #f9fafb; border-radius: 10px; padding: 16px 20px; margin-top: 16px; }
        .totals-row { display: flex; justify-content: space-between; font-size: 13px; color: #6b7280; margin-bottom: 6px; }
        .totals-row.total { font-size: 15px; font-weight: 800; color: #111827; border-top: 1px solid #e5e7eb; padding-top: 10px; margin-top: 4px; margin-bottom: 0; }
        .totals-row.total span:last-child { color: #1d4ed8; }
        .address-box { background: #f9fafb; border-radius: 10px; padding: 16px 20px; font-size: 14px; color: #374151; line-height: 1.7; }
        .cta { text-align: center; margin: 28px 0; }
        .cta a { display: inline-block; background: #2563eb; color: #fff; font-weight: 700; font-size: 14px; padding: 14px 32px; border-radius: 10px; text-decoration: none; }
        .footer { background: #f9fafb; border-top: 1px solid #f3f4f6; padding: 20px 32px; text-align: center; font-size: 12px; color: #9ca3af; }
        .section { margin-bottom: 28px; }
    </style>
</head>
<body>
<div class="wrapper">
    {{-- Header --}}
    <div class="header">
        <div class="check">
            <svg width="28" height="28" fill="none" stroke="white" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h1>Commande confirmée !</h1>
        <p>Merci pour votre achat, {{ $order->first_name }}.</p>
    </div>

    <div class="body">

        {{-- Numéro --}}
        <div class="order-number">
            <span>Numéro de commande</span>
            <strong>{{ $order->order_number }}</strong>
        </div>

        {{-- Articles --}}
        <div class="section">
            <h2>Votre commande</h2>
            @foreach($order->items as $item)
            <div class="item">
                <div>
                    <div class="item-name">{{ $item->product_name }}</div>
                    <div class="item-meta">{{ number_format($item->product_price, 2, ',', ' ') }} € × {{ $item->quantity }}</div>
                </div>
                <div class="item-price">{{ number_format($item->subtotal, 2, ',', ' ') }} €</div>
            </div>
            @endforeach
            <div class="totals">
                <div class="totals-row">
                    <span>Sous-total</span>
                    <span>{{ number_format($order->subtotal, 2, ',', ' ') }} €</span>
                </div>
                <div class="totals-row">
                    <span>Livraison</span>
                    <span>{{ $order->shipping_cost == 0 ? 'Gratuite' : number_format($order->shipping_cost, 2, ',', ' ') . ' €' }}</span>
                </div>
                <div class="totals-row total">
                    <span>Total TTC</span>
                    <span>{{ number_format($order->total, 2, ',', ' ') }} €</span>
                </div>
            </div>
        </div>

        {{-- Adresse --}}
        <div class="section">
            <h2>Adresse de livraison</h2>
            <div class="address-box">
                {{ $order->full_name }}<br>
                {{ $order->address }}<br>
                @if($order->address2){{ $order->address2 }}<br>@endif
                {{ $order->postal_code }} {{ $order->city }}<br>
                {{ $order->country }}
            </div>
        </div>

        {{-- CTA --}}
        <div class="cta">
            <a href="{{ route('orders.show', $order) }}">Suivre ma commande</a>
        </div>

    </div>

    <div class="footer">
        Vous recevez cet email car vous avez passé une commande sur notre boutique.<br>
        © {{ date('Y') }} {{ config('app.name') }}. Tous droits réservés.
    </div>
</div>
</body>
</html>
