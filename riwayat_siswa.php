<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['siswa_id'])){ header("Location: login_siswa.php"); exit; }

 $id_siswa = $_SESSION['siswa_id'];

// Ambil transaksi siswa ini saja
 $query = "SELECT transaksi.*, buku.judul 
         FROM transaksi 
         JOIN buku ON transaksi.id_buku = buku.id 
         WHERE transaksi.id_siswa = '$id_siswa' 
         ORDER BY transaksi.id DESC";
 $data = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Riwayat Peminjaman</title>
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
            --warning: #f39c12;
            --success: #27ae60;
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

        .page-title { 
            margin-bottom: 25px; 
            font-size: 24px; 
            color: var(--dark);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Table Card */
        .card-table {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .table-responsive { overflow-x: auto; }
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

        /* Badge Status */
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .badge-warning { background: #fff3cd; color: #856404; }
        .badge-success { background: #d4edda; color: #155724; }

        /* Buttons */
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: #0e8076; }
        
        .btn-success { background: var(--success); color: white; }
        .btn-success:hover { background: #219150; }
        
        .btn-disabled { background: #eee; color: #999; cursor: not-allowed; border: 1px solid #ddd; }

        /* --- PRINT CSS --- */
        .print-header { display: none; }

        @media print {
            body {
                background: white !important;
                height: auto !important;
                display: block !important;
                overflow: visible !important;
                padding: 0 !important;
                font-size: 12px;
            }

            /* Sembunyikan elemen yang tidak perlu */
            .sidebar, .btn, .page-title span, .card-table { 
                display: none !important; 
            }

            /* Atur ulang layout content */
            .content {
                padding: 0 !important;
                margin: 0 !important;
                width: 100% !important;
                overflow: visible !important;
            }

            /* Tampilkan Header Khusus Print */
            .print-header {
                display: block !important;
                text-align: center;
                margin-bottom: 20px;
                border-bottom: 2px solid #000;
                padding-bottom: 10px;
            }
            .print-header h2 { font-size: 18px; margin-bottom: 5px; text-transform: uppercase; }
            .print-header p { font-size: 12px; margin: 0; }

            /* Atur Tabel untuk Print */
            .card-table {
                display: block !important;
                box-shadow: none !important;
                padding: 0 !important;
            }
            
            table {
                width: 100% !important;
                border: 1px solid #000 !important;
                border-collapse: collapse !important;
                font-size: 12px !important;
            }

            th, td {
                border: 1px solid #000 !important;
                padding: 8px !important;
                color: #000 !important;
                background: white !important;
            }

            th {
                background-color: #eee !important;
                color: #000 !important;
                -webkit-print-color-adjust: exact;
            }

            /* Reset Badge agar polos saat print */
            .badge {
                border: 1px solid #000;
                background: none !important;
                color: #000 !important;
                padding: 2px 6px;
            }
            .badge i { display: none; }
        }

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
            <a href="katalog_siswa.php"><i class="fas fa-book-open"></i> <span>Katalog Buku</span></a>
            <a href="riwayat_siswa.php" class="active"><i class="fas fa-history"></i> <span>Riwayat Pinjam</span></a>
        </div>
        <a href="logout_siswa.php" class="sidebar logout-btn"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
    </div>

    <!-- Content -->
    <div class="content">
        <!-- Header Khusus Print (Hanya muncul saat diprint) -->
        <div class="print-header">
            <h2>Laporan Riwayat Peminjaman</h2>
            <p>Nama Siswa: <?= htmlspecialchars($_SESSION['nama_siswa']); ?></p>
            <p>Dicetak pada: <?= date('d F Y'); ?></p>
        </div>

        <h2 class="page-title">
            <span>Riwayat Peminjaman</span>
            <!-- Tombol Print PDF -->
            <button onclick="window.print()" class="btn btn-primary">
                <i class="fas fa-print"></i> Cetak PDF
            </button>
        </h2>
        
        <div class="card-table">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th width="200">Tgl Pinjam</th>
                            <th>Judul Buku</th>
                            <th width="150">Status</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($data) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($data)): ?>
                            <tr>
                                <td>
                                    <div style="font-weight:600;"><?= date('d-m-Y', strtotime($row['tgl_pinjam'])); ?></div>
                                    <?php if($row['tgl_kembali']): ?>
                                        <small style="color:#888;">Kembali: <?= date('d-m-Y', strtotime($row['tgl_kembali'])); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?= $row['judul']; ?></strong></td>
                                <td>
                                    <?php 
                                    if($row['status'] == 'Dipinjam') {
                                        echo "<span class='badge badge-warning'><i class='fas fa-clock'></i> Sedang Dipinjam</span>";
                                    } else {
                                        echo "<span class='badge badge-success'><i class='fas fa-check'></i> Dikembalikan</span>";
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php if($row['status'] == 'Dipinjam'): ?>
                                        <!-- Form Kembalikan -->
                                        <form action="transaksi.php" method="POST" style="display:inline;">
                                            <input type="hidden" name="id_transaksi" value="<?= $row['id']; ?>">
                                            <input type="hidden" name="id_buku" value="<?= $row['id_buku']; ?>">
                                            <button type="submit" name="kembalikan" class="btn btn-success" onclick="return confirm('Konfirmasi pengembalian buku ini?')">
                                                <i class="fas fa-undo"></i> Kembalikan
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="btn btn-disabled">Selesai</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="text-align:center; padding:30px; color:#888;">Belum ada riwayat peminjaman.</td>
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