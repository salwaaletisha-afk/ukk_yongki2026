<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['admin_id'])){ header("Location: index.php"); exit; }

// Handle CRUD
if(isset($_POST['simpan'])){
    $judul = $_POST['judul']; 
    $penulis = $_POST['penulis']; 
    $penerbit = $_POST['penerbit']; 
    $stok = $_POST['stok'];
    $tgl_masuk = $_POST['tgl_masuk']; 
    $kondisi = $_POST['kondisi']; 

    // Simpan dengan kolom kondisi
    mysqli_query($conn, "INSERT INTO buku (judul, penulis, penerbit, stok, tgl_masuk, kondisi) VALUES ('$judul','$penulis','$penerbit','$stok','$tgl_masuk','$kondisi')");
    header("Location: buku.php");
}

if(isset($_POST['update'])){
    $id = $_POST['id']; 
    $judul = $_POST['judul']; 
    $penulis = $_POST['penulis']; 
    $penerbit = $_POST['penerbit']; 
    $stok = $_POST['stok'];
    $tgl_masuk = $_POST['tgl_masuk']; 
    $kondisi = $_POST['kondisi']; 

    // Update dengan kolom kondisi
    mysqli_query($conn, "UPDATE buku SET judul='$judul', penulis='$penulis', penerbit='$penerbit', stok='$stok', tgl_masuk='$tgl_masuk', kondisi='$kondisi' WHERE id='$id'");
    header("Location: buku.php");
}

if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM buku WHERE id='$id'");
    header("Location: buku.php");
}

// Handle Pencarian
 $query = "SELECT * FROM buku";
