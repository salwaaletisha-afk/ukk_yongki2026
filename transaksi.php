<?php
session_start();
include 'koneksi.php';

// ==========================================
// BAGIAN 1: LOGIKA UNTUK ADMIN
// ==========================================
if(isset($_SESSION['admin_id'])){ 
    
    // 1. PROSES UPDATE STATUS (KEMBALIKAN BUKU)
    if(isset($_POST['update_status'])){
        $id_transaksi = $_POST['id_transaksi'];
        $status = $_POST['status'];
        
        if($status == 'Dikembalikan'){
            $query = mysqli_query($conn, "SELECT id_buku FROM transaksi WHERE id = '$id_transaksi'");
            $data = mysqli_fetch_assoc($query);
            $id_buku = $data['id_buku'];
            mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id = '$id_buku'");
        }
        
        mysqli_query($conn, "UPDATE transaksi SET status = '$status' WHERE id = '$id_transaksi'");
        header("Location: transaksi.php"); 
        exit;
    }

    // 2. PROSES PINJAM MANUAL OLEH ADMIN (SISWA TANPA HP)
    if(isset($_POST['pinjam_manual'])){
        $id_siswa = $_POST['id_siswa'];
        $id_buku = $_POST['id_buku'];
        $tgl_pinjam = date('Y-m-d'); // Hari ini
        $tgl_kembali = date('Y-m-d', strtotime('+7 days')); // +7 Hari

        // Cek Stok
        $cek_stok = mysqli_query($conn, "SELECT stok, judul FROM buku WHERE id = '$id_buku'");
        $data_stok = mysqli_fetch_assoc($cek_stok);

        if($data_stok['stok'] > 0){
            // Cek apakah siswa sedang meminjam buku yang sama
            $cek_cek = mysqli_query($conn, "SELECT * FROM transaksi WHERE id_siswa = '$id_siswa' AND id_buku = '$id_buku' AND status = 'Dipinjam'");
            
            if(mysqli_num_rows($cek_cek) > 0){
                $err_msg = "Siswa tersebut sedang meminjam buku yang sama!";
            } else {
                // Simpan Transaksi
                $insert = mysqli_query($conn, "INSERT INTO transaksi (id_anggota, id_siswa, id_buku, tgl_pinjam, tgl_kembali, status) 
                                              VALUES (NULL, '$id_siswa', '$id_buku', '$tgl_pinjam', '$tgl_kembali', 'Dipinjam')");
                
                // Kurangi Stok
                if($insert){
                    mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id = '$id_buku'");
                    $succ_msg = "Peminjaman manual berhasil dicatat!";
                } else {
                    $err_msg = "Gagal menyimpan data transaksi.";
                }
            }
        } else {
            $err_msg = "Stok buku '".$data_stok['judul']."' habis!";
        }
    }
?>

    <!-- TAMPILAN ADMIN -->
    <!DOCTYPE html>
    <html>
    <head>
        <title>Data Transaksi - Admin</title>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        
        <style>
            :root {
                --primary: #11998e;
                --secondary: #38ef7d;
                --dark: #1e272e;
                --light: #f4f6f9;
                --success: #27ae60;
                --danger: #e74c3c;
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
                flex-shrink: 0;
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
            }

            .sidebar a i { width: 30px; margin-right: 10px; }
            .sidebar a:hover, .sidebar a.active {
                background: rgba(255,255,255,0.1);
                color: var(--secondary);
                border-left: 4px solid var(--secondary);
            }
            .logout-btn { margin-top: auto; background: #c0392b !important; color: white !important; border-left: none !important; }

            /* --- CONTENT --- */
            .content { flex: 1; padding: 30px; overflow-y: auto; display: flex; flex-direction: column; }
            .page-title { margin-bottom: 25px; font-size: 24px; color: var(--dark); }

            .card {
                background: white;
                padding: 25px;
                border-radius: 15px;
                box-shadow: 0 4px 15px rgba(0,0,0,0.05);
                flex: 1;
            }

            /* --- HEADER TABLE & BUTTONS --- */
            .table-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 20px;
                flex-wrap: wrap;
                gap: 15px;
            }

            .search-box {
                position: relative;
                flex: 1;
                max-width: 300px;
            }

            .search-box input {
                width: 100%;
                padding: 10px 40px 10px 15px;
                border: 1px solid #ddd;
                border-radius: 8px;
                outline: none;
                font-family: inherit;
            }
            
            .search-box i {
                position: absolute;
                right: 15px;
                top: 50%;
                transform: translateY(-50%);
                color: #aaa;
            }

            /* Button Styles */
            .btn {
                padding: 10px 20px;
                border: none;
                border-radius: 8px;
                cursor: pointer;
                font-weight: 600;
                transition: 0.3s;
                color: white;
                display: inline-flex;
                align-items: center;
                gap: 8px;
                font-size: 14px;
                text-decoration: none;
            }
            .btn-primary { background: var(--primary); }
            .btn-primary:hover { opacity: 0.9; }
            .btn-success { background: var(--success); }
            .btn-success:hover { background: #219150; }

            /* Table Styles */
            .table-container { overflow-x: auto; }
            table { width: 100%; border-collapse: collapse; }
            th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
            th { background-color: #f8f9fa; color: #555; font-weight: 600; text-transform: uppercase; font-size: 12px; }
            tr:hover { background-color: #fafafa; }

            .badge {
                padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-block;
            }
            .badge-dipinjam { background-color: #fff3cd; color: #856404; }
            .badge-kembali { background-color: #d4edda; color: #155724; }

            /* --- MODAL (POPUP) STYLES --- */
            .modal {
                display: none; /* Hidden by default */
                position: fixed;
                z-index: 1000;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0,0,0,0.5); /* Black w/ opacity */
                align-items: center;
                justify-content: center;
            }

            .modal-content {
                background-color: #fefefe;
                padding: 30px;
                border-radius: 15px;
                width: 100%;
                max-width: 500px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.2);
                position: relative;
                animation: slideDown 0.3s ease-out;
            }

            @keyframes slideDown {
                from { transform: translateY(-50px); opacity: 0; }
                to { transform: translateY(0); opacity: 1; }
            }

            .close-modal {
                position: absolute;
                right: 20px;
                top: 20px;
                font-size: 24px;
                font-weight: bold;
                color: #aaa;
                cursor: pointer;
            }
            .close-modal:hover { color: #000; }

            .form-group { margin-bottom: 20px; }
            .form-group label { display: block; margin-bottom: 8px; font-weight: 500; color: #333; }
            .form-control {
                width: 100%;
                padding: 12px;
                border: 1px solid #ddd;
                border-radius: 8px;
                font-family: inherit;
                font-size: 14px;
            }
            .form-control:focus { border-color: var(--primary); outline: none; }

            /* --- ALERT BOX --- */
            .alert {
                padding: 15px;
                margin-bottom: 20px;
                border-radius: 8px;
                font-size: 14px;
                display: flex;
                align-items: center;
                gap: 10px;
            }
            .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
            .alert-danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

            /* --- PRINT --- */
            @media print {
                .sidebar, .btn, .search-box, .modal { display: none !important; }
                body { background: white; height: auto; display: block; }
                .content { padding: 0; margin: 0; overflow: visible; }
                .card { box-shadow: none; padding: 0; margin: 0; border: none; }
                .print-header { display: block !important; text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
                th, td { border: 1px solid #000; padding: 8px; font-size: 12px; }
                .page-title { text-align: center; margin-bottom: 10px; }
            }
            .print-header { display: none; }
        </style>
    </head>
    <body>
        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="sidebar-header"><h2>PERPUSTAKAAN</h2></div>
            <div class="sidebar-menu">
                <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
                <a href="buku.php"><i class="fas fa-book"></i> Data Buku</a>
                <a href="anggota.php"><i class="fas fa-users"></i> Data Anggota</a>
                <a href="transaksi.php" class="active"><i class="fas fa-exchange-alt"></i> Transaksi</a>
                <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        
        <!-- CONTENT -->
        <div class="content">
            <div class="print-header">
                <h2>Laporan Transaksi Peminjaman</h2>
                <p>Dicetak pada: <?= date('d-m-Y H:i'); ?></p>
            </div>

            <h2 class="page-title">Data Transaksi Peminjaman</h2>
            
            <div class="card">
                <!-- Alert Pesan -->
                <?php if(isset($succ_msg)){ ?>
                    <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $succ_msg; ?></div>
                <?php } ?>
                <?php if(isset($err_msg)){ ?>
                    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= $err_msg; ?></div>
                <?php } ?>

                <div class="table-header">
                    <!-- Tombol Tambah Manual -->
                    <button class="btn btn-primary" onclick="document.getElementById('modalPinjam').style.display='flex'">
                        <i class="fas fa-plus"></i> Pinjam Buku (Manual)
                    </button>
                    
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <div class="search-box">
                            <input type="text" id="searchInput" placeholder="Cari Siswa, Judul..." onkeyup="searchTable()">
                            <i class="fas fa-search"></i>
                        </div>
                        <button onclick="window.print()" class="btn btn-primary" style="background: var(--dark);">
                            <i class="fas fa-print"></i>
                        </button>
                    </div>
                </div>

                <div class="table-container">
                    <table id="transactionTable">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th>Siswa</th>
                                <th>Judul Buku</th>
                                <th>Tgl Pinjam</th>
                                <th>Tgl Kembali</th>
                                <th>Status</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $where = "";
                            if(isset($_GET['q']) && !empty($_GET['q'])){
                                $keyword = mysqli_real_escape_string($conn, $_GET['q']);
                                $where = " WHERE s.nama_lengkap LIKE '%$keyword%' OR b.judul LIKE '%$keyword%' OR t.status LIKE '%$keyword%' ";
                            }

                            $no = 1;
                            $query = mysqli_query($conn, "SELECT t.*, s.nama_lengkap, b.judul 
                                                         FROM transaksi t 
                                                         JOIN siswa s ON t.id_siswa = s.id 
                                                         JOIN buku b ON t.id_buku = b.id 
                                                         $where
                                                         ORDER BY t.id DESC");
                            
                            if(mysqli_num_rows($query) > 0):
                                while($row = mysqli_fetch_assoc($query)){
                                    $badgeClass = ($row['status'] == 'Dipinjam') ? 'badge-dipinjam' : 'badge-kembali';
                                    $badgeIcon = ($row['status'] == 'Dipinjam') ? '<i class="fas fa-clock"></i>' : '<i class="fas fa-check"></i>';
                            ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><div style="font-weight: 600;"><?= htmlspecialchars($row['nama_lengkap']); ?></div></td>
                                <td><?= htmlspecialchars($row['judul']); ?></td>
                                <td><?= $row['tgl_pinjam']; ?></td>
                                <td><?= $row['tgl_kembali']; ?></td>
                                <td><span class="badge <?= $badgeClass; ?>"><?= $badgeIcon; ?> <?= $row['status']; ?></span></td>
                                <td>
                                    <?php if($row['status'] == 'Dipinjam'){ ?>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="id_transaksi" value="<?= $row['id']; ?>">
                                        <input type="hidden" name="status" value="Dikembalikan">
                                        <button type="submit" name="update_status" class="btn btn-success" onclick="return confirm('Konfirmasi pengembalian buku ini?')">
                                            <i class="fas fa-check-circle"></i> Kembali
                                        </button>
                                    </form>
                                    <?php } else { ?>
                                        <span style="color: var(--success); font-weight: 600;"><i class="fas fa-check-double"></i> Selesai</span>
                                    <?php } ?>
                                </td>
                            </tr>
                            <?php } 
                            else: ?>
                                <tr><td colspan="7" style="text-align: center; padding: 20px;">Data tidak ditemukan.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- MODAL PEMINJAMAN MANUAL -->
        <div id="modalPinjam" class="modal">
            <div class="modal-content">
                <span class="close-modal" onclick="document.getElementById('modalPinjam').style.display='none'">&times;</span>
                <h3 style="margin-bottom: 20px; color: var(--primary);">Peminjaman Manual</h3>
                
                <form method="POST">
                    <div class="form-group">
                        <label>Pilih Siswa</label>
                        <select name="id_siswa" class="form-control" required>
                            <option value="">-- Pilih Siswa --</option>
                            <?php
                            $siswa = mysqli_query($conn, "SELECT * FROM siswa ORDER BY nama_lengkap ASC");
                            while($s = mysqli_fetch_assoc($siswa)){
                                echo "<option value='".$s['id']."'>".$s['nama_lengkap']." (".$s['nis'].")</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Pilih Buku</label>
                        <select name="id_buku" class="form-control" required>
                            <option value="">-- Pilih Buku --</option>
                            <?php
                            // Hanya tampilkan buku yang stoknya > 0
                            $buku = mysqli_query($conn, "SELECT * FROM buku WHERE stok > 0 ORDER BY judul ASC");
                            while($b = mysqli_fetch_assoc($buku)){
                                echo "<option value='".$b['id']."'>".$b['judul']." (Stok: ".$b['stok'].")</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Kembali (Otomatis 7 Hari)</label>
                        <input type="text" class="form-control" value="<?= date('d-m-Y', strtotime('+7 days')); ?>" readonly style="background: #eee;">
                    </div>

                    <button type="submit" name="pinjam_manual" class="btn btn-primary" style="width: 100%; justify-content: center;">
                        <i class="fas fa-save"></i> Simpan Transaksi
                    </button>
                </form>
            </div>
        </div>

        <script>
            function searchTable() {
                var input, filter, table, tr, td, i, txtValue;
                input = document.getElementById("searchInput");
                filter = input.value.toUpperCase();
                table = document.getElementById("transactionTable");
                tr = table.getElementsByTagName("tr");
                for (i = 1; i < tr.length; i++) {
                    tdName = tr[i].getElementsByTagName("td")[1];
                    tdTitle = tr[i].getElementsByTagName("td")[2];
                    tdStatus = tr[i].getElementsByTagName("td")[5];
                    if (tdName || tdTitle || tdStatus) {
                        txtName = tdName.textContent || tdName.innerText;
                        txtTitle = tdTitle.textContent || tdTitle.innerText;
                        txtStatus = tdStatus.textContent || tdStatus.innerText;
                        if (txtName.toUpperCase().indexOf(filter) > -1 || txtTitle.toUpperCase().indexOf(filter) > -1 || txtStatus.toUpperCase().indexOf(filter) > -1) {
                            tr[i].style.display = "";
                        } else {
                            tr[i].style.display = "none";
                        }
                    }       
                }
            }
            
            // Tutup modal jika klik di luar area modal
            window.onclick = function(event) {
                var modal = document.getElementById('modalPinjam');
                if (event.target == modal) {
                    modal.style.display = "none";
                }
            }
        </script>
    </body>
    </html>
    <?php
    exit;
}

// ==========================================
// BAGIAN 2: LOGIKA UNTUK SISWA
// ==========================================
if(!isset($_SESSION['siswa_id'])){ header("Location: login_siswa.php"); exit; }

if(isset($_POST['kembalikan'])){
    $id_transaksi = $_POST['id_transaksi'];
    $id_buku = $_POST['id_buku'];
    $update_transaksi = mysqli_query($conn, "UPDATE transaksi SET status = 'Dikembalikan' WHERE id = '$id_transaksi'");
    $update_stok = mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id = '$id_buku'");
    if($update_transaksi && $update_stok){ $_SESSION['sukses'] = "Buku berhasil dikembalikan!"; } 
    else { $_SESSION['error'] = "Gagal mengembalikan buku."; }
    header("Location: riwayat_siswa.php");
    exit;
}

if(isset($_GET['id_buku'])){
    $id_buku = $_GET['id_buku'];
    $id_siswa = $_SESSION['siswa_id'];
    $query_buku = mysqli_query($conn, "SELECT * FROM buku WHERE id = '$id_buku'");
    $data_buku = mysqli_fetch_assoc($query_buku);

    if($data_buku && $data_buku['stok'] > 0){
        $cek_pinjam = mysqli_query($conn, "SELECT * FROM transaksi WHERE id_siswa = '$id_siswa' AND id_buku = '$id_buku' AND status = 'Dipinjam'");
        if(mysqli_num_rows($cek_pinjam) > 0){ $_SESSION['error'] = "Anda sedang meminjam buku ini!"; } 
        else {
            $tgl_kembali = date('Y-m-d', strtotime('+7 days')); 
            $insert = mysqli_query($conn, "INSERT INTO transaksi (id_anggota, id_siswa, id_buku, tgl_pinjam, tgl_kembali, status) VALUES (NULL, '$id_siswa', '$id_buku', NOW(), '$tgl_kembali', 'Dipinjam')");
            if($insert){
                $update_stok = mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id = '$id_buku'");
                $_SESSION['sukses'] = "Buku berhasil dipinjam!";
            } else { $_SESSION['error'] = "Gagal menyimpan ke database."; }
        }
    } else { $_SESSION['error'] = "Stok buku habis atau buku tidak ditemukan."; }
    header("Location: katalog_siswa.php");
    exit;
} else {
    header("Location: dashboard_siswa.php");
    exit;
}
?>