<?php
include 'koneksi.php'; // Pastikan koneksi MySQLi tersambung, variabel $conn
include 'header.php';

// Proses tambah user manual
if (isset($_POST['tambah_user'])) {
  $nama = $_POST['nama'];
  $username = $_POST['username'];
  $password = md5($_POST['password']);
  $role = $_POST['role'];

  // Cek apakah username sudah ada
  $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    echo "<script>alert('Username sudah digunakan!');</script>";
  } else {
    $insert = $conn->prepare("INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, ?)");
    $insert->bind_param("ssss", $nama, $username, $password, $role);
    $insert->execute();
    echo "<script>window.location.href='data_user.php';</script>";
    exit;
  }
}

// Ambil data semua user dan admin
$rows = [];
$query = "SELECT * FROM users WHERE role IN ('admin', 'user')";
$result = $conn->query($query);
if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $rows[] = $row;
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Data User dan Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    function openModal() {
      document.getElementById('modal').classList.remove('hidden');
    }

    function closeModal() {
      document.getElementById('modal').classList.add('hidden');
    }
  </script>
</head>

<body class="bg-gray-100 p-6 font-sans">

  <div class="bg-white shadow-xl rounded-xl p-6 mb-8">
    <h1 class="text-2xl font-bold mb-4">Data User</h1>

    <!-- Tombol Tambah User -->
    <button onclick="openModal()" class="mb-4 bg-blue-500 text-white px-4 py-2 rounded hover:bg-purple-700">
      Tambah User
    </button>

    <!-- Modal Tambah User -->
    <div id="modal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden">
      <div class="bg-white rounded-lg w-full max-w-md p-6 relative">
        <button onclick="closeModal()" class="absolute top-2 right-4 text-gray-500 text-xl">×</button>
        <h2 class="text-xl font-semibold mb-4">Form Tambah User</h2>
        <form method="POST" action="">
          <label class="block mb-1">Nama</label>
          <input type="text" name="nama" required class="border w-full px-3 py-2 rounded mb-3" />

          <label class="block mb-1">Username</label>
          <input type="text" name="username" required class="border w-full px-3 py-2 rounded mb-3" />

          <label class="block mb-1">Password</label>
          <input type="password" name="password" required class="border w-full px-3 py-2 rounded mb-4" />

          <label class="block mb-1">Role</label>
          <select name="role" class="border w-full px-3 py-2 rounded mb-3" required>
            <option value="user">User</option>
            <option value="admin">Admin</option>
          </select>

          <div class="flex justify-end">
            <button type="button" onclick="closeModal()" class="mr-2 px-4 py-2 border rounded">Batal</button>
            <button type="submit" name="tambah_user" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">Simpan</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Tabel Data User dan Admin -->
    <div class="overflow-x-auto">
      <table class="min-w-full bg-white shadow-md rounded-lg overflow-hidden">
        <thead class="bg-blue-600 text-white">
          <tr>
            <th class="px-6 py-3 text-left text-sm font-semibold uppercase">No</th>
            <th class="px-6 py-3 text-left text-sm font-semibold uppercase">Nama</th>
            <th class="px-6 py-3 text-left text-sm font-semibold uppercase">Username</th>
            <th class="px-6 py-3 text-left text-sm font-semibold uppercase">Password</th>
            <th class="px-6 py-3 text-left text-sm font-semibold uppercase">Role</th>
            <th class="px-6 py-3 text-left text-sm font-semibold uppercase">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (!empty($rows)) {
            $no = 1;
            foreach ($rows as $row) {
          ?>
              <tr class="<?= $no % 2 == 0 ? 'bg-gray-100' : 'bg-white'; ?> hover:bg-gray-200 transition">
                <td class="px-6 py-4 text-sm text-gray-800"><?= $no++; ?></td>
                <td class="px-6 py-4 text-sm text-gray-800"><?= htmlspecialchars($row['nama']); ?></td>
                <td class="px-6 py-4 text-sm text-gray-800"><?= htmlspecialchars($row['username']); ?></td>
                <td class="px-6 py-4 text-sm text-gray-600"><?= htmlspecialchars($row['password']); ?></td>
                <td class="px-6 py-4 text-sm text-gray-800"><?= htmlspecialchars($row['role']); ?></td>
                <td class="px-6 py-4 text-sm">
                  <button onclick="window.location.href='edit_pass.php?id=<?= $row['id']; ?>'" class="px-3 py-1 text-sm bg-blue-500 hover:bg-blue-600 text-white rounded-md transition">
                    <i class="fas fa-pen"></i> Edit
                  </button>
                  <button onclick="if(confirm('Yakin ingin hapus user ini?')) window.location.href='hapus_user.php?id=<?= $row['id']; ?>'" class="px-3 py-1 ml-2 text-sm bg-red-500 hover:bg-red-600 text-white rounded-md transition">
                    <i class="fas fa-trash"></i> Hapus
                  </button>
                </td>
              </tr>
          <?php
            }
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

</body>

</html>