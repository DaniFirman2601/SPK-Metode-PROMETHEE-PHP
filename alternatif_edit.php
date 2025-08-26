<?php
include 'koneksi.php';

$id = $_GET['id'];

// Ambil data alternatif berdasarkan ID
$data = $conn->query("SELECT * FROM alternatif WHERE id = $id")->fetch_assoc();
$nisn_lama = $data['nama']; // nama = NISN

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $kode = $_POST['kode'];
  $nisn_baru = $_POST['nama']; // input nama = NISN baru

  // Update tabel alternatif
  $conn->query("UPDATE alternatif SET kode='$kode', nama='$nisn_baru' WHERE id=$id");

  // Update NISN di tabel beasiswa_data
  $conn->query("UPDATE beasiswa_data SET nisn='$nisn_baru' WHERE nisn='$nisn_lama'");

  header("Location: alternatif.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <title>Edit Alternatif</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center font-sans">
  <form method="POST" class="bg-white p-6 rounded-xl shadow-lg w-full max-w-md">
    <h2 class="text-xl font-bold mb-4">✏️ Edit Alternatif</h2>
    <label class="text-sm font-semibold text-gray-600">Kode Alternatif</label>
    <input name="kode" value="<?= $data['kode'] ?>" required class="w-full p-2 border mb-3 rounded" />

    <label class="text-sm font-semibold text-gray-600">Alternatif</label>
    <input name="nama" value="<?= $data['nama'] ?>" required class="w-full p-2 border mb-3 rounded" />

    <div class="flex justify-between mt-4">
      <a href="alternatif.php" class="text-gray-600 hover:underline">← Kembali</a>
      <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Update</button>
    </div>
  </form>
</body>

</html>