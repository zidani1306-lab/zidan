<?php
// resepsionis/dashboard.php
session_start();

// Pastikan sudah login sebagai resepsionis
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'resepsionis') {
  header("Location: ../index.html");
  exit;
}

$nama = $_SESSION['nama'];

// Koneksi database
$koneksi = new mysqli("localhost", "root", "", "klinik_sehat");
if ($koneksi->connect_error) {
  die("Koneksi gagal: " . $koneksi->connect_error);
}

// Ambil daftar pasien terbaru
$pasien = $koneksi->query("SELECT * FROM tb_pasien ORDER BY tanggal_daftar DESC LIMIT 8");
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Resepsionis — Klinik Sehat</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex">

  <!-- Sidebar -->
  <aside class="w-64 bg-gradient-to-b from-emerald-600 to-teal-700 text-white flex flex-col shadow-lg">
    <div class="px-6 py-8 border-b border-emerald-500">
      <h2 class="text-2xl font-bold mb-2">🏥 Klinik Sehat</h2>
      <p class="text-sm opacity-80">Resepsionis Dashboard</p>
    </div>

    <nav class="flex-grow px-4 py-6 space-y-3">
      <a href="#" class="flex items-center px-3 py-2 rounded-lg bg-emerald-700 font-medium">
        <span class="ml-2">🏠 Beranda</span>
      </a>
      <a href="../php/proses.php" class="flex items-center px-3 py-2 rounded-lg hover:bg-emerald-500 transition">
        <span class="ml-2">🩺 Pendaftaran Pasien</span>
      </a>
      <a href="#" class="flex items-center px-3 py-2 rounded-lg hover:bg-emerald-500 transition">
        <span class="ml-2">📋 Data Pasien</span>
      </a>
      <a href="#" class="flex items-center px-3 py-2 rounded-lg hover:bg-emerald-500 transition">
        <span class="ml-2">💳 Pembayaran</span>
      </a>
      <a href="../php/logout.php" class="flex items-center px-3 py-2 rounded-lg bg-red-600 hover:bg-red-700 transition">
        <span class="ml-2">🚪 Logout</span>
      </a>
    </nav>

    <footer class="text-center text-xs opacity-75 pb-4">
      &copy; 2025 Klinik Sehat
    </footer>
  </aside>

  <!-- Main Content -->
  <main class="flex-grow p-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
      <div>
        <h1 class="text-3xl font-bold text-gray-800">Selamat Datang, <?= htmlspecialchars($nama) ?> 👋</h1>
        <p class="text-gray-500">Semoga harimu menyenangkan di Klinik Sehat 💚</p>
      </div>
      <div class="bg-emerald-600 text-white px-4 py-2 rounded-lg shadow-md">
        <?= date("d M Y") ?>
      </div>
    </div>

    <!-- Cards -->
    <div class="grid md:grid-cols-3 gap-6 mb-8">
      <div class="bg-white rounded-xl shadow p-6 border-t-4 border-emerald-500">
        <h3 class="text-gray-500 text-sm font-medium">Pasien Hari Ini</h3>
        <p class="text-3xl font-bold text-emerald-600 mt-2">
          <?php
          $hari_ini = date('Y-m-d');
          $count = $koneksi->query("SELECT COUNT(*) AS total FROM tb_pasien WHERE DATE(tanggal_daftar) = '$hari_ini'");
          echo $count->fetch_assoc()['total'];
          ?>
        </p>
      </div>

      <div class="bg-white rounded-xl shadow p-6 border-t-4 border-blue-500">
        <h3 class="text-gray-500 text-sm font-medium">Total Pasien</h3>
        <p class="text-3xl font-bold text-blue-600 mt-2">
          <?php
          $total = $koneksi->query("SELECT COUNT(*) AS total FROM tb_pasien");
          echo $total->fetch_assoc()['total'];
          ?>
        </p>
      </div>

      <div class="bg-white rounded-xl shadow p-6 border-t-4 border-teal-500">
        <h3 class="text-gray-500 text-sm font-medium">Status Proses</h3>
        <p class="text-3xl font-bold text-teal-600 mt-2">
          <?php
          $proses = $koneksi->query("SELECT COUNT(*) AS total FROM tb_pasien WHERE status = 'Proses'");
          echo $proses->fetch_assoc()['total'];
          ?>
        </p>
      </div>
    </div>

    <!-- Tabel Data Pasien -->
    <section class="bg-white rounded-xl shadow-lg p-6">
      <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
        📋 Daftar Pasien Terbaru
      </h2>

      <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-200 rounded-lg">
          <thead class="bg-emerald-600 text-white">
            <tr>
              <th class="py-3 px-4 text-left">Nama</th>
              <th class="py-3 px-4 text-left">NIK</th>
              <th class="py-3 px-4 text-left">Usia</th>
              <th class="py-3 px-4 text-left">Keluhan</th>
              <th class="py-3 px-4 text-left">Dokter Tujuan</th>
              <th class="py-3 px-4 text-left">Status</th>
              <th class="py-3 px-4 text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($pasien->num_rows > 0): ?>
              <?php while ($row = $pasien->fetch_assoc()): ?>
                <tr class="border-b hover:bg-gray-50">
                  <td class="py-3 px-4"><?= htmlspecialchars($row['nama']) ?></td>
                  <td class="py-3 px-4"><?= htmlspecialchars($row['nik']) ?></td>
                  <td class="py-3 px-4"><?= htmlspecialchars($row['usia']) ?> th</td>
                  <td class="py-3 px-4"><?= htmlspecialchars($row['keluhan']) ?></td>
                  <td class="py-3 px-4"><?= htmlspecialchars($row['dokter_tujuan']) ?></td>
                  <td class="py-3 px-4">
                    <?php if ($row['status'] === 'Menunggu'): ?>
                      <span class="px-3 py-1 text-sm bg-yellow-100 text-yellow-700 rounded-full">Menunggu</span>
                    <?php elseif ($row['status'] === 'Proses'): ?>
                      <span class="px-3 py-1 text-sm bg-blue-100 text-blue-700 rounded-full">Proses</span>
                    <?php else: ?>
                      <span class="px-3 py-1 text-sm bg-green-100 text-green-700 rounded-full">Selesai</span>
                    <?php endif; ?>
                  </td>
                  <td class="py-3 px-4 text-center">
                    <a href="#" class="text-emerald-600 hover:underline font-medium">Detail</a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="text-center py-4 text-gray-500">Belum ada data pasien.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>
</body>
</html>
