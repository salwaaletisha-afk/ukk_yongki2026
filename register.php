<?php
include 'koneksi.php';
if(isset($_POST['register'])){
    $username = $_POST['username'];
    $password = $_POST['password']; // Di produksi gunakan password_hash()
    
    $cek = mysqli_query($conn, "SELECT * FROM admin WHERE username = '$username'");
    if(mysqli_num_rows($cek) > 0){
        echo "<script>alert('Username sudah ada!'); window.location='register.php';</script>";
    } else {
        mysqli_query($conn, "INSERT INTO admin (username, password) VALUES ('$username', '$password')");
        echo "<script>alert('Daftar Berhasil! Silakan Login.'); window.location='index.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Daftar Akun</title>
<style>body{font-family:sans-serif; display:flex; justify-content:center; align-items:center; height:100vh; background:#f0f2f5;} .box{background:white; padding:30px; border-radius:8px; width:300px; text-align:center;} input{width:100%; padding:10px; margin:5px 0; box-sizing:border-box;} button{width:100%; padding:10px; background:#28a745; color:white; border:none; cursor:pointer;}</style>
</head>
<body>
    <div class="box">
        <h3>Daftar Admin</h3>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="register">DAFTAR</button>
        </form>
        <p>Sudah punya akun? <a href="index.php">Login</a></p>
    </div>
</body>
</html>