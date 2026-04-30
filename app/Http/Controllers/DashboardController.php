<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use App\Models\Company;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        if ($user->role == 'superadmin') {
            if ($request->ajax()) {
                if ($request->has('table') && $request->table == 'clients') {
                    $companies = Company::query()
                        ->select('companies.*')
                        ->with(['users' => function ($query) {
                        $query->where('role', 'admin')->limit(1);
                    }])
                        ->withCount(['users', 'shortUrls'])
                        ->withSum('shortUrls as total_hits', 'hits');

                    return DataTables::of($companies)
                        ->filter(function ($query) use ($request) {
                        if ($request->has('search') && !empty($request->search['value'])) {
                            $search = $request->search['value'];
                            $query->where(function ($q) use ($search) {
                                        $q->where('companies.name', 'like', "%{$search}%")
                                            ->orWhereHas('users', function ($uq) use ($search) {
                                    $uq->where('role', 'admin');
                                    if (str_contains(strtolower($search), 'inactive')) {
                                        $uq->where('is_active', false);
                                    }
                                    elseif (str_contains(strtolower($search), 'active')) {
                                        $uq->where('is_active', true);
                                    }
                                }
                                );
                            }
                            );
                        }
                    }, true)
                        ->addColumn('status', function ($company) {
                        $admin = $company->users->first();
                        if ($admin) {
                            return $admin->is_active ? '<span style="color:green; font-weight:bold;">Active</span>' : '<span style="color:orange; font-weight:bold;">InActive</span>';
                        }
                        return '<span style="color:red; font-weight:bold;">No Admin</span>';
                    })
                        ->addColumn('total_hits', function ($company) {
                        return $company->total_hits ?? 0;
                    })
                        ->rawColumns(['status'])
                        ->make(true);
                }

                $urlsQuery = ShortUrl::with(['user', 'company'])->select('short_urls.*');

                if ($request->has('date_filter') && $request->date_filter != '') {
                    $filter = $request->date_filter;
                    if ($filter == 'today') {
                        $urlsQuery->whereDate('created_at', \Carbon\Carbon::today());
                    }
                    elseif ($filter == 'last_week') {
                        $urlsQuery->whereBetween('created_at', [\Carbon\Carbon::now()->subWeek()->startOfWeek(), \Carbon\Carbon::now()->subWeek()->endOfWeek()]);
                    }
                    elseif ($filter == 'this_month') {
                        $urlsQuery->whereMonth('created_at', \Carbon\Carbon::now()->month)->whereYear('created_at', \Carbon\Carbon::now()->year);
                    }
                    elseif ($filter == 'last_month') {
                        $urlsQuery->whereMonth('created_at', \Carbon\Carbon::now()->subMonth()->month)->whereYear('created_at', \Carbon\Carbon::now()->subMonth()->year);
                    }
                }

                return DataTables::of($urlsQuery)
                    ->filter(function ($query) use ($request) {
                    if ($request->has('search') && !empty($request->search['value'])) {
                        $search = $request->search['value'];
                        $query->where(function ($q) use ($search) {
                                    $q->where('short_urls.original_url', 'like', "%{$search}%")
                                        ->orWhere('short_urls.code', 'like', "%{$search}%")
                                        ->orWhereHas('company', function ($c) use ($search) {
                                $c->where('name', 'like', "%{$search}%");
                            }
                            )
                                ->orWhereHas('user', function ($u) use ($search) {
                                $u->where('name', 'like', "%{$search}%");
                            }
                            );
                        }
                        );
                    }
                }, true)
                    ->addColumn('short_url', function ($url) {
                    $link = url('/r/' . $url->code);
                    return '<a href="' . $link . '" target="_blank">' . $link . '</a>';
                })
                    ->addColumn('user_name', function ($url) {
                    return $url->user->name ?? '';
                })
                    ->addColumn('company_name', function ($url) {
                    return $url->company->name ?? '';
                })
                    ->addColumn('created_on', function ($url) {
                    return $url->created_at->format('d M \'y');
                })
                    ->rawColumns(['short_url'])
                    ->make(true);
            }
            return view('superadmin.dashboard');
        }

        if ($user->role == 'admin') {
            if ($request->ajax()) {
                if ($request->has('table') && $request->table == 'members') {
                    $members = \App\Models\User::query()
                        ->select('users.*')
                        ->where('company_id', $user->company_id)
                        ->where('id', '!=', $user->id);

                    return DataTables::of($members)
                        ->filter(function ($query) use ($request) {
                        if ($request->has('search') && !empty($request->search['value'])) {
                            $search = $request->search['value'];
                            $query->where(function ($q) use ($search) {
                                        $q->where('users.name', 'like', "%{$search}%")
                                            ->orWhere('users.email', 'like', "%{$search}%");

                                        if (str_contains(strtolower($search), 'inactive')) {
                                            $q->orWhere('is_active', false);
                                        }
                                        elseif (str_contains(strtolower($search), 'active')) {
                                            $q->orWhere('is_active', true);
                                        }
                                    }
                                    );
                                }
                            }, true)
                        ->addColumn('status', function ($member) {
                        return $member->is_active
                            ? '<span style="color:green; font-weight:bold;">Active</span>'
                            : '<span style="color:orange; font-weight:bold;">InActive</span>';
                    })
                        ->rawColumns(['status'])
                        ->make(true);
                }

                $urlsQuery = ShortUrl::where('company_id', $user->company_id)
                    ->with('user')
                    ->select('short_urls.*');

                if ($request->has('date_filter') && $request->date_filter != '') {
                    $filter = $request->date_filter;
                    if ($filter == 'today') {
                        $urlsQuery->whereDate('created_at', \Carbon\Carbon::today());
                    }
                    elseif ($filter == 'last_week') {
                        $urlsQuery->whereBetween('created_at', [\Carbon\Carbon::now()->subWeek()->startOfWeek(), \Carbon\Carbon::now()->subWeek()->endOfWeek()]);
                    }
                    elseif ($filter == 'this_month') {
                        $urlsQuery->whereMonth('created_at', \Carbon\Carbon::now()->month)->whereYear('created_at', \Carbon\Carbon::now()->year);
                    }
                    elseif ($filter == 'last_month') {
                        $urlsQuery->whereMonth('created_at', \Carbon\Carbon::now()->subMonth()->month)->whereYear('created_at', \Carbon\Carbon::now()->subMonth()->year);
                    }
                }

                return DataTables::of($urlsQuery)
                    ->filter(function ($query) use ($request) {
                    if ($request->has('search') && !empty($request->search['value'])) {
                        $search = $request->search['value'];
                        $query->where(function ($q) use ($search) {
                                    $q->where('short_urls.original_url', 'like', "%{$search}%")
                                        ->orWhere('short_urls.code', 'like', "%{$search}%")
                                        ->orWhereHas('user', function ($u) use ($search) {
                                $u->where('name', 'like', "%{$search}%");
                            }
                            );
                        }
                        );
                    }
                }, true)
                    ->addColumn('short_url', function ($url) {
                    $link = url('/r/' . $url->code);
                    return '<a href="' . $link . '" target="_blank">' . $link . '</a>';
                })
                    ->addColumn('user_name', function ($url) {
                    return $url->user->name ?? '';
                })
                    ->rawColumns(['short_url'])
                    ->make(true);
            }

            return view('admin.dashboard');
        }

        if ($user->role == 'member') {
            if ($request->ajax()) {
                $urlsQuery = ShortUrl::where('user_id', $user->id);

                if ($request->has('date_filter') && $request->date_filter != '') {
                    $filter = $request->date_filter;
                    if ($filter == 'today') {
                        $urlsQuery->whereDate('created_at', \Carbon\Carbon::today());
                    }
                    elseif ($filter == 'last_week') {
                        $urlsQuery->whereBetween('created_at', [\Carbon\Carbon::now()->subWeek()->startOfWeek(), \Carbon\Carbon::now()->subWeek()->endOfWeek()]);
                    }
                    elseif ($filter == 'this_month') {
                        $urlsQuery->whereMonth('created_at', \Carbon\Carbon::now()->month)->whereYear('created_at', \Carbon\Carbon::now()->year);
                    }
                    elseif ($filter == 'last_month') {
                        $urlsQuery->whereMonth('created_at', \Carbon\Carbon::now()->subMonth()->month)->whereYear('created_at', \Carbon\Carbon::now()->subMonth()->year);
                    }
                }

                return DataTables::of($urlsQuery)
                    ->filter(function ($query) use ($request) {
                    if ($request->has('search') && !empty($request->search['value'])) {
                        $search = $request->search['value'];
                        $query->where(function ($q) use ($search) {
                                    $q->where('short_urls.original_url', 'like', "%{$search}%")
                                        ->orWhere('short_urls.code', 'like', "%{$search}%");
                                }
                                );
                            }
                        }, true)
                    ->addColumn('short_url', function ($url) {
                    $link = url('/r/' . $url->code);
                    return '<a href="' . $link . '" target="_blank">' . $link . '</a>';
                })
                    ->rawColumns(['short_url'])
                    ->make(true);
            }
            return view('member.dashboard');
        }

        abort(403);
    }
}
