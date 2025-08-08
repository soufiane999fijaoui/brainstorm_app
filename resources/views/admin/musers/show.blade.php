@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-8 bg-white rounded-lg shadow mt-10">

    <h1 class="text-3xl font-bold text-gray-900 mb-8">Gestion des utilisateurs</h1>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 text-green-800 rounded shadow">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full table-auto border border-gray-300 rounded-lg overflow-hidden">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-3 border-b border-gray-300 text-left text-gray-600 font-semibold uppercase tracking-wide w-16">ID</th>
                    <th class="px-4 py-3 border-b border-gray-300 text-left text-gray-600 font-semibold uppercase tracking-wide min-w-[150px]">Nom</th>
                    <th class="px-4 py-3 border-b border-gray-300 text-left text-gray-600 font-semibold uppercase tracking-wide min-w-[250px]">Email</th>
                    <th class="px-4 py-3 border-b border-gray-300 text-left text-gray-600 font-semibold uppercase tracking-wide w-24">Rôle</th>
                    <th class="px-4 py-3 border-b border-gray-300 text-center text-gray-600 font-semibold uppercase tracking-wide w-32">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr class="hover:bg-indigo-50 transition-colors duration-200">
                    <td class="px-4 py-3 border-b border-gray-300 text-gray-700">{{ $user->id }}</td>
                    <td class="px-4 py-3 border-b border-gray-300 text-gray-700 truncate" title="{{ $user->name }}">{{ $user->name }}</td>
                    <td class="px-4 py-3 border-b border-gray-300 text-gray-700 truncate" title="{{ $user->email }}">{{ $user->email }}</td>
                    <td class="px-4 py-3 border-b border-gray-300 text-gray-700 capitalize">{{ $user->role }}</td>
                    <td class="px-4 py-3 border-b border-gray-300 text-center flex justify-center space-x-4">
                        <a href="{{ route('admin.musers.edit', $user->id) }}" 
                           class="text-indigo-600 hover:text-indigo-800" title="Modifier">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" 
                                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" 
                                      d="M15.232 5.232l3.536 3.536M9 13.5v3h3l7.5-7.5-3-3-7.5 7.5z" />
                            </svg>
                        </a>

                        @if(auth()->id() !== $user->id)
                        <form action="{{ route('admin.musers.destroy', $user->id) }}" method="POST" 
                              onsubmit="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800" title="Supprimer">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" 
                                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" 
                                          d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-4 py-12 text-center text-gray-400 italic">Aucun utilisateur trouvé.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $users->links() }}
    </div>
</div>
@endsection
