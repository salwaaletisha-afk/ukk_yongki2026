<?php
session_start();
include 'koneksi.php';

// Cek apakah ada ID Transaksi yang dikirim
if(!isset($_GET['id'])){ 
    echo "<script>alert('Data tidak ditemukan'); window.close();</script>";
    exit;
}

 $id_transaksi = $_GET['id'];

// Ambil detail transaksi lengkap (Join Siswa & Buku)
 $query = mysqli_query($conn, "SELECT t.*, s.nama_lengkap, s.nis, s.kelas, s.jk, b.judul, b.pengarang, b.penerbit 
                              FROM transaksi t 
                              JOIN siswa s ON t.id_siswa = s.id 
                              JOIN buku b ON t.id_buku = b.id 
                              WHERE t.id = '$id_transaksi'");

 $data = mysqli_fetch_assoc($query);

if(!$data){
    echo "<script>alert('Data Transaksi tidak valid'); window.close();</script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cetak Struk Transaksi</title>
    <style>
        /* Reset CSS Dasar */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Courier New', Courier, monospace; /* Font seperti struk */
            background-color: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        /* Container Kertas Struk */
        .struk-container {
            background: white;
            width: 350px; /* Lebar standar struk thermal */
            padding: 30px 20px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            border-radius: 5px;
            text-align: center;
            position: relative;
        }

        /* Header Perpustakaan */
        .header-logo {
            border-bottom: 2px dashed #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header-logo h2 {
            font-size: 18px;
            text-transform: uppercase;
            margin-bottom: 5px;
            letter-spacing: 1px;
        }
        .header-logo p {
            font-size: 11px;
            color: #666;
        }

        /* Info Transaksi */
        .info-transaksi {
            text-align: left;
            margin-bottom: 20px;
            font-size: 12px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        .label { font-weight: bold; color: #333; }
        .value { color: #555; }

        /* Box Data (Siswa & Buku) */
        .data-box {
            background: #f9f9f9;
            border: 1px solid #eee;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: left;
        }
        .data-box h3 {
            font-size: 12px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
            margin-bottom: 8px;
            text-transform: uppercase;
            color: #11998e;
        }
        .data-row {
            font-size: 12px;
            margin-bottom: 4px;
            line-height: 1.4;
        }

        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 12px;
            margin-bottom: 20px;
        }
        .status-dipinjam { background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
        .status-kembali { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }

        /* Footer */
        .footer {
            border-top: 2px dashed #333;
            padding-top: 15px;
            font-size: 10px;
            color: #777;
        }
        .ttd-area {
            margin-top: 30px;
            display: flex;
            justify-content: space-around;
        }
        .ttd-box {
            text-align: center;
        }
        .ttd-space {
            height: 40px;
        }

        /* Tombol Close (Hanya di layar) */
        .action-btn {
            margin-top: 20px;
        }
        .btn {
            padding: 8px 20px;
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-family: sans-serif;
            font-size: 13px;
        }
        .btn-print {
            background: #11998e;
            margin-right: 10px;
        }

        /* --- MEDIA PRINT --- */
        /* Saat di-print/Ctrl+P, sembunyikan background body & tombol */
        @media print {
            body { background: white; display: block; }
            .struk-container { 
                width: 100%; 
                box-shadow: none; 
                border: none; 
                padding: 0; 
                margin: 0; 
            }
            .action-btn { display: none; }
            .page-break { page-break-inside: avoid; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="struk-container">
        <!-- Header -->
        <div class="header-logo">
            <h2>Perpustakaan Sekolah</h2>
            <p>Jl. Pendidikan No. 123, Kota Belajar</p>
            <p>Telp: (021) 555-1234</p>
        </div>

        <!-- Info ID & Tanggal -->
        <div class="info-transaksi">
            <div class="info-row">
                <span class="label">ID Transaksi:</span>
                <span class="value">#<?= str_pad($data['id'], 5, "0", STR_PAD_LEFT); ?></span>
            </div>
            <div class="info-row">
                <span class="label">Tanggal Cetak:</span>
                <span class="value"><?= date('d-m-Y H:i'); ?></span>
            </div>
            <div class="info-row">
                <span class="label">Tanggal Pinjam:</span>
                <span class="value"><?= date('d-m-Y', strtotime($data['tgl_pinjam'])); ?></span>
            </div>
        </div>

        <!-- Data Siswa -->
        <div class="data-box">
            <h3><i class="fas fa-user"></i> Data Peminjam</h3>
            <div class="data-row">
                <span class="label">Nama:</span> <?= htmlspecialchars($data['nama_lengkap']); ?>
            </div>
            <div class="data-row">
                <span class="label">NIS:</span> <?= htmlspecialchars($data['nis']); ?>
            </div>
            <div class="data-row">
                <span class="label">Kelas:</span> <?= htmlspecialchars($data['kelas']); ?>
            </div>
        </div>

        <!-- Data Buku -->
        <div class="data-box">
            <h3><i class="fas fa-book"></i> Detail Buku</h3>
            <div class="data-row">
                <span class="label">Judul:</span> <?= htmlspecialchars($data['judul']); ?>
            </div>
            <div class="data-row">
                <span class="label">Pengarang:</span> <?= htmlspecialchars($data['pengarang']); ?>
            </div>
            <div class="data-row">
                <span class="label">Batas Kembali:</span> 
                <strong style="color: #e74c3c;">
                    <?= date('d-m-Y', strtotime($data['tgl_kembali'])); ?>
                </strong>
            </div>
        </div>

        <!-- Status -->
        <div>
            <?php 
            if($data['status'] == 'Dipinjam'){
                echo '<span class="status-badge status-dipinjam">STATUS: DIPINJAM</span>';
                echo '<p style="font-size:10px; color:#888; margin-top:5px;">*Harap kembalikan sebelum tanggal batas untuk menghindari denda.</p>';
            } else {
                echo '<span class="status-badge status-kembali">STATUS: DIKEMBALIKAN</span>';
                echo '<p style="font-size:10px; color:#888; margin-top:5px;">*Buku telah diterima kembali.</p>';
            }
            ?>
        </div>

        <!-- Tanda Tangan (Visual) -->
        <div class="ttd-area">
            <div class="ttd-box">
                <div class="ttd-space"></div>
                <p>Peminjam</p>
            </div>
            <div class="ttd-box">
                <div class="ttd-space"></div>
                <p>Admin Perpus</p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Terima kasih telah menggunakan layanan perpustakaan.</p>
            <p>Simpan struk ini sebagai bukti yang sah.</p>
        </div>
    </div>

    <!-- Tombol Kontrol (Hanya tampil jika tidak di-print) -->
    <div class="action-btn">
        <button onclick="window.print()" class="btn btn-print"><i class="fas fa-print"></i> Cetak Lagi</button>
        <button onclick="window.close()" class="btn"><i class="fas fa-times"></i> Tutup</button>
    </div>

</body>
</html>