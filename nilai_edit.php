<?php
ob_start();
session_start();
include 'koneksi.php';

if (!isset($_SESSION['nama']) || !isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}

if (!isset($_GET['alternatif'])) {
  echo "Alternatif tidak ditemukan.";
  exit;
}

$nisn = $conn->real_escape_string($_GET['alternatif']);

// Ambil data alternatif untuk dapatkan id_alternatif
$alt_q = $conn->query("SELECT * FROM alternatif WHERE nama = '$nisn' LIMIT 1");
$alt = $alt_q->fetch_assoc();
if (!$alt) {
  echo "Data alternatif tidak ditemukan.";
  exit;
}
$id_alternatif = $alt['id'];

// Ambil data nilai dari beasiswa_data
$data_q = $conn->query("SELECT * FROM beasiswa_data WHERE nisn = '$nisn' LIMIT 1");
$data = $data_q->fetch_assoc();
if (!$data) {
  echo "Data nilai tidak ditemukan.";
  exit;
}

// Saat form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nilai_update = [];
  $nilai_nilai = [];

  $kriteria_q = $conn->query("SELECT * FROM kriteria");
  while ($k = $kriteria_q->fetch_assoc()) {
    $nama_k = $conn->real_escape_string($k['nama']);
    $id_kriteria = $k['id']; // Gunakan id_kriteria sesuai database
    $v = isset($_POST[$nama_k]) ? $conn->real_escape_string($_POST[$nama_k]) : '';
    $nilai_update[] = "`$nama_k` = '$v'";
    $nilai_nilai[] = "('$id_alternatif', '$id_kriteria', '$v')";
  }

  // Update ke beasiswa_data
  $sql = "UPDATE beasiswa_data SET " . implode(", ", $nilai_update) . " WHERE nisn= '$nisn'";
  $conn->query($sql);

  // Hapus nilai lama dan simpan nilai baru ke tabel nilai
  $conn->query("DELETE FROM nilai WHERE id_alternatif = '$id_alternatif'");
  if (!empty($nilai_nilai)) {
    $sql_insert = "INSERT INTO nilai (id_alternatif, id_kriteria, nilai) VALUES " . implode(", ", $nilai_nilai);
    $conn->query($sql_insert);
  }

  header("Location: data_uji.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Edit Nilai Alternatif</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen p-8 font-sans">

  <div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow-lg">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">✏️ Edit Nilai - <?= htmlspecialchars($nisn) ?></h2>

    <form method="POST" class="space-y-5">
      <?php
      $kriteria_q = $conn->query("SELECT * FROM kriteria");
      while ($k = $kriteria_q->fetch_assoc()):
        $nama_k = $k['nama'];
        $nilai = $data[$nama_k] ?? '';

        // Gunakan input text untuk semua
        $type = 'text';
      ?>
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1"><?= htmlspecialchars($nama_k) ?></label>
          <input
            type="<?= $type ?>"
            name="<?= htmlspecialchars($nama_k) ?>"
            value="<?= htmlspecialchars($nilai) ?>"
            class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
            required />
        </div>
      <?php endwhile; ?>


      <div class="flex justify-between pt-4">
        <a href="data_uji.php" class="text-gray-600 hover:text-blue-600 text-sm">← Kembali</a>
        <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700 text-sm font-semibold">
          💾 Simpan Perubahan
        </button>
      </div>
    </form>
  </div>

</body>

</html>