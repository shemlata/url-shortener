<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Inter', sans-serif;
        background-color: #f4f7f6;
        color: #333;
        margin: 0;
        padding: 40px 0;
    }
    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    }
    h2, h3 {
        color: #111;
        margin-top: 0;
    }
    .header-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 2px solid #eee;
        padding-bottom: 20px;
        margin-bottom: 30px;
    }
    .btn {
        padding: 10px 16px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
        transition: all 0.2s;
    }
    .btn-danger {
        background-color: #ef4444;
        color: white;
    }
    .btn-danger:hover {
        background-color: #dc2626;
    }
    .btn-primary {
        background-color: #3b82f6;
        color: white;
    }
    .btn-primary:hover {
        background-color: #2563eb;
    }
    .section-card {
        background: #fafafa;
        border: 1px solid #eaeaea;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 30px;
    }
    input[type="text"], input#long_url, input#name, input#email, select {
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-family: 'Inter', sans-serif;
        margin-right: 10px;
        min-width: 200px;
    }
    table.dataTable {
        border-collapse: collapse !important;
        width: 100% !important;
    }
    table.dataTable thead th {
        background: #f8fafc;
        border-bottom: 2px solid #e2e8f0;
        color: #475569;
        font-weight: 600;
    }
    table.dataTable tbody td {
        border-bottom: 1px solid #e2e8f0;
        padding: 12px 10px;
        max-width: 300px;
        word-break: break-word;
        white-space: normal;
    }
    .dt-buttons .dt-button {
        background: #10b981 !important;
        color: white !important;
        border: none !important;
        border-radius: 6px !important;
        font-weight: 500 !important;
        padding: 6px 12px !important;
    }
    .alert {
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 15px;
        font-weight: 500;
    }
    .alert-success {
        background-color: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }
    .alert-danger {
        background-color: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }
    .user-profile {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .user-info {
        text-align: right;
    }
    .user-name {
        font-weight: 700;
        color: #111;
        display: block;
    }
    .user-role {
        font-size: 12px;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
</style>

<div class="container">
    <div class="header-row">
        <div>
            <h2 style="margin-bottom: 5px;">Client Admin Dashboard</h2>
        </div>
        <div class="user-profile">
            <div class="user-info">
                <span class="user-name">{{ auth()->user()->name }}</span>
                <span class="user-role">{{ auth()->user()->role }} | {{ auth()->user()->email }}</span>
            </div>
            <form method="POST" action="/logout">
                @csrf
                <button class="btn btn-danger">Logout</button>
            </form>
        </div>
    </div>

    <div class="section-card">
        <h3>Generate Short URL</h3>
        <div id="urlMessage"></div>
        <div style="display: flex; align-items: center;">
            <input id="long_url" placeholder="Enter URL e.g., https://example.com" style="width: 400px;">
            <button id="generateBtn" class="btn btn-primary">Generate</button>
        </div>
    </div>

    <div class="section-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h3 style="margin: 0;">Generated URLs (My Company)</h3>
            <div>
                <select id="dateFilter">
                    <option value="">All Time</option>
                    <option value="today">Today</option>
                    <option value="last_week">Last Week</option>
                    <option value="this_month">This Month</option>
                    <option value="last_month">Last Month</option>
                </select>
            </div>
        </div>

        <table id="urlsTable" class="display" style="width:100%">
            <thead>
                <tr>
                    <th>Short URL</th>
                    <th>Original URL</th>
                    <th>Hits</th>
                    <th>User</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>

    <div class="section-card">
        <h3 style="margin-top: 0;">Team Members</h3>
        <table id="membersTable" class="display" style="width:100%">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>

    <div class="section-card">
        <h3 style="margin-top: 0;">Invite New User</h3>
        <div id="inviteMessage"></div>
        <div style="display: flex; align-items: center;">
            <input id="name" placeholder="Name">
            <input id="email" placeholder="Email">
            <select id="role">
                <option value="admin">Admin</option>
                <option value="member">Member</option>
            </select>
            <button id="inviteBtn" class="btn btn-primary">Send Invitation</button>
        </div>
    </div>
</div>

<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>

<script>
    $(document).ready(function() {
        var urlsTable = $('#urlsTable').DataTable({
            processing: true,
            serverSide: true,
            dom: '<"top"lBf>rt<"bottom"ip><"clear">',
            buttons: [
                { extend: 'csvHtml5', text: 'Export CSV' }
            ],
            ajax: {
                url: "{{ url('/dashboard') }}",
                data: function(d) {
                    d.date_filter = $('#dateFilter').val();
                }
            },
            columns: [
                { data: 'short_url', name: 'short_url' },
                { data: 'original_url', name: 'original_url' },
                { data: 'hits', name: 'hits' },
                { data: 'user_name', name: 'user_name' }
            ]
        });

        $('#dateFilter').change(function() {
            urlsTable.ajax.reload();
        });

        var membersTable = $('#membersTable').DataTable({
            processing: true,
            serverSide: true,
            dom: '<"top"lBf>rt<"bottom"ip><"clear">',
            buttons: [
                { extend: 'csvHtml5', text: 'Export CSV' }
            ],
            ajax: {
                url: "{{ url('/dashboard') }}",
                data: function(d) {
                    d.table = 'members';
                }
            },
            columns: [
                { data: 'name', name: 'name' },
                { data: 'email', name: 'email' },
                { data: 'role', name: 'role' },
                { data: 'status', name: 'status' }
            ]
        });

        $('#generateBtn').click(function() {
            var btn = $(this);
            var originalText = btn.text();
            var messageBox = $('#urlMessage');
            
            messageBox.html('');
            btn.text('Generating...').prop('disabled', true);

            $.ajax({
                url: '/url',
                method: 'POST',
                data: {
                    original_url: $('#long_url').val(),
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(res) {
                    messageBox.html('<div class="alert alert-success">' + res.success + '</div>');
                    urlsTable.ajax.reload();
                    $('#long_url').val('');
                    
                    setTimeout(function() {
                        messageBox.fadeOut('slow', function() { $(this).html('').show(); });
                    }, 5000);
                },
                error: function(xhr) {
                    var errorMsg = 'An error occurred.';
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;
                        errorMsg = '<ul>';
                        $.each(errors, function(key, value) { errorMsg += '<li>' + value[0] + '</li>'; });
                        errorMsg += '</ul>';
                    } else if (xhr.responseJSON && xhr.responseJSON.error) {
                        errorMsg = xhr.responseJSON.error;
                    }
                    messageBox.html('<div class="alert alert-danger">' + errorMsg + '</div>');
                },
                complete: function() {
                    btn.text(originalText).prop('disabled', false);
                }
            });
        });

        $('#inviteBtn').click(function() {
            var btn = $(this);
            var originalText = btn.text();
            var messageBox = $('#inviteMessage');
            var name = $('#name').val().trim();
            var email = $('#email').val().trim();
            var role = $('#role').val();
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            messageBox.html('');
            $('#name').css('border-color', '');
            $('#email').css('border-color', '');

            var clientErrors = [];

            if (name === '') {
                clientErrors.push('Name is required.');
                $('#name').css('border-color', '#ef4444');
            }

            if (email === '') {
                clientErrors.push('Email address is required.');
                $('#email').css('border-color', '#ef4444');
            } else if (!emailRegex.test(email)) {
                clientErrors.push('Please enter a valid email address.');
                $('#email').css('border-color', '#ef4444');
            }

            if (clientErrors.length > 0) {
                var errorHtml = '<ul style="margin: 0; padding-left: 18px;">';
                clientErrors.forEach(function(msg) { errorHtml += '<li>' + msg + '</li>'; });
                errorHtml += '</ul>';
                messageBox.html('<div class="alert alert-danger">' + errorHtml + '</div>');
                return;
            }

            btn.text('Sending...').prop('disabled', true);

            $.ajax({
                url: '/admin/invite',
                method: 'POST',
                data: {
                    name: name,
                    email: email,
                    role: role,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(res) {
                    messageBox.html('<div class="alert alert-success">' + res.success + '</div>');
                    membersTable.ajax.reload();
                    $('#name').val('');
                    $('#email').val('');

                    setTimeout(function() {
                        messageBox.fadeOut('slow', function() { $(this).html('').show(); });
                    }, 5000);
                },
                error: function(xhr) {
                    var errorMsg = 'An error occurred.';
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;
                        errorMsg = '<ul style="margin: 0; padding-left: 18px;">';
                        $.each(errors, function(key, value) {
                            errorMsg += '<li>' + value[0] + '</li>';
                            if (key === 'email') $('#email').css('border-color', '#ef4444');
                            if (key === 'name') $('#name').css('border-color', '#ef4444');
                        });
                        errorMsg += '</ul>';
                    } else if (xhr.responseJSON && xhr.responseJSON.error) {
                        errorMsg = xhr.responseJSON.error;
                    }
                    messageBox.html('<div class="alert alert-danger">' + errorMsg + '</div>');
                },
                complete: function() {
                    btn.text(originalText).prop('disabled', false);
                }
            });
        });
    });
</script>