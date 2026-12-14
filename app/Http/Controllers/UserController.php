<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(10);
        return view('admin.manajemen-user.index', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', Rules\Password::defaults()],
            'role'     => ['required', 'in:superadmin,supplier,keuangan,aslap'],
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return redirect()->back()->with('success', 'User berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Proteksi 1: Mencegah menghapus akun sendiri
        if (auth()->id() === $user->id) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        // Proteksi 2: Mencegah menghapus user yang ber-role Superadmin
        if (strtolower($user->role) === 'superadmin') {
            return redirect()->back()->with('error', 'Akun dengan role Superadmin tidak dapat dihapus!');
        }

        // Simpan data user untuk fitur restore
        $deletedData = [
            'id'   => $user->id,
            'name' => $user->name,
        ];

        $user->delete();

        return redirect()->back()->with('deleted_user', $deletedData);
    }
    public function restore($id)
    {
        // Jika memakai SoftDeletes
        User::withTrashed()->findOrFail($id)->restore();

        return redirect()->back()->with('success', 'Akun admin berhasil dipulihkan!');
    }
}