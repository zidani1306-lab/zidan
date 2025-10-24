<?php
// php/login.php
session_start();

// Koneksi database
$koneksi = new mysqli("localhost", "root", "", "klinik_sehat");
if ($koneksi->connect_error) {
  die("Koneksi gagal: " . $koneksi->connect_error);
}

// Jika form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username']);
  $password = trim($_POST['password']);
  $role     = trim($_POST['role']);

  if (empty($username) || empty($password) || empty($role)) {
    echo "<script>alert('Semua kolom wajib diisi!'); window.history.back();</script>";
    exit;
  }

  // Tentukan tabel login berdasarkan role
  if ($role === 'dokter') {
    $sql = "SELECT * FROM tb_dokter WHERE username = ?";
  } elseif ($role === 'resepsionis') {
    $sql = "SELECT * FROM tb_resepsionis WHERE username = ?";
  } else {
    echo "<script>alert('Peran tidak valid!'); window.history.back();</script>";
    exit;
  }

  $stmt = $koneksi->prepare($sql);
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $data = $result->fetch_assoc();

    // Cek password berdasarkan role
    $valid = false;
    if ($role === 'dokter' && md5($password) === $data['password']) {
      $valid = true;
    } elseif ($role === 'resepsionis' && password_verify($password, $data['password'])) {
      $valid = true;
    }

    if ($valid) {
      $_SESSION['login'] = true;
      $_SESSION['role']  = $role;
      $_SESSION['nama']  = ($role === 'dokter') ? $data['nama_dokter'] : $data['nama_lengkap'];

      // ✅ Arahkan otomatis sesuai role
      if ($role === 'dokter') {
        header("Location: ../php/dokter/dashboard.php");
      } else {
        header("Location: ../php/resepsionis/dashboard.php");
      }
      exit;
    } else {
      echo "<script>alert('Password salah!'); window.history.back();</script>";
      exit;
    }
  } else {
    echo "<script>alert('Username tidak ditemukan!'); window.history.back();</script>";
    exit;
  }

  $stmt->close();
}
$koneksi->close();
?>
