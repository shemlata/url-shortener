<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShortUrl;
use Illuminate\Support\Str;

class ShortUrlController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role == 'superadmin') {
            $urls = ShortUrl::all();
        }

        if ($user->role == 'admin') {
            $urls = ShortUrl::where('company_id', $user->company_id)->get();
        }

        if ($user->role == 'member') {
            $urls = ShortUrl::where('user_id', $user->id)->get();
        }

        return view('dashboard', compact('urls'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        if (!in_array($user->role, ['admin', 'member'])) {
            return response()->json(['error' => 'Not allowed'], 403);
        }

        $request->validate([
            'original_url' => 'required|url'
        ]);

        $code = Str::random(6);

        ShortUrl::create([
            'original_url' => $request->original_url,
            'code' => $code,
            'user_id' => $user->id,
            'company_id' => $user->company_id
        ]);

        return response()->json(['success' => 'Short URL created']);
    }
}
