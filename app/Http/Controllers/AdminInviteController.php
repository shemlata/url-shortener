<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

class AdminInviteController extends Controller
{
    public function invite(Request $request)
    {
        $admin = auth()->user();

        if ($admin->role !== 'admin') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'role'  => 'required|in:admin,member',
        ], [
            'name.required'  => 'Name is required.',
            'email.required' => 'Email address is required.',
            'email.email'    => 'Please enter a valid email address.',
            'email.unique'   => 'This email is already registered.',
            'role.required'  => 'Please select a role.',
            'role.in'        => 'Role must be Admin or Member.',
        ]);

        $token = Str::random(40);

        $user = User::create([
            'name'         => $request->name,
            'email'        => $request->email,
            'password'     => bcrypt('temp123'),
            'role'         => $request->role,
            'company_id'   => $admin->company_id,
            'invite_token' => $token,
            'is_active'    => false
        ]);

        $link = url('/set-password/' . $token);

        Mail::html("You are invited. Set your password: <a href='{$link}'>{$link}</a>", function ($msg) use ($user) {
            $msg->to($user->email)->subject('Invitation');
        });

        return response()->json(['success' => 'Invitation sent to ' . $user->email]);
    }
}