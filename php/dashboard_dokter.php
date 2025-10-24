<?php
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['dokter'])) {
  header("Location: login_dokter.php");
  exit;
}

$dokter = $_SESSION['dokter'];

// Ambil daftar pasien untuk dokter yang sedang login
$query = mysqli_query($koneksi, "SELECT * FROM tb_pasien WHERE dokter_tujuan='$dokter' ORDER BY id_pasien DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Dokter - Klinik</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f6f8fc;
      font-family: 'Segoe UI', sans-serif;
    }
    .navbar {
      background-color: #304FFE;
    }
    .navbar-brand, .nav-link, .navbar-text {
      color: white !important;
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .status-menunggu {
      color: orange;
      font-weight: 600;
    }
    .status-selesai {
      color: green;
      font-weight: 600;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Dashboard Dokter</a>
    <span class="navbar-text ms-auto">
      Halo, <strong><?php echo $dokter; ?></strong> 👋
    </span>
    <a href="logout.php" class="btn btn-danger ms-3">Logout</a>
  </div>
</nav>

<div class="container mt-4">
  <div class="card p-4">
    <h3>Daftar Pasien Anda</h3>
    <p>Berikut adalah daftar pasien yang memilih Anda sebagai dokter tujuan.</p>

    <table class="table table-bordered table-hover align-middle">
      <thead class="table-primary">
        <tr>
          <th>No</th>
          <th>Nama Pasien</th>
          <th>Umur</th>
          <th>Keluhan</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        while ($data = mysqli_fetch_assoc($query)) {
          echo "<tr>
            <td>{$no}</td>
            <td>{$data['nama']}</td>
            <td>{$data['umur']}</td>
            <td>{$data['keluhan']}</td>
            <td class='".($data['status']=='Menunggu' ? 'status-menunggu' : 'status-selesai')."'>{$data['status']}</td>
            <td>
              <a href='proses_periksa.php?id={$data['id_pasien']}' class='btn btn-success btn-sm'>Tandai Selesai</a>
            </td>
          </tr>";
          $no++;
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
