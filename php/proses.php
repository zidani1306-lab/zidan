<?php
// php/proses.php

// Konfigurasi koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "klinik_sehat";

// Buat koneksi
$koneksi = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($koneksi->connect_error) {
  die("Koneksi gagal: " . $koneksi->connect_error);
}

// Cek apakah form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Ambil data dari form
  $nama           = trim($_POST['nama']);
  $nik            = trim($_POST['nik']);
  $tgl_lahir      = trim($_POST['tgl_lahir']);
  $jenis_kelamin  = trim($_POST['jenis_kelamin']);
  $alamat         = trim($_POST['alamat']);
  $nohp           = trim($_POST['nohp']);
  $keluhan        = trim($_POST['keluhan']);

  // Validasi sederhana
  if (empty($nama) || empty($nik) || empty($tgl_lahir) || empty($jenis_kelamin) || empty($alamat) || empty($nohp) || empty($keluhan)) {
    echo "<script>alert('Semua kolom wajib diisi!'); window.history.back();</script>";
    exit;
  }

  // --- TABEL YANG DIGUNAKAN: tb_pasien ---
  // Karena tabel tb_pasien belum punya kolom untuk NIK, tgl_lahir, dll,
  // kita simpan data inti (nama, keluhan, dll) sesuai struktur tabel asli.
  // Kamu bisa tambahkan kolom tambahan di database nanti bila perlu.

  $sql = "INSERT INTO tb_pasien (nama, usia, keluhan, dokter_tujuan, tipe_kamar, status)
          VALUES (?, ?, ?, ?, ?, 'Menunggu')";

  // Hitung usia otomatis berdasarkan tanggal lahir
  $tanggal_lahir = new DateTime($tgl_lahir);
  $hari_ini = new DateTime();
  $usia = $hari_ini->diff($tanggal_lahir)->y;

  $dokter_tujuan = "Belum ditentukan";
  $tipe_kamar = "-";

  $stmt = $koneksi->prepare($sql);
  $stmt->bind_param("sisss", $nama, $usia, $keluhan, $dokter_tujuan, $tipe_kamar);

  if ($stmt->execute()) {
    echo "
    <html>
    <head>
      <meta charset='utf-8'>
      <title>Pendaftaran Berhasil</title>
      <link href='https://cdn.tailwindcss.com' rel='stylesheet'>
    </head>
    <body class='bg-green-50 flex items-center justify-center h-screen'>
      <div class='bg-white shadow-lg rounded-xl p-8 text-center max-w-md'>
        <h2 class='text-2xl font-semibold text-emerald-600 mb-4'>Pendaftaran Berhasil!</h2>
        <p class='text-gray-700 mb-6'>Terima kasih, <strong>$nama</strong>.<br>Data Anda telah tersimpan di sistem Klinik Sehat.</p>
        <a href='../index.html' class='bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700 transition'>Kembali ke Beranda</a>
      </div>
    </body>
    </html>";
  } else {
    echo "<script>alert('Terjadi kesalahan saat menyimpan data!'); window.history.back();</script>";
  }

  $stmt->close();
  $koneksi->close();
} else {
  header("Location: ../index.html");
  exit;
}
?>
