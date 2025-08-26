<?php

include 'koneksi.php';

if (session_status() == PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['nama']) || !isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
  header("Location: login.php");
  exit;
}
include 'header.php';
$pesan = "";

// Kosongkan semua tabel kecuali users
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kosongkan_semua'])) {
  $conn->query("SET foreign_key_checks = 0");
  $tabels = [
    "alternatif",
    "kriteria",
    "nilai",
    "beasiswa_data",
    "hasil_perhitungan",
    "konversi_bobot",
    "konversi_huruf"
  ];

  foreach ($tabels as $tabel) {
    $conn->query("TRUNCATE TABLE $tabel");
  }
  $conn->query("SET foreign_key_checks = 1");

  $pesan = "<div class='bg-red-100 text-red-800 px-4 py-3 rounded mb-4'>🗑️ Semua tabel (kecuali users) berhasil dikosongkan.</div>";
}

// Upload CSV dan simpan ke beasiswa_data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
  $file = $_FILES['csv_file']['tmp_name'];
  if (is_uploaded_file($file)) {
    $handle = fopen($file, 'r');
    if ($handle !== false) {
      // Kosongkan tabel beasiswa_data terlebih dahulu
      $conn->query("DELETE FROM beasiswa_data");

      // Ambil header CSV (nama kolom)
      $headers = fgetcsv($handle, 1000, ',');

      // Ambil daftar kolom saat ini dari tabel
      $existing_columns = [];
      $res = $conn->query("SHOW COLUMNS FROM beasiswa_data");
      while ($row = $res->fetch_assoc()) {
        $existing_columns[] = $row['Field'];
      }

      // Tambahkan kolom jika belum ada di tabel
      foreach ($headers as $col) {
        $col = trim($col);
        if (!in_array($col, $existing_columns)) {
          // Tambahkan kolom dengan tipe VARCHAR(255), bisa disesuaikan
          $alter = "ALTER TABLE beasiswa_data ADD COLUMN `$col` VARCHAR(255)";
          $conn->query($alter);
        }
      }

      // Simpan data CSV ke tabel
      while (($data = fgetcsv($handle, 1000, ',')) !== false) {
        $values = array_map(function ($value) use ($conn) {
          return "'" . $conn->real_escape_string($value) . "'";
        }, $data);
        $columns = implode('`,`', $headers);
        $values_str = implode(',', $values);
        $sql = "INSERT INTO beasiswa_data (`$columns`) VALUES ($values_str)";
        $conn->query($sql);
      }

      fclose($handle);
      echo "Data berhasil diunggah dan kolom otomatis ditambahkan.";
    } else {
      echo "Gagal membaca file CSV.";
    }
  } else {
    echo "File tidak terunggah dengan benar.";
  }
}


// Ambil data dari beasiswa_data
$result = $conn->query("SELECT * FROM beasiswa_data ORDER BY no ASC");
$headers_result = $conn->query("SELECT * FROM beasiswa_data LIMIT 1");
$headers = [];
if ($headers_result && $columns = $headers_result->fetch_assoc()) {
  $headers = array_keys($columns);
}

