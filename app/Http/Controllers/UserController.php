<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Repositories\UserRepository;
use App\Services\UserService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        protected UserRepository $userRepository,
        protected UserService $userService
    ) {}

    /**
     * Menampilkan daftar pengguna.
     */
    public function index(Request $request): View
    {
        $users = $this->userRepository->getAll(
            $request->only(['search', 'role'])
        );

        $roles = $this->userRepository->getRoles();

        $stats = $this->userRepository->getStatistics();

        return view('superadmin.user.index', compact(
            'users',
            'roles',
            'stats'
        ));
    }

    /**
     * Menampilkan form tambah pengguna.
     */
    public function create(): View
    {
        $roles = $this->userRepository->getRoles();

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

        $this->userService->createUser($validated);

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

        $roles = $this->userRepository->getRoles();

        return view('superadmin.user.edit', compact(
            'user',
            'roles'
        ));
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

        $this->userService->updateUser($user, $validated);

        return redirect()
            ->route('users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Menghapus pengguna.
     */
    public function destroy(User $user): RedirectResponse
{
    $this->userService->deleteUser(
        $user,
        Auth::user()
    );

    return redirect()
        ->route('users.index')
        ->with('success', 'Pengguna berhasil dihapus.');
}

    /** Mengaktifkan atau menonaktifkan akun pengguna. */
    public function toggleStatus(User $user): RedirectResponse
    {
        $this->userService->toggleStatus($user, Auth::user());

        return redirect()
            ->route('users.index')
            ->with('success', $user->is_active
                ? 'Pengguna berhasil diaktifkan.'
                : 'Pengguna berhasil dinonaktifkan.');
    }
}
