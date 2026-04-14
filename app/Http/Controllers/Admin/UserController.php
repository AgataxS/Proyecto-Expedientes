<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    private function protectedAdminEmail(): string
    {
        return (string) config('admin.protected_admin_email', 'admin@admin.com');
    }

    private function isProtectedAdmin(User $user): bool
    {
        return $user->hasRole('Admin') || $user->email === $this->protectedAdminEmail();
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $driver = DB::connection()->getDriverName();
        $likeOp = $driver === 'pgsql' ? 'ilike' : 'like';

        $users = User::query()
            ->select(['id', 'name', 'email', 'created_at'])
            ->with(['roles:id,name'])
            ->when($q !== '', function ($query) use ($q, $likeOp) {
                $query->where(function ($sub) use ($q, $likeOp) {
                    $sub->where('name', $likeOp, "%{$q}%")
                        ->orWhere('email', $likeOp, "%{$q}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('Admin/Users/Index', [
            'filters' => ['q' => $q],
            'users' => $users,
            'protectedAdminEmail' => $this->protectedAdminEmail(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Users/Create', [
            'roles' => Role::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'telefono' => $data['telefono'] ?? null,
            'password' => $data['password'],
        ]);

        $user->syncRoles($data['roles'] ?? []);

        AuditLogger::log('usuarios.crear', $user, null, [
            'name' => $user->name,
            'email' => $user->email,
            'roles' => $data['roles'] ?? [],
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Usuario creado correctamente.');
    }

    public function edit(User $user)
    {
        $user->load('roles:id,name');

        return Inertia::render('Admin/Users/Edit', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'telefono' => $user->telefono,
                'roles' => $user->getRoleNames()->values(),
                'is_protected_admin' => $this->isProtectedAdmin($user),
            ],
            'roles' => Role::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();

        if ($this->isProtectedAdmin($user)) {
            $roles = $data['roles'] ?? [];
            if (!in_array('Admin', $roles, true)) {
                return back()->with('error', 'No se puede quitar el rol admin a este usuario.');
            }
        }

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->telefono = $data['telefono'] ?? $user->telefono;

        if (!empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();
        $user->syncRoles($data['roles'] ?? []);

        AuditLogger::log('usuarios.actualizar', $user, null, [
            'name' => $user->name,
            'email' => $user->email,
            'roles' => $data['roles'] ?? [],
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    public function resetPassword(Request $request, User $user)
    {
        $data = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->update(['password' => Hash::make($data['password'])]);

        AuditLogger::log('usuarios.reset_password', $user, null, [
            'user_id' => $user->id,
            'email' => $user->email,
            'reset_por' => $request->user()->name,
        ]);

        return back()->with('success', "Contrasena de {$user->name} restablecida correctamente.");
    }

    public function destroy(Request $request, User $user)
    {
        if ((int) $request->user()->id === (int) $user->id) {
            return back()->with('error', 'No puedes eliminar tu propio usuario.');
        }

        if ($this->isProtectedAdmin($user)) {
            return back()->with('error', 'El usuario administrador esta protegido y no se puede eliminar.');
        }

        $userId = $user->id;
        $userName = $user->name;
        $userEmail = $user->email;

        $user->delete();

        AuditLogger::log('usuarios.eliminar', null, null, [
            'user_id' => $userId,
            'name' => $userName,
            'email' => $userEmail,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Usuario eliminado correctamente.');
    }
}
