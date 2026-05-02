@extends('layouts.admin')

@section('title', 'Codes promo')

@section('content')

<div class="flex items-center justify-between mb-5">
    <div></div>
    <a href="{{ route('admin.coupons.create') }}"
       class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-xl transition-all shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Nouveau code promo
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    @if($coupons->isEmpty())
    <p class="px-5 py-12 text-center text-sm text-gray-400">Aucun code promo créé.</p>
    @else
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="text-left px-5 py-3 font-semibold text-gray-600 text-xs uppercase tracking-wide">Code</th>
                <th class="text-left px-5 py-3 font-semibold text-gray-600 text-xs uppercase tracking-wide">Réduction</th>
                <th class="text-left px-5 py-3 font-semibold text-gray-600 text-xs uppercase tracking-wide">Utilisations</th>
                <th class="text-left px-5 py-3 font-semibold text-gray-600 text-xs uppercase tracking-wide">Expiration</th>
                <th class="text-left px-5 py-3 font-semibold text-gray-600 text-xs uppercase tracking-wide">Statut</th>
                <th class="px-5 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @foreach($coupons as $coupon)
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-5 py-3 font-mono font-extrabold text-blue-700">{{ $coupon->code }}</td>
                <td class="px-5 py-3 font-bold text-gray-900">{{ $coupon->formatted_value }}</td>
                <td class="px-5 py-3 text-gray-600">
                    {{ $coupon->used_count }}
                    @if($coupon->max_uses) / {{ $coupon->max_uses }} @else <span class="text-gray-400">/ ∞</span> @endif
                </td>
                <td class="px-5 py-3 text-gray-500 text-xs">
                    @if($coupon->expires_at)
                        <span class="{{ $coupon->expires_at->isPast() ? 'text-red-500 font-semibold' : '' }}">
                            {{ $coupon->expires_at->format('d/m/Y') }}
                        </span>
                    @else
                    <span class="text-gray-400">Jamais</span>
                    @endif
                </td>
                <td class="px-5 py-3">
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold
                        {{ $coupon->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $coupon->is_active ? 'Actif' : 'Inactif' }}
                    </span>
                </td>
                <td class="px-5 py-3">
                    <div class="flex items-center gap-2 justify-end">
                        <a href="{{ route('admin.coupons.edit', $coupon) }}"
                           class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </a>
                        <form method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}"
                              x-data @submit.prevent="if(confirm('Supprimer ce code ?')) $el.submit()">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-1.5 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="px-5 py-3 border-t border-gray-100">{{ $coupons->links() }}</div>
    @endif
</div>

@endsection
