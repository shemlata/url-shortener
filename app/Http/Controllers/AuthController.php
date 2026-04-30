<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function showForm($token)
    {
        return view('auth.set-password', compact('token'));
    }

    public function savePassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::where('invite_token', $request->token)->firstOrFail();

        $user->password = bcrypt($request->password);
        $user->invite_token = null;
        $user->is_active = true;
        $user->save();

        return redirect('/login')->with('success', 'Password set successfully. Please login.');
    }
}