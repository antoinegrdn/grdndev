<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function __construct()
    {
        // Tout le panel admin est réservé aux admins
        $this->middleware(function ($request, $next) {
            abort_unless(auth()->check() && auth()->user()->isAdmin(), 403);
            return $next($request);
        });
    }

    public function index()
    {
        $users = User::where('organization_id', auth()->user()->organization_id)
            ->orderBy('name')
            ->get();

        $roles = User::ROLES_LABELS;

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = User::ROLES_LABELS;
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:150'],
            'email'    => ['required', 'email', 'max:200', 'unique:users,email'],
            'phone'    => ['nullable', 'string', 'max:30'],
            'role'     => ['required', Rule::in(array_keys(User::ROLES_LABELS))],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        User::create([
            'organization_id' => auth()->user()->organization_id,
            'name'            => $data['name'],
            'email'           => $data['email'],
            'phone'           => $data['phone'] ?? null,
            'role'            => $data['role'],
            'password'        => Hash::make($data['password']),
        ]);

        return redirect()->route('admin.users.index')->with('ok', 'Utilisateur créé.');
    }

    public function edit(User $user)
    {
        // On ne peut modifier que les users de la même org
        abort_unless($user->organization_id === auth()->user()->organization_id, 403);

        $roles = User::ROLES_LABELS;
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        abort_unless($user->organization_id === auth()->user()->organization_id, 403);

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:150'],
            'email'    => ['required', 'email', 'max:200', Rule::unique('users', 'email')->ignore($user->id)],
            'phone'    => ['nullable', 'string', 'max:30'],
            'role'     => ['required', Rule::in(array_keys(User::ROLES_LABELS))],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        $update = [
            'name'  => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'role'  => $data['role'],
        ];

        if (!empty($data['password'])) {
            $update['password'] = Hash::make($data['password']);
        }

        $user->update($update);

        return redirect()->route('admin.users.index')->with('ok', 'Utilisateur mis à jour.');
    }

    public function destroy(User $user)
    {
        abort_unless($user->organization_id === auth()->user()->organization_id, 403);
        // Empêche la suppression de son propre compte
        abort_if($user->id === auth()->id(), 403, 'Vous ne pouvez pas supprimer votre propre compte.');

        $user->delete();

        return redirect()->route('admin.users.index')->with('ok', 'Utilisateur supprimé.');
    }
}
