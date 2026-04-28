<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Models\Invite;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(Request $request): View
    {
        $token = $request->token;

        $user = \App\Models\Invite::where('token', $token)->first();

        // dd($user);

        if (!$user) {
            abort(403);
        }

        return view('auth.register', compact('token', 'user'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $userdata = \App\Models\Invite::where('token', $request->invite_token)->first();
        
        if (!$userdata) {
            abort(403);
        }

        

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->invite_role ?? 'member',
            'client_id' => $request->invite_role ? $request->invite_user_id : '',
        ]);
        

        Invite::where('id',$request->invite_id)->update([    
            'status' => 'completed',
        ]);

        

        event(new Registered($user));

        Auth::login($user);

        if (auth()->user()->role == 'super_admin') {
            return redirect('/admin');
        }

        if (auth()->user()->role == 'client_admin') {
            return redirect('/client');
        }

        return redirect('/member');
    }
}
