<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class AccountManagementController extends Controller
{
    public function index(): View
    {
        $roles = Role::query()
            ->whereIn('name', ['Colaborador', 'Editor'])
            ->orderBy('name')
            ->get();

        $users = User::query()
            ->withTrashed()
            ->with('roles')
            ->latest()
            ->paginate(12);

        return view('admin.accounts.index', compact('roles', 'users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:255'],
            'role' => ['required', 'in:Colaborador,Editor'],
        ]);

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            // El cast "hashed" de User cifra automaticamente la contraseña.
            'password' => $validated['password'],
        ]);

        $user->syncRoles([$validated['role']]);

        return redirect()
            ->route('admin.accounts.index')
            ->with('status', 'Cuenta creada correctamente.');
    }

    public function edit(User $user): View
    {
        $this->abortIfProtectedAccount($user);

        $roles = Role::query()
            ->whereIn('name', ['Colaborador', 'Editor'])
            ->orderBy('name')
            ->get();

        return view('admin.accounts.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->abortIfProtectedAccount($user);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'password' => ['nullable', 'string', 'min:8', 'max:255'],
            'role' => ['required', 'in:Colaborador,Editor'],
        ]);

        $user->name = trim($validated['name']);
        $user->email = trim($validated['email']);

        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();
        $user->syncRoles([$validated['role']]);

        return redirect()
            ->route('admin.accounts.index')
            ->with('status', 'Cuenta actualizada correctamente.');
    }

    public function deactivateUser(int $user): RedirectResponse
    {
        $account = User::withTrashed()->findOrFail($user);

        $this->abortIfProtectedAccount($account);

        if (! $account->trashed()) {
            $account->delete();
        }

        return redirect()
            ->route('admin.accounts.index')
            ->with('status', 'Cuenta desactivada correctamente.');
    }

    public function reactivateUser(int $user): RedirectResponse
    {
        $account = User::withTrashed()->findOrFail($user);

        $this->abortIfProtectedAccount($account);

        if ($account->trashed()) {
            $account->restore();
        }

        return redirect()
            ->route('admin.accounts.index')
            ->with('status', 'Cuenta reactivada correctamente.');
    }

    public function hardDeleteUser(int $user): RedirectResponse
    {
        $account = User::withTrashed()->findOrFail($user);

        $this->abortIfProtectedAccount($account);

        $account->forceDelete();

        return redirect()
            ->route('admin.accounts.index')
            ->with('status', 'Cuenta eliminada definitivamente.');
    }

    private function abortIfProtectedAccount(User $user): void
    {
        if ($user->hasRole('Administrador') || $user->hasRole('admin')) {
            abort(403);
        }

        if ((int) $user->id === (int) auth()->id()) {
            abort(403);
        }
    }
}
