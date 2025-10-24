<?php
session_start();

// Cek apakah user sudah login sebagai dokter
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'dokter') {
  header("Location: ../index.html"); // arahkan ke halaman login jika belum login
  exit();
}

// Ambil nama dokter dari session
$nama_dokter = isset($_SESSION['nama_dokter']) ? $_SESSION['nama_dokter'] : 'Nama Dokter';
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Dokter — Klinik Sehat</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 flex min-h-screen text-gray-800">

  <!-- Sidebar -->
  <aside class="w-64 bg-gradient-to-b from-emerald-600 to-teal-700 text-white flex flex-col">
    <div class="p-6 border-b border-emerald-500">
      <h1 class="text-2xl font-bold">🏥 Klinik Sehat</h1>
      <p class="text-sm opacity-80 mt-1">Dashboard Dokter</p>
    </div>

    <nav class="flex-1 p-4 space-y-2">
      <a href="dashboard.php" class="block py-2.5 px-4 rounded-lg bg-emerald-700 font-semibold hover:bg-emerald-500 transition">🏠 Home</a>
      <a href="pasien.php" class="block py-2.5 px-4 rounded-lg hover:bg-emerald-500 transition">👨‍⚕️ Daftar Pasien</a>
      <a href="jadwal.php" class="block py-2.5 px-4 rounded-lg hover:bg-emerald-500 transition">🗓 Jadwal Praktek</a>
      <a href="../php/logout.php" class="block py-2.5 px-4 rounded-lg hover:bg-red-500 bg-red-600 mt-8 transition">🚪 Logout</a>
    </nav>

    <div class="p-4 text-center text-xs bg-emerald-800">
      &copy; 2025 Klinik Sehat
    </div>
  </aside>

  <!-- Main Content -->
  <main class="flex-1 p-8">
    <header class="flex items-center justify-between mb-8">
      <div>
        <h2 class="text-2xl font-bold text-emerald-700">Selamat Datang, <?php echo htmlspecialchars($nama_dokter); ?> 👋</h2>
        <p class="text-gray-500">Semoga harimu menyenangkan di Klinik Sehat.</p>
      </div>
      <div class="flex items-center gap-3">
        <span class="font-semibold text-gray-700">👨‍⚕️ Dokter</span>
      </div>
    </header>

    <!-- Statistik singkat -->
    <section class="grid md:grid-cols-3 gap-6 mb-10">
      <div class="bg-white rounded-xl shadow p-6 border-t-4 border-emerald-500">
        <h3 class="text-sm font-semibold text-gray-500">Pasien Hari Ini</h3>
        <p class="text-3xl font-bold text-emerald-600 mt-2">12</p>
      </div>
      <div class="bg-white rounded-xl shadow p-6 border-t-4 border-blue-500">
        <h3 class="text-sm font-semibold text-gray-500">Total Pasien Bulan Ini</h3>
        <p class="text-3xl font-bold text-blue-600 mt-2">89</p>
      </div>
      <div class="bg-white rounded-xl shadow p-6 border-t-4 border-teal-500">
        <h3 class="text-sm font-semibold text-gray-500">Jadwal Praktek Aktif</h3>
        <p class="text-3xl font-bold text-teal-600 mt-2">5</p>
      </div>
    </section>

    <!-- Daftar Pasien Hari Ini -->
    <section class="bg-white shadow rounded-xl p-6">
      <h3 class="text-lg font-semibold text-emerald-700 mb-4">🧾 Daftar Pasien Hari Ini</h3>

      <table class="w-full border-collapse">
        <thead>
          <tr class="bg-emerald-600 text-white text-sm">
            <th class="py-3 px-4 text-left">No</th>
            <th class="py-3 px-4 text-left">Nama Pasien</th>
            <th class="py-3 px-4 text-left">Jenis Perawatan</th>
            <th class="py-3 px-4 text-left">Keluhan</th>
            <th class="py-3 px-4 text-center">Status</th>
          </tr>
        </thead>
        <tbody class="text-sm">
          <tr class="border-b hover:bg-gray-50">
            <td class="py-3 px-4">1</td>
            <td class="py-3 px-4">Budi Santoso</td>
            <td class="py-3 px-4">Rawat Jalan</td>
            <td class="py-3 px-4">Demam dan batuk</td>
            <td class="py-3 px-4 text-center"><span class="text-emerald-600 font-semibold">Selesai</span></td>
          </tr>
          <tr class="border-b hover:bg-gray-50">
            <td class="py-3 px-4">2</td>
            <td class="py-3 px-4">Siti Aminah</td>
            <td class="py-3 px-4">Rawat Inap (Kelas 1)</td>
            <td class="py-3 px-4">Infeksi lambung</td>
            <td class="py-3 px-4 text-center"><span class="text-yellow-500 font-semibold">Dalam Perawatan</span></td>
          </tr>
          <tr class="border-b hover:bg-gray-50">
            <td class="py-3 px-4">3</td>
            <td class="py-3 px-4">Rahmat Fikri</td>
            <td class="py-3 px-4">Rawat Jalan</td>
            <td class="py-3 px-4">Sakit kepala</td>
            <td class="py-3 px-4 text-center"><span class="text-blue-600 font-semibold">Menunggu</span></td>
          </tr>
        </tbody>
      </table>
    </section>
  </main>

</body>
</html>