// Simpan alternatif, kriteria, dan nilai
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['alternatif'], $_POST['kriteria'])) {
  $alt_col = $_POST['alternatif'];
  $kriteria_cols = $_POST['kriteria'];

  $conn->query("DELETE FROM nilai");
  $conn->query("DELETE FROM alternatif");
  $conn->query("DELETE FROM kriteria");

  // Simpan alternatif
  $data_alt = $conn->query("SELECT DISTINCT `$alt_col` FROM beasiswa_data");
  $no = 1;
  $alt_id_map = [];
  while ($row = $data_alt->fetch_assoc()) {
    $kode = "A" . $no++;
    $nama = $conn->real_escape_string($row[$alt_col]);
    $conn->query("INSERT INTO alternatif (kode, nama) VALUES ('$kode', '$nama')");
    $alt_id_map[$nama] = $conn->insert_id;
  }

  // Simpan kriteria
  $no = 1;
  $krt_id_map = [];
  foreach ($kriteria_cols as $col) {
    $kode = "K" . $no++;
    $nama = $conn->real_escape_string($col);
    $conn->query("INSERT INTO kriteria (kode, nama, tipe_preferensi) VALUES ('$kode', '$nama', 'usual')");
    $krt_id_map[$nama] = $conn->insert_id;
  }

  // Simpan nilai
  $data_all = $conn->query("SELECT * FROM beasiswa_data");
  while ($row = $data_all->fetch_assoc()) {
    $nama_alt = $row[$alt_col];
    $id_alt = $alt_id_map[$nama_alt] ?? null;
    if (!$id_alt) continue;

    foreach ($kriteria_cols as $nama_kriteria) {
      if (!isset($row[$nama_kriteria])) continue;
      $nilai = $conn->real_escape_string($row[$nama_kriteria]);
      $id_krt = $krt_id_map[$nama_kriteria] ?? null;
      if ($id_krt !== null) {
        $conn->query("INSERT INTO nilai (id_alternatif, id_kriteria, nilai) VALUES ('$id_alt', '$id_krt', '$nilai')");
      }
    }
  }

  $pesan = "<div class='bg-green-100 text-green-800 px-4 py-3 rounded mb-4'>✅ Alternatif, kriteria, dan nilai berhasil disimpan!</div>";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Seleksi Alternatif dan Kriteria</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen p-8 font-sans">
  <div class="w-full max-w-screen-2xl mx-auto bg-white p-8 rounded-xl shadow-xl">

    <h1 class="text-3xl font-bold text-blue-700 mb-6">📊 Seleksi Alternatif dan Kriteria</h1>

    <?= $pesan ?>

    <!-- Form Upload -->
    <form method="POST" enctype="multipart/form-data" class="mb-8 p-6 bg-yellow-50 border rounded-lg">
      <label class="block mb-2 font-semibold text-yellow-700">📁 Upload File CSV:</label>
      <input type="file" name="csv_file" accept=".csv" required class="mb-4 block w-full border border-gray-300 rounded p-2">
      <button type="submit" class="bg-yellow-500 text-white px-6 py-2 rounded hover:bg-yellow-600">⬆️ Upload</button>
    </form>

    <!-- Tabel beasiswa_data -->
    <?php if ($result && $result->num_rows > 0): ?>
      <h2 class="text-xl font-semibold mb-4">📑 Data Seleksi</h2>
      <div class="overflow-auto border rounded-lg mb-8 max-h-[400px]">
        <table class="w-full text-sm text-left border-collapse">
          <thead class="bg-blue-600 text-white sticky top-0">
            <tr>
              <?php foreach ($headers as $col): ?>
                <th class="px-4 py-2 border"><?= htmlspecialchars($col) ?></th>
              <?php endforeach; ?>
            </tr>
          </thead>
          <tbody class="bg-white">
            <?php while ($row = $result->fetch_assoc()): ?>
              <tr class="hover:bg-gray-50">
                <?php foreach ($headers as $col): ?>
                  <td class="px-4 py-2 border"><?= htmlspecialchars($row[$col]) ?></td>
                <?php endforeach; ?>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

    <!-- Form Alternatif dan Kriteria -->
    <?php if (count($headers) > 0): ?>
      <h2 class="text-xl font-semibold mb-4">📝 Pilih Kriteria</h2>
      <form method="POST" class="bg-gray-50 p-6 rounded-lg border mb-6">

        <!-- Gunakan 'nisn' langsung sebagai alternatif -->
        <input type="hidden" name="alternatif" value="nisn">

        <div class="mb-6">
          <label class="block font-medium mb-2 text-gray-700">✅ Pilih Kriteria (boleh lebih dari satu):</label>
          <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
            <?php foreach ($headers as $col): ?>
              <?php
              // Kolom yang tidak ingin ditampilkan sebagai kriteria
              $excluded = ['id', 'no', 'nisn', 'nama_siswa', 'kelas'];
              if (!in_array(strtolower($col), $excluded)):
              ?>
                <label class="inline-flex items-center">
                  <input type="checkbox" name="kriteria[]" value="<?= htmlspecialchars($col) ?>" class="text-green-600 mr-2">
                  <?= htmlspecialchars($col) ?>
                </label>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
        </div>

        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">
          💾 Simpan
        </button>
      </form>
    <?php endif; ?>



    <!-- Tombol Kosongkan Semua -->
    <form method="POST" onsubmit="return confirm('⚠️ Yakin ingin menghapus semua data (kecuali users)?');" class="mt-10">
      <button type="submit" name="kosongkan_semua" class="bg-red-600 text-white px-6 py-3 rounded-lg shadow-md hover:bg-red-700">
        🗑️ Hapus Data
      </button>
    </form>

  </div>
</body>

</html>