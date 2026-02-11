<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['admin_id'])){ header("Location: index.php"); exit; }

// --- MENGAMBIL DATA STATISTIK ---
 $query_buku = mysqli_query($conn, "SELECT COUNT(*) AS total_buku FROM buku");
 $total_buku = mysqli_fetch_assoc($query_buku)['total_buku'];

 $query_anggota = mysqli_query($conn, "SELECT COUNT(*) AS total_anggota FROM siswa");
 $total_anggota = mysqli_fetch_assoc($query_anggota)['total_anggota'];

 $query_pinjam = mysqli_query($conn, "SELECT COUNT(*) AS total_pinjam FROM transaksi WHERE status = 'Dipinjam'");
 $total_pinjam = mysqli_fetch_assoc($query_pinjam)['total_pinjam'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary: #11998e; --secondary: #38ef7d; --dark: #1e272e; --light: #f4f6f9; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; display: flex; height: 100vh; background-color: var(--light); overflow: hidden; }
        
        .sidebar { width: 260px; background: var(--dark); color: white; display: flex; flex-direction: column; box-shadow: 4px 0 10px rgba(0,0,0,0.1); }
        .sidebar-header { padding: 25px 20px; text-align: center; background: linear-gradient(to right, var(--primary), var(--secondary)); }
        .sidebar-header h2 { font-size: 20px; font-weight: 600; }
        .sidebar-menu { flex: 1; padding-top: 20px; }
        .sidebar a { padding: 15px 25px; color: #bdc3c7; text-decoration: none; display: flex; align-items: center; transition: 0.3s; font-weight: 400; border-left: 4px solid transparent; }
        .sidebar a i { width: 30px; font-size: 18px; margin-right: 10px; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.1); color: var(--secondary); border-left: 4px solid var(--secondary); }
        .logout-btn { margin-top: auto; background: #c0392b !important; color: white !important; border-left: none !important; }

        .content { flex: 1; padding: 30px; overflow-y: auto; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; background: white; padding: 15px 30px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .user-info h3 { color: var(--primary); font-size: 18px; }
        .user-info span { color: #777; font-size: 12px; }

        .card-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); display: flex; align-items: center; transition: transform 0.3s; border-left: 5px solid var(--secondary); }
        .card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
        .card-icon { width: 60px; height: 60px; background: rgba(17, 153, 142, 0.1); border-radius: 50%; display: flex; justify-content: center; align-items: center; color: var(--primary); font-size: 24px; margin-right: 20px; }
        .card-info h4 { color: #888; font-size: 14px; font-weight: 400; }
        .card-info p { font-size: 28px; font-weight: 600; color: #333; margin-top: 5px; }

        .welcome-box { background: linear-gradient(135deg, var(--primary), var(--secondary)); color: white; padding: 40px; border-radius: 20px; position: relative; overflow: hidden; box-shadow: 0 10px 20px rgba(17, 153, 142, 0.3); margin-bottom: 30px; }
        .welcome-box::before { content: ''; position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: rgba(255,255,255,0.1); border-radius: 50%; }
        .welcome-box::after { content: ''; position: absolute; bottom: -50px; left: -50px; width: 150px; height: 150px; background: rgba(255,255,255,0.1); border-radius: 50%; }

        /* Tombol */
        .btn { padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; transition: 0.3s; color: white; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; }
        .btn-primary { background: linear-gradient(to right, var(--primary), var(--secondary)); }

        /* --- CSS CETAK PDF --- */
        @media print {
            body { background: white !important; height: auto !important; display: block !important; }
            .sidebar, .btn, .logout-btn { display: none !important; }
            .content { padding: 0 !important; margin: 0 !important; overflow: visible !important; }
            .page-title { text-align: center; margin-bottom: 10px; font-size: 24px; text-transform: uppercase; display: none !important; }
            
            .print-header { display: block !important; text-align: center; margin-bottom: 30px; border-bottom: 3px double #000; padding-bottom: 15px; }
            .print-header h2 { font-size: 24px; margin-bottom: 5px; text-transform: uppercase; }
            .print-header p { font-size: 14px; }

            .card-container { display: block !important; gap: 0; }
            .card { border: 1px solid #000; box-shadow: none; margin-bottom: 20px; page-break-inside: avoid; }
        }
        .print-header { display: none; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header"><h2>PERPUSTAKAAN</h2></div>
        <div class="sidebar-menu">
            <a href="dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a>
            <a href="buku.php"><i class="fas fa-book"></i> Data Buku</a>
            <a href="anggota.php"><i class="fas fa-users"></i> Data Anggota</a>
            <a href="transaksi.php"><i class="fas fa-exchange-alt"></i> Transaksi</a>
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="content">
        <!-- Header Print -->
        <div class="print-header">
            <h2>Laporan Statistik Perpustakaan</h2>
            <p>Dicetak pada: <?= date('d F Y'); ?></p>
        </div>

        <div class="top-bar">
            <div class="user-info">
                <h3>Halo, <?= htmlspecialchars($_SESSION['admin_user']); ?></h3>
                <span>Administrator</span>
            </div>
            <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Cetak Laporan</button>
        </div>

        <div class="welcome-box">
            <h1>Selamat Datang di Panel Admin</h1>
            <p>Gunakan menu di sebelah kiri untuk mengelola data perpustakaan.</p>
        </div>

        <div class="card-container">
            <div class="card">
                <div class="card-icon"><i class="fas fa-book"></i></div>
                <div class="card-info"><h4>Total Buku</h4><p><?= $total_buku; ?></p></div>
            </div>
            <div class="card">
                <div class="card-icon"><i class="fas fa-users"></i></div>
                <div class="card-info"><h4>Anggota</h4><p><?= $total_anggota; ?></p></div>
            </div>
            <div class="card">
                <div class="card-icon"><i class="fas fa-clock"></i></div>
                <div class="card-info"><h4>Dipinjam</h4><p><?= $total_pinjam; ?></p></div>
            </div>
        </div>
    </div>
</body>
</html>