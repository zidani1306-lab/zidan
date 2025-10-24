<?php
include 'koneksi.php'; // koneksi ke database

// Cek apakah form sudah dikirim
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $nama           = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $nik            = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $usia           = (int) $_POST['usia'];
    $jenis_kelamin  = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $alamat         = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $keluhan        = mysqli_real_escape_string($koneksi, $_POST['keluhan']);
    $dokter_tujuan  = mysqli_real_escape_string($koneksi, $_POST['dokter_tujuan']);
    
    // Status default saat baru daftar
    $status         = 'Menunggu';

    // Query simpan data
    $query = "INSERT INTO tb_pasien 
              (nama, nik, usia, jenis_kelamin, alamat, keluhan, dokter_tujuan, status)
              VALUES 
              ('$nama', '$nik', '$usia', '$jenis_kelamin', '$alamat', '$keluhan', '$dokter_tujuan', '$status')";

    if (mysqli_query($koneksi, $query)) {
        echo "
        <script>
            alert('Data pasien berhasil disimpan!');
            window.location.href = '../index.php'; // kembali ke halaman utama
        </script>";
    } else {
        echo "
        <script>
            alert('Gagal menyimpan data: " . mysqli_error($koneksi) . "');
            window.history.back();
        </script>";
    }
} else {
    echo "
    <script>
        alert('Akses ditolak!');
        window.location.href = '../index.php';
    </script>";
}
?>
