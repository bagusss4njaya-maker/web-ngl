<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Confession;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $totalUsers = User::where('role', 'user')->count();
        $totalConfessions = Confession::count();

        return view('admin.dashboard', compact('totalUsers', 'totalConfessions'));
    }

    public function users()
    {
        $users = User::latest()->get();
        return view('admin.users', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,user',
        ], [
            'email.unique' => 'Email ini sudah terdaftar. Jika ingin mengubah role user ini menjadi Admin, silakan edit data user tersebut di tabel.',
            'password.min' => 'Password minimal 6 karakter.'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
        ]);

        return back()->with('success', 'User berhasil ditambahkan');
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:admin,user',
        ], [
            'email.unique' => 'Email ini sudah digunakan oleh pengguna lain.'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:6']);
            $data['password'] = bcrypt($request->password);
        }

        $user->update($data);

        return back()->with('success', 'User berhasil diperbarui');
    }

    public function destroyUser($id)
    {
        $user = User::findOrFail($id);
        
        if (auth()->id() == $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $user->delete();
        return back()->with('success', 'User berhasil dihapus');
    }

    public function confessions()
    {
        $confessions = Confession::latest()->get();
        return view('admin.confessions', compact('confessions'));
    }

    public function destroyConfession($id)
    {
        Confession::findOrFail($id)->delete();
        return back()->with('success', 'Confession berhasil dihapus');
    }
}
