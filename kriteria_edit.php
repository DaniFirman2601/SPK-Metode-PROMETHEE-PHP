<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM kriteria WHERE id = $id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $kode = $_POST['kode'];
  $nama = $_POST['nama'];
  $tipe = $_POST['tipe_preferensi'];
  $p = $_POST['p'] ?? null;
  $q = $_POST['q'] ?? null;
  $sigma = $_POST['sigma'] ?? null;
  $gunakan_bobot = ($tipe === 'usual') ? 1 : 0;
  $jenis_konversi = $_POST['jenis_konversi'] ?? 'angka';

  $stmt = $conn->prepare("UPDATE kriteria SET kode=?, nama=?, tipe_preferensi=?, p=?, q=?, sigma=?, gunakan_bobot=? WHERE id=?");
  $stmt->bind_param("ssssssii", $kode, $nama, $tipe, $p, $q, $sigma, $gunakan_bobot, $id);
  $stmt->execute();

  // Bersihkan konversi lama
  $conn->query("DELETE FROM konversi_bobot WHERE id_kriteria = $id");
  $conn->query("DELETE FROM konversi_huruf WHERE id_kriteria = $id");

  // Tambahkan konversi baru
  if ($gunakan_bobot) {
    if ($jenis_konversi == 'angka' && isset($_POST['min'], $_POST['max'], $_POST['bobot'])) {
      foreach ($_POST['min'] as $i => $minVal) {
        $min = floatval($minVal);
        $max = floatval($_POST['max'][$i]);
        $bobot = intval($_POST['bobot'][$i]);
        $conn->query("INSERT INTO konversi_bobot (id_kriteria, min, max, bobot) VALUES ('$id', '$min', '$max', '$bobot')");
      }
    } elseif ($jenis_konversi == 'huruf' && isset($_POST['huruf'], $_POST['bobot_huruf'])) {
      foreach ($_POST['huruf'] as $i => $huruf) {
        $h = trim($conn->real_escape_string($huruf));
        $b = intval($_POST['bobot_huruf'][$i]);
        $conn->query("INSERT INTO konversi_huruf (id_kriteria, huruf, bobot) VALUES ('$id', '$h', '$b')");
      }
    }
  }

  header("Location: kriteria.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Edit Kriteria</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    function updateFields() {
      const tipe = document.getElementById("tipe").value;
      const isUsual = (tipe === 'usual');

      document.getElementById("pField").style.display = ['linear', 'level', 'linear_quasi'].includes(tipe) ? 'block' : 'none';
      document.getElementById("qField").style.display = ['quasi', 'linear_quasi'].includes(tipe) ? 'block' : 'none';
      document.getElementById("sigmaField").style.display = tipe === 'gaussian' ? 'block' : 'none';
      document.getElementById("opsiBobot").style.display = isUsual ? 'block' : 'none';

      toggleJenisKonversi(isUsual);
    }

    function toggleJenisKonversi(show) {
      if (!show) {
        document.getElementById("bobotAngka").style.display = 'none';
        document.getElementById("bobotHuruf").style.display = 'none';
        return;
      }
      const jenis = document.querySelector('input[name="jenis_konversi"]:checked')?.value;
      document.getElementById("bobotAngka").style.display = (jenis === 'angka') ? 'block' : 'none';
      document.getElementById("bobotHuruf").style.display = (jenis === 'huruf') ? 'block' : 'none';
    }

    function tambahRentang() {
      const container = document.getElementById("rentangContainer");
      const div = document.createElement("div");
      div.className = "flex gap-2 mt-2";
      div.innerHTML = `
        <input type="number" step="any" name="min[]" placeholder="Min" class="w-1/3 px-2 py-1 border rounded" />
        <input type="number" step="any" name="max[]" placeholder="Max" class="w-1/3 px-2 py-1 border rounded" />
        <input type="number" name="bobot[]" placeholder="Bobot" class="w-1/3 px-2 py-1 border rounded" />
      `;
      container.appendChild(div);
    }

    function tambahHuruf() {
      const container = document.getElementById("hurufContainer");
      const div = document.createElement("div");
      div.className = "flex gap-2 mt-2 w-full";
      div.innerHTML = `
        <input type="text" name="huruf[]" placeholder="Contoh: Tidak Berpenghasilan atau 2000000-4999999" class="w-2/3 px-2 py-1 border rounded" />
        <input type="number" name="bobot_huruf[]" placeholder="Bobot" class="w-1/3 px-2 py-1 border rounded" />
      `;
      container.appendChild(div);
    }

    document.addEventListener('DOMContentLoaded', () => {
      updateFields();
      document.getElementById("tipe").addEventListener('change', updateFields);
      const radios = document.querySelectorAll('input[name="jenis_konversi"]');
      radios.forEach(r => r.addEventListener('change', () => toggleJenisKonversi(true)));
    });
  </script>
