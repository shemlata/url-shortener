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
                <h4 class="mb-0 fw-bold">Client Member Dashboard</h4>
                <small class="text-muted">Manage your team & URLs</small>
            </div>

            <div class="d-flex align-items-center gap-3">

                <div class="text-end">
                    <div class="fw-semibold">Name: {{ auth()->user()->name }}</div>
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
            <h5> Generate Short URL</h5>

            <form id="urlForm">
                <input name="url" class="form-control mb-2" placeholder="Enter Long URL">
                <button class="btn btn-primary">Generate</button>
            </form>

            <div id="result" class="mt-3"></div>
        </div>

        <div class="card p-3 mt-4 shadow-sm">

            <div class="d-flex justify-content-between align-items-center">
                <h5>Generated URLs</h5>

                <a href="/member/export" class="btn btn-success">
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
                        <th>Hits</th>
                    </tr>
                </thead>
            </table>

        </div>

    </div>

    <script>
        $('#urlForm').submit(function(e) {
            e.preventDefault();

            $.ajax({
                url: '/generate-url',
                type: 'POST',
                data: $(this).serialize(),
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(res) {
                    $('#result').html(`
                <b>Short URL:</b> 
                <a href="${res.short_url}" target="_blank">${res.short_url}</a>
            `);
                }
            });
        });

        // url code strt 

        let table = $('#urlsTable').DataTable({
            processing: true,
            serverSide: true,

            ajax: {
                url: '/member',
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
                    data: 'hits'
                }
            ]
        });

        // url code end here 




       
        $('#filter').change(function() {
            table.ajax.reload();
        });
    </script>

</body>

</html>