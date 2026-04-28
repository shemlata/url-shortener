<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShortUrl;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $data = ShortUrl::where('user_id', auth()->id());

            
            if ($request->filter == 'today') {
                $data->whereDate('created_at', today());
            }

            if ($request->filter == 'week') {
                $data->whereBetween('created_at', [now()->subDays(7), now()]);
            }

            if ($request->filter == 'month') {
                $data->whereMonth('created_at', now()->month);
            }

            return \Yajra\DataTables\Facades\DataTables::of($data)

                ->addColumn('short_link', function ($row) {
                    $url = url('/generate-code/' . $row->short_code);

                    return '<a href="' . $url . '" target="_blank">' . $url . '</a>';
                })


                ->rawColumns(['short_link'])

                ->make(true);
        }

        return view('member.dashboard');
    }

    public function store(Request $request)
    {
        $code = Str::random(6);

        ShortUrl::create([
            'short_code' => $code,
            'long_url' => $request->url,
            'user_id' => auth()->id()
        ]);

        return response()->json(['status' => true]);
    }

    public function export()
    {
        $fileName = 'member_urls.csv';

        $urls = ShortUrl::where('user_id', auth()->id())->get();

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
        ];

        $callback = function () use ($urls) {

            $file = fopen('php://output', 'w');


            
            fputcsv($file, ['Short URL', 'Long URL', 'Hits']);

            foreach ($urls as $url) {

                fputcsv($file, [
                    url('/' . $url->short_code),
                    $url->long_url,
                    $url->hits ?? 0
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