if(isset($_POST['cari'])){
    $keyword = $_POST['keyword'];
    $query = "SELECT * FROM buku WHERE judul LIKE '%$keyword%' OR penulis LIKE '%$keyword%' OR kondisi LIKE '%$keyword%'";
}
 $data = mysqli_query($conn, $query);
 $edit = isset($_GET['edit']) ? mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM buku WHERE id='".$_GET['edit']."'")) : null;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary: #11998e; --secondary: #38ef7d; --dark: #1e272e; --light: #f4f6f9; --danger: #e74c3c; --warning: #f39c12; --blue: #3498db; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; display: flex; height: 100vh; background-color: var(--light); overflow: hidden; }
        
        .sidebar { width: 260px; background: var(--dark); color: white; display: flex; flex-direction: column; box-shadow: 4px 0 10px rgba(0,0,0,0.1); }
        .sidebar-header { padding: 25px 20px; text-align: center; background: linear-gradient(to right, var(--primary), var(--secondary)); }
        .sidebar-header h2 { font-size: 20px; font-weight: 600; }
        .sidebar-menu { padding-top: 20px; flex: 1; }
        .sidebar a { padding: 15px 25px; color: #bdc3c7; text-decoration: none; display: flex; align-items: center; transition: 0.3s; border-left: 4px solid transparent; }
        .sidebar a i { width: 30px; margin-right: 10px; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.1); color: var(--secondary); border-left: 4px solid var(--secondary); }
        .logout-btn { margin-top: auto; background: #c0392b !important; color: white !important; border-left: none !important; }

        .content { flex: 1; padding: 30px; overflow-y: auto; }
        .page-title { margin-bottom: 25px; font-size: 24px; color: var(--dark); }
        
        .card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 25px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 15px; }
        
        label { display: block; margin-bottom: 8px; font-weight: 500; color: #555; font-size: 14px; }
        
        input, select { width: 100%; padding: 12px 15px; border: 2px solid #eee; border-radius: 8px; font-family: inherit; transition: 0.3s; outline: none; background: white; }
        input:focus, select:focus { border-color: var(--primary); }
        
        .btn { padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; transition: 0.3s; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; }
        .btn-primary { background: linear-gradient(to right, var(--primary), var(--secondary)); color: white; }
        .btn-warning { background: var(--warning); color: white; }
        .btn-danger { background: var(--danger); color: white; font-size: 12px; padding: 6px 12px; }
        .btn-edit { background: var(--blue); color: white; font-size: 12px; padding: 6px 12px; }

        .search-box { display: flex; gap: 10px; margin-bottom: 20px; }
        .search-box input { flex: 1; }
        .table-container { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 800px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background-color: #f8f9fa; color: #555; font-weight: 600; text-transform: uppercase; font-size: 12px; }
        tr:hover { background-color: #fafafa; }

        /* --- Badge Styles --- */
        .badge { padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-block; }
        .badge-new { background-color: #e3f2fd; color: #1976d2; }
        .badge-good { background-color: #e8f5e9; color: #2e7d32; }
        .badge-bad { background-color: #ffebee; color: #c62828; }

        /* --- PRINT CSS --- */
        .print-header { display: none; }
        @media print {
            body { background: white !important; height: auto !important; display: block !important; overflow: visible !important; padding: 0 !important; color: black; }
            .sidebar, .search-box, .page-title, form, .btn { display: none !important; }
            .print-header { display: block !important; text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
            .print-header h2 { font-size: 18px; margin-bottom: 5px; text-transform: uppercase; }
            .content { padding: 0 !important; margin: 0 !important; width: 100% !important; overflow: visible !important; }
            .card { box-shadow: none !important; padding: 0 !important; border: none !important; margin: 0 !important; }
            table { width: 100% !important; border: 1px solid #000 !important; border-collapse: collapse !important; font-size: 12px !important; margin-bottom: 20px !important; }
            th, td { border: 1px solid #000 !important; padding: 8px !important; color: #000 !important; background: white !important; }
            th { background-color: #eee !important; text-align: center !important; font-weight: bold !important; text-transform: uppercase; }
            th:last-child, td:last-child { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header"><h2>PERPUSTAKAAN</h2></div>
        <div class="sidebar-menu">
            <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="buku.php" class="active"><i class="fas fa-book"></i> Data Buku</a>
            <a href="anggota.php"><i class="fas fa-users"></i> Data Anggota</a>
            <a href="transaksi.php"><i class="fas fa-exchange-alt"></i> Transaksi</a>
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="content">
        <div class="print-header">
            <h2>Laporan Data Buku</h2>
            <p>Dicetak pada: <?= date('d F Y'); ?></p>
        </div>

        <h2 class="page-title">Data Buku</h2>
        <div style="margin-bottom: 20px; display: flex; justify-content: flex-end;">
            <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Cetak PDF</button>
        </div>

        <div class="card">
            <h3 style="margin-bottom: 15px; color: var(--dark);"><?= $edit ? 'Edit Buku' : 'Tambah Buku Baru' ?></h3>
            <form method="POST">
                <input type="hidden" name="id" value="<?= $edit['id'] ?? ''; ?>">
                <div class="form-grid">
                    <div class="form-group full"><label>Judul Buku</label><input type="text" name="judul" value="<?= $edit['judul'] ?? ''; ?>" required></div>
                    <div class="form-group"><label>Penulis</label><input type="text" name="penulis" value="<?= $edit['penulis'] ?? ''; ?>" required></div>
                    <div class="form-group"><label>Penerbit</label><input type="text" name="penerbit" value="<?= $edit['penerbit'] ?? ''; ?>"></div>
                    
                    <div class="form-group">
                        <label>Tanggal Masuk</label>
                        <input type="date" name="tgl_masuk" value="<?= $edit['tgl_masuk'] ?? date('Y-m-d'); ?>" required>
                    </div>

                    <div class="form-group"><label>Stok</label><input type="number" name="stok" value="<?= $edit['stok'] ?? ''; ?>" required></div>

                    <!-- INPUT KONDISI (DIBERIKAN PENCEGAHAN ERROR) -->
                    <div class="form-group">
                        <label>Kondisi Buku</label>
                        <select name="kondisi" required>
                            <option value="">-- Pilih Kondisi --</option>
                            <option value="Baru" <?= (isset($edit['kondisi']) && $edit['kondisi'] == 'Baru') ? 'selected' : '' ?>>Baru</option>
                            <option value="Baik" <?= (isset($edit['kondisi']) && $edit['kondisi'] == 'Baik') ? 'selected' : '' ?>>Baik</option>
                            <option value="Rusak" <?= (isset($edit['kondisi']) && $edit['kondisi'] == 'Rusak') ? 'selected' : '' ?>>Rusak</option>
                        </select>
                    </div>
                </div>
                <div style="display: flex; gap: 10px; margin-top: 10px;">
                    <button type="submit" name="<?= $edit ? 'update' : 'simpan' ?>" class="btn btn-primary"><i class="fas fa-save"></i> <?= $edit ? 'Update Data' : 'Simpan Data' ?></button>
                    <?php if($edit): ?><a href="buku.php" class="btn btn-warning"><i class="fas fa-times"></i> Batal</a><?php endif; ?>
                </div>
            </form>
        </div>

        <form method="POST" style="margin-bottom: 20px;">
             <div class="search-box">
                <input type="text" name="keyword" placeholder="Cari judul/penulis/kondisi..." value="<?= isset($_POST['keyword']) ? $_POST['keyword'] : '' ?>">
                <button type="submit" name="cari" class="btn btn-primary">Cari</button>
                <?php if(isset($_POST['cari'])): ?><a href="buku.php" class="btn btn-warning">Reset</a><?php endif; ?>
            </div>
        </form>

        <div class="table-wrapper">
            <div class="card" style="padding: 0; overflow: hidden; margin-bottom: 0; box-shadow: none;">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th>Judul Buku</th>
                                <th>Penulis</th>
                                <th>Penerbit</th>
                                <th width="150">Tgl Masuk</th>
                                <th width="120">Kondisi</th>
                                <th>Stok</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; while($row = mysqli_fetch_assoc($data)): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><strong><?= $row['judul']; ?></strong></td>
                                <td><?= $row['penulis']; ?></td>
                                <td><?= $row['penerbit']; ?></td>
                                <td><?= date('d-m-Y', strtotime($row['tgl_masuk'])); ?></td>
                                
                                <!-- TAMPILAN KONDISI (DIBERIKAN PENCEGAHAN ERROR) -->
                                <td>
                                    <?php 
                                        // Gunakan ?? untuk mencegah error jika kolom belum ada di DB lama
                                        $kondisiBuku = $row['kondisi'] ?? '-'; 
                                        
                                        $badgeClass = 'badge-good'; 
                                        if($kondisiBuku == 'Baru') $badgeClass = 'badge-new';
                                        elseif($kondisiBuku == 'Rusak') $badgeClass = 'badge-bad';
                                        elseif($kondisiBuku == '-') $badgeClass = '';
                                    ?>
                                    <span class="badge <?= $badgeClass; ?>"><?= $kondisiBuku; ?></span>
                                </td>
                                
                                <td><span style="background: #e8f5e9; color: #2e7d32; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;"><?= $row['stok']; ?></span></td>
                                <td>
                                    <a href="buku.php?edit=<?= $row['id']; ?>" class="btn btn-edit"><i class="fas fa-edit"></i> Edit</a>
                                    <a href="buku.php?hapus=<?= $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Yakin?')"><i class="fas fa-trash"></i> Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>