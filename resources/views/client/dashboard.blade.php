<!DOCTYPE html>
<html>

<head>

    <title>Client Dashboard</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

</head>

<body class="bg-light">

    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center bg-white shadow-sm p-3 rounded">

            <div>
                <h4 class="mb-0 fw-bold">Client Admin Dashboard</h4>
                <small class="text-muted">Manage your team & URLs</small>
            </div>

            <div class="d-flex align-items-center gap-3">

                <div class="text-end">
                    <div class="fw-semibold">Name:  {{ auth()->user()->name }}</div>
                    <small class="text-muted">{{ auth()->user()->email }}</small>
                </div>

                <form method="POST" action="/logout">
                    @csrf
                    <button class="btn btn-danger btn-sm">
                        Logout
                    </button>
                </form>

            </div>
        </div>

        <div class="card p-3 shadow-sm">
            <h5>Invite Member</h5>

            <form id="inviteForm">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                <input name="name" class="form-control mb-2" placeholder="Name" required>
                <input name="email" class="form-control mb-2" placeholder="Email" required>

                <button class="btn btn-primary">Invite</button>
            </form>
        </div>

        <div class="card p-3 mt-4 shadow-sm">
            <h5>Team Members</h5>

            <table id="membersTable" class="table table-bordered">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                    </tr>
                </thead>
            </table>
        </div>


        <div class="card p-3 mt-4 shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
                <h5>Generated URLs</h5>

                <a href="/client/export" class="btn btn-success">
                    Download CSV
                </a>

                <select id="filter" class="form-select w-auto">
                    <option value="">All</option>
                    <option value="today">Today</option>
                    <option value="week">Last 7 Days</option>
                    <option value="month">This Month</option>
                </select>
            </div>

            <table id="urlsTable" class="table table-bordered mt-3">
                <thead>
                    <tr>
                        <th>Short URL</th>
                        <th>Long URL</th>
                        <th>User</th>
                        <th>Hits</th>
                    </tr>
                </thead>
            </table>
        </div>

    </div>


    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        $('#membersTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/client/members',
            columns: [{
                    data: 'name'
                },
                {
                    data: 'email'
                }
            ]
        });

        let table = $('#urlsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '/client/urls',
                data: function(d) {
                    d.filter = $('#filter').val();
                }
            },
            columns: [{
                    data: 'short_link'
                },
                {
                    data: 'long_url'
                },
                {
                    data: 'user'
                },
                {
                    data: 'hits'
                }
            ]
        });

        $('#filter').change(function() {
            table.ajax.reload();
        });

        // invite form start here
        $('#inviteForm').submit(function(e) {
            e.preventDefault();

            $.ajax({
                url: '/client/invite',
                type: 'POST',
                data: $(this).serialize(),
                success: function() {
                    alert('Member request send Successfully');
                    $('#inviteForm')[0].reset();
                    $('#membersTable').DataTable().ajax.reload();
                }
            });
        });
    </script>

</body>

</html>