@extends('layouts.admin')

@section('title', 'Modifier : ' . $product->product_name)
@section('page_title', 'Modifier le produit')
@section('breadcrumb', $product->product_name)

@section('content')
<div class="max-w-3xl">
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data"
          class="space-y-6" x-data="{ preview: null }">
        @csrf @method('PUT')

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 space-y-5">
            <h2 class="font-bold text-gray-900 pb-3 border-b border-gray-100">Informations générales</h2>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Nom du produit <span class="text-red-500">*</span>
                </label>
                <input type="text" name="product_name" value="{{ old('product_name', $product->product_name) }}" required
                       class="w-full border {{ $errors->has('product_name') ? 'border-red-400' : 'border-gray-200' }} rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-colors">
                @error('product_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Catégorie</label>
                <select name="category_id"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-colors">
                    <option value="">Sans catégorie</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Prix (€) <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 font-semibold text-sm">€</span>
                        <input type="number" name="product_price" value="{{ old('product_price', $product->product_price) }}"
                               min="0" step="0.01" required
                               class="w-full border {{ $errors->has('product_price') ? 'border-red-400' : 'border-gray-200' }} rounded-xl pl-8 pr-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-colors">
                    </div>
                    @error('product_price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Stock <span class="text-red-500">*</span></label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required
                           class="w-full border {{ $errors->has('stock') ? 'border-red-400' : 'border-gray-200' }} rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-colors">
                    @error('stock') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Description <span class="text-red-500">*</span></label>
                <textarea name="description" rows="5" required
                          class="w-full border {{ $errors->has('description') ? 'border-red-400' : 'border-gray-200' }} rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-colors resize-none">{{ old('description', $product->description) }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Image --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <h2 class="font-bold text-gray-900 pb-3 border-b border-gray-100 mb-5">Image produit</h2>
            <div class="flex items-start gap-6">
                <div class="w-28 h-28 rounded-xl border-2 border-dashed border-gray-200 flex items-center justify-center bg-gray-50 shrink-0 overflow-hidden">
                    <img x-show="preview" :src="preview" class="w-full h-full object-cover rounded-xl" x-cloak>
                    @if($product->image_url)
                    <img x-show="!preview" src="{{ $product->image_url }}" alt="Image actuelle"
                         class="w-full h-full object-cover rounded-xl">
                    @else
                    <svg x-show="!preview" class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    @endif
                </div>
                <div class="flex-1">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Remplacer l'image</label>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                           @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"
                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                    <p class="text-xs text-gray-400 mt-1.5">Laisser vide pour conserver l'image actuelle. JPEG, PNG ou WebP · Max 2 Mo</p>
                    @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Options --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <h2 class="font-bold text-gray-900 pb-3 border-b border-gray-100 mb-5">Options</h2>
            <div class="space-y-3">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1"
                           {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                           class="w-4 h-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                    <span class="text-sm font-medium text-gray-700">Produit actif (visible en boutique)</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1"
                           {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                           class="w-4 h-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                    <span class="text-sm font-medium text-gray-700">Mettre en vedette sur la page d'accueil</span>
                </label>
            </div>
        </div>

        {{-- Métadonnées --}}
        <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 text-xs text-blue-700 space-y-1">
            <p>Slug : <code class="font-mono bg-blue-100 px-1 rounded">{{ $product->slug }}</code></p>
            <p>Créé le {{ $product->created_at->translatedFormat('d F Y à H:i') }}</p>
            <p>Mis à jour le {{ $product->updated_at->translatedFormat('d F Y à H:i') }}</p>
        </div>

        {{-- Actions --}}
        <div class="flex items-center gap-3">
            <button type="submit"
                    class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition-colors shadow-sm">
                Enregistrer les modifications
            </button>
            <a href="{{ route('admin.products.index') }}"
               class="px-6 py-3 border border-gray-200 text-gray-600 font-semibold rounded-xl hover:bg-gray-50 transition-colors">
                Annuler
            </a>
            <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                  x-data class="ml-auto"
                  @submit.prevent="if(confirm('Supprimer définitivement ce produit ?')) $el.submit()">
                @csrf @method('DELETE')
                <button type="submit" class="px-4 py-3 text-red-600 hover:bg-red-50 border border-red-200 font-semibold rounded-xl transition-colors text-sm">
                    Supprimer le produit
                </button>
            </form>
        </div>
    </form>
</div>
@endsection
