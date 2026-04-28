<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ShortUrl;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;
use App\Mail\ClientInviteMail;
use App\Models\Invite;
use Illuminate\Support\Facades\Mail;

class SuperAdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    public function stats()
    {
        return response()->json([
            'clients' => User::where('role', 'client_admin')->count(),
            'urls' => ShortUrl::count(),
            'clicks' => ShortUrl::sum('hits')
        ]);
    }

    
    public function clients(Request $request)
    {
        if ($request->ajax()) {
            $data = User::where('role', 'client_admin');
            return DataTables::of($data)->make(true);
        }
    }

    public function storeClient(Request $request)
    {
        // User::create([
        //     'name' => $request->name,
        //     'email' => $request->email,
        //     'password' => Hash::make($request->password),
        //     'role' => 'client_admin'
        // ]);

        
        $token = Str::random(40);

        $user = [
            'token' => $request->token,
            'name' => $request->name,
            'email' => $request->email,
            'role' => 'client_admin',
            'user_id' => auth()->id(),
        ];

        Invite::create([
            'name' => $request->name,
            'email' => $request->email,
            'token' => $token,
            'user_id' => auth()->id(),
            'role' => 'client_admin',
            'status' => 'pending',
        ]);

        $link = url('/register?token=' . $token);

        Mail::to($request->email)->send(new ClientInviteMail($link, $user));

        return response()->json(['status' => true]);
    }

    public function urls(Request $request)
    {
        if ($request->ajax()) {

            $data = ShortUrl::with('user');

            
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

    public function report(Request $request)
    {
        $query = ShortUrl::query();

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
        $data = ShortUrl::all();

        $file = fopen('report.csv', 'w');
        fputcsv($file, ['Short URL', 'Long URL', 'Hits']);

        foreach ($data as $d) {
            fputcsv($file, [$d->short_code, $d->long_url, $d->hits]);
        }

        fclose($file);

        return response()->download('report.csv');
    }
}
