<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class MusController extends Controller
{
    public function index()
    {
        $users = User::paginate(10);
        return view('admin.musers.show', compact('users'));
    }

    public function edit(User $user)
    {
        return view('admin.musers.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'role'  => 'required|in:admin,user',
        ]);

        $user->update($request->only('name', 'email', 'role'));

        return redirect()->route('admin.musers.show')->with('success', 'Utilisateur mis à jour avec succès.');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.musers.show')->with('success', 'Utilisateur supprimé avec succès.');
    }
}