</head>

<body class="bg-gray-100 p-8 font-sans min-h-screen">
  <div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow-xl">
    <h1 class="text-xl font-bold mb-4">✏️ Edit Kriteria</h1>
    <form method="POST" class="space-y-4">
      <input name="kode" type="text" required value="<?= htmlspecialchars($data['kode']) ?>" class="w-full px-4 py-2 border rounded" />
      <input name="nama" type="text" required value="<?= htmlspecialchars($data['nama']) ?>" class="w-full px-4 py-2 border rounded" />

      <select name="tipe_preferensi" id="tipe" class="w-full px-4 py-2 border rounded" required>
        <?php
        $list = ['usual', 'quasi', 'linear', 'level', 'linear_quasi', 'gaussian'];
        foreach ($list as $tp) {
          $selected = $data['tipe_preferensi'] === $tp ? 'selected' : '';
          echo "<option value='$tp' $selected>" . ucfirst($tp) . "</option>";
        }
        ?>
      </select>

      <div id="pField" style="display:none;">
        <input type="number" step="any" name="p" value="<?= $data['p'] ?>" placeholder="Nilai p" class="w-full px-4 py-2 border rounded" />
      </div>

      <div id="qField" style="display:none;">
        <input type="number" step="any" name="q" value="<?= $data['q'] ?>" placeholder="Nilai q" class="w-full px-4 py-2 border rounded" />
      </div>

      <div id="sigmaField" style="display:none;">
        <input type="number" step="any" name="sigma" value="<?= $data['sigma'] ?>" placeholder="Nilai σ (sigma)" class="w-full px-4 py-2 border rounded" />
      </div>

      <div id="opsiBobot" class="mb-4" style="display:none;">
        <label><input type="radio" name="jenis_konversi" value="angka" checked /> Berdasarkan Rentang Angka</label><br>
        <label><input type="radio" name="jenis_konversi" value="huruf" /> Berdasarkan Nilai Huruf</label>
      </div>

      <div id="bobotAngka" style="display:none;">
        <div id="rentangContainer">
          <div class="flex gap-2">
            <input type="number" step="any" name="min[]" placeholder="Min" class="w-1/3 px-2 py-1 border rounded" />
            <input type="number" step="any" name="max[]" placeholder="Max" class="w-1/3 px-2 py-1 border rounded" />
            <input type="number" name="bobot[]" placeholder="Bobot" class="w-1/3 px-2 py-1 border rounded" />
          </div>
        </div>
        <button type="button" onclick="tambahRentang()" class="text-sm text-blue-600 hover:underline mt-2">+ Tambah Rentang</button>
      </div>

      <div id="bobotHuruf" style="display:none;">
        <div id="hurufContainer">
          <div class="flex gap-2 mt-2 w-full">
            <input type="text" name="huruf[]" placeholder="Contoh: Tidak Berpenghasilan" class="w-2/3 px-2 py-1 border rounded" />
            <input type="number" name="bobot_huruf[]" placeholder="Bobot" class="w-1/3 px-2 py-1 border rounded" />
          </div>
        </div>
        <button type="button" onclick="tambahHuruf()" class="text-sm text-blue-600 hover:underline mt-2">+ Tambah Nilai Huruf</button>
      </div>

      <div class="flex justify-between mt-4">
        <a href="kriteria.php" class="text-blue-600 hover:underline">&larr; Kembali</a>
        <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">Simpan</button>
      </div>
    </form>
  </div>
</body>

</html>