<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['siswa_id'])){ header("Location: login_siswa.php"); exit; }
 $id_siswa = $_SESSION['siswa_id'];

// Statistik
 $query_pinjam = mysqli_query($conn, "SELECT COUNT(*) AS total_pinjam FROM transaksi WHERE id_siswa = '$id_siswa' AND status = 'Dipinjam'");
 $total_pinjam = mysqli_fetch_assoc($query_pinjam)['total_pinjam'];

 $query_kembali = mysqli_query($conn, "SELECT COUNT(*) AS total_kembali FROM transaksi WHERE id_siswa = '$id_siswa' AND status = 'Dikembalikan'");
 $total_kembali = mysqli_fetch_assoc($query_kembali)['total_kembali'];

 $query_deadline = mysqli_query($conn, "SELECT tgl_kembali FROM transaksi WHERE id_siswa = '$id_siswa' AND status = 'Dipinjam' ORDER BY tgl_kembali ASC LIMIT 1");
 $deadline_text = "-";
if(mysqli_num_rows($query_deadline) > 0){
    $data_deadline = mysqli_fetch_assoc($query_deadline);
    $diff = (new DateTime())->diff(new DateTime($data_deadline['tgl_kembali']));
    $selisih_hari = $diff->format("%r%a");
    if($selisih_hari > 0) $deadline_text = "$selisih_hari Hari Lagi";
    elseif ($selisih_hari == 0) $deadline_text = "Hari Ini";
    else $deadline_text = "Terlewat";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Siswa</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary: #11998e; --secondary: #38ef7d; --sidebar-bg: #1e272e; --light: #f4f6f9; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; display: flex; height: 100vh; background-color: var(--light); overflow: hidden; }
        
        /* Sidebar Styles */
        .sidebar { width: 260px; background: var(--sidebar-bg); color: white; display: flex; flex-direction: column; box-shadow: 4px 0 10px rgba(0,0,0,0.1); z-index: 10; flex-shrink: 0; }
        .sidebar-header { padding: 25px 20px; text-align: center; background: linear-gradient(to right, var(--primary), var(--secondary)); }
        .sidebar-header h2 { font-size: 18px; font-weight: 600; }
        .user-info { padding: 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); font-size: 14px; color: #bdc3c7; }
        .user-avatar { width: 60px; height: 60px; background: rgba(255,255,255,0.2); border-radius: 50%; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
        .user-name { font-weight: 600; font-size: 16px; margin-bottom: 2px; }
        .user-label { font-size: 12px; color: #bdc3c7; text-transform: uppercase; letter-spacing: 1px; }
        .sidebar-menu { padding-top: 20px; flex: 1; }
        .sidebar a { padding: 15px 25px; color: #bdc3c7; text-decoration: none; display: flex; align-items: center; transition: 0.3s; border-left: 4px solid transparent; }
        .sidebar a i { width: 30px; margin-right: 10px; text-align: center; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.05); color: var(--secondary); border-left: 4px solid var(--secondary); }
        .logout-btn { margin-top: auto; background: #c0392b !important; color: white !important; border-left: none !important; }
        
        /* Main Content */
        .content { flex: 1; padding: 30px; overflow-y: auto; display: flex; flex-direction: column; width: 100%; }
        
        /* --- PERUBAHAN UTAMA: Welcome Card --- */
        .welcome-card { 
            background: linear-gradient(135deg, var(--primary), var(--secondary)); 
            color: white; 
            padding: 50px 40px; 
            border-radius: 25px; 
            box-shadow: 0 15px 35px rgba(17, 153, 142, 0.4); 
            text-align: center; 
            margin-bottom: 30px; 
            /* DIBIARKAN 100% agar fleksibel mengikuti lebar kolom parent (container) */
            width: 100%; 
            position: relative; 
            overflow: hidden; 
            /* Menambahkan min-height agar proporsional */
            min-height: 280px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .welcome-card::after { content: ''; position: absolute; top: -50px; right: -50px; width: 250px; height: 250px; background: rgba(255,255,255,0.1); border-radius: 50%; }
        
        .welcome-card h1 { 
            margin-bottom: 15px; 
            font-size: 42px; 
            font-weight: 800; 
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2); 
            line-height: 1.2;
        }
        .welcome-card p { 
            font-size: 18px; 
            opacity: 0.95; 
            margin-bottom: 30px; 
            font-weight: 400; 
            max-width: 90%;
            margin-left: auto;
            margin-right: auto;
        }
        
        .btn-action { 
            display: inline-flex; 
            align-items: center; 
            gap: 10px;
            background: white; 
            color: var(--primary); 
            padding: 15px 40px; 
            border-radius: 50px; 
            text-decoration: none; 
            font-weight: 700; 
            font-size: 16px; 
            transition: 0.3s; 
            box-shadow: 0 8px 20px rgba(0,0,0,0.2); 
        }
        .btn-action:hover { 
            transform: translateY(-3px) scale(1.02); 
            box-shadow: 0 12px 25px rgba(0,0,0,0.3); 
            background: #f0f0f0;
        }
        /* --- Akhir Perubahan --- */

        /* Container Wrapper untuk membatasi lebar agar sejajar sempurna */
        .container-wrapper {
            width: 100%;
            max-width: 1100px; /* Sesuaikan lebar maksimal sesuai selera */
            margin: 0 auto;
        }

        /* Grid Info Cards */
        .info-grid { 
            display: grid; 
            /* DIBAGI MENJADI 3 KOLOM PASTI agar sejajar dengan welcome card di atas */
            grid-template-columns: repeat(3, 1fr); 
            gap: 25px; 
            width: 100%; 
        }
        
        .info-card { 
            background: white; 
            padding: 25px; 
            border-radius: 25px; /* Radius disamakan dengan welcome card agar enak dilihat */
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
            display: flex; 
            align-items: center; 
            transition: 0.3s; 
            border-left: 5px solid var(--secondary); 
        }
        .info-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
        .info-icon { width: 60px; height: 60px; background: rgba(17, 153, 142, 0.1); color: var(--primary); border-radius: 15px; display: flex; justify-content: center; align-items: center; font-size: 24px; margin-right: 20px; flex-shrink: 0; }
        .info-text h3 { font-size: 13px; color: #888; margin-bottom: 5px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; }
        .info-text p { font-size: 26px; font-weight: 700; color: #333; }

        /* Print CSS */
        @media print {
            body { background: white !important; height: auto !important; display: block !important; }
            .sidebar, .welcome-card, .btn-action, .logout-btn, .btn-action[style*="var(--primary)"] { display: none !important; }
            .content { padding: 0 !important; }
            .print-header { display: block !important; text-align: center; margin-bottom: 30px; border-bottom: 3px double #000; padding-bottom: 15px; }
            .print-header h2 { font-size: 24px; margin-bottom: 5px; text-transform: uppercase; }
            .print-header p { font-size: 14px; }
            .info-grid { display: block !important; width: 100%; }
            .info-card { border: 1px solid #000; margin-bottom: 20px; box-shadow: none; page-break-inside: avoid; }
            .container-wrapper { max-width: 100%; }
        }
        .print-header { display: none; }
        
        /* Responsive Mobile */
        @media (max-width: 900px) {
            .info-grid { grid-template-columns: 1fr; } /* Stack di layar kecil */
            .welcome-card { min-height: auto; padding: 40px 20px; }
            .welcome-card h1 { font-size: 32px; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header"><h2>SISWA</h2></div>
        <div class="user-info">
            <div class="user-avatar"><i class="fas fa-user-graduate"></i></div>
            <div class="user-name"><?= htmlspecialchars($_SESSION['nama_siswa']); ?></div>
            <div class="user-label">Anggota</div>
        </div>
        <div class="sidebar-menu">
            <a href="dashboard_siswa.php" class="active"><i class="fas fa-home"></i> <span>Beranda</span></a>
            <a href="katalog_siswa.php"><i class="fas fa-book-open"></i> <span>Katalog Buku</span></a>
            <a href="riwayat_siswa.php"><i class="fas fa-history"></i> <span>Riwayat Pinjam</span></a>
        </div>
        <a href="logout_siswa.php" class="sidebar logout-btn"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
    </div>
    
    <div class="content">
        <div class="print-header">
            <h2>Laporan Aktivitas Siswa</h2>
            <p>Nama: <?= htmlspecialchars($_SESSION['nama_siswa']); ?> | Dicetak: <?= date('d F Y'); ?></p>
        </div>
        
        <div style="margin-bottom: 20px; text-align: right;">
            <button onclick="window.print()" class="btn-action" style="background:var(--primary); color:white; padding:10px 20px; border-radius:50px; border:none; cursor:pointer; font-size: 14px;"><i class="fas fa-print"></i> Cetak Laporan</button>
        </div>

        <!-- Wrapper Container -->
        <div class="container-wrapper">
            <!-- Bagian Welcome Card -->
            <div class="welcome-card">
                <h1>Selamat Datang, <?= htmlspecialchars($_SESSION['nama_siswa']); ?>!</h1>
                <p>Mari temukan buku favoritmu dan perluas wawasan di perpustakaan kami.</p>
                <a href="katalog_siswa.php" class="btn-action"><i class="fas fa-search"></i> Cari Buku Sekarang</a>
            </div>
            
            <!-- Grid Info Cards -->
            <div class="info-grid">
                <div class="info-card">
                    <div class="info-icon"><i class="fas fa-book"></i></div>
                    <div class="info-text"><h3>Buku Dipinjam</h3><p><?= $total_pinjam; ?></p></div>
                </div>
                <div class="info-card">
                    <div class="info-icon"><i class="fas fa-check-circle"></i></div>
                    <div class="info-text"><h3>Dikembalikan</h3><p><?= $total_kembali; ?></p></div>
                </div>
                <div class="info-card">
                    <div class="info-icon"><i class="fas fa-clock"></i></div>
                    <div class="info-text"><h3>Deadline</h3><p><?= $deadline_text; ?></p></div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>