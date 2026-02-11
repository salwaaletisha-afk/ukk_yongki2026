<?php
session_start();
include 'koneksi.php';

// 1. Jika SISWA sudah login, tendang ke dashboard SISWA
if(isset($_SESSION['siswa_id'])){ 
    header("Location: dashboard_siswa.php"); 
    exit; 
}

// 2. Jika ADMIN sudah login, tendang ke dashboard ADMIN
if(isset($_SESSION['admin_id'])){ 
    header("Location: dashboard.php"); 
    exit; 
}

// Logika Login Admin
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Ganti password hashing jika perlu, ini sesuai kode asli Anda
    $result = mysqli_query($conn, "SELECT * FROM admin WHERE username = '$username' AND password = '$password'");
    
    if(mysqli_num_rows($result) === 1){
        $row = mysqli_fetch_assoc($result);
        $_SESSION['admin_id'] = $row['id'];
        $_SESSION['admin_user'] = $row['username'];
        header("Location: dashboard.php"); exit;
    } else {
        $error = true;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <!-- Font Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <!-- FontAwesome Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            /* Background Gradient HIJAU */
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
            margin: 0 0 10px 0;
            color: #333;
            font-weight: 600;
        }

        .icon-user {
            font-size: 40px;
            color: #11998e; /* Warna Ikon Hijau */
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 12px 15px;
            margin: 10px 0;
            border: 2px solid #eee;
            border-radius: 50px;
            box-sizing: border-box;
            outline: none;
            transition: 0.3s;
            background: #f9f9f9;
        }

        input:focus {
            border-color: #11998e; /* Warna fokus hijau */
            background: white;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: linear-gradient(to right, #11998e, #38ef7d); /* Tombol Hijau */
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
            color: #11998e; /* Link Hijau */
            text-decoration: none;
            font-weight: 600;
        }

        a:hover {
            text-decoration: underline;
        }

        .error-msg {
            color: #e74c3c;
            font-size: 13px;
            margin-bottom: 15px;
            background: #fcebe9;
            padding: 8px;
            border-radius: 8px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="box">
        <!-- Ikon Admin -->
        <div class="icon-user">
            <i class="fas fa-user-shield"></i>
        </div>
        
        <h2>Login Admin</h2>
        
        <?php if(isset($error)) echo "<p class='error-msg'><i class='fas fa-exclamation-circle'></i> Username/Password Salah!</p>"; ?>
        
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">MASUK <i class="fas fa-arrow-right"></i></button>
        </form>
        
        <p>Login sebagai Siswa? <a href="login_siswa.php">Klik di sini</a></p>
    </div>
</body>
</html>