<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Pendataan Tugas Trainee</title>
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
        }

        body {
            background-color: #f8f9fa;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif;
        }

        .navbar {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }

        .sidebar {
            background: white;
            border-right: 1px solid #e0e0e0;
            min-height: calc(100vh - 60px);
            padding: 2rem 0;
        }

        .sidebar .nav-link {
            color: #666;
            padding: 0.75rem 1.5rem;
            border-left: 3px solid transparent;
            transition: all 0.3s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: var(--primary);
            background-color: #f8f9fa;
            border-left-color: var(--primary);
        }

        .content {
            padding: 2rem;
        }

        .card {
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-radius: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border: none;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #5568d3 0%, #6a3f8f 100%);
        }

        .table thead {
            background-color: #f8f9fa;
        }

        .badge-progress {
            background-color: #ffc107;
            color: #000;
        }

        .badge-done {
            background-color: #28a745;
        }

        .badge-late {
            background-color: #dc3545;
        }

        .badge-canceled {
            background-color: #6c757d;
        }

        .badge-confirmed {
            background-color: #20c997;
        }

        .dropdown-toggle::after {
            display: none;
        }

        .status-dropdown {
            position: absolute;
            background: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 100;
            min-width: 120px;
        }

        .status-dropdown a {
            display: block;
            padding: 0.5rem 1rem;
            color: #333;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .status-dropdown a:hover {
            background-color: #f8f9fa;
        }

        .csv-example {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            font-family: monospace;
            font-size: 0.85rem;
            margin-top: 10px;
            border-left: 3px solid var(--primary);
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.12);
        }

        .stat-card.green {
            background: linear-gradient(135deg, #d4f5dc 0%, #b8edc4 100%);
        }

        .stat-card.purple {
            background: linear-gradient(135deg, #e3d4f5 0%, #d4c4ed 100%);
        }

        .stat-card .label {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 0.75rem;
            font-weight: 500;
        }

        .stat-card .number {
            font-size: 3.5rem;
            font-weight: 700;
            color: #2d3436;
            line-height: 1;
            margin-bottom: 0.5rem;
        }

        .stat-card .description {
            font-size: 0.85rem;
            color: #888;
        }

        /* Notification Styles */
        .notification-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            animation: fadeIn 0.3s ease-in-out;
        }

        .notification-box {
            background: white;
            border-radius: 16px;
            padding: 40px 50px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 450px;
            animation: slideIn 0.4s ease-out;
        }

        .notification-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 24px;
            animation: scaleIn 0.5s ease-out 0.2s backwards;
        }

        .notification-icon svg {
            color: white;
            animation: checkmark 0.6s ease-out 0.4s backwards;
        }

        .notification-title {
            font-size: 28px;
            font-weight: 700;
            color: #1a202c;
            margin: 0 0 12px 0;
            animation: slideUp 0.4s ease-out 0.3s backwards;
        }

        .notification-message {
            font-size: 16px;
            color: #4a5568;
            margin: 0 0 30px 0;
            line-height: 1.6;
            animation: slideUp 0.4s ease-out 0.4s backwards;
        }

        .notification-button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 40px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            animation: slideUp 0.4s ease-out 0.5s backwards;
        }

        .notification-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        }

        .notification-button:active {
            transform: translateY(0);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                transform: translateY(20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes scaleIn {
            from {
                transform: scale(0);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes checkmark {
            0% {
                stroke-dasharray: 0, 100;
                stroke-dashoffset: 0;
            }
            100% {
                stroke-dasharray: 100, 100;
                stroke-dashoffset: 0;
            }
        }

        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }

        .notification-overlay.closing {
            animation: fadeOut 0.3s ease-in-out forwards;
        }

        .notification-overlay.closing .notification-box {
            animation: slideOut 0.3s ease-in forwards;
        }

        @keyframes slideOut {
            from {
                transform: translateY(0);
                opacity: 1;
            }
            to {
                transform: translateY(-50px);
                opacity: 0;
            }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    
    <nav class="navbar navbar-dark">
        <div class="container-fluid">
            <span class="navbar-brand">📋 Pendataan Tugas Trainee</span>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            
            <div class="col-md-2 sidebar">
                <nav class="nav flex-column">
                    <a href="{{ route('dashboard') }}" class="nav-link active">📊 Dashboard</a>
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('tasks.create') }}" class="nav-link">➕ Buat Task</a>
                        <a href="#" class="nav-link" data-bs-toggle="modal" data-bs-target="#filterModal">🔍 Filter</a>
                    @endif
                </nav>
            </div>

           
            <div class="col-md-10 content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Error:</strong>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Statistics Cards -->
                <div class="stats-grid">
                   
                    <div class="stat-card">
                        <div class="label">Total Tugas</div>
                        <div class="number">{{ $tasks->count() }}</div>
                        <div class="description">Semua tugas trainee</div>
                    </div>

                    
                    <div class="stat-card green">
                        <div class="label">Selesai</div>
                        <div class="number">{{ $tasks->where('status', 'Done')->count() }}</div>
                        <div class="description">Task selesai</div>
                    </div>

                    
                    <div class="stat-card purple">
                        <div class="label">Progress</div>
                        <div class="number">{{ $tasks->where('status', 'Progress')->count() }}</div>
                        <div class="description">Sedang berjalan</div>
                    </div>
                </div>

                
                <div class="card mb-4">
                    <div class="card-header bg-white border-bottom p-3">
                        <div class="row align-items-center">
                            <div class="col">
                                <h5 class="mb-0">📋 Daftar Tugas</h5>
                            </div>
                            <div class="col-auto">
                                @if(Auth::user()->isAdmin())
                                    <button class="btn btn-danger btn-sm" id="bulkDeleteBtn" style="display:none;">
                                        🗑️ Hapus Terpilih
                                    </button>
                                    <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#importModal">
                                        📥 Import
                                    </button>
                                    <a href="{{ route('tasks.export') }}" class="btn btn-info btn-sm">
                                        📤 Export
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped table-hover" id="tasksTable">
                            <thead>
                                <tr>
                                    @if(Auth::user()->isAdmin())
                                        <th><input type="checkbox" id="selectAll"></th>
                                    @endif
                                    <th>Nama Trainee</th>
                                    <th>Tugas</th>
                                    <th>Tanggal Start</th>
                                    <th>Deadline</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tasks as $task)
                                    <tr>
                                        @if(Auth::user()->isAdmin())
                                            <td>
                                                <input type="checkbox" class="task-checkbox" value="{{ $task->id }}">
                                            </td>
                                        @endif
                                        <td>
                                            <strong>{{ $task->trainee->name }}</strong>
                                        </td>
                                        <td>{{ $task->task }}</td>
                                        <td>{{ $task->start_date->format('d-m-Y H:i') }}</td>
                                        <td>{{ $task->deadline->format('d-m-Y H:i') }}</td>
                                        <td>
                                            <div class="position-relative d-inline-block">
                                                @php
                                                    $isDeadlinePassed = now() > $task->deadline;
                                                @endphp
                                                
                                                @if($task->is_confirmed)
                                                    <span class="badge badge-done" style="cursor:default;">
                                                        ✓ Done
                                                    </span>
                                                @elseif(Auth::user()->isAdmin())
                                                    <span class="badge badge-{{ strtolower($task->status) }}" style="cursor:pointer;" onclick="toggleStatusDropdown(this)">
                                                        {{ $task->status }}
                                                    </span>
                                                    <div class="status-dropdown" style="display:none;">
                                                        <a href="#" onclick="updateStatus('{{ $task->id }}', 'Progress')">Progress</a>
                                                        <a href="#" onclick="updateStatus('{{ $task->id }}', 'Done')">Done</a>
                                                        <a href="#" onclick="updateStatus('{{ $task->id }}', 'Canceled')">Canceled</a>
                                                    </div>
                                                @elseif($isDeadlinePassed && !$task->is_confirmed)
                                                    <span class="badge badge-danger" style="cursor:default;">
                                                        ✗ Late
                                                    </span>
                                                @else
                                                    <span class="badge badge-{{ strtolower($task->status) }}" style="cursor:default;">
                                                        {{ $task->status }}
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @php
                                                $isDeadlinePassed = now() > $task->deadline;
                                            @endphp
                                            
                                            @if($task->is_confirmed)
                                                <span class="badge badge-confirmed">✓ Dikonfirmasi</span>
                                                <br>
                                                <small class="text-muted">{{ $task->confirmed_at->format('d-m-Y H:i') }}</small>
                                            @elseif($isDeadlinePassed)
                                                <span class="badge badge-danger">✗ Terlewat</span>
                                                <br>
                                                <small class="text-danger">Deadline sudah lewat</small>
                                            @else
                                                <span class="badge bg-warning text-dark">⏳ Pending</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if(Auth::user()->isAdmin())
                                                <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-warning btn-sm">✏️ Edit</a>
                                                <form method="POST" action="{{ route('tasks.destroy', $task->id) }}" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">🗑️ Hapus</button>
                                                </form>
                                            @else
                                                <span class="badge bg-secondary">Lihat Saja</span>
                                                <br><br>
                                                @php
                                                    $isDeadlinePassed = now() > $task->deadline;
                                                    $canConfirm = !$isDeadlinePassed || $task->status === 'Done';
                                                @endphp
                                                
                                                @if($isDeadlinePassed && !$task->is_confirmed)
                                                    <button type="button" class="btn btn-sm btn-danger" disabled>
                                                        ✗ Tidak Selesai
                                                    </button>
                                                    <small class="text-danger d-block mt-2">
                                                        ⚠️ Deadline sudah terlewat
                                                    </small>
                                                @else
                                                    <form method="POST" action="{{ route('tasks.confirm', $task->id) }}" style="display:inline;">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm {{ $task->is_confirmed ? 'btn-outline-secondary' : 'btn-success' }}">
                                                            {{ $task->is_confirmed ? '✗ Batalkan' : '✓ Konfirmasi' }}
                                                        </button>
                                                    </form>
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Modal -->
    <div class="modal fade" id="filterModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Filter Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="filterForm">
                        <div class="form-group mb-3">
                            <label for="statusFilter">Status</label>
                            <select id="statusFilter" class="form-control">
                                <option value="">Semua Status</option>
                                <option value="Progress">Progress</option>
                                <option value="Done">Done</option>
                                <option value="Late">Late</option>
                                <option value="Canceled">Canceled</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-primary" onclick="applyFilter()">Terapkan Filter</button>
                </div>
            </div>
        </div>
    </div>

    
    @if(Auth::user()->isAdmin())
    <div class="modal fade" id="importModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">📥 Import Data dari CSV</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('tasks.import') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group mb-3">
                            <label for="importFile" class="form-label">Pilih File CSV</label>
                            <input type="file" id="importFile" name="file" class="form-control" accept=".csv,.txt" required>
                        </div>

                        <div class="alert alert-info">
                            <strong>📌 Format CSV yang Diperlukan:</strong>
                            <ul class="mb-2 mt-2">
                                <li>Header: <code>NAMA TRAINEE,TUGAS,DESKRIPSI,TANGGAL START,DEADLINE,STATUS</code></li>
                                <li>NAMA TRAINEE: Email atau nama user yang sudah terdaftar</li>
                                <li>Format tanggal: <code>dd-mm-yyyy HH:mm</code> atau <code>dd-mm-yyyy</code></li>
                                <li>Status: Progress, Done, atau Canceled</li>
                            </ul>
                            
                            <strong>📝 Contoh:</strong>
                            <div class="csv-example">
NAMA TRAINEE,TUGAS,DESKRIPSI,TANGGAL START,DEADLINE,STATUS
monyonglkann@gmail.com,Belajar Laravel,Pelajari Laravel framework,20-01-2026 08:00,25-01-2026 17:00,Progress
monyonglkann@gmail.com,Buat Database,Design database schema,21-01-2026 09:00,26-01-2026 18:00,Progress
                            </div>
                        </div>

                        <div class="alert alert-warning">
                            <strong>⚠️ Penting:</strong>
                            <ul class="mb-0">
                                <li>File harus format CSV (Comma Separated Values)</li>
                                <li>Gunakan encoding UTF-8</li>
                                <li>Email/nama trainee harus sudah terdaftar di sistem</li>
                            </ul>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">
                            <span class="spinner-border spinner-border-sm d-none" id="importSpinner"></span>
                            📥 Import Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    
    @if(session('notification'))
    <div id="notification-overlay" class="notification-overlay">
        <div class="notification-box">
            <div class="notification-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </div>
            <h3 class="notification-title">Berhasil!</h3>
            <p class="notification-message">{{ session('notification') }}</p>
            <button onclick="closeNotification()" class="notification-button">OK</button>
        </div>
    </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        
        document.getElementById('selectAll')?.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.task-checkbox');
            checkboxes.forEach(cb => cb.checked = this.checked);
            updateBulkDeleteBtn();
        });

        
        document.querySelectorAll('.task-checkbox').forEach(cb => {
            cb.addEventListener('change', updateBulkDeleteBtn);
        });

        function updateBulkDeleteBtn() {
            const checked = document.querySelectorAll('.task-checkbox:checked').length;
            const btn = document.getElementById('bulkDeleteBtn');
            if (btn) {
                btn.style.display = checked > 0 ? 'inline-block' : 'none';
            }
        }

       
        function toggleStatusDropdown(element) {
           
            document.querySelectorAll('.status-dropdown').forEach(dd => {
                if (dd !== element.nextElementSibling) {
                    dd.style.display = 'none';
                }
            });
            
            const dropdown = element.nextElementSibling;
            dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
        }

        
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.badge')) {
                document.querySelectorAll('.status-dropdown').forEach(dd => {
                    dd.style.display = 'none';
                });
            }
        });

       
        function updateStatus(taskId, status) {
            event.preventDefault();
            
            fetch(`/tasks/${taskId}/status`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ status: status })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Gagal update status'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error: ' + error.message);
            });
        }

       
        function applyFilter() {
            const status = document.getElementById('statusFilter').value;
            window.location.href = `{{ route('dashboard') }}?status=${status}`;
        }

       
        document.getElementById('bulkDeleteBtn')?.addEventListener('click', function() {
            const ids = Array.from(document.querySelectorAll('.task-checkbox:checked')).map(cb => cb.value);
            
            if(ids.length === 0) {
                alert('Pilih minimal 1 task');
                return;
            }
            
            if(!confirm(`Yakin hapus ${ids.length} task terpilih?`)) {
                return;
            }

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("tasks.bulkDelete") }}';
            
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = '{{ csrf_token() }}';
            form.appendChild(csrfInput);
            
            ids.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = id;
                form.appendChild(input);
            });
            
            document.body.appendChild(form);
            form.submit();
        });

        
        document.querySelector('#importModal form')?.addEventListener('submit', function() {
            const spinner = document.getElementById('importSpinner');
            if (spinner) {
                spinner.classList.remove('d-none');
            }
        });

        
        function closeNotification() {
            const overlay = document.getElementById('notification-overlay');
            if (overlay) {
                overlay.classList.add('closing');
                setTimeout(() => {
                    overlay.remove();
                }, 300);
            }
        }

        
        @if(session('notification'))
        setTimeout(() => {
            const overlay = document.getElementById('notification-overlay');
            if (overlay) {
                closeNotification();
            }
        }, 3000);

       
        const notifOverlay = document.getElementById('notification-overlay');
        if (notifOverlay) {
            notifOverlay.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeNotification();
                }
            });
        }
        @endif
    </script>
</body>