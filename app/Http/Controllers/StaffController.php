<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/**
 * Kelola akun Admin / Operator. Hanya Admin (route diproteksi can:manage-staff).
 */
class StaffController extends Controller
{
    public function index()
    {
        $staff = User::orderBy('role')->orderBy('name')->get();

        return view('staff.index', compact('staff'));
    }

    public function create()
    {
        return view('staff.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'min:8', 'confirmed'],
            'role' => ['required', 'in:admin,operator'],
        ]);

        $user = new User();
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->password = Hash::make($data['password']);
        $user->role = $data['role'];
        $user->email_verified_at = now();
        $user->save();

        return to_route('staff.index')->with('success', 'Akun staff berhasil ditambahkan.');
    }

    public function edit(User $staff)
    {
        return view('staff.edit', compact('staff'));
    }

    public function update(Request $request, User $staff)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($staff)],
            'password' => ['nullable', 'min:8', 'confirmed'],
            'role' => ['required', 'in:admin,operator'],
        ]);

        if ($staff->id === auth()->id() && $data['role'] !== 'admin') {
            return back()
                ->withErrors(['role' => 'Anda tidak bisa menurunkan role akun Anda sendiri.'])
                ->withInput();
        }

        $staff->name = $data['name'];
        $staff->email = $data['email'];
        $staff->role = $data['role'];

        if (! empty($data['password'])) {
            $staff->password = Hash::make($data['password']);
        }

        $staff->save();

        return to_route('staff.index')->with('success', 'Akun staff berhasil diperbarui.');
    }

    public function destroy(User $staff)
    {
        if ($staff->id === auth()->id()) {
            return back()->withErrors(['staff' => 'Anda tidak bisa menghapus akun Anda sendiri.']);
        }

        $staff->delete();

        return to_route('staff.index')->with('success', 'Akun staff berhasil dihapus.');
    }
}
