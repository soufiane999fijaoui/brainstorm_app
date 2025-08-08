@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 px-4 py-12">
  <div class="w-full max-w-xl bg-white rounded-2xl shadow-xl p-10 border border-gray-200">
    
    <h1 class="text-4xl font-extrabold text-center text-indigo-700 mb-8">Créer une idée</h1>

    @if(session('error'))
      <div class="mb-6 bg-red-100 border border-red-300 text-red-700 text-sm px-4 py-3 rounded-md text-center">
        {{ session('error') }}
      </div>
    @endif

    @if(session('success'))
      <div class="mb-6 bg-green-100 border border-green-300 text-green-700 text-sm px-4 py-3 rounded-md text-center">
        {{ session('success') }}
      </div>
    @endif

    <form action="{{ route('ideas.store') }}" method="POST" class="space-y-6">
      @csrf

      <div>
        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Titre de l'idée</label>
        <input 
          type="text" 
          id="title" 
          name="title" 
          value="{{ old('title') }}" 
          required 
          placeholder="Entrez un titre accrocheur"
          class="w-full px-4 py-3 text-sm border rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none 
          border-gray-300 @error('title') border-red-500 @enderror"
        />
        @error('title')
          <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description détaillée</label>
        <textarea 
          id="description" 
          name="description" 
          rows="6" 
          required 
          placeholder="Expliquez clairement votre idée"
          class="w-full px-4 py-3 text-sm border rounded-lg shadow-sm resize-none focus:ring-2 focus:ring-indigo-500 focus:outline-none 
          border-gray-300 @error('description') border-red-500 @enderror"
        >{{ old('description') }}</textarea>
        @error('description')
          <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <button
          type="submit"
          class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-lg transition duration-300 ease-in-out shadow-md"
        >
          Soumettre l'idée
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
