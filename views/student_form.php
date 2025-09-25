<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($student) ? 'Edit' : 'Tambah'; ?> Siswa - Sistem Administrasi Sekolah</title>
    <style>
        /* CSS sama seperti sebelumnya, tambahkan style untuk form */
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .form-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 30px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }
        
        .btn-primary {
            background: #3498db;
            color: white;
        }
        
        .btn-secondary {
            background: #95a5a6;
            color: white;
        }
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar dan navbar sama seperti sebelumnya -->
    
    <div class="content">
        <div class="page-title">
            <h1><?php echo isset($student) ? 'Edit' : 'Tambah'; ?> Data Siswa</h1>
            <a href="index.php?action=students" class="btn-secondary">Kembali</a>
        </div>
        
        <div class="form-container">
            <?php if(isset($error)): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="fullname">Nama Lengkap *</label>
                        <input type="text" id="fullname" name="fullname" 
                               value="<?php echo isset($student) ? $student['fullname'] : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="username">Username *</label>
                        <input type="text" id="username" name="username" 
                               value="<?php echo isset($student) ? $student['username'] : ''; ?>" required>
                    </div>
                </div>
                
                <?php if(!isset($student)): ?>
                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <?php endif; ?>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="nis">NIS</label>
                        <input type="text" id="nis" name="nis" 
                               value="<?php echo isset($student) ? $student['nis'] : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="nisn">NISN</label>
                        <input type="text" id="nisn" name="nisn" 
                               value="<?php echo isset($student) ? $student['nisn'] : ''; ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="tempat_lahir">Tempat Lahir</label>
                        <input type="text" id="tempat_lahir" name="tempat_lahir" 
                               value="<?php echo isset($student) ? $student['tempat_lahir'] : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="tanggal_lahir">Tanggal Lahir</label>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" 
                               value="<?php echo isset($student) ? $student['tanggal_lahir'] : ''; ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin">
                            <option value="L" <?php echo (isset($student) && $student['jenis_kelamin'] == 'L') ? 'selected' : ''; ?>>Laki-laki</option>
                            <option value="P" <?php echo (isset($student) && $student['jenis_kelamin'] == 'P') ? 'selected' : ''; ?>>Perempuan</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="agama">Agama</label>
                        <select id="agama" name="agama">
                            <option value="">Pilih Agama</option>
                            <option value="Islam" <?php echo (isset($student) && $student['agama'] == 'Islam') ? 'selected' : ''; ?>>Islam</option>
                            <option value="Kristen" <?php echo (isset($student) && $student['agama'] == 'Kristen') ? 'selected' : ''; ?>>Kristen</option>
                            <option value="Katolik" <?php echo (isset($student) && $student['agama'] == 'Katolik') ? 'selected' : ''; ?>>Katolik</option>
                            <option value="Hindu" <?php echo (isset($student) && $student['agama'] == 'Hindu') ? 'selected' : ''; ?>>Hindu</option>
                            <option value="Buddha" <?php echo (isset($student) && $student['agama'] == 'Buddha') ? 'selected' : ''; ?>>Buddha</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="room_class">Kelas *</label>
                        <input type="text" id="room_class" name="room_class" 
                               value="<?php echo isset($student) ? $student['room_class'] : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="tahun_ajaran_masuk">Tahun Ajaran Masuk</label>
                        <input type="number" id="tahun_ajaran_masuk" name="tahun_ajaran_masuk" 
                               value="<?php echo isset($student) ? $student['tahun_ajaran_masuk'] : date('Y'); ?>" 
                               min="2000" max="2030">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="alamat_lengkap">Alamat Lengkap</label>
                    <textarea id="alamat_lengkap" name="alamat_lengkap" rows="3"><?php echo isset($student) ? $student['alamat_lengkap'] : ''; ?></textarea>
                </div>
                
                <div class="form-actions">
                    <a href="index.php?action=students" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
