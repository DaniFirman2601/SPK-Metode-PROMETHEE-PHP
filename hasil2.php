<?php
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}
include 'header2.php';
include 'koneksi.php';

if (!isset($_SESSION['nama']) || $_SESSION['role'] != 'user') {
  header("Location: login.php");
  exit;
}

// Ambil tahun dari parameter GET, jika tidak ada ambil tahun terbaru
if (isset($_GET['tahun'])) {
  $tahun = intval($_GET['tahun']);
} else {
  $sql_tahun = "SELECT tahun FROM hasil_perhitungan ORDER BY tahun DESC LIMIT 1";
  $result_tahun = $conn->query($sql_tahun);
  $tahun = ($result_tahun && $result_tahun->num_rows > 0) ? intval($result_tahun->fetch_assoc()['tahun']) : date('Y');
}

// Ambil kuota
$sql_kuota = "SELECT kuota FROM hasil_perhitungan WHERE tahun = ? LIMIT 1";
$stmt_kuota = $conn->prepare($sql_kuota);
$stmt_kuota->bind_param("i", $tahun);
$stmt_kuota->execute();
$result_kuota = $stmt_kuota->get_result();
$kuota = ($result_kuota && $result_kuota->num_rows > 0) ? intval($result_kuota->fetch_assoc()['kuota']) : 0;

// Ambil semua hasil peringkat tahun itu
$sql = "SELECT * FROM hasil_perhitungan WHERE tahun = ? ORDER BY peringkat ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $tahun);
$stmt->execute();
$result = $stmt->get_result();

$data_hasil = [];
if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $data_hasil[] = $row;
  }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Hasil Keputusan Beasiswa</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-white p-6 font-mono">

  <!-- Header Sekolah -->
  <div class="relative flex items-center justify-center py-6 px-4 p-10 m-10">
    <img src="logo.jpg" alt="logo" class="absolute left-4 w-40 h-40 object-contain" />
    <div class="text-center">
      <h3 class="text-xl font-semibold font-serif">PEMERINTAH PROVINSI JAWA TENGAH</h3>
      <h3 class="text-xl font-semibold font-serif">DINAS PENDIDIKAN DAN KEBUDAYAAN</h3>
      <h1 class="text-3xl font-semibold font-serif">SEKOLAH MENENGAH ATAS NEGERI 1 ULUJAMI</h1>
      <p class="text-base font-serif">Alamat : Jln. Akasia Nomor 7 Ds. Pamutih, Kec. Ulujami, Kab. Pemalang Kode Pos 52371.</p>
      <p class="text-base font-serif">Phone (0285) 5750533</p>
    </div>
  </div>

  <div class="border-t-4 border-black mx-4"></div>
  <div class="border-t-2 border-black mx-4 mt-0.5 mb-6"></div>

  <!-- Judul -->
  <div class="text-center mt-4">
    <h1 class="text-xl font-bold underline">LAPORAN PENERIMAAN BEASISWA</h1>
    <p class="text-base mt-1 font-sans font-semibold">Periode = <?= htmlspecialchars($tahun) ?></p>
  </div>

  <!-- Tabel Hasil -->
  <div class="overflow-x-auto mt-6">
    <table class="w-full border-collapse shadow-lg rounded-lg overflow-hidden text-sm text-center">
      <thead class="bg-gray-200 text-gray-700">
        <tr>
          <th class="p-3">Peringkat</th>
          <th class="p-3">Kode</th>
          <th class="p-3">Nisn</th>
          <th class="p-3">Leaving</th>
          <th class="p-3">Entering</th>
          <th class="p-3">Net Flow</th>
          <th class="p-3">Keputusan</th>
        </tr>
      </thead>
      <tbody class="bg-white">
        <?php
        if (empty($data_hasil)) {
          echo "<tr><td colspan='7' class='text-center p-4 text-gray-600'>Data tidak tersedia untuk tahun " . htmlspecialchars($tahun) . "</td></tr>";
        } else {
          foreach ($data_hasil as $row) {
            $peringkat = intval($row['peringkat']);
            $keputusan = $peringkat <= $kuota ? 'Diterima' : 'Tidak Diterima';
            $warna = $keputusan === 'Diterima' ? 'text-green-600' : 'text-red-600';

            echo "<tr class='hover:bg-gray-50'>";
            echo "<td class='p-2'>{$peringkat}</td>";
            echo "<td class='p-2'>" . htmlspecialchars($row['kode_alternatif']) . "</td>";
            echo "<td class='p-2'>" . htmlspecialchars($row['nisn']) . "</td>";
            echo "<td class='p-2'>" . number_format($row['leaving'], 4) . "</td>";
            echo "<td class='p-2'>" . number_format($row['entering'], 4) . "</td>";
            echo "<td class='p-2'>" . number_format($row['netflow'], 4) . "</td>";
            echo "<td class='p-2 font-semibold {$warna}'>" . $keputusan . "</td>";
            echo "</tr>";
          }
        }
        ?>
      </tbody>
    </table>
  </div>

</body>

</html>