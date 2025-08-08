@php
    header("Cache-Control: no-cache, no-store, must-revalidate");
    header("Pragma: no-cache");
    header("Expires: 0");

    use Illuminate\Support\Facades\Auth;

    if (!Auth::check()) {
        header("Location: /login");
        exit();
    }
@endphp

@extends('layouts.app')

@section('header')
    @if(auth()->check() && auth()->user()->isAdmin())
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold text-red-600">Admin Dashboard</h1>
            <nav class="space-x-6 text-sm">
              
                <a href="{{ url('/ideas') }}" class="text-gray-700 hover:text-red-600 transition">Manage Ideas</a>
                <a href="{{ url('/admin/users') }}" class="text-gray-700 hover:text-red-600 transition">Manage Users</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-gray-700 hover:text-red-600 transition">Logout</button>
                </form>
            </nav>
        </div>
    @else
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold text-blue-600">Welcome, {{ auth()->user()->name }}</h1>
            <nav class="space-x-6 text-sm">
                <a href="{{ route('ideas.show') }}" class="text-gray-700 hover:text-blue-600 transition">My Ideas</a>
                <a href="{{ url('/projects') }}" class="text-gray-700 hover:text-blue-600 transition">Projects</a>
                <a href="{{ route('ideas.create') }}" class="text-gray-700 hover:text-blue-600 transition font-semibold">Créer une idée</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-gray-700 hover:text-blue-600 transition">Logout</button>
                </form>
            </nav>
        </div>
    @endif
@endsection

@section('content')
    <div class="bg-white p-6 rounded-lg shadow">
        <p class="text-gray-700">Bienvenue sur votre tableau de bord !</p>
    </div>
@endsection
