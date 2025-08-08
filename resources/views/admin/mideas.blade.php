@extends('layouts.app')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    @if(session('success'))
      Swal.fire({
        icon: 'success',
        title: 'Succès',
        text: "{{ session('success') }}",
        confirmButtonColor: '#4f46e5'
      });
    @endif

    @if(session('error'))
      Swal.fire({
        icon: 'error',
        title: 'Erreur',
        text: "{{ session('error') }}",
        confirmButtonColor: '#dc2626'
      });
    @endif
  });
</script>

{{-- Debug rôle utilisateur --}}
<p class="mb-4 font-semibold text-gray-700">
  Rôle connecté : {{ Auth::check() ? Auth::user()->role : 'Non connecté' }} <br>
  Est admin ? 
  @php
    $isAdmin = Auth::check() && strtolower(Auth::user()->role) === 'admin';
  @endphp
  {{ $isAdmin ? 'Oui' : 'Non' }}
</p>

<div class="max-w-5xl mx-auto p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
  @forelse ($ideas as $idea)
    @php
      $isAdmin = Auth::check() && strtolower(Auth::user()->role) === 'admin';
      $isOwner = Auth::check() && Auth::id() === $idea->user_id;
    @endphp

    <div class="bg-white rounded-lg border border-gray-200 shadow-md p-5 hover:shadow-lg transition-shadow duration-300 relative">
      <h3 class="text-xl font-semibold mb-2 text-gray-800">{{ $idea->title }}</h3>
      <p class="text-gray-600 mb-4">{{ Str::limit($idea->description, 150) }}</p>
      <div class="text-sm text-gray-500 mb-2">
        <span class="italic text-gray-400 text-xs font-semibold">
          Statut : 
          @if ($idea->is_validated)
            <span class="text-green-600">Validée ✅</span>
          @else
            <span class="text-red-600">Non validée ❌</span>
          @endif
        </span>
      </div>

      {{-- Bouton détails (tout le monde) --}}
      <a href="{{ route('ideas.details', $idea->id) }}" 
         class="absolute top-3 right-28 text-gray-400 hover:text-blue-600" 
         title="Voir les détails" 
         aria-label="Voir les détails">
        <svg xmlns="http://www.w3.org/2000/svg" 
             class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" 
                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
          <path stroke-linecap="round" stroke-linejoin="round" 
                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
        </svg>
      </a>

      {{-- Bouton modifier (admin et propriétaire) --}}
      @if ($isOwner || $isAdmin)
      <a href="{{ route('ideas.edit', $idea->id) }}" 
         class="absolute top-3 right-20 text-gray-400 hover:text-blue-600" 
         title="Modifier l'idée" 
         aria-label="Modifier l'idée">
        <svg xmlns="http://www.w3.org/2000/svg" 
             class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" 
                d="M15.232 5.232l3.536 3.536M9 13.5v3h3l7.5-7.5-3-3-7.5 7.5z" />
        </svg>
      </a>
      @endif

      {{-- Bouton valider (uniquement admin + non validée) --}}
      @if ($isAdmin && !$idea->is_validated)
        <form method="POST" action="{{ route('ideas.validate', $idea->id) }}" class="absolute top-3 right-10">
          @csrf
          <button type="submit" title="Valider l'idée" aria-label="Valider l'idée" 
            class="text-green-600 hover:text-green-900 focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" 
                 class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
          </button>
        </form>
      @endif

      {{-- Bouton supprimer (uniquement propriétaire) --}}
      @if ($isOwner)
        <form method="POST" action="{{ route('ideas.destroy', $idea->id) }}" class="absolute top-3 right-3" onsubmit="return confirm('Voulez-vous vraiment supprimer cette idée ?');">
          @csrf
          @method('DELETE')
          <button type="submit" title="Supprimer l'idée" aria-label="Supprimer l'idée" 
            class="text-red-600 hover:text-red-900 focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" 
                 class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </form>
      @endif

    </div>
  @empty
    <p class="text-center text-gray-600 col-span-full">Aucune idée soumise pour le moment.</p>
  @endforelse
</div>
@endsection
