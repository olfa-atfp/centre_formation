<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount('users')->get();
        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        return view('roles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'         => 'required|string|max:50|unique:roles,nom',
            'description' => 'nullable|string|max:255',
        ]);

        Role::create($request->only('nom', 'description'));

        return redirect()->route('admin.roles.index')
                         ->with('success', 'Rôle créé avec succès.');
    }

    public function show(Role $role)
    {
        $role->load('users');
        return view('roles.show', compact('role'));
    }

    public function edit(Role $role)
    {
        return view('roles.edit', compact('role'));
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'nom'         => 'required|string|max:50|unique:roles,nom,' . $role->id,
            'description' => 'nullable|string|max:255',
        ]);

        $role->update($request->only('nom', 'description'));

        return redirect()->route('admin.roles.index')
                         ->with('success', 'Rôle mis à jour avec succès.');
    }

    public function destroy(Role $role)
    {
        if ($role->users()->exists()) {
            return back()->with('error', 'Impossible de supprimer ce rôle : des utilisateurs y sont associés.');
        }

        $role->delete();

        return redirect()->route('admin.roles.index')
                         ->with('success', 'Rôle supprimé avec succès.');
    }
}