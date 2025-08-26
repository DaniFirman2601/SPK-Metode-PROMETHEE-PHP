<?php
session_start();
include 'koneksi.php';
include 'header.php';
// Ambil kuota dan tahun dari session
// Ambil tahun terakhir dari hasil_perhitungan
$result = $conn->query("SELECT tahun, kuota FROM hasil_perhitungan ORDER BY id DESC LIMIT 1");
if ($result && $result->num_rows > 0) {
  $row = $result->fetch_assoc();
  $tahun = intval($row['tahun']);
  $kuota = intval($row['kuota']);
} else {
  $tahun = date('Y');
  $kuota = 0;
}
// Ambil data kriteria
$kriteria = [];
$qk = $conn->query("SELECT * FROM kriteria");
while ($row = $qk->fetch_assoc()) {
  $kriteria[$row['kode']] = $row;
}
// Ambil data alternatif
$alternatif = [];
$qa = $conn->query("SELECT * FROM alternatif");
while ($row = $qa->fetch_assoc()) {
  $alternatif[$row['nama']] = $row['kode'];
}
// Ambil data nilai
$nilai = [];
$qn = $conn->query("SELECT * FROM beasiswa_data");
while ($row = $qn->fetch_assoc()) {
  $nama = $row['nisn'];
  foreach ($kriteria as $k) {
    $kode = $k['kode'];
    $nama_kriteria = $k['nama'];
    $v = $row[$nama_kriteria] ?? 0;
    // Konversi jika tipe 'usual' dan gunakan_bobot aktif
    if ($k['tipe_preferensi'] === 'usual' && $k['gunakan_bobot']) {
      if (is_numeric($v)) {
        $q = $conn->query("SELECT bobot FROM konversi_bobot WHERE id_kriteria={$k['id']} AND min <= $v AND max >= $v");
        $v = ($q->num_rows > 0) ? $q->fetch_assoc()['bobot'] : $v;
      } else {
        $v_safe = $conn->real_escape_string($v);
        $q = $conn->query("SELECT bobot FROM konversi_huruf WHERE id_kriteria={$k['id']} AND huruf = '$v_safe'");
        $v = ($q->num_rows > 0) ? $q->fetch_assoc()['bobot'] : 0;
      }
    }
    $nilai[$nama][$kode] = floatval($v);
  }
}
// Hitung preferensi antar alternatif
$P = [];
$alt_names = array_keys($nilai);
$totalAlt = count($alt_names);
for ($i = 0; $i < $totalAlt; $i++) {
  $a = $alt_names[$i];
  for ($j = 0; $j < $totalAlt; $j++) {
    if ($i == $j) {
      $P[$a][$alt_names[$j]] = 0;
      continue;
    }
    $prefTotal = 0;
    foreach ($kriteria as $kode => $k) {
      $d = $nilai[$a][$kode] - $nilai[$alt_names[$j]][$kode];
      $pref = 0;
      $tipe = $k['tipe_preferensi'] ?? '';
      switch ($tipe) {
        case 'usual':
          $pref = ($d > 0) ? 1 : 0;
          break;
        case 'quasi':
          $q = floatval($k['q'] ?? 0);
          $pref = ($d <= $q) ? 0 : 1;
          break;
        case 'linear':
          $p = floatval($k['p'] ?? 1);
          $pref = ($d <= 0) ? 0 : (($d >= $p) ? 1 : $d / $p);
          break;
        case 'level':
          $p = floatval($k['p'] ?? 1);
          if ($d <= 0) $pref = 0;
          elseif ($d <= $p) $pref = 0.5;
          else $pref = 1;
          break;
        case 'linear_quasi':
          $p = floatval($k['p'] ?? 1);
          $q = floatval($k['q'] ?? 0);
          if ($d <= $q) $pref = 0;
          elseif ($d >= $p) $pref = 1;
          else $pref = ($p != $q) ? ($d - $q) / ($p - $q) : 0;
          break;
        case 'gaussian':
          $s = floatval($k['sigma'] ?? 1);
          $pref = ($s != 0) ? 1 - exp(- (pow($d, 2) / (2 * pow($s, 2)))) : 0;
          break;
        default:
          $pref = 0;
          break;
      }
      $prefTotal += $pref;
    }
    $P[$a][$alt_names[$j]] = $prefTotal / count($kriteria);
  }
}
// Hitung Leaving, Entering, Net Flow
$leaving = [];
$entering = [];
$net = [];
foreach ($P as $a => $prefRow) {
  $leaving[$a] = array_sum($prefRow) / ($totalAlt - 1);
}
foreach ($alt_names as $a) {
  $sum = 0;
  foreach ($alt_names as $b) {
    $sum += $P[$b][$a];
  }
  $entering[$a] = $sum / ($totalAlt - 1);
}
foreach ($alt_names as $a) {
  $net[$a] = $leaving[$a] - $entering[$a];
}
// Urutkan berdasarkan Net Flow (descending)
arsort($net);
// Simpan ke database hasil_perhitungan
$peringkat = 1;
$conn->query("DELETE FROM hasil_perhitungan WHERE tahun = $tahun"); // Hapus hasil lama untuk tahun ini
foreach ($net as $nama => $netFlow) {
  $kode = $alternatif[$nama];
  $ket = ($peringkat <= $kuota) ? 'Layak' : 'Tidak Layak';
  $le = round($leaving[$nama], 6);
  $en = round($entering[$nama], 6);
  $nt = round($netFlow, 6);
  $stmt = $conn->prepare("INSERT INTO hasil_perhitungan (
  nisn, kode_alternatif, leaving, entering, netflow, peringkat, tahun, kuota, keterangan
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("ssdddiiis", $nama, $kode, $le, $en, $nt, $peringkat, $tahun, $kuota, $ket);
  $stmt->execute();
  $peringkat++;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Hasil PROMETHEE</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen p-6 font-sans">
  <div class="bg-white w-full p-6 rounded-xl shadow-md">
    <h1 class="text-3xl font-bold mb-6 text-center">📊 Hasil Perhitungan PROMETHEE</h1>

    <div class="overflow-x-auto">
      <table class="w-full border border-gray-300 text-sm text-center">
        <thead class="bg-gray-200">
          <tr>
            <th class="border px-3 py-2">Peringkat</th>
            <th class="border px-3 py-2">Kode</th>
            <th class="border px-3 py-2">Nisn</th>
            <th class="border px-3 py-2">Leaving</th>
            <th class="border px-3 py-2">Entering</th>
            <th class="border px-3 py-2">Net Flow</th>
            <th class="border px-3 py-2">Keputusan</th>
          </tr>
        </thead>
        <tbody class="bg-white">
          <?php
          $rank = 1;
          foreach ($net as $nama => $netFlow):
            $kode = $alternatif[$nama];
            $ket = ($rank <= $kuota) ? 'Diterima' : 'Tidak Diterima';
          ?>
            <tr class="hover:bg-gray-50">
              <td class="border px-3 py-2"><?= $rank++ ?></td>
              <td class="border px-3 py-2"><?= htmlspecialchars($kode) ?></td>
              <td class="border px-3 py-2"><?= htmlspecialchars($nama) ?></td>
              <td class="border px-3 py-2"><?= round($leaving[$nama], 4) ?></td>
              <td class="border px-3 py-2"><?= round($entering[$nama], 4) ?></td>
              <td class="border px-3 py-2"><?= round($netFlow, 4) ?></td>
              <td class="border px-3 py-2 font-semibold <?= ($ket === 'Diterima' ? 'text-green-600' : 'text-red-600') ?>">
                <?= $ket ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>

</html>