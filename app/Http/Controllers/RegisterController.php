<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Traits\ApiResponse;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    use ApiResponse;

    public function showRegistrationForm()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        //validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'confirm-password' => 'required|string|min:8|same:password',
        ]);

        //register user
        $user = User::create([
            'nama' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return $this->apiSuccess([
            'user' => $user,
            'token' => $this->createJwt($user),
        ], 'User registered successfully');
    }

}
