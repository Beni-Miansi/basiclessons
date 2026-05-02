@extends('layouts.admin')

@section('title', 'Nouveau code promo')

@section('content')

<div class="max-w-lg">
    <a href="{{ route('admin.coupons.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-blue-600 font-medium mb-5 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Retour aux codes promo
    </a>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <h2 class="font-bold text-gray-900 mb-5">Nouveau code promo</h2>

        <form method="POST" action="{{ route('admin.coupons.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Code <span class="text-red-500">*</span></label>
                <input type="text" name="code" value="{{ old('code') }}" required placeholder="EX : BIENVENUE20"
                       class="w-full border {{ $errors->has('code') ? 'border-red-400' : 'border-gray-200' }} rounded-xl px-4 py-3 text-sm font-mono uppercase focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-colors">
                @error('code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div x-data="{ type: '{{ old('type', 'percent') }}' }">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Type de réduction <span class="text-red-500">*</span></label>
                <div class="flex gap-3 mb-4">
                    <label class="flex-1 flex items-center gap-2 p-3 border rounded-xl cursor-pointer transition-colors"
                           :class="type === 'percent' ? 'border-blue-500 bg-blue-50' : 'border-gray-200 hover:border-gray-300'">
                        <input type="radio" name="type" value="percent" x-model="type" class="text-blue-600">
                        <span class="text-sm font-medium">Pourcentage (%)</span>
                    </label>
                    <label class="flex-1 flex items-center gap-2 p-3 border rounded-xl cursor-pointer transition-colors"
                           :class="type === 'fixed' ? 'border-blue-500 bg-blue-50' : 'border-gray-200 hover:border-gray-300'">
                        <input type="radio" name="type" value="fixed" x-model="type" class="text-blue-600">
                        <span class="text-sm font-medium">Montant fixe (€)</span>
                    </label>
                </div>

                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Valeur <span x-text="type === 'percent' ? '(%)' : '(€)'"></span> <span class="text-red-500">*</span>
                </label>
                <input type="number" name="value" value="{{ old('value') }}" required min="0.01" step="0.01"
                       class="w-full border {{ $errors->has('value') ? 'border-red-400' : 'border-gray-200' }} rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-colors">
                @error('value') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Panier minimum (€)</label>
                    <input type="number" name="min_amount" value="{{ old('min_amount', 0) }}" min="0" step="0.01"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Utilisations max</label>
                    <input type="number" name="max_uses" value="{{ old('max_uses') }}" min="1" placeholder="Illimité"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-colors">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Date d'expiration</label>
                <input type="datetime-local" name="expires_at" value="{{ old('expires_at') }}"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-colors">
            </div>

            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}
                       class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                <span class="text-sm font-semibold text-gray-700">Code actif</span>
            </label>

            <button type="submit"
                    class="w-full py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition-all shadow-sm">
                Créer le code promo
            </button>
        </form>
    </div>
</div>

@endsection
