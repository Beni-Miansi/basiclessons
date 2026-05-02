@extends('layouts.admin')

@section('title', 'Modération des avis')

@section('content')

{{-- Avis en attente --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm mb-6">
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
        <h2 class="font-bold text-gray-900">
            Avis en attente de modération
            @if($pending->count() > 0)
            <span class="ml-2 inline-flex items-center justify-center w-5 h-5 bg-orange-500 text-white text-xs font-bold rounded-full">{{ $pending->count() }}</span>
            @endif
        </h2>
    </div>
    @if($pending->isEmpty())
    <p class="px-5 py-10 text-center text-sm text-gray-400">Aucun avis en attente. ✓</p>
    @else
    <div class="divide-y divide-gray-50">
        @foreach($pending as $review)
        <div class="px-5 py-4">
            <div class="flex items-start justify-between gap-4">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-1">
                        {{-- Étoiles --}}
                        <div class="flex items-center gap-0.5">
                            @for($i = 1; $i <= 5; $i++)
                            <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            @endfor
                        </div>
                        <span class="text-xs font-semibold text-gray-700">{{ $review->user->name }}</span>
                        <span class="text-xs text-gray-400">sur</span>
                        <a href="{{ route('produit.show', $review->product_id) }}" class="text-xs text-blue-600 hover:underline font-medium truncate max-w-32">
                            {{ $review->product->product_name }}
                        </a>
                        <span class="text-xs text-gray-400">· {{ $review->created_at->diffForHumans() }}</span>
                    </div>
                    @if($review->comment)
                    <p class="text-sm text-gray-700 mt-1">{{ $review->comment }}</p>
                    @else
                    <p class="text-sm text-gray-400 italic mt-1">Aucun commentaire</p>
                    @endif
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <form method="POST" action="{{ route('admin.reviews.approve', $review) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 bg-green-600 hover:bg-green-700 text-white text-xs font-bold rounded-lg transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Approuver
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}"
                          x-data @submit.prevent="if(confirm('Supprimer cet avis ?')) $el.submit()">
                        @csrf @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold rounded-lg transition-colors">
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

{{-- Avis approuvés --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm">
    <div class="px-5 py-4 border-b border-gray-100">
        <h2 class="font-bold text-gray-900">Avis publiés</h2>
    </div>
    @if($approved->isEmpty())
    <p class="px-5 py-8 text-center text-sm text-gray-400">Aucun avis publié.</p>
    @else
    <div class="divide-y divide-gray-50">
        @foreach($approved as $review)
        <div class="flex items-center gap-4 px-5 py-3">
            <div class="flex items-center gap-0.5 shrink-0">
                @for($i = 1; $i <= 5; $i++)
                <svg class="w-3.5 h-3.5 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                @endfor
            </div>
            <div class="flex-1 min-w-0">
                <span class="text-sm font-semibold text-gray-700">{{ $review->user->name }}</span>
                <span class="text-xs text-gray-400 mx-1">sur</span>
                <span class="text-sm text-gray-600">{{ $review->product->product_name }}</span>
                @if($review->comment)
                <p class="text-xs text-gray-500 truncate mt-0.5">{{ $review->comment }}</p>
                @endif
            </div>
            <span class="text-xs text-gray-400 shrink-0">{{ $review->created_at->format('d/m/Y') }}</span>
            <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}"
                  x-data @submit.prevent="if(confirm('Supprimer ?')) $el.submit()">
                @csrf @method('DELETE')
                <button type="submit" class="p-1.5 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </form>
        </div>
        @endforeach
    </div>
    <div class="px-5 py-3 border-t border-gray-100">{{ $approved->links() }}</div>
    @endif
</div>

@endsection
