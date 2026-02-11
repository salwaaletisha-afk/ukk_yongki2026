<?php
session_start();
include 'koneksi.php';

// Cek Login
if(!isset($_SESSION['siswa_id'])){ header("Location: login_siswa.php"); exit; }

// Handle Pencarian
 $query = "SELECT * FROM buku";
if(isset($_POST['cari'])){
    $keyword = $_POST['keyword'];
    $keyword = mysqli_real_escape_string($conn, $keyword); 
    $query = "SELECT * FROM buku WHERE judul LIKE '%$keyword%' OR penulis LIKE '%$keyword%' OR kondisi LIKE '%$keyword%'";
}
 $data = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Katalog Buku Siswa</title>
    <!-- Font Google -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <!-- FontAwesome Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- SweetAlert2 untuk Notifikasi -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root {
            --primary: #11998e;       /* Hijau Utama */
            --secondary: #38ef7d;     /* Hijau Muda */
            --dark: #1e272e;          /* Sidebar */
            --light: #f4f6f9;         /* Background */
            --success: #27ae60;
            --warning: #f39c12;
            --danger: #e74c3c;
            --blue: #3498db;          /* Warna untuk kondisi Baru */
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

        .sidebar-header h2 { font-size: 18px; font-weight: 600; }

        .user-info {
            padding: 15px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            font-size: 14px;
            color: #bdc3c7;
        }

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
            background: rgba(255,255,255,0.05);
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

        /* Search Box */
        .search-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }

        .search-card input {
            flex: 1;
            padding: 12px 20px;
            border: 2px solid #eee;
            border-radius: 50px;
            outline: none;
            transition: 0.3s;
        }

        .search-card input:focus { border-color: var(--primary); }

        .btn-search {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
            border: none;
            padding: 0 30px;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
        }

        /* Table */
        .card-table {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 700px; }
        
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }
        
        th {
            background-color: #f8f9fa;
            color: #555;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
        }
        
        tr:hover { background-color: #fafafa; }

        /* Style Gambar Cover */
        .book-cover {
            width: 50px;
            height: 75px;
            object-fit: cover;
            border-radius: 4px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            background-color: #eee;
        }

        /* Badges Stok */
        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-success { background: #d4edda; color: #155724; }
        .badge-warning { background: #fff3cd; color: #856404; }
        .badge-danger { background: #f8d7da; color: #721c24; }

        /* Badges Kondisi (Tambahan Baru) */
        .badge-new { background-color: #e3f2fd; color: #1976d2; }     /* Biru */
        .badge-good { background-color: #e8f5e9; color: #2e7d32; }    /* Hijau */
        .badge-bad { background-color: #ffebee; color: #c62828; }     /* Merah */
        .badge-gray { background-color: #f1f2f6; color: #7f8c8d; }    /* Abu-abu (Kosong) */

        /* Buttons */
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: #0e8076; }
        .btn-disabled { background: #ccc; color: #666; cursor: not-allowed; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>SISWA</h2>
        </div>
        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_siswa']); ?>
        </div>
        <div class="sidebar-menu">
            <a href="dashboard_siswa.php"><i class="fas fa-home"></i> <span>Beranda</span></a>
            <a href="katalog_siswa.php" class="active"><i class="fas fa-book-open"></i> <span>Katalog Buku</span></a>
            <a href="riwayat_siswa.php"><i class="fas fa-history"></i> <span>Riwayat Pinjam</span></a>
        </div>
        <a href="logout_siswa.php" class="sidebar logout-btn"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
    </div>

    <!-- Content -->
    <div class="content">
        <h2 class="page-title">Katalog Buku</h2>
        
        <!-- Search -->
        <form method="POST">
            <div class="search-card">
                <input type="text" name="keyword" placeholder="Cari judul, penulis, atau kondisi..." value="<?= isset($_POST['keyword']) ? $_POST['keyword'] : '' ?>">
                <button type="submit" name="cari" class="btn-search"><i class="fas fa-search"></i> Cari</button>
                <?php if(isset($_POST['cari'])): ?>
                    <a href="katalog_siswa.php" class="btn" style="background:#95a5a6; color:white;">Reset</a>
                <?php endif; ?>
            </div>
        </form>

        <!-- Table -->
        <div class="card-table">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th width="80">Cover</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Kondisi</th> <!-- KOLOM KONDISI DITAMBAHKAN DISINI -->
                            <th>Stok</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($data) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($data)): ?>
                            <tr>
                                <td>
                                    <?php 
                                        if(!empty($row['cover']) && file_exists('uploads/' . $row['cover'])){
                                            echo '<img src="uploads/' . $row['cover'] . '" class="book-cover" alt="Cover">';
                                        } else {
                                            echo '<img src="https://via.placeholder.com/50x75?text=No+Img" class="book-cover" alt="No Cover">';
                                        }
                                    ?>
                                </td>
                                <td><strong><?= $row['judul']; ?></strong></td>
                                <td><?= $row['penulis']; ?></td>
                                <td><?= $row['penerbit']; ?></td>
                                
                                <!-- TAMPILAN KONDISI (BARU) -->
                                <td>
                                    <?php 
                                        // Gunakan ?? untuk mencegah error jika kolom belum ada
                                        $kondisiBuku = $row['kondisi'] ?? '-'; 
                                        $badgeClass = 'badge-gray';

                                        if($kondisiBuku == 'Baru') $badgeClass = 'badge-new';
                                        elseif($kondisiBuku == 'Baik') $badgeClass = 'badge-good';
                                        elseif($kondisiBuku == 'Rusak') $badgeClass = 'badge-bad';
                                    ?>
                                    <span class="badge <?= $badgeClass; ?>"><?= $kondisiBuku; ?></span>
                                </td>
                                <!-- SELESAI TAMPILAN KONDISI -->

                                <td>
                                    <?php 
                                        if($row['stok'] > 5) echo '<span class="badge badge-success">Tersedia</span>';
                                        elseif($row['stok'] > 0) echo '<span class="badge badge-warning">Terbatas ('.$row['stok'].')</span>';
                                        else echo '<span class="badge badge-danger">Habis</span>';
                                    ?>
                                </td>
                                <td>
                                    <?php if($row['stok'] > 0): ?>
                                        <form action="transaksi.php" method="GET" style="display:inline;">
                                            <input type="hidden" name="id_buku" value="<?= $row['id']; ?>">
                                            <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Pinjam</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="btn btn-disabled">Habis</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align:center; padding:30px; color:#888;">Buku tidak ditemukan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Script Notifikasi -->
    <script>
        <?php if(isset($_SESSION['sukses'])): ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '<?= $_SESSION['sukses']; ?>',
                timer: 3000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
            <?php unset($_SESSION['sukses']); ?>
        <?php endif; ?>

        <?php if(isset($_SESSION['error'])): ?>
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: '<?= $_SESSION['error']; ?>'
            });
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
    </script>
</body>
</html>