<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        return view('superadmin.admins.index', [
            'admins' => User::query()
                ->where('role', User::ROLE_ADMIN)
                ->orderBy('name')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('superadmin.admins.form', ['admin' => new User]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [], [
            'name' => 'nama',
            'email' => 'email',
            'password' => 'kata sandi',
        ]);

        $admin = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => User::ROLE_ADMIN,
        ]);

        AuditLog::record('admin.create', "Menambahkan akun admin {$admin->email}.");

        return redirect()->route('superadmin.admins.index')
            ->with('status', 'Akun admin berhasil ditambahkan.');
    }

    public function edit(User $admin): View
    {
        $this->ensureAdmin($admin);

        return view('superadmin.admins.form', compact('admin'));
    }

    public function update(Request $request, User $admin): RedirectResponse
    {
        $this->ensureAdmin($admin);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($admin->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [], [
            'name' => 'nama',
            'email' => 'email',
            'password' => 'kata sandi',
        ]);

        $admin->fill([
            'name' => $data['name'],
            'email' => $data['email'],
        ]);

        if (! empty($data['password'])) {
            $admin->password = $data['password'];
        }

        $admin->save();

        AuditLog::record('admin.update', "Memperbarui akun admin {$admin->email}.");

        return redirect()->route('superadmin.admins.index')
            ->with('status', 'Akun admin berhasil diperbarui.');
    }

    public function destroy(Request $request, User $admin): RedirectResponse
    {
        $this->ensureAdmin($admin);

        if ($request->user()->is($admin)) {
            return back()->withErrors(['admin' => 'Anda tidak dapat menghapus akun sendiri.']);
        }

        $email = $admin->email;
        $admin->delete();

        AuditLog::record('admin.delete', "Menghapus akun admin {$email}.");

        return redirect()->route('superadmin.admins.index')
            ->with('status', 'Akun admin berhasil dihapus.');
    }

    public function resetPassword(User $admin): RedirectResponse
    {
        $this->ensureAdmin($admin);

        $admin->password = '123456';
        $admin->save();

        AuditLog::record('admin.reset_password', "Mereset kata sandi akun admin {$admin->email} ke kata sandi default.");

        return back()->with('status', "Kata sandi admin {$admin->email} berhasil direset menjadi 123456.");
    }

    private function ensureAdmin(User $user): void
    {
        abort_unless($user->role === User::ROLE_ADMIN, 404);
    }
}
