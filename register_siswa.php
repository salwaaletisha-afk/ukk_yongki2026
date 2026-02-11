<?php
/* 
include 'koneksi.php';

if(isset($_POST['daftar'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $nama     = $_POST['nama']; 

    // 1. Cek apakah username sudah ada di tabel siswa
    $cek = mysqli_query($conn, "SELECT * FROM siswa WHERE username = '$username'");
    
    if(mysqli_num_rows($cek) > 0){
        echo "<script>alert('Username sudah dipakai!'); window.location='register_siswa.php';</script>";
    } else {
        
        // --- LOGIKA SIMPAN GANDA ---

        // A. Simpan ke Tabel Siswa (Untuk Login)
        $query_siswa = "INSERT INTO siswa (username, password, nama_lengkap) VALUES ('$username', '$password', '$nama')";
        $proses_siswa = mysqli_query($conn, $query_siswa);

        // B. Simpan ke Tabel Anggota (Untuk Muncul di Admin)
        $telepon = ''; 
        $alamat  = '';
        $query_anggota = "INSERT INTO anggota (nama, alamat, telepon) VALUES ('$nama', '$alamat', '$telepon')";
        $proses_anggota = mysqli_query($conn, $query_anggota);

        // Cek apakah kedua proses berhasil
        if($proses_siswa && $proses_anggota){
            echo "<script>alert('Pendaftaran Berhasil! Anda sudah terdaftar.'); window.location='login_siswa.php';</script>";
        } else {
            echo "<script>alert('Terjadi kesalahan sistem.');</script>";
        }
    }
}
*/
?>
<!--
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Siswa</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            margin: 0;
        }
        
        .box {
            background: white;
            padding: 50px 40px;
            border-radius: 20px;
            box-shadow: 0 15px 25px rgba(0,0,0,0.2); 
            width: 380px;
            text-align: center;
            transition: transform 0.3s;
        }

        .box:hover {
            transform: translateY(-5px);
        }

        h2 {
            margin: 0 0 15px 0;
            color: #333;
            font-weight: 600;
        }

        .icon-user {
            font-size: 40px;
            color: #11998e;
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 12px 15px;
            margin: 8px 0;
            border: 2px solid #eee;
            border-radius: 50px;
            box-sizing: border-box;
            outline: none;
            transition: 0.3s;
            background: #f9f9f9;
        }

        input:focus {
            border-color: #11998e;
            background: white;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            background: linear-gradient(to right, #11998e, #38ef7d);
            color: white;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            font-size: 16px;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(17, 153, 142, 0.4);
        }

        button:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 20px rgba(17, 153, 142, 0.6);
        }

        p {
            color: #666;
            font-size: 14px;
            margin-top: 20px;
        }
        
        a {
            color: #11998e;
            text-decoration: none;
            font-weight: 600;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="box">
        <div class="icon-user">
            <i class="fas fa-user-graduate"></i>
        </div>
        
        <h2>Daftar Siswa</h2>
        
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="text" name="nama" placeholder="Nama Lengkap" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="daftar">DAFTAR SEKARANG <i class="fas fa-arrow-right"></i></button>
        </form>
        
        <p>Sudah punya akun? <a href="login_siswa.php">Login di sini</a></p>
    </div>
</body>
</html>
-->