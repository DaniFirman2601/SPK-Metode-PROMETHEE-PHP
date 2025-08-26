<?php
// Koneksi ke database
$mysqli = new mysqli("localhost", "root", "", "beasiswa");
if ($mysqli->connect_errno) {
  die("Gagal koneksi ke database: " . $mysqli->connect_error);
}

if (!isset($_GET['no'])) {
  echo "<p>Data tidak ditemukan.</p>";
  exit;
}

$no = (int)$_GET['no'];

// Ambil data dari database untuk ID no tersebut
$sql = "SELECT * FROM beasiswa_data WHERE no = $no";
$result = $mysqli->query($sql);

if (!$result || $result->num_rows == 0) {
  echo "<p>Data tidak ditemukan.</p>";
  exit;
}

$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Ambil data dari form
  $nama_siswa = $mysqli->real_escape_string($_POST['nama_siswa']);
  $nisn = $mysqli->real_escape_string($_POST['nisn']);
  $kelas = $mysqli->real_escape_string($_POST['kelas']);
  $nilai = (int)$_POST['nilai'];
  $penghasilan = $mysqli->real_escape_string($_POST['penghasilan']);
  $keaktifan = $mysqli->real_escape_string($_POST['keaktifan']);
  $ekstrakurikuler = $mysqli->real_escape_string($_POST['ekstrakurikuler']);

  // Update data ke database
  $update_sql = "UPDATE beasiswa_data SET
    nama_siswa = '$nama_siswa',
    nisn = '$nisn',
    kelas = '$kelas',
    nilai = $nilai,
    penghasilan = '$penghasilan',
    keaktifan = '$keaktifan',
    ekstrakurikuler = '$ekstrakurikuler'
    WHERE no = $no";

  if ($mysqli->query($update_sql)) {
    header("Location: seleksi.php");
    exit;
  } else {
    echo "<p>Gagal update data: " . $mysqli->error . "</p>";
  }
}

$mysqli->close();
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Edit Data</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6 font-mono">
  <div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Edit Data No <?= htmlspecialchars($row['no']) ?></h2>
    <form method="post">
      <div class="mb-4">
        <label class="block mb-1 font-semibold">Nama Siswa</label>
        <input type="text" name="nama_siswa" value="<?= htmlspecialchars($row['nama_siswa']) ?>" class="w-full p-2 border border-gray-300 rounded" required />
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold">NISN</label>
        <input type="text" name="nisn" value="<?= htmlspecialchars($row['nisn']) ?>" class="w-full p-2 border border-gray-300 rounded" required />
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold">Kelas</label>
        <input type="text" name="kelas" value="<?= htmlspecialchars($row['kelas']) ?>" class="w-full p-2 border border-gray-300 rounded" required />
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold">Nilai</label>
        <input type="number" name="nilai" value="<?= htmlspecialchars($row['nilai']) ?>" class="w-full p-2 border border-gray-300 rounded" required />
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold">Penghasilan</label>
        <input type="text" name="penghasilan" value="<?= htmlspecialchars($row['penghasilan']) ?>" class="w-full p-2 border border-gray-300 rounded" required />
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold">Keaktifan</label>
        <input type="text" name="keaktifan" value="<?= htmlspecialchars($row['keaktifan']) ?>" class="w-full p-2 border border-gray-300 rounded" required />
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold">Ekstrakurikuler</label>
        <input type="text" name="ekstrakurikuler" value="<?= htmlspecialchars($row['ekstrakurikuler']) ?>" class="w-full p-2 border border-gray-300 rounded" required />
      </div>

      <div class="flex justify-between mt-6">
        <a href="seleksi.php" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Batal</a>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan</button>
      </div>
    </form>
  </div>
</body>

</html>