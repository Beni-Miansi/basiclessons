@extends('layouts.admin')

@section('title', 'Commande ' . $order->order_number)

@section('content')

<div class="mb-5 flex items-center justify-between">
    <a href="{{ route('admin.orders.index') }}"
       class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-blue-600 font-medium transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Retour aux commandes
    </a>
    <span class="text-sm text-gray-400">{{ $order->created_at->format('d/m/Y à H:i') }}</span>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Colonne principale --}}
    <div class="lg:col-span-2 space-y-5">

        {{-- Articles --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <h2 class="font-bold text-gray-900 mb-4">Articles ({{ $order->items->count() }})</h2>
            <div class="divide-y divide-gray-50">
                @foreach($order->items as $item)
                <div class="flex items-center justify-between py-3 first:pt-0 last:pb-0">
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-900 text-sm">{{ $item->product_name }}</p>
                        <p class="text-xs text-gray-400">{{ number_format($item->product_price, 2, ',', ' ') }} € × {{ $item->quantity }}</p>
                    </div>
                    <p class="font-bold text-gray-900 text-sm ml-4 shrink-0">{{ number_format($item->subtotal, 2, ',', ' ') }} €</p>
                </div>
                @endforeach
            </div>
            <div class="mt-4 pt-4 border-t border-gray-100 space-y-2 text-sm">
                <div class="flex justify-between text-gray-600">
                    <span>Sous-total</span>
                    <span class="font-semibold">{{ number_format($order->subtotal, 2, ',', ' ') }} €</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Livraison</span>
                    <span class="font-semibold {{ $order->shipping_cost == 0 ? 'text-green-600' : '' }}">
                        {{ $order->shipping_cost == 0 ? 'Gratuite' : number_format($order->shipping_cost, 2, ',', ' ') . ' €' }}
                    </span>
                </div>
                <div class="flex justify-between font-extrabold text-base text-gray-900 pt-1 border-t border-gray-100">
                    <span>Total TTC</span>
                    <span class="text-blue-700">{{ number_format($order->total, 2, ',', ' ') }} €</span>
                </div>
            </div>
        </div>

        {{-- Infos client --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <h2 class="font-bold text-gray-900 mb-4">Client</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-xs text-gray-400 font-medium mb-0.5">Nom complet</p>
                    <p class="font-semibold text-gray-900">{{ $order->full_name }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 font-medium mb-0.5">Email</p>
                    <a href="mailto:{{ $order->email }}" class="text-blue-600 hover:underline">{{ $order->email }}</a>
                </div>
                @if($order->phone)
                <div>
                    <p class="text-xs text-gray-400 font-medium mb-0.5">Téléphone</p>
                    <p class="text-gray-700">{{ $order->phone }}</p>
                </div>
                @endif
                @if($order->user)
                <div>
                    <p class="text-xs text-gray-400 font-medium mb-0.5">Compte client</p>
                    <p class="text-gray-700">{{ $order->user->name }}</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Adresse --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <h2 class="font-bold text-gray-900 mb-4">Adresse de livraison</h2>
            <div class="text-sm text-gray-600 space-y-0.5">
                <p class="font-semibold text-gray-900">{{ $order->full_name }}</p>
                <p>{{ $order->address }}</p>
                @if($order->address2)<p>{{ $order->address2 }}</p>@endif
                <p>{{ $order->postal_code }} {{ $order->city }}</p>
                <p>{{ $order->country }}</p>
            </div>
            @if($order->notes)
            <div class="mt-4 pt-4 border-t border-gray-100">
                <p class="text-xs text-gray-400 font-medium mb-1">Notes du client</p>
                <p class="text-sm text-gray-600 italic">{{ $order->notes }}</p>
            </div>
            @endif
        </div>

    </div>

    {{-- Colonne latérale --}}
    <div class="space-y-5">

        {{-- Statut paiement --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <h2 class="font-bold text-gray-900 mb-3">Paiement</h2>
            <div class="space-y-2 text-sm">
                <div class="flex items-center justify-between">
                    <span class="text-gray-500">Statut</span>
                    @if($order->isPaid())
                    <span class="font-semibold text-green-700 bg-green-100 px-2 py-0.5 rounded-full text-xs">Payé</span>
                    @else
                    <span class="font-semibold text-yellow-700 bg-yellow-100 px-2 py-0.5 rounded-full text-xs">Non payé</span>
                    @endif
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-500">Méthode</span>
                    <span class="font-semibold text-gray-900 capitalize">{{ $order->payment_method }}</span>
                </div>
                @if($order->paid_at)
                <div class="flex items-center justify-between">
                    <span class="text-gray-500">Payé le</span>
                    <span class="font-semibold text-gray-900">{{ $order->paid_at->format('d/m/Y H:i') }}</span>
                </div>
                @endif
                @if($order->stripe_payment_intent)
                <div class="pt-2 border-t border-gray-100">
                    <p class="text-xs text-gray-400 font-medium mb-0.5">Payment Intent</p>
                    <p class="font-mono text-xs text-gray-600 break-all">{{ $order->stripe_payment_intent }}</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Changer statut --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <h2 class="font-bold text-gray-900 mb-3">Statut de la commande</h2>
            <div class="mb-3">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold
                    bg-{{ $order->status_color }}-100 text-{{ $order->status_color }}-700">
                    {{ $order->status_label }}
                </span>
            </div>
            <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                @csrf @method('PATCH')
                <select name="status"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm mb-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                    <option value="pending"    {{ $order->status === 'pending'    ? 'selected' : '' }}>En attente</option>
                    <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>En traitement</option>
                    <option value="shipped"    {{ $order->status === 'shipped'    ? 'selected' : '' }}>Expédiée</option>
                    <option value="delivered"  {{ $order->status === 'delivered'  ? 'selected' : '' }}>Livrée</option>
                    <option value="cancelled"  {{ $order->status === 'cancelled'  ? 'selected' : '' }}>Annulée</option>
                </select>
                <button type="submit"
                        class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-lg transition-colors">
                    Mettre à jour
                </button>
            </form>
        </div>

        {{-- Stripe session --}}
        @if($order->stripe_session_id)
        <div class="bg-gray-50 rounded-xl border border-gray-100 p-4">
            <p class="text-xs text-gray-500 font-medium mb-1">Session Stripe</p>
            <p class="font-mono text-xs text-gray-600 break-all">{{ $order->stripe_session_id }}</p>
        </div>
        @endif

    </div>
</div>

@endsection
