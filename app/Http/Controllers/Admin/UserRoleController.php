<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserRoleController extends Controller
{
    // Menampilkan semua user
    public function index()
    {
        $users = User::latest()->get();

        return view('dashboard.users.index', compact('users'));
    }

    // Mengupdate Role User
    public function updateRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|in:admin,user',
        ]);

        $user = User::findOrFail($id);
        if ($user->id == Auth::id()) {
            return back()->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
        }

        $user->role = $request->role;
        $user->save();

        return back()->with('success', "Role user {$user->nama} berhasil diubah menjadi {$user->role}.");
    }
}
