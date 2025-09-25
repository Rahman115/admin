<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi - Sistem Administrasi Sekolah</title>
    <style>
        /* Gunakan style yang sama dengan dashboard */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
        }
        
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100%;
            background: #2c3e50;
            color: white;
            transition: all 0.3s;
            z-index: 1000;
        }
        
        .sidebar-header {
            padding: 20px;
            background: #34495e;
            text-align: center;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .sidebar-menu ul {
            list-style: none;
        }
        
        .sidebar-menu li a {
            display: block;
            padding: 15px 20px;
            color: #bdc3c7;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .sidebar-menu li a:hover, .sidebar-menu li a.active {
            background: #34495e;
            color: white;
        }
        
        .sidebar-menu li a i {
            margin-right: 10px;
        }
        
        .main-content {
            margin-left: 250px;
            transition: all 0.3s;
        }
        
        .top-navbar {
            background: white;
            padding: 15px 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .toggle-btn {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: #2c3e50;
        }
        
        .user-info {
            display: flex;
            align-items: center;
        }
        
        .user-info span {
            margin-right: 15px;
        }
        
        .logout-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }
        
        .content {
            padding: 30px;
        }
        
        .page-title {
            margin-bottom: 30px;
            color: #2c3e50;
            display: flex;
            justify-content: between;
            align-items: center;
        }
        
        .btn-primary {
            background: #3498db;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            margin-left: auto;
        }
        
        .filters {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        
        .filter-group label {
            font-weight: 600;
            color: #2c3e50;
            font-size: 14px;
        }
        
        .filter-group select, .filter-group input {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            min-width: 150px;
        }
        
        .btn-filter {
            background: #27ae60;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            align-self: flex-end;
        }
        
        .data-table {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .table-header {
            padding: 20px;
            background: #34495e;
            color: white;
            display: flex;
            justify-content: between;
            align-items: center;
        }
        
        .search-box {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            width: 250px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ecf0f1;
        }
        
        th {
            background: #f8f9fa;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .status-hadir {
            background: #d4edda;
            color: #155724;
        }
        
        .status-alfa {
            background: #f8d7da;
            color: #721c24;
        }
        
        .status-izin {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-sakit {
            background: #d1ecf1;
            color: #0c5460;
        }
        
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        
        .btn-edit, .btn-delete {
            padding: 5px 10px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
        }
        
        .btn-edit {
            background: #f39c12;
            color: white;
        }
        
        .btn-delete {
            background: #e74c3c;
            color: white;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            padding: 20px;
            gap: 10px;
        }
        
        .page-link {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-decoration: none;
            color: #3498db;
        }
        
        .page-link.active {
            background: #3498db;
            color: white;
            border-color: #3498db;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }
            
            .sidebar-header h2, .sidebar-menu li a span {
                display: none;
            }
            
            .sidebar-menu li a i {
                margin-right: 0;
                font-size: 20px;
            }
            
            .main-content {
                margin-left: 70px;
            }
            
            .filters {
                flex-direction: column;
            }
            
            .filter-group {
                width: 100%;
            }
            
            .filter-group select, .filter-group input {
                min-width: 100%;
            }
            
            .btn-filter {
                align-self: stretch;
            }
            
            .search-box {
                width: 150px;
            }
            
            table {
                font-size: 14px;
            }
            
            th, td {
                padding: 10px 5px;
            }
        }
        
        @media (max-width: 480px) {
            .sidebar {
                width: 0;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .sidebar.active {
                width: 250px;
            }
            
            .sidebar.active .sidebar-header h2, 
            .sidebar.active .sidebar-menu li a span {
                display: block;
            }
            
            .main-content.active {
                margin-left: 250px;
            }
            
            .table-header {
                flex-direction: column;
                gap: 10px;
            }
            
            .search-box {
                width: 100%;
            }
            
            .data-table {
                overflow-x: auto;
            }
            
            table {
                min-width: 800px;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2>Admin Panel</h2>
        </div>
        <div class="sidebar-menu">
            <ul>
                <li><a href="index.php?action=dashboard"><i>📊</i> <span>Dashboard</span></a></li>
                <li><a href="index.php?action=students"><i>👥</i> <span>Data Siswa</span></a></li>
                <li><a href="index.php?action=attendance" class="active"><i>📝</i> <span>Absensi</span></a></li>
                <li><a href="#"><i>📚</i> <span>Mata Pelajaran</span></a></li>
                <li><a href="#"><i>⚙️</i> <span>Pengaturan</span></a></li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <button class="toggle-btn" id="toggleBtn">☰</button>
            <div class="user-info">
                <span>Halo, <?php echo $_SESSION['fullname']; ?></span>
                <a href="index.php?action=logout" class="logout-btn">Logout</a>
            </div>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="page-title">
                <h1>Data Absensi</h1>
                <a href="#" class="btn-primary">+ Input Absensi</a>
            </div>
            
            <div class="filters">
                <div class="filter-group">
                    <label for="filter-date">Tanggal</label>
                    <input type="date" id="filter-date" name="filter-date">
                </div>
                <div class="filter-group">
                    <label for="filter-class">Kelas</label>
                    <select id="filter-class" name="filter-class">
                        <option value="">Semua Kelas</option>
                        <option value="11_TKJ">11 TKJ</option>
                        <option value="11_MM">11 MM</option>
                        <option value="11_RPL">11 RPL</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="filter-subject">Mata Pelajaran</label>
                    <select id="filter-subject" name="filter-subject">
                        <option value="">Semua Mapel</option>
                        <option value="1">Administrasi Sistem Jaringan</option>
                        <option value="2">Pemrograman Web</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="filter-status">Status</label>
                    <select id="filter-status" name="filter-status">
                        <option value="">Semua Status</option>
                        <option value="Hadir">Hadir</option>
                        <option value="Alfa">Alfa</option>
                        <option value="Izin">Izin</option>
                        <option value="Sakit">Sakit</option>
                    </select>
                </div>
                <button class="btn-filter">Filter</button>
            </div>
            
            <div class="data-table">
                <div class="table-header">
                    <h3>Rekap Absensi</h3>
                    <input type="text" class="search-box" placeholder="Cari siswa...">
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($attendance as $record): ?>
                        <tr>
                            <td><?php echo $record['date_absen']; ?></td>
                            <td><?php echo $record['fullname']; ?></td>
                            <td>11 TKJ</td>
                            <td><?php echo $record['nama_pelajaran']; ?></td>
                            <td>
                                <span class="status-badge status-<?php echo strtolower($record['status']); ?>">
                                    <?php echo $record['status']; ?>
                                </span>
                            </td>
                            <td><?php echo $record['ket']; ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="#" class="btn-edit">Edit</a>
                                    <a href="#" class="btn-delete">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <div class="pagination">
                    <a href="#" class="page-link active">1</a>
                    <a href="#" class="page-link">2</a>
                    <a href="#" class="page-link">3</a>
                    <a href="#" class="page-link">Next</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle sidebar on mobile
        document.getElementById('toggleBtn').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
            document.getElementById('mainContent').classList.toggle('active');
        });

        // Search functionality
        document.querySelector('.search-box').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const name = row.cells[1].textContent.toLowerCase();
                if (name.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Filter functionality
        document.querySelector('.btn-filter').addEventListener('click', function() {
            const dateFilter = document.getElementById('filter-date').value;
            const classFilter = document.getElementById('filter-class').value;
            const subjectFilter = document.getElementById('filter-subject').value;
            const statusFilter = document.getElementById('filter-status').value;
            
            // Implement filter logic here
            alert('Filter functionality would be implemented here');
        });
    </script>
</body>
</html>
