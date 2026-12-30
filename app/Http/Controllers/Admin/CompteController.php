<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class CompteController extends Controller
{
    public function index(): View
    {
        $comptes = User::query()
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        return view('admin.comptes.index', compact('comptes'));
    }

    public function create(): View
    {
        $roles = Role::cases();

        return view('admin.comptes.create', compact('roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'role' => ['required', Rule::enum(Role::class)],
            'actif' => ['nullable', 'boolean'],
        ]);

        $roleEnum = Role::from($validated['role']);

        $user = User::create([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $roleEnum,
            'actif' => $request->boolean('actif', true),
            'email_verified_at' => now(),
        ]);

        $user->syncRoles([$roleEnum->value]);

        return redirect()
            ->route('admin.comptes.index')
            ->with('status', 'Compte employé créé avec succès.');
    }

    public function edit(User $compte): View
    {
        $roles = Role::cases();

        return view('admin.comptes.edit', compact('compte', 'roles'));
    }

    public function update(Request $request, User $compte): RedirectResponse
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($compte->id)],
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'role' => ['required', Rule::enum(Role::class)],
            'actif' => ['nullable', 'boolean'],
        ]);

        $roleEnum = Role::from($validated['role']);

        $data = [
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'email' => $validated['email'],
            'role' => $roleEnum,
            'actif' => $request->boolean('actif'),
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $compte->update($data);
        $compte->syncRoles([$roleEnum->value]);

        return redirect()
            ->route('admin.comptes.index')
            ->with('status', 'Compte mis à jour.');
    }

    public function toggleActif(Request $request, User $compte): RedirectResponse
    {
        if ($request->user()?->id === $compte->id) {
            return back()->with('error', 'Vous ne pouvez pas suspendre votre propre compte.');
        }

        $compte->update(['actif' => ! $compte->actif]);

        $message = $compte->actif ? 'Compte réactivé.' : 'Compte suspendu.';

        return redirect()
            ->route('admin.comptes.index')
            ->with('status', $message);
    }

    public function destroy(Request $request, User $compte): RedirectResponse
    {
        if ($request->user()?->id === $compte->id) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $compte->delete();

        return redirect()
            ->route('admin.comptes.index')
            ->with('status', 'Compte supprimé.');
    }
}