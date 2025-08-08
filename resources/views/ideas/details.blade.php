@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-white rounded shadow">
    <h1 class="text-2xl font-bold text-gray-800 mb-4">{{ $idea->title }}</h1>
    <p class="text-gray-700 mb-6">{{ $idea->description }}</p>

    <div class="text-sm text-gray-600 mb-2">
        Soumis par : <span class="font-semibold">{{ $idea->user->name ?? 'Utilisateur supprimé' }}</span>
    </div>
    <div class="text-xs text-gray-500 italic">
        Créé le : {{ $idea->created_at->format('d M Y H:i') }}
    </div>

    <a href="{{ route('ideas.show') }}" class="mt-6 inline-block text-blue-600 hover:underline">← Retour à la liste</a>
</div>
@endsection
