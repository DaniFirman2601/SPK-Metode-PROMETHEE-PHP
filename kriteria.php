<?php
include 'header.php';
include 'koneksi.php';

if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['nama']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php");
  exit;
}

$kriteria = $conn->query("SELECT * FROM kriteria");
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Data Kriteria</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-gray-100 min-h-screen font-sans">

  <main class="w-full px-6 py-10">
    <div class="bg-white w-full p-8 rounded-xl shadow-xl">
      <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-2">
          <i class="fas fa-list-alt text-blue-600"></i> Data Kriteria
        </h1>
        <a href="kriteria_tambah.php" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow transition">
          <i class="fas fa-plus mr-2"></i> Tambah Kriteria
        </a>
      </div>

      <div class="overflow-x-auto rounded-lg border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
          <thead class="bg-blue-600 text-white">
            <tr>
              <th class="px-6 py-3 text-left font-semibold">Kode</th>
              <th class="px-6 py-3 text-left font-semibold">Nama</th>
              <th class="px-6 py-3 text-left font-semibold">Tipe Preferensi</th>
              <th class="px-6 py-3 text-left font-semibold">Aksi</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-100">
            <?php while ($k = $kriteria->fetch_assoc()): ?>
              <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-3 font-medium text-gray-700"><?= htmlspecialchars($k['kode']) ?></td>
                <td class="px-6 py-3 text-gray-700"><?= htmlspecialchars($k['nama']) ?></td>
                <td class="px-6 py-3 text-gray-700"><?= htmlspecialchars($k['tipe_preferensi']) ?></td>
                <td class="px-6 py-3">
                  <div class="flex gap-2">
                    <form action="kriteria_edit.php" method="GET">
                      <input type="hidden" name="id" value="<?= $k['id'] ?>">
                      <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-1 rounded shadow transition text-sm">
                        <i class="fas fa-edit mr-1"></i> Edit
                      </button>
                    </form>

                    <form action="kriteria_hapus.php" method="GET" onsubmit="return confirm('Yakin ingin menghapus kriteria ini?')">
                      <input type="hidden" name="id" value="<?= $k['id'] ?>">
                      <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-1 rounded shadow transition text-sm">
                        <i class="fas fa-trash-alt mr-1"></i> Hapus
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endwhile ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>

</body>

</html>

<?php $conn->close(); ?>