<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShortUrl;
use Illuminate\Support\Str;

class UrlController extends Controller
{
    public function store(Request $request){
        $code = Str::random(6);

        ShortUrl::create([
            'short_code'=>$code,
            'long_url'=>$request->url,
            'user_id'=>auth()->id()
        ]);

        return response()->json([ 'short_url' => url('/generate-code/'.$code),'status'=>true]);
    }

    public function redirect($code){
        $url = ShortUrl::where('short_code',$code)->firstOrFail();
        $url->increment('hits');

        return redirect($url->long_url);
    }
}
