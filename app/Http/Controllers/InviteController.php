<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Company;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

class InviteController extends Controller
{
    public function invite(Request $request)
    {
        $request->validate([
            'company_name' => 'required',
            'email' => 'required|email'
        ]);

        $user = auth()->user();

        if ($user->role !== 'superadmin') {
            return response()->json(['error' => 'Only SuperAdmin allowed'], 403);
        }

        $company = Company::create([
            'name' => $request->company_name
        ]);

        $token = Str::random(40);

        $admin = User::create([
            'name' => 'Admin',
            'email' => $request->email,
            'password' => bcrypt('temp123'),
            'role' => 'admin',
            'company_id' => $company->id,
            'invite_token' => $token,
            'is_active' => false
        ]);

        $link = url('/set-password/' . $token);

        Mail::html("You are invited. Set your password: <a href='{$link}'>{$link}</a>", function ($msg) use ($admin) {
            $msg->to($admin->email)->subject('Invitation');
        });

        return response()->json(['success' => 'Invitation sent']);
    }
}