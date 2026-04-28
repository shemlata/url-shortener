<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShortUrl;
use App\Models\User;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Mail\InviteMail;
use App\Models\Invite;

class ClientController extends Controller
{
    public function index()
    {
        return view('client.dashboard');
    }
    public function members(Request $request)
    {
        if ($request->ajax()) {
            $data = User::where('client_id', auth()->id())
                ->where('role', 'member');

            return DataTables::of($data)->make(true);
        }
    }

    public function report(Request $request)
    {
        $query = ShortUrl::whereHas('user', function ($q) {
            $q->where('client_id', auth()->id());
        });

        if ($request->filter == 'today') {
            $query->whereDate('created_at', today());
        }

        if ($request->filter == 'week') {
            $query->whereBetween('created_at', [now()->subDays(7), now()]);
        }




        if ($request->filter == 'month') {
            $query->whereMonth('created_at', now()->month);
        }

        return $query->get();
    }

    public function export()
    {
        $data = ShortUrl::whereHas('user', function ($q) {
            $q->where('client_id', auth()->id());
        })->get();


        $filename = "client_urls.csv";

        $handle = fopen($filename, 'w+');

        fputcsv($handle, ['Short URL', 'Long URL', 'Hits']);

        foreach ($data as $row) {
            fputcsv($handle, [
                url('/generate-code/' . $row->short_code),
                $row->long_url,
                $row->hits
            ]);
        }

        fclose($handle);

        return response()->download($filename)->deleteFileAfterSend(true);
    }

    public function urls(Request $request)
    {
        if ($request->ajax()) {

            $data = ShortUrl::whereHas('user', function ($q) {
                $q->where('client_id', auth()->id());
            });

            
            if ($request->filter == 'today') {
                $data->whereDate('created_at', today());
            }

            if ($request->filter == 'week') {
                $data->whereBetween('created_at', [now()->subDays(7), now()]);
            }

            if ($request->filter == 'month') {
                $data->whereMonth('created_at', now()->month);
            }

            return DataTables::of($data)

                ->filter(function ($query) use ($request) {

                    if ($request->has('search') && $request->search['value']) {

                        $search = $request->search['value'];

                        $query->where(function ($q) use ($search) {

                            $q->where('long_url', 'like', "%{$search}%")
                                ->orWhere('short_code', 'like', "%{$search}%")
                                ->orWhereHas('user', function ($q2) use ($search) {
                                    $q2->where('name', 'like', "%{$search}%");
                                });
                        });
                    }
                })

                ->addColumn('short_link', function ($row) {
                    $url = url('/generate-code/' . $row->short_code);

                    return '<a href="' . $url . '" target="_blank">' . $url . '</a>';
                })

                ->addColumn('user', function ($row) {
                    return $row->user->name ?? '';
                })

                ->rawColumns(['short_link'])

                ->make(true);
        }
    }

    public function invite(Request $request)
    {

        // dd($request->all());
        // User::create([
        //     'name' => $request->name,
        //     'email' => $request->email,
        //     'password' => Hash::make($request->password),
        //     'role' => 'member',
        //     'client_id' => auth()->id()
        // ]);

        // return response()->json(['status' => true]);

        $token = Str::random(40);

        $user = [
            'token' => $request->token,
            'name' => $request->name,
            'email' => $request->email,
            'role' => 'member',
            'user_id' => auth()->id(),
        ];

        Invite::create([
            'name' => $request->name,
            'email' => $request->email,
            'token' => $token,
            'role' => 'member',
            'user_id' => auth()->id(),
            'status' => 'pending',
        ]);

        $link = url('/register?token=' . $token);

        Mail::to($request->email)->send(new InviteMail($link, $user));

        return response()->json(['status' => true]);
    }
}
