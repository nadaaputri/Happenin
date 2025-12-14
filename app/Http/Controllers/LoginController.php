<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Traits\ApiResponse;

class LoginController extends Controller
{
    use ApiResponse;
    
    //Request disini adalah tipe data dari framework
     public function login(Request $request)
    {
        //validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $token = $user->createToken('auth-token')->plainTextToken;
            
            return $this->apiSuccess([
                'token' => $token,
                'user' => $user,
            ], 'Login successful');
        }

        return $this->apiError('Invalid credentials', 401);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return $this->apiSuccess(null, 'Logout successful');
    }
}

