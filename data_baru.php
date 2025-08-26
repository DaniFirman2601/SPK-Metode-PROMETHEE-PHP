<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

include 'koneksi.php';

// Tangani form POST kuota dan tahun SEBELUM ada output HTML
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kuota']) && isset($_POST['tahun'])) {
  $kuota = intval($_POST['kuota']);
  $tahun = intval($_POST['tahun']);
  $_SESSION['kuota'] = $kuota;
  $_SESSION['tahun'] = $tahun;

  // Cek apakah data tahun sudah ada
  $cek = $conn->query("SELECT * FROM hasil_perhitungan WHERE tahun = $tahun LIMIT 1");
  if ($cek->num_rows > 0) {
    $conn->query("UPDATE hasil_perhitungan SET kuota = $kuota WHERE tahun = $tahun");
  } else {
    $conn->query("INSERT INTO hasil_perhitungan (tahun, kuota) VALUES ($tahun, $kuota)");
  }

  // Redirect ke preferensi.php sebelum ada output
  header("Location: preferensi.php");
  exit;
}

include 'header.php'; // Harus setelah proses redirect agar tidak kirim output lebih awal

// Ambil semua kriteria
$kriteria = [];
$q_kriteria = $conn->query("SELECT * FROM kriteria");
while ($row = $q_kriteria->fetch_assoc()) {
  $kriteria[] = $row;
}

// Ambil semua alternatif
$alternatif = [];
$q_alt = $conn->query("SELECT * FROM alternatif");
while ($row = $q_alt->fetch_assoc()) {
  $alternatif[] = $row;
}

// Ambil semua data nilai
$data_nilai = [];
$q_nilai = $conn->query("SELECT * FROM beasiswa_data");
while ($row = $q_nilai->fetch_assoc()) {
  $data_nilai[$row['nisn']] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Data Nilai Terbaru</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans w-full h-screen">

  <div class="w-full h-full p-6 overflow-auto">
    <div class="w-full bg-white shadow-lg rounded-xl p-6">
      <h2 class="text-2xl font-bold mb-6 text-gray-800">📋 Data Nilai Alternatif (Hasil Konversi)</h2>

      <!-- Form kuota & tahun -->
      <form method="POST" class="mb-6 flex flex-wrap gap-4 items-center justify-between">
        <div class="flex items-center gap-2">
          <label for="kuota" class="text-gray-700 font-semibold">🎯 Kuota:</label>
          <input type="number" name="kuota" id="kuota" min="1" required
            value="<?= $_SESSION['kuota'] ?? '' ?>"
            class="border border-gray-300 px-3 py-2 rounded-lg w-24 focus:outline-none focus:ring-2 focus:ring-blue-400">

          <label for="tahun" class="text-gray-700 font-semibold ml-4">📅 Tahun:</label>
          <input type="number" name="tahun" id="tahun" min="2000" required
            value="<?= $_SESSION['tahun'] ?? date('Y') ?>"
            class="border border-gray-300 px-3 py-2 rounded-lg w-28 focus:outline-none focus:ring-2 focus:ring-blue-400">

          <button type="submit"
            class="ml-4 bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded shadow-md">
            💾 Simpan & Hitung
          </button>
        </div>
      </form>

      <!-- Tabel Nilai -->
      <div class="overflow-auto">
        <table class="min-w-full border text-sm text-center border-gray-300">
          <thead>
            <tr class="bg-blue-600 text-white">
              <th class="border px-3 py-2">No</th>
              <th class="border px-3 py-2">Kode Alternatif</th>
              <th class="border px-3 py-2">Alternatif</th>
              <?php foreach ($kriteria as $k): ?>
                <th class="border px-3 py-2"><?= htmlspecialchars($k['kode']) ?></th>
              <?php endforeach; ?>
            </tr>
          </thead>
          <tbody class="bg-white">
            <?php $no = 1;
            foreach ($alternatif as $alt): ?>
              <tr class="hover:bg-gray-50">
                <td class="border px-2 py-2"><?= $no++ ?></td>
                <td class="border px-2 py-2"><?= htmlspecialchars($alt['kode']) ?></td>
                <td class="border px-2 py-2"><?= htmlspecialchars($alt['nama']) ?></td>
                <?php foreach ($kriteria as $k): ?>
                  <?php
                  $nama_kriteria = $k['nama'];
                  $nama_siswa = $alt['nama'];
                  $tipe = $k['tipe_preferensi'];
                  $gunakan_bobot = $k['gunakan_bobot'];
                  $nilai_asli = $data_nilai[$nama_siswa][$nama_kriteria] ?? null;
                  ?>
                  <td class="border px-2 py-2">
                    <?php
                    if ($nilai_asli === null || $nilai_asli === '') {
                      echo '-';
                    } elseif ($tipe === 'usual' && $gunakan_bobot) {
                      if (is_numeric($nilai_asli)) {
                        $res = $conn->query("SELECT bobot FROM konversi_bobot WHERE id_kriteria = {$k['id']} AND min <= $nilai_asli AND max >= $nilai_asli");
                        echo ($res && $res->num_rows > 0) ? $res->fetch_assoc()['bobot'] : htmlspecialchars($nilai_asli);
                      } else {
                        $nilai_safe = $conn->real_escape_string($nilai_asli);
                        $res = $conn->query("SELECT bobot FROM konversi_huruf WHERE id_kriteria = {$k['id']} AND huruf = '$nilai_safe'");
                        echo ($res && $res->num_rows > 0) ? $res->fetch_assoc()['bobot'] : htmlspecialchars($nilai_asli);
                      }
                    } else {
                      echo htmlspecialchars($nilai_asli);
                    }
                    ?>
                  </td>
                <?php endforeach; ?>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</body>

</html>