<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
  $id = intval($_GET['id']);

  // Ambil nama kriteria terlebih dahulu
  $get = $conn->query("SELECT nama FROM kriteria WHERE id = $id");
  if ($get && $get->num_rows > 0) {
    $k = $get->fetch_assoc();
    $nama_kriteria = $k['nama'];

    // Hapus kolom dari beasiswa_data (perhatikan SQL Injection, pastikan $nama_kriteria aman)
    $conn->query("ALTER TABLE beasiswa_data DROP COLUMN `$nama_kriteria`");

    // Hapus dari tabel kriteria
    $conn->query("DELETE FROM kriteria WHERE id = $id");
  }
}

header("Location: kriteria.php");
exit;
