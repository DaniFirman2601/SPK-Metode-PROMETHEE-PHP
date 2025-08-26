<?php
// Mulai sesi jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// Koneksi ke database
$host = 'localhost';
$dbname = 'ta';
$username = 'root';
$password = '';

// Buat koneksi
$conn = new mysqli($host, $username, $password, $dbname);

// Periksa koneksi
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}

// Query untuk mendapatkan data admin
$query = "SELECT nama FROM users WHERE role = 'admin' LIMIT 1";
$result = $conn->query($query);

// Jika data admin ditemukan
$admin = $result->fetch_assoc();
$nama_admin = $admin ? $admin['nama'] : 'Admin Tidak Ditemukan';
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Header dengan Nama Admin dari Database</title>
  <!-- Font Awesome CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>

  <header class="bg-white shadow-md px-6 py-4 flex items-center justify-between sticky top-0 z-50">
    <!-- Logo dan Judul -->
    <div class="flex items-center space-x-3">
      <i class="fas fa-graduation-cap text-3xl text-blue-600"></i>
      <h1 class="text-2xl font-semibold text-gray-800">Sistem Pendukung Keputusan</h1>
    </div>
    <!-- User Info -->
    <div class="flex items-center space-x-2">
      <span class="text-md md:text-lg font-medium text-blue-700 font-semibold">
        <?php echo htmlspecialchars($nama_admin); ?>
      </span>
      <i class="fas fa-user-circle text-2xl text-blue-500"></i>
    </div>
  </header>

</body>

</html>