@extends('layouts.app')

@section('title', 'Accès refusé')

@section('contenue')
<div class="min-h-[70vh] flex items-center justify-center px-4">
    <div class="text-center max-w-md">
        <p class="text-8xl font-extrabold text-red-100 leading-none mb-0 select-none">403</p>
        <h1 class="text-2xl font-extrabold text-gray-900 -mt-4 mb-3">Accès refusé</h1>
        <p class="text-gray-500 mb-8">Vous n'avez pas les permissions nécessaires pour accéder à cette page.</p>
        <a href="{{ route('home') }}"
           class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition-all shadow-md">
            Retour à l'accueil
        </a>
    </div>
</div>
@endsection
