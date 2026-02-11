<?php
session_start();
include 'koneksi.php';

// Redirect jika sudah login
if(isset($_SESSION['siswa_id'])){ 
    header("Location: dashboard_siswa.php"); 
    exit; 
}

 $error_msg = "";

if(isset($_POST['login'])){
    // 1. Bersihkan input dari spasi berlebih di awal/akhir
    $username = trim($_POST['username']);
    $password = trim($_POST['password']); 
    
    // 2. Cegah error jika ada tanda kutip di password
    $username = mysqli_real_escape_string($conn, $username);
    $password = mysqli_real_escape_string($conn, $password);

    // 3. Cek koneksi database
    if (!$conn) {
        $error_msg = "Koneksi Database Gagal!";
    } else {
        // 4. Cari username (Case Insensitive = Tidak peduli huruf besar/kecil)
        // Menggunakan LOWER agar 'Admin' sama dengan 'admin'
        $query = "SELECT * FROM siswa WHERE LOWER(username) = LOWER('$username')";
        $result = mysqli_query($conn, $query);

        if(mysqli_num_rows($result) === 1){
            $row = mysqli_fetch_assoc($result);
            
            // 5. Cek Password (DIPERBAIKI)
            // Menambahkan trim() untuk membuang spasi tak terlihat dari database
            if(trim($password) === trim($row['password'])){
                
                // Cek apakah kolom id ada, jika tidak gunakan nama kolom lain jika perlu
                $_SESSION['siswa_id'] = $row['id'];
                $_SESSION['nama_siswa'] = $row['nama_lengkap']; // Pastikan kolom di DB bernama 'nama_lengkap'
                
                header("Location: dashboard_siswa.php"); 
                exit;
            } else {
                // --- MODE DEBUG (Hapus bagian dalam ini jika sudah berhasil) ---
                // Pesan error akan menampilkan password asli dari database
                $pass_db = $row['password'];
                $error_msg = "Password salah! <br> <small>Ketik: <b>$password</b> | DB: <b>$pass_db</b></small>";
                // ---------------------------------------------------------
            }
        } else {
            // Jika Username Tidak Ditemukan
            $error_msg = "Username '$username' tidak ditemukan di tabel siswa!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Siswa</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); margin: 0; }
        .box { background: white; padding: 50px 40px; border-radius: 20px; box-shadow: 0 15px 25px rgba(0,0,0,0.2); width: 400px; text-align: center; transition: transform 0.3s; } /* Lebar box sedikit diperbesar */
        .box:hover { transform: translateY(-5px); }
        h2 { margin: 0 0 10px 0; color: #333; font-weight: 600; }
        .icon-user { font-size: 40px; color: #11998e; margin-bottom: 20px; }
        input { width: 100%; padding: 12px 15px; margin: 10px 0; border: 2px solid #eee; border-radius: 50px; box-sizing: border-box; outline: none; transition: 0.3s; background: #f9f9f9; }
        input:focus { border-color: #11998e; background: white; }
        button { width: 100%; padding: 12px; margin-top: 20px; background: linear-gradient(to right, #11998e, #38ef7d); color: white; border: none; border-radius: 50px; cursor: pointer; font-weight: 600; font-size: 16px; transition: 0.3s; box-shadow: 0 5px 15px rgba(17, 153, 142, 0.4); }
        button:hover { transform: scale(1.02); box-shadow: 0 8px 20px rgba(17, 153, 142, 0.6); }
        p { color: #666; font-size: 14px; margin-top: 20px; }
        a { color: #11998e; text-decoration: none; font-weight: 600; }
        .error-msg { color: #c0392b; font-size: 13px; margin-bottom: 15px; background: #fcebe9; padding: 10px; border-radius: 8px; display: inline-block; border: 1px solid #fadbd8; line-height: 1.4; }
    </style>
</head>
<body>
    <div class="box">
        <div class="icon-user"><i class="fas fa-user-graduate"></i></div>
        <h2>Login Siswa</h2>
        
        <!-- Menampilkan Error Spesifik (Termasuk info debug password) -->
        <?php if($error_msg != "") { ?>
            <p class='error-msg'><i class="fas fa-exclamation-circle"></i> <?php echo $error_msg; ?></p>
        <?php } ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required autocomplete="off">
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">MASUK <i class="fas fa-arrow-right"></i></button>
        </form>
        <p>Login sebagai Admin? <a href="index.php">Klik di sini</a></p>
    </div>
</body>
</html>