<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna</title>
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

        /* STATS GRID */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            font-size: 32px;
            background: linear-gradient(135deg, #8360c3, #2ebf91);
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: white;
            box-shadow: 0 5px 15px rgba(131, 96, 195, 0.3);
        }

        .stat-info h3 { font-size: 24px; margin-bottom: 5px; color: #333; }
        .stat-info p { color: #666; font-size: 14px; }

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

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-size: 14px;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
        }

        .form-group input:focus, .form-group select:focus {
            border-color: #8360c3;
        }

        .btn-submit {
            background: #8360c3;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            font-weight: 600;
        }

        .btn-submit:hover {
            background: #6f4bb8;
        }

        .btn-add {
            background: #2ebf91;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            margin-bottom: 20px;
            display: inline-block;
            transition: 0.3s;
        }
        
        .btn-add:hover {
            background: #25a07a;
            transform: translateY(-2px);
        }
        
        .btn-edit {
            background: #f39c12;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
            margin-right: 5px;
            transition: 0.3s;
        }
        
        .btn-edit:hover {
            background: #d35400;
        }

        /* FILTER TABS */
        .filter-container {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .filter-btn {
            padding: 10px 25px;
            border: none;
            background: rgba(255,255,255,0.4);
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            color: white;
            transition: 0.3s;
            border: 1px solid rgba(255,255,255,0.2);
        }
        
        .filter-btn.active {
            background: white;
            color: #8360c3;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .filter-btn:hover {
            background: rgba(255,255,255,0.6);
        }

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
            <h1>Kelola Pengguna</h1>
        </header>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <div class="filter-container" style="margin-bottom: 0;">
                <button class="filter-btn active" onclick="filterUsers('user')">User</button>
                <button class="filter-btn" onclick="filterUsers('admin')">Admin</button>
            </div>
            <button class="btn-add" onclick="openAddModal()" style="margin-bottom: 0;">+ Tambah Pengguna</button>
        </div>

        @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Terdaftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr data-role="{{ $user->role }}" class="user-row">
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $user->name }}</strong></td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="badge {{ $user->role == 'admin' ? 'badge-admin' : 'badge-user' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td>{{ $user->created_at->format('d M Y') }}</td>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <button class="btn-edit" 
                                    onclick="openEditModal({{ $user->id }}, '{{ $user->name }}', '{{ $user->email }}', '{{ $user->role }}')"
                                    title="Edit">
                                    ✏️
                                </button>
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete" title="Hapus" 
                                        {{ auth()->id() == $user->id ? 'disabled style=opacity:0.5;cursor:not-allowed;' : '' }}>
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center;">Tidak ada data pengguna.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>

    <!-- ADD USER MODAL -->
    <div id="addModal" class="modal-overlay" onclick="closeAddModal(event)">
        <div class="modal-content" onclick="event.stopPropagation()">
            <span class="close-modal" onclick="closeAddModal(event)">&times;</span>
            <div class="modal-header">
                <h3>Tambah Pengguna Baru</h3>
            </div>
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <div class="form-group">
                    <label>Role</label>
                    <select name="role" required>
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <button type="submit" class="btn-submit">Simpan</button>
            </form>
        </div>
    </div>

    <!-- EDIT USER MODAL -->
    <div id="editModal" class="modal-overlay" onclick="closeEditModal(event)">
        <div class="modal-content" onclick="event.stopPropagation()">
            <span class="close-modal" onclick="closeEditModal(event)">&times;</span>
            <div class="modal-header">
                <h3>Edit Pengguna</h3>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="name" id="editName" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" id="editEmail" required>
                </div>
                <div class="form-group">
                    <label>Password (Kosongkan jika tidak diubah)</label>
                    <input type="password" name="password">
                </div>
                <div class="form-group">
                    <label>Role</label>
                    <select name="role" id="editRole" required>
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <button type="submit" class="btn-submit">Update</button>
            </form>
        </div>
    </div>

    <script>
        // ADD MODAL
        function openAddModal() {
            document.getElementById('addModal').style.display = 'flex';
        }
        function closeAddModal(event) {
            if (event) event.preventDefault();
            document.getElementById('addModal').style.display = 'none';
        }

        // EDIT MODAL
        function openEditModal(id, name, email, role) {
            document.getElementById('editForm').action = '/admin/users/' + id;
            document.getElementById('editName').value = name;
            document.getElementById('editEmail').value = email;
            document.getElementById('editRole').value = role;
            document.getElementById('editModal').style.display = 'flex';
        }
        function closeEditModal(event) {
            if (event) event.preventDefault();
            document.getElementById('editModal').style.display = 'none';
        }

        // FILTER FUNCTION
        function filterUsers(role) {
            // Update buttons style
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active');
                if(btn.textContent.toLowerCase().trim() === role) {
                    btn.classList.add('active');
                }
            });
            // Handle event target manually if needed, but text matching is safer
            // Better: use event.target in onclick
            
            // Filter rows
            const rows = document.querySelectorAll('.user-row');
            let hasVisible = false;
            
            rows.forEach(row => {
                if (row.getAttribute('data-role') === role) {
                    row.style.display = '';
                    hasVisible = true;
                } else {
                    row.style.display = 'none';
                }
            });

            // Handle "No data" message visibility if needed
            // Currently simplified
        }
        
        // Initialize with 'user' filter
        document.addEventListener('DOMContentLoaded', () => {
            filterUsers('user');
        });
    </script>

</body>
</html>
