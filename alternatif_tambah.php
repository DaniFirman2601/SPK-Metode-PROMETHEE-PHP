<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $kode = $_POST['kode'];
  $nama = $_POST['nama'];

  // Simpan ke tabel alternatif
  $conn->query("INSERT INTO alternatif (kode, nama) VALUES ('$kode', '$nama')");

  // Cek apakah kolom alternatif sudah ditentukan (misal 'nama_siswa')
  $alt_col_res = $conn->query("SHOW COLUMNS FROM beasiswa_data");
  $alt_col = null;

  while ($col = $alt_col_res->fetch_assoc()) {
    // Contoh: cari kolom yang mengandung 'nama' atau 'alternatif'
    if (stripos($col['Field'], 'nama') !== false || stripos($col['Field'], 'alternatif') !== false) {
      $alt_col = $col['Field'];
      break;
    }
  }

  // Jika tidak ditemukan, ambil kolom pertama
  if (!$alt_col && $alt_col_res->num_rows > 0) {
    $alt_col_res->data_seek(0);
    $first = $alt_col_res->fetch_assoc();
    $alt_col = $first['Field'];
  }

  // Tambahkan ke beasiswa_data
  if ($alt_col) {
    // Siapkan kolom lain dengan NULL agar tidak error
    $data_row = $conn->query("SHOW COLUMNS FROM beasiswa_data");
    $columns = [];
    $values = [];

    while ($col = $data_row->fetch_assoc()) {
      $col_name = $col['Field'];
      $columns[] = "`$col_name`";
      if ($col_name == $alt_col) {
        $values[] = "'" . $conn->real_escape_string($nama) . "'";
      } else {
        $values[] = "NULL";
      }
    }

    $sql = "INSERT INTO beasiswa_data (" . implode(",", $columns) . ") VALUES (" . implode(",", $values) . ")";
    $conn->query($sql);
  }

  header("Location: alternatif.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <title>Tambah Alternatif</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center font-sans">
  <form method="POST" class="bg-white w-full max-w-xl p-8 rounded-2xl shadow-2xl">
    <h2 class="text-2xl font-bold mb-6 text-blue-700 flex items-center gap-2">
      ➕ Tambah Alternatif
    </h2>
    <div class="mb-4">
      <label class="block font-semibold mb-1 text-gray-700">Kode Alternatif</label>
      <input name="kode" required class="w-full border border-gray-300 p-3 rounded-lg focus:outline-blue-500" />
    </div>
    <div class="mb-6">
      <label class="block font-semibold mb-1 text-gray-700">Nama Alternatif</label>
      <input name="nama" required class="w-full border border-gray-300 p-3 rounded-lg focus:outline-blue-500" />
    </div>
    <div class="flex justify-between">
      <a href="alternatif.php" class="text-blue-600 hover:underline font-semibold">← Kembali</a>
      <button class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-semibold">Simpan</button>
    </div>
  </form>
</body>

</html>