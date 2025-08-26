<?php if (session_status() == PHP_SESSION_NONE) {
  session_start();
}

include 'koneksi.php';
include 'header2.php';

if (!isset($_SESSION['nama']) || $_SESSION['role'] != 'user') {
  header("Location: login.php");
  exit;
}
$tahun = $_POST['tahun'] ?? '';
$hasil = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($tahun)) {
  $stmt = $conn->prepare("SELECT * FROM hasil_perhitungan WHERE tahun = ?");
  $stmt->bind_param("s", $tahun);
  $stmt->execute();
  $result = $stmt->get_result();
  $hasil = $result->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Histori Keputusan</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen p-6 font-sans">

  <div class="max-w-5xl mx-auto mt-4 bg-white shadow-md rounded-xl p-6">
    <h1 class="text-2xl font-bold mb-4">📜 Histori Keputusan Beasiswa</h1>

    <form method="POST" class="flex items-center space-x-4 mb-6">
      <input type="number" name="tahun" placeholder="Masukkan Tahun (misal: 2024)" required value="<?= htmlspecialchars($tahun) ?>"
        class="p-2 border rounded w-52">
      <button type="submit"
        class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">🔍 Tampilkan</button>
    </form>

    <?php if ($tahun && empty($hasil)): ?>
      <div class="text-red-600 font-semibold">❌ Tidak ada data keputusan pada tahun <?= htmlspecialchars($tahun) ?>.</div>
    <?php elseif (!empty($hasil)): ?>
      <div class="overflow-x-auto">
        <table class="w-full text-left border border-gray-300">
          <thead class="bg-indigo-100">
            <tr>
              <th class="p-2 border">Peringkat</th>
              <th class="p-2 border">Kode Alternatif</th>
              <th class="p-2 border">nisn</th>
              <th class="p-2 border">Net Flow</th>
              <th class="p-2 border">Keterangan</th>
            </tr>
          </thead>
          <tbody class="bg-white">
            <?php foreach ($hasil as $i => $row): ?>
              <tr class="hover:bg-gray-50">
                <td class="p-2 border"><?= $row['peringkat'] ?></td>
                <td class="p-2 border"><?= htmlspecialchars($row['kode_alternatif']) ?></td>
                <td class="p-2 border"><?= htmlspecialchars($row['nisn']) ?></td>
                <td class="p-2 border"><?= round($row['netflow'], 4) ?></td>
                <td class="p-2 border font-semibold <?= $row['keterangan'] == 'Layak' ? 'text-green-600' : 'text-red-600' ?>">
                  <?= htmlspecialchars($row['keterangan']) ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

</body>

</html>