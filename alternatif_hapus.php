<?php
session_start();
include 'koneksi.php';

// Cek jika user bukan admin
if (!isset($_SESSION['nama']) || $_SESSION['role'] != 'admin') {
  header("Location: login.php");
  exit;
}

// Cek parameter id yang dikirim
if (isset($_GET['id'])) {
  $id = intval($_GET['id']);

  // Ambil nama alternatif terlebih dahulu
  $stmt_get = $conn->prepare("SELECT nama FROM alternatif WHERE id = ?");
  $stmt_get->bind_param("i", $id);
  $stmt_get->execute();
  $result = $stmt_get->get_result();
  $row = $result->fetch_assoc();

  if ($row) {
    $nama_alt = $row['nama'];

    // Hapus dari tabel nilai
    $stmt_nilai = $conn->prepare("DELETE FROM nilai WHERE id_alternatif = ?");
    $stmt_nilai->bind_param("i", $id);
    $stmt_nilai->execute();

    // Hapus dari tabel beasiswa_data berdasarkan nama_siswa
    $stmt_beasiswa = $conn->prepare("DELETE FROM beasiswa_data WHERE nisn = ?");
    $stmt_beasiswa->bind_param("s", $nama_alt);
    $stmt_beasiswa->execute();

    // Hapus dari tabel alternatif
    $stmt_alt = $conn->prepare("DELETE FROM alternatif WHERE id = ?");
    $stmt_alt->bind_param("i", $id);
    $stmt_alt->execute();
  }

  // Redirect kembali ke halaman alternatif
  header("Location: alternatif.php");
  exit;
} else {
  // Jika tidak ada ID, redirect saja
  header("Location: alternatif.php");
  exit;
}
