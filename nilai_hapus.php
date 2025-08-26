<?php
include 'koneksi.php';

if (!isset($_GET['alternatif'])) {
  echo "Data tidak ditemukan.";
  exit;
}

$nisn = $conn->real_escape_string($_GET['alternatif']);

// Cari id_alternatif berdasarkan nama siswa
$getAlt = $conn->query("SELECT id FROM alternatif WHERE nama = '$nisn'");

if ($getAlt && $getAlt->num_rows > 0) {
  $alt = $getAlt->fetch_assoc();
  $id_alt = $alt['id'];

  // Hapus dari tabel nilai
  $conn->query("DELETE FROM nilai WHERE id_alternatif = $id_alt");

  // Hapus dari tabel alternatif
  $conn->query("DELETE FROM alternatif WHERE id = $id_alt");

  // Hapus dari tabel beasiswa_data
  $conn->query("DELETE FROM beasiswa_data WHERE nisn = '$nisn'");

  // Redirect kembali ke halaman data uji
  header("Location: data_uji.php");
  exit;
} else {
  echo "Data alternatif tidak ditemukan.";
  exit;
}
