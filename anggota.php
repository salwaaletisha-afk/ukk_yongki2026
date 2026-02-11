<?php
session_start();
include 'koneksi.php';

// Cek Login Admin
if(!isset($_SESSION['admin_id'])){ header("Location: index.php"); exit; }

// --- FUNGSI UNTUK MENGECEK & MEMBUAT TABEL OTOMATIS (Opsional) ---
// Fungsi ini memastikan tabel siswa memiliki kolom yang dibutuhkan
 $cek_tabel_siswa = mysqli_query($conn, "DESCRIBE siswa");
 $ada_kolom_alamat = false;
 $ada_kolom_telepon = false;

while($col = mysqli_fetch_assoc($cek_tabel_siswa)){
    if($col['Field'] == 'alamat') $ada_kolom_alamat = true;
    if($col['Field'] == 'telepon') $ada_kolom_telepon = true;
}

// Jika tabel siswa belum ada kolom alamat/telepon, tambahkan otomatis
if(!$ada_kolom_alamat) mysqli_query($conn, "ALTER TABLE siswa ADD alamat TEXT AFTER password");
if(!$ada_kolom_telepon) mysqli_query($conn, "ALTER TABLE siswa ADD telepon VARCHAR(20) AFTER alamat");
// --------------------------------------------------------------------

// --- LOGIKA SIMPAN (INSERT) ---
if(isset($_POST['simpan'])){
    $nama = $_POST['nama']; 
    $alamat = $_POST['alamat']; 
    $telepon = $_POST['telepon']; 
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cek apakah username sudah ada di TABEL SISWA
    $cek_user = mysqli_query($conn, "SELECT * FROM siswa WHERE username = '$username'");
    if(mysqli_num_rows($cek_user) > 0){
        echo "<script>alert('Username $username sudah terdaftar!'); window.location='anggota.php';</script>";
    } else {
        // Simpan ke TABEL SISWA (Agar bisa login di login_siswa.php)
        $query_insert = "INSERT INTO siswa (nama_lengkap, username, password, alamat, telepon) VALUES ('$nama','$username','$password','$alamat','$telepon')";
        
        if(mysqli_query($conn, $query_insert)){
            echo "<script>alert('Data Siswa Berhasil Disimpan!'); window.location='anggota.php';</script>";
        } else {
            echo "Error Database: " . mysqli_error($conn); 
        }
    }
}

// --- LOGIKA UPDATE ---
if(isset($_POST['update'])){
    $id = $_POST['id']; 
    $nama = $_POST['nama']; 
    $alamat = $_POST['alamat']; 
    $telepon = $_POST['telepon'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // VALIDASI: Cek username di tabel SISWA
    $cek_username = mysqli_query($conn, "SELECT * FROM siswa WHERE username = '$username' AND id != '$id'");
    
    if(mysqli_num_rows($cek_username) > 0){
        echo "<script>alert('Username $username sudah dipakai siswa lain!'); window.history.back();</script>";
        exit;
    }

    // Update Tabel SISWA
    if(!empty($password)){
        $query_update = "UPDATE siswa SET nama_lengkap='$nama', username='$username', password='$password', alamat='$alamat', telepon='$telepon' WHERE id='$id'";
    } else {
        $query_update = "UPDATE siswa SET nama_lengkap='$nama', username='$username', alamat='$alamat', telepon='$telepon' WHERE id='$id'";
    }
    
    if(mysqli_query($conn, $query_update)){
        echo "<script>alert('Data Berhasil Diupdate!'); window.location='anggota.php';</script>";
    } else {
        echo "<script>alert('Gagal update: " . mysqli_error($conn) . "'); window.location='anggota.php';</script>";
    }
}

// --- LOGIKA HAPUS ---
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    // Hapus dari tabel SISWA
    mysqli_query($conn, "DELETE FROM siswa WHERE id='$id'");
    header("Location: anggota.php");
}

// --- LOGIKA TAMPIL & SEARCH ---
// Mengambil data dari TABEL SISWA, bukan anggota
 $query = "SELECT * FROM siswa";
if(isset($_POST['cari'])){
    $k = $_POST['keyword'];
    // Pencarian di kolom tabel siswa (nama_lengkap, username, telepon)
    $query = "SELECT * FROM siswa WHERE nama_lengkap LIKE '%$k%' OR telepon LIKE '%$k%' OR username LIKE '%$k%'";
}
 $data = mysqli_query($conn, $query);
