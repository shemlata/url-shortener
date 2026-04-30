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

        if (!in_array($request->role, ['admin', 'member'])) {
            return response()->json(['error' => 'Invalid role'], 400);
        }

        $token = Str::random(40);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt('temp123'),
            'role' => $request->role,
            'company_id' => $admin->company_id,
            'invite_token' => $token,
            'is_active' => false
        ]);

        $link = url('/set-password/' . $token);

        Mail::html("You are invited. Set your password: <a href='{$link}'>{$link}</a>", function ($msg) use ($user) {
            $msg->to($user->email)->subject('Invitation');
        });

        return response()->json(['success' => 'Invitation sent']);
    }
}