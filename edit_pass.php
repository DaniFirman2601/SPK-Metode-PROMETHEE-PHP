<?php
include 'koneksi.php';

if (isset($_POST['update'])) {
  // Ambil data dari form
  $id = $_POST['id'];
  $nama = $_POST['nama'];
  $username = $_POST['username'];
  $role = $_POST['role'];
  $password = $_POST['password'];

  // Jika password tidak diisi, jangan ubah password
  if (empty($password)) {
    $stmt = $conn->prepare("UPDATE users SET nama=?, username=?, role=? WHERE id=?");
    $stmt->bind_param("sssi", $nama, $username, $role, $id);
  } else {
    $hashed_password = md5($password);
    $stmt = $conn->prepare("UPDATE users SET nama=?, username=?, role=?, password=? WHERE id=?");
    $stmt->bind_param("ssssi", $nama, $username, $role, $hashed_password, $id);
  }
  $stmt->execute();
  $stmt->close();

  header("Location: data_user.php");
  exit;
}

// Ambil data user berdasarkan ID
$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit User</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Font Awesome CDN (versi terbaru) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center font-sans">

  <div class="max-w-2xl w-full bg-white p-8 rounded-lg shadow-lg">
    <h2 class="text-2xl font-semibold mb-6 text-center text-gray-700">Edit User Data</h2>

    <form id="editUserForm" action="" method="POST" class="space-y-4">
      <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']); ?>">

      <div>
        <label for="nama" class="block mb-1 font-medium text-gray-700">Nama</label>
        <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($user['nama']); ?>" required
          class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent" />
      </div>

      <div>
        <label for="username" class="block mb-1 font-medium text-gray-700">Username</label>
        <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['username']); ?>" required
          class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent" />
      </div>

      <div>
        <label for="role" class="block mb-1 font-medium text-gray-700">Role</label>
        <select id="role" name="role" required
          class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent">
          <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
          <option value="user" <?= $user['role'] == 'user' ? 'selected' : ''; ?>>User</option>
        </select>
      </div>

      <div class="relative">
        <label for="password" class="block mb-1 font-medium text-gray-700">Password Baru (kosongkan jika tidak diubah)</label>
        <input type="password" id="password" name="password" placeholder="Password baru"
          class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent" />

        <!-- Icon toggle password dengan sedikit geser ke bawah -->
        <div class="absolute inset-y-0 right-0 pr-3 flex items-center cursor-pointer -mb-6" onclick="togglePassword()">
          <i id="passwordIcon" class="fa fa-eye text-gray-500"></i>
        </div>
      </div>

      <div class="flex justify-center mt-4">
        <button type="submit" name="update"
          class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition duration-200">
          Update Data
        </button>
      </div>
    </form>
  </div>

  <!-- JavaScript toggle password -->
  <script>
    function togglePassword() {
      const passwordInput = document.getElementById('password');
      const icon = document.getElementById('passwordIcon');
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
      } else {
        passwordInput.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
      }
    }

    // Optional: validasi minimal karakter password
    document.getElementById('editUserForm').addEventListener('submit', function(e) {
      const password = document.getElementById('password').value.trim();
      if (password && password.length < 6) {
        e.preventDefault();
        alert('Password minimal 6 karakter.');
      }
    });
  </script>

</body>

</html>