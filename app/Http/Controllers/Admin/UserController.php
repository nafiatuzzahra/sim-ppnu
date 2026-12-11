<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::with('santri')->orderBy('name');

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%")
                  ->orWhere('no_hp', 'like', "%{$q}%");
            });
        }

        $users = $query->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        // Santri yang belum punya user_id
        $santriTersedia = Santri::whereNull('user_id')->orderBy('nama')->get();

        return view('admin.users.create', compact('santriTersedia'));
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['aktif'] = $request->has('aktif');

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'no_hp' => $validated['no_hp'] ?? null,
            'aktif' => $validated['aktif'],
        ]);

        // Jika menghubungkan langsung ke data santri
        if (! empty($validated['santri_id']) && $validated['role'] === 'santri') {
            Santri::where('id', $validated['santri_id'])->update(['user_id' => $user->id]);
        }

        return redirect()->route('admin.users.index')
            ->with('success', "Akun pengguna [{$user->name}] berhasil dibuat.");
    }

    public function edit(User $user): View
    {
        $santriTersedia = Santri::whereNull('user_id')
            ->orWhere('user_id', $user->id)
            ->orderBy('nama')
            ->get();

        return view('admin.users.edit', compact('user', 'santriTersedia'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();
        $validated['aktif'] = $request->has('aktif');

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'no_hp' => $validated['no_hp'] ?? null,
            'aktif' => $validated['aktif'],
        ]);

        // Sinkronisasi data santri
        if ($user->role === 'santri') {
            // Lepaskan tautan santri lama
            Santri::where('user_id', $user->id)->update(['user_id' => null]);

            if (! empty($validated['santri_id'])) {
                Santri::where('id', $validated['santri_id'])->update(['user_id' => $user->id]);
            }
        }

        return redirect()->route('admin.users.index')
            ->with('success', "Data pengguna [{$user->name}] berhasil diperbarui.");
    }

    public function resetPassword(ResetPasswordRequest $request, User $user): RedirectResponse
    {
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Kata sandi untuk pengguna [{$user->name}] berhasil direset.");
    }

    public function destroy(User $user): RedirectResponse
    {
        if (auth()->id() === $user->id) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri saat sedang login.');
        }

        // Lepas relasi santri
        if ($user->santri) {
            $user->santri->update(['user_id' => null]);
        }

        $nama = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "Akun pengguna [{$nama}] berhasil dihapus.");
    }
}

