<?php
session_start();
include 'koneksi.php';

// Jika sudah login, langsung alihkan ke dashboard
if (isset($_SESSION['dokter'])) {
  header("Location: dashboard_dokter.php");
  exit;
}

// Proses login
if (isset($_POST['login'])) {
  $username = mysqli_real_escape_string($koneksi, $_POST['username']);
  $password_input = $_POST['password'];

  // Cek username di tabel dokter
  $query = mysqli_query($koneksi, "SELECT * FROM tb_dokter WHERE username='$username'");
  
  if ($query && mysqli_num_rows($query) > 0) {
      $data = mysqli_fetch_assoc($query);

      // Validasi password (bisa MD5 atau plaintext)
      if ($data['password'] === md5($password_input) || $data['password'] === $password_input) {
          $_SESSION['dokter'] = $data['nama_dokter'];
          $_SESSION['id_dokter'] = $data['id_dokter'];

          header("Location: dashboard_dokter.php");
          exit;
      } else {
          $error = "❌ Password salah!";
      }
  } else {
      $error = "⚠️ Username tidak ditemukan!";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Dokter | Klinik Sehat</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/login_dokter.css">
</head>
<body>
  <div class="login-container">
    <h2>Login Dokter 👨‍⚕️</h2>

    <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
      <div class="input-group">
        <label>Username</label>
        <input type="text" name="username" placeholder="Masukkan username" required>
      </div>
      <div class="input-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="Masukkan password" required>
      </div>
      <button type="submit" name="login">Masuk</button>
    </form>

    <a href="index.html" class="back-link">← Kembali ke Halaman Utama</a>
  </div>
</body>
</html>
