@extends('layouts.app')

@section('content')
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="min-h-screen flex items-center justify-center bg-gray-100 px-4 py-10">
  <div class="w-full max-w-lg bg-white rounded-2xl shadow-xl p-8">
    <h1 class="text-3xl font-bold text-center text-indigo-700 mb-8">Modifier l'utilisateur</h1>

    <form action="{{ route('admin.musers.update', $user->id) }}" method="POST" class="space-y-6">
      @csrf
      @method('PUT')

      <!-- Nom -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
               class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none @error('name') border-red-500 @enderror">
        @error('name')
          <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <!-- Email -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
               class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none @error('email') border-red-500 @enderror">
        @error('email')
          <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <!-- Rôle -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Rôle</label>
        <select name="role" required
                class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none @error('role') border-red-500 @enderror">
          <option value="user" @if(old('role', $user->role) === 'user') selected @endif>Utilisateur</option>
          <option value="admin" @if(old('role', $user->role) === 'admin') selected @endif>Admin</option>
        </select>
        @error('role')
          <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <!-- Boutons -->
      <div class="flex items-center justify-between">
        <button type="submit"
                class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700 transition font-semibold shadow-md">
          Mettre à jour
        </button>

        <a href="{{ route('admin.musers.show') }}" class="text-gray-600 hover:underline text-sm">
          Annuler
        </a>
      </div>
    </form>
  </div>
</div>

<!-- SweetAlert Script -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    @if(session('success'))
      Swal.fire({
        icon: 'success',
        title: 'Succès',
        text: "{{ session('success') }}",
        confirmButtonColor: '#2563eb'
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
@endsection
