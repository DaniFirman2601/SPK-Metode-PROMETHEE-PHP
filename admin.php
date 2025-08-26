<?php
// Koneksi ke database
include 'header.php';
include 'koneksi.php';

// Query untuk mengambil data pengguna dengan role 'admin'
$sql = "SELECT nama, username, password FROM users WHERE role = 'admin' LIMIT 1"; // limit 1 misalnya
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
} else {
  $row = [
    'nama' => 'Nama tidak ditemukan',
    'username' => '-',
    'password' => '-'
  ];
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Data Profile Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6 flex justify-center items-center min-h-screen">

  <div class="bg-white rounded-lg shadow-lg p-6 max-w-2xl w-full">
    <!-- Judul -->
    <h2 class="text-xl font-semibold mb-4">Data Profile Admin</h2>

    <!-- Isi Profile -->
    <div class="flex items-center flex-col md:flex-row space-y-4 md:space-y-0 md:space-x-6 mb-4">
      <!-- Data Profile -->
      <div class="flex-1 space-y-2">
        <div>
          <span class="font-semibold">Nama Lengkap:</span>
          <span class="ml-2">
            <?php echo htmlspecialchars($row['nama']); ?>
          </span>
        </div>
        <div>
          <span class="font-semibold">Username:</span>
          <span class="ml-2">
            <?php echo htmlspecialchars($row['username']); ?>
          </span>
        </div>
        <div>
          <span class="font-semibold">Password:</span>
          <span class="ml-2">
            <?php echo htmlspecialchars($row['password']); ?>
          </span>
        </div>
      </div>
    </div>

    <!-- Button Edit Password -->
    <div class="flex items-center space-x-2 cursor-pointer hover:underline text-blue-600">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
        <path
          d="M17.417 6.75A2.75 2.75 0 0014.667 4h-8A2.75 2.75 0 003 6.75v6.5A2.75 2.75 0 005.75 16h8.167a2.75 2.75 0 002.75-2.75v-6.5zM12 8a1 1 0 00-2 0v2a1 1 0 102 0V8zm-4 4a1 1 0 100-2h8a1 1 0 100 2H8z" />
      </svg>
      <span>Edit Password</span>
    </div>
  </div>

</body>

</html>