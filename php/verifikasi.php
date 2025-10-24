<?php
include 'koneksi.php';
$id = $_GET['id'];
mysqli_query($koneksi, "UPDATE tb_pasien SET status='Diperiksa' WHERE id_pasien='$id'");
header("Location: dashboard_dokter.php");
exit;
?>
