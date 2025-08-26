<?php
include 'header.php';
include 'koneksi.php';

if (session_status() == PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['nama']) || !isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Data Uji Alternatif</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen font-sans">

  <div class="w-full min-h-screen p-6">
    <div class="bg-white w-full p-8 rounded-2xl shadow-xl">
      <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-2">
          <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M8 16l-4-4m0 0l4-4m-4 4h16"></path>
          </svg>
          Data Uji
        </h1>
      </div>

      <?php
      $alt_q = $conn->query("SELECT * FROM alternatif");
      $krt_q = $conn->query("SELECT * FROM kriteria");

      if ($alt_q->num_rows > 0 && $krt_q->num_rows > 0):
      ?>

        <div class="overflow-x-auto">
          <table class="w-full text-sm border border-gray-300 rounded-xl overflow-hidden">
            <thead class="bg-blue-600 text-white text-left">
              <tr>
                <th class="px-4 py-3">Kode</th>
                <th class="px-4 py-3">Alternatif</th>
                <?php
                $krt_q->data_seek(0);
                $kode_nama_map = [];
                while ($k = $krt_q->fetch_assoc()):
                  echo "<th class='px-4 py-3'>" . htmlspecialchars($k['kode']) . "</th>";
                  $kode_nama_map[$k['kode']] = $k['nama'];
                endwhile;
                ?>
                <th class="px-4 py-3">Aksi</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <?php
              while ($a = $alt_q->fetch_assoc()):
                echo "<tr class='hover:bg-gray-50'>";
                echo "<td class='px-4 py-2 font-medium text-gray-700'>" . htmlspecialchars($a['kode']) . "</td>";
                echo "<td class='px-4 py-2'>" . htmlspecialchars($a['nama']) . "</td>";

                // Ambil nilai berdasarkan nama siswa
                $row = $conn->query("SELECT * FROM beasiswa_data WHERE nisn = '" . $conn->real_escape_string($a['nama']) . "' LIMIT 1")->fetch_assoc();

                foreach ($kode_nama_map as $kode => $nama_kriteria) {
                  echo "<td class='px-4 py-2 text-gray-600'>" . htmlspecialchars($row[$nama_kriteria] ?? '-') . "</td>";
                }

                echo "<td class='px-4 py-2 space-x-2'>
                        <a href='nilai_edit.php?alternatif=" . urlencode($a['nama']) . "' class='bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500 text-xs'>✏️ Edit</a>
                        <a href='nilai_hapus.php?alternatif=" . urlencode($a['nama']) . "' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'
                           class='bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 text-xs'>🗑️ Hapus</a>
                      </td>";
                echo "</tr>";
              endwhile;
              ?>
            </tbody>
          </table>
        </div>

      <?php else: ?>
        <p class="text-red-600 mt-4 text-center text-lg font-medium">
          ⚠️ Data alternatif dan kriteria belum tersedia.
        </p>
      <?php endif; ?>

    </div>
  </div>

</body>

</html>

<?php $conn->close(); ?>