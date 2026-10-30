<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * Menampilkan daftar pengguna.
     */
    public function index(Request $request): View
    {
        $query = User::with('roles')->latest();

        // Pencarian nama atau email
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan role
        if ($request->filled('role')) {
            $role = $request->role;

            $query->whereHas('roles', function ($q) use ($role) {
                $q->where('name', $role);
            });
        }

        $users = $query->paginate(10)->withQueryString();

        // Daftar role
        $roles = Role::where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        // Statistik pengguna
        $stats = [
            'total' => User::count(),
            'pemohon' => User::role('pemohon')->count(),
            'staff' => User::role('staff_pimpinan')->count(),
            'pimpinan' => User::role('pimpinan')->count(),
            'superadmin' => User::role('superadmin')->count(),
        ];

        return view(
            'superadmin.user.index',
            compact('users', 'roles', 'stats')
        );
    }

    /**
     * Menampilkan form tambah pengguna.
     */
    public function create(): View
    {
        $roles = Role::where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        return view('superadmin.user.create', compact('roles'));
    }

    /**
     * Menyimpan pengguna baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

            'role' => [
                'required',
                Rule::exists('roles', 'name')
                    ->where('guard_name', 'web'),
            ],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            $user->assignRole($validated['role']);
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit pengguna.
     */
    public function edit(User $user): View
    {
        $user->load('roles');

        $roles = Role::where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        return view(
            'superadmin.user.edit',
            compact('user', 'roles')
        );
    }

    /**
     * Memperbarui data pengguna.
     */
    public function update(
        Request $request,
        User $user
    ): RedirectResponse {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],

            'role' => [
                'required',
                Rule::exists('roles', 'name')
                    ->where('guard_name', 'web'),
            ],
        ]);

        // Mencegah perubahan role Superadmin terakhir.
        if (
            $user->hasRole('superadmin') &&
            $validated['role'] !== 'superadmin' &&
            User::role('superadmin')->count() <= 1
        ) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Role Superadmin terakhir tidak dapat diubah.'
                );
        }

        DB::transaction(function () use ($validated, $user) {
            $data = [
                'name' => $validated['name'],
                'email' => $validated['email'],
            ];

            // Password hanya diperbarui jika diisi.
            if (!empty($validated['password'])) {
                $data['password'] = Hash::make(
                    $validated['password']
                );
            }

            $user->update($data);

            // Mengganti role pengguna.
            $user->syncRoles([$validated['role']]);
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Menghapus pengguna.
     */
    public function destroy(User $user): RedirectResponse
    {
        $currentUser = auth()->user();

        // Mencegah penghapusan akun sendiri.
        if ($currentUser->id === $user->id) {
            return back()->with(
                'error',
                'Anda tidak dapat menghapus akun sendiri.'
            );
        }

        // Mencegah penghapusan Superadmin terakhir.
        if (
            $user->hasRole('superadmin') &&
            User::role('superadmin')->count() <= 1
        ) {
            return back()->with(
                'error',
                'Superadmin terakhir tidak dapat dihapus.'
            );
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
