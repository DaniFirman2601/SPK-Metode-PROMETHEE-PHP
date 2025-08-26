<?php
include "header.php";

if (session_status() == PHP_SESSION_NONE) {
  session_start();
}

if (!isset($_SESSION['nama']) || $_SESSION['role'] != 'admin') {
  header("Location: login.php");
  exit;
}

// Koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "beasiswa";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Koneksi database gagal: " . $conn->connect_error);
}

// Ambil tahun terbaru dari tabel hasil_perhitungan
$sql_tahun = "SELECT tahun FROM hasil_perhitungan ORDER BY tahun DESC LIMIT 1";
$result_tahun = $conn->query($sql_tahun);

if ($result_tahun && $result_tahun->num_rows > 0) {
  $row_tahun = $result_tahun->fetch_assoc();
  $tahun = $row_tahun['tahun'];
} else {
  $tahun = date('Y'); // default jika kosong
}

// Ambil kuota dari tahun tersebut
$sql_kuota = "SELECT kuota FROM hasil_perhitungan WHERE tahun = '" . $conn->real_escape_string($tahun) . "' LIMIT 1";
$result_kuota = $conn->query($sql_kuota);

if ($result_kuota && $result_kuota->num_rows > 0) {
  $row_kuota = $result_kuota->fetch_assoc();
  $kuota = intval($row_kuota['kuota']);
} else {
  $kuota = 0; // default jika kosong
}

// Ambil data hasil untuk tahun yang dipilih
$sql = "SELECT * FROM hasil_perhitungan WHERE tahun = '" . $conn->real_escape_string($tahun) . "' ORDER BY peringkat ASC";
$result = $conn->query($sql);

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
  <title>Hasil Keputusan Beasiswa Tahun <?= htmlspecialchars($tahun) ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6 font-mono">
  <div class="bg-white shadow-xl rounded-xl p-6 mb-8 max-w-7xl mx-auto">
    <h2 class="text-xl font-semibold my-4 text-start text-gray-800">
      Hasil Penerima Beasiswa Tahun <?= htmlspecialchars($tahun) ?>
    </h2>

    <div class="mb-4">
      <a href="seleksi.php" class="bg-blue-500 text-white px-4 py-2 rounded font-mono hover:bg-blue-600 focus:ring-2 focus:ring-blue-400">Kembali</a>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full border-collapse shadow-lg rounded-lg overflow-hidden">
        <thead class="bg-gradient-to-r from-blue-600 to-blue-500 text-white">
          <tr>
            <th class="p-3 text-center text-sm font-semibold tracking-wider">No</th>
            <th class="p-3 text-center text-sm font-semibold tracking-wider">Nama Siswa</th>
            <th class="p-3 text-center text-sm font-semibold tracking-wider">NISN</th>
            <th class="p-3 text-center text-sm font-semibold tracking-wider">Kelas</th>
            <th class="p-3 text-center text-sm font-semibold tracking-wider">Leaving Flow (Φ+)</th>
            <th class="p-3 text-center text-sm font-semibold tracking-wider">Entering Flow (Φ−)</th>
            <th class="p-3 text-center text-sm font-semibold tracking-wider">Net Flow (Φ)</th>
            <th class="p-3 text-center text-sm font-semibold tracking-wider">Peringkat</th>
            <th class="p-3 text-center text-sm font-semibold tracking-wider">Keputusan</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          foreach ($data_hasil as $row) :
            // Status berdasarkan kuota
            $status = ($no <= $kuota) ? "✅" : "❌";
            $warna = ($no <= $kuota) ? "bg-green-100 hover:bg-green-200" : "bg-red-100 hover:bg-red-200";
          ?>
            <tr class="<?= $warna ?> transition duration-300 ease-in-out transform hover:scale-105">
              <td class="p-3 text-center text-sm"><?= $no ?></td>
              <td class="p-3 text-sm"><?= htmlspecialchars($row['nama_siswa']) ?></td>
              <td class="p-3 text-center text-sm"><?= htmlspecialchars($row['nisn']) ?></td>
              <td class="p-3 text-center text-sm"><?= htmlspecialchars($row['kelas']) ?></td>
              <td class="p-3 text-center text-sm"><?= htmlspecialchars(number_format($row['leaving_flow'], 4)) ?></td>
              <td class="p-3 text-center text-sm"><?= htmlspecialchars(number_format($row['entering_flow'], 4)) ?></td>
              <td class="p-3 text-center text-sm"><?= htmlspecialchars(number_format($row['net_flow'], 4)) ?></td>
              <td class="p-3 text-center text-sm"><?= htmlspecialchars($row['peringkat']) ?></td>
              <td class="p-3 text-center text-sm font-semibold"><?= $status ?></td>
            </tr>
          <?php
            $no++;
          endforeach;
          if (empty($data_hasil)) {
            echo '<tr><td colspan="9" class="text-center p-4 text-gray-600">Data tidak tersedia untuk tahun ' . htmlspecialchars($tahun) . '</td></tr>';
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</body>

</html>