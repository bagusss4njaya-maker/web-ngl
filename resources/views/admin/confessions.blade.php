<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Confession</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #8360c3, #2ebf91);
            min-height: 100vh;
            display: flex;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-right: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 20px;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100%;
            left: 0;
            top: 0;
            z-index: 100;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 40px;
            font-size: 24px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            padding-bottom: 20px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .sidebar nav a {
            display: block;
            padding: 15px 20px;
            color: white;
            text-decoration: none;
            margin-bottom: 10px;
            border-radius: 12px;
            transition: 0.3s;
            font-size: 15px;
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar nav a:hover, .sidebar nav a.active {
            background: rgba(255, 255, 255, 0.25);
            transform: translateX(5px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .sidebar .logout-form {
            margin-top: auto;
        }

        .sidebar .logout-btn {
            width: 100%;
            padding: 12px;
            background: rgba(231, 76, 60, 0.9);
            color: white;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 600;
            backdrop-filter: blur(5px);
        }

        .sidebar .logout-btn:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            margin-left: 260px; /* Width of sidebar */
            padding: 40px;
        }

        header {
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            color: white;
            font-size: 28px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* CARDS & TABLES */
        .card {
            background: white;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
            animation: fadeUp 0.7s ease;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th, table td {
            text-align: left;
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        table th {
            background: rgba(131, 96, 195, 0.1);
            color: #8360c3;
            font-weight: 600;
            border-radius: 8px;
        }

        table tr:hover {
            background: #f9f9f9;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-user { background: #e3f2fd; color: #2196f3; }
        .badge-admin { background: #e8f5e9; color: #4caf50; }

        .btn-delete {
            background: #ffeba7;
            color: #d35400;
            border: none;
            padding: 5px 10px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
            transition: 0.3s;
        }
        
        .btn-delete:hover {
            background: #ffd54f;
        }

        .btn-view {
            background: rgba(131, 96, 195, 0.15);
            color: #8360c3;
            border: none;
            padding: 5px 10px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
            margin-right: 5px;
            transition: 0.3s;
        }
        
        .btn-view:hover {
            background: rgba(131, 96, 195, 0.25);
        }

        /* MODAL STYLES */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 12px;
            width: 90%;
            max-width: 500px;
            position: relative;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .modal-header {
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        .modal-header h3 {
            color: #2c3e50;
        }

        .modal-body p {
            margin-bottom: 15px;
            color: #555;
            line-height: 1.6;
        }

        .modal-body strong {
            color: #2c3e50;
            display: block;
            margin-bottom: 5px;
        }

        .close-modal {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 24px;
            cursor: pointer;
            color: #aaa;
        }

        .close-modal:hover {
            color: #e74c3c;
        }

        /* STATS GRID */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .stat-icon {
            font-size: 32px;
            background: #eef2f7;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .stat-info h3 { font-size: 24px; margin-bottom: 5px; color: #333; }
        .stat-info p { color: #888; font-size: 14px; }

        @media(max-width: 768px) {
            .sidebar { width: 70px; padding: 10px; }
            .sidebar h2, .sidebar nav a span, .sidebar .logout-btn span { display: none; }
            .main-content { margin-left: 70px; padding: 20px; }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <h2>AdminPanel</h2>
        <nav>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                📊 <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'active' : '' }}">
                👥 <span>Kelola Pengguna</span>
            </a>
            <a href="{{ route('admin.confessions') }}" class="{{ request()->routeIs('admin.confessions') ? 'active' : '' }}">
                💌 <span>Kelola Confession</span>
            </a>
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="logout-btn">🚪 <span>Logout</span></button>
        </form>
    </aside>

    <!-- CONTENT -->
    <main class="main-content">
        <header>
            <h1>Kelola Confession</h1>
        </header>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($confessions as $confession)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $confession->created_at->diffForHumans() }}</td>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <button class="btn-view" 
                                    data-from="{{ $confession->from }}" 
                                    data-to="{{ $confession->to }}" 
                                    data-message="{{ $confession->message }}"
                                    onclick="openModal(this)"
                                    title="Lihat Detail">
                                    👁️
                                </button>
                                <form action="{{ route('admin.confessions.destroy', $confession->id) }}" method="POST" onsubmit="return confirm('Hapus confession ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete" title="Hapus">🗑️</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align: center;">Belum ada confession masuk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>

    <!-- MODAL -->
    <div id="viewModal" class="modal-overlay" onclick="closeModal(event)">
        <div class="modal-content" onclick="event.stopPropagation()">
            <span class="close-modal" onclick="closeModal(event)">&times;</span>
            <div class="modal-header">
                <h3>Detail Confession</h3>
            </div>
            <div class="modal-body">
                <p><strong>Dari:</strong> <span id="modalFrom"></span></p>
                <p><strong>Untuk:</strong> <span id="modalTo"></span></p>
                <p><strong>Pesan:</strong></p>
                <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; border-left: 4px solid #8360c3;">
                    <span id="modalMessage"></span>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openModal(button) {
            const from = button.getAttribute('data-from');
            const to = button.getAttribute('data-to');
            const message = button.getAttribute('data-message');

            document.getElementById('modalFrom').textContent = from;
            document.getElementById('modalTo').textContent = to;
            document.getElementById('modalMessage').textContent = message;

            document.getElementById('viewModal').style.display = 'flex';
        }

        function closeModal(event) {
            if (event) event.preventDefault();
            document.getElementById('viewModal').style.display = 'none';
        }
    </script>
</body>
</html>
