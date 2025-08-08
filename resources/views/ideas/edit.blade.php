@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto mt-10 bg-white rounded-lg shadow-md p-8">
    <h1 class="text-2xl font-semibold mb-6 text-gray-800">Modifier votre idée</h1>

    <form action="{{ route('ideas.update', $idea->id) }}" method="POST" novalidate>
        @csrf
        @method('PUT')

        <div class="mb-5">
            <label for="title" class="block mb-2 font-medium text-gray-700">Titre</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title', $idea->title) }}"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('title') border-red-500 @enderror"
                placeholder="Entrez le titre de votre idée"
            />
            @error('title')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="description" class="block mb-2 font-medium text-gray-700">Description</label>
            <textarea
                id="description"
                name="description"
                rows="5"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('description') border-red-500 @enderror"
                placeholder="Décrivez votre idée en détail"
            >{{ old('description', $idea->description) }}</textarea>
            @error('description')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            class="w-full bg-blue-600 text-white py-3 rounded-md font-semibold hover:bg-blue-700 transition"
        >
            Mettre à jour l'idée
        </button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Succès',
            text: {!! json_encode(session('success')) !!},
            confirmButtonText: 'OK'
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Erreur',
            text: {!! json_encode(session('error')) !!},
            confirmButtonText: 'OK'
        });
    @endif
});
</script>
@endsection