// Ambil data edit dari tabel SISWA
 $edit = isset($_GET['edit']) ? mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM siswa WHERE id='".$_GET['edit']."'")) : null;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #11998e;
            --secondary: #38ef7d;
            --dark: #1e272e;
            --light: #f4f6f9;
            --danger: #e74c3c;
            --warning: #f39c12;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            height: 100vh;
            background-color: var(--light);
            overflow: hidden;
        }

        /* --- SIDEBAR --- */
        .sidebar {
            width: 260px;
            background: var(--dark);
            color: white;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar-header {
            padding: 25px 20px;
            text-align: center;
            background: linear-gradient(to right, var(--primary), var(--secondary));
        }

        .sidebar-header h2 { font-size: 20px; font-weight: 600; }

        .sidebar-menu { padding-top: 20px; flex: 1; }
        .sidebar a {
            padding: 15px 25px;
            color: #bdc3c7;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: 0.3s;
            border-left: 4px solid transparent;
        }

        .sidebar a i { width: 30px; margin-right: 10px; }

        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,0.1);
            color: var(--secondary);
            border-left: 4px solid var(--secondary);
        }
        
        .logout-btn {
            margin-top: auto;
            background: #c0392b !important;
            color: white !important;
            border-left: none !important;
        }

        /* --- CONTENT --- */
        .content {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }

        .page-title { margin-bottom: 25px; font-size: 24px; color: var(--dark); }

        /* Card Styles */
        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            margin-bottom: 25px;
        }

        /* Form Styles */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .form-group { margin-bottom: 15px; }
        .form-group.full { grid-column: span 2; }
        
        label { display: block; margin-bottom: 8px; font-weight: 500; color: #555; font-size: 14px; }
        
        input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #eee;
            border-radius: 8px;
            font-family: inherit;
            transition: 0.3s;
        }
        
        input:focus { border-color: var(--primary); outline: none; }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-primary { background: linear-gradient(to right, var(--primary), var(--secondary)); color: white; }
        .btn-primary:hover { opacity: 0.9; }
        
        .btn-warning { background: var(--warning); color: white; }
        .btn-danger { background: var(--danger); color: white; font-size: 12px; padding: 6px 12px; }
        .btn-edit { background: #3498db; color: white; font-size: 12px; padding: 6px 12px; }
        
        .search-box { display: flex; gap: 10px; margin-bottom: 20px; }
        .search-box input { flex: 1; background: #f9f9f9; }
        .table-container { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 600px; }
        
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        th {
            background-color: #f8f9fa;
            color: #555;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
        }
        
        tr:hover { background-color: #fafafa; }

        /* Print CSS */
        @media print {
            body { background: white; height: auto; display: block; }
            .sidebar, .no-print { display: none; }
            .content { padding: 0; }
            .card { box-shadow: none; border: 1px solid #ddd; }
            .btn, form { display: none; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>PERPUSTAKAAN</h2>
        </div>
        <div class="sidebar-menu">
            <a href="dashboard.php"><i class="fas fa-home"></i> <span>Dashboard</span></a>
            <a href="buku.php"><i class="fas fa-book"></i> <span>Data Buku</span></a>
            <a href="anggota.php" class="active"><i class="fas fa-users"></i> <span>Data Siswa</span></a>
            <a href="transaksi.php"><i class="fas fa-exchange-alt"></i> <span>Transaksi</span></a>
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
        </div>
    </div>

    <div class="content">
        <h2 class="page-title">Data Siswa</h2>
        
        <div style="margin-bottom: 20px; display: flex; justify-content: space-between;">
            <!-- Tombol Print -->
            <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Cetak Data</button>
        </div>

        <!-- Form Input/Edit -->
        <div class="card no-print">
            <h3 style="margin-bottom: 15px; color: var(--dark);"><?= $edit ? 'Edit Data Siswa' : 'Tambah Siswa Baru' ?></h3>
            <form method="POST">
                <input type="hidden" name="id" value="<?= $edit['id'] ?? ''; ?>">
                
                <div class="form-grid">
                    <div class="form-group full">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" placeholder="Masukkan nama lengkap" value="<?= $edit['nama_lengkap'] ?? ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Username (untuk Login)</label>
                        <input type="text" name="username" placeholder="Buat username unik" value="<?= $edit['username'] ?? ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Password (untuk Login)</label>
                        <input type="text" name="password" placeholder="<?= $edit ? 'Kosongkan jika tidak ganti' : 'Buat password' ?>" <?= $edit ? '' : 'required' ?>>
                    </div>

                    <div class="form-group">
                        <label>No Telepon</label>
                        <input type="text" name="telepon" placeholder="Contoh: 0812..." value="<?= $edit['telepon'] ?? ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Alamat</label>
                        <input type="text" name="alamat" placeholder="Alamat lengkap" value="<?= $edit['alamat'] ?? ''; ?>">
                    </div>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 10px;">
                    <button type="submit" name="<?= $edit ? 'update' : 'simpan' ?>" class="btn btn-primary">
                        <i class="fas fa-save"></i> <?= $edit ? 'Update Data' : 'Simpan Data' ?>
                    </button>
                    <?php if($edit): ?>
                        <a href="anggota.php" class="btn btn-warning"><i class="fas fa-times"></i> Batal</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Pencarian -->
        <form method="POST" class="no-print" style="margin-bottom: 20px;">
             <div class="search-box">
                <input type="text" name="keyword" placeholder="Cari nama, username, atau no telepon..." value="<?= isset($_POST['keyword']) ? $_POST['keyword'] : '' ?>">
                <button type="submit" name="cari" class="btn btn-primary"><i class="fas fa-search"></i> Cari</button>
                <?php if(isset($_POST['cari'])): ?>
                    <a href="anggota.php" class="btn btn-warning"><i class="fas fa-sync"></i> Reset</a>
                <?php endif; ?>
            </div>
        </form>

        <!-- Tabel Data -->
        <div class="card" style="padding: 0; overflow: hidden; margin-bottom: 0; box-shadow: none;">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Lengkap</th>
                            <th>Username</th>
                            <th>No Telepon</th>
                            <th>Alamat</th>
                            <th width="15%" class="no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no=1; 
                        if(mysqli_num_rows($data) > 0):
                            while($row = mysqli_fetch_assoc($data)): 
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><strong><?= $row['nama_lengkap']; ?></strong></td>
                            <td><i class="fas fa-user-circle"></i> <?= $row['username']; ?></td>
                            <td><?= $row['telepon'] ? $row['telepon'] : '-'; ?></td>
                            <td><?= $row['alamat'] ? $row['alamat'] : '-'; ?></td>
                            <td class="no-print">
                                <a href="anggota.php?edit=<?= $row['id']; ?>" class="btn btn-edit"><i class="fas fa-edit"></i> Edit</a>
                                <a href="anggota.php?hapus=<?= $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data siswa ini?')"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                        <?php 
                            endwhile; 
                        else:
                        ?>
                        <tr>
                            <td colspan="6" style="text-align:center; padding: 20px; color: #888;">Data siswa tidak ditemukan.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>   