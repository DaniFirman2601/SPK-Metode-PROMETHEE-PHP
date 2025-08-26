<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
  $username = $_POST['username'];
  $password = md5($_POST['password']); // Gunakan hashing MD5

  $result = $conn->query("SELECT * FROM users WHERE username='$username' AND password='$password'");
  $user = $result->fetch_assoc();

  if ($user) {
    $_SESSION['username'] = $user['username'];
    $_SESSION['nama']     = $user['nama']; // <--- ini tambahan penting
    $_SESSION['role']     = $user['role'];

    if ($user['role'] == 'admin') {
      header("Location: dashboard.php");
    } else {
      header("Location: histori.php");
    }
    exit;
  } else {
    $error = "Username atau Password salah!";
  }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Form</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
</head>

<body class="bg-gradient-to-r from-blue-500 to-blue-700 flex items-center justify-center min-h-screen">

  <!-- Main Container -->
  <div class="bg-white shadow-2xl rounded-lg flex max-w-4xl w-full overflow-hidden">

    <!-- Left Side (Image) -->
    <div class="bg-blue-700 text-white p-8 flex-1 flex flex-col items-center justify-center">
      <h1 class="text-5xl font-bold mb-6">SPK Metode</h1>
      <img alt="Coding Illustration" class="mb-6 rounded-lg shadow-lg" src="PROO.png" />
    </div>

    <!-- Right Side (Form) -->
    <div class="p-8 flex-1 bg-gray-50">
      <h2 class="text-3xl font-semibold text-gray-800 mb-4">Login</h2>

      <?php if (isset($error)) echo "<p class='text-red-500 mb-4'>$error</p>"; ?>

      <form method="POST">
        <!-- Username Field -->
        <div class="mb-6">
          <label class="block text-lg font-medium text-gray-700 mb-2">Username</label>
          <input class="w-full p-3 border-2 border-gray-300 focus:ring-2 focus:ring-blue-500 rounded-lg text-lg" type="text" name="username" required placeholder="Masukkan Username">
        </div>

        <!-- Password Field -->
        <div class="mb-6">
          <label class="block text-lg font-medium text-gray-700 mb-2">Password</label>
          <div class="relative">
            <input class="w-full p-3 border-2 border-gray-300 focus:ring-2 focus:ring-blue-500 rounded-lg text-lg" type="password" name="password" required placeholder="Masukkan Password">
            <i class="fas fa-eye absolute right-3 top-3 text-gray-500 cursor-pointer" onclick="togglePasswordVisibility()"></i>
          </div>
        </div>

        <!-- Login Button -->
        <button class="w-full bg-blue-600 text-white py-3 rounded-full hover:bg-blue-700 transition duration-300" type="submit" name="login">Login</button>
      </form>

      <!-- <p class="mt-6 text-center text-sm text-gray-600">Belum punya akun? <a href="register.php" class="text-blue-600 hover:underline">Daftar sekarang</a></p> -->
    </div>
  </div>

  <!-- Password Visibility Toggle Script -->
  <script>
    function togglePasswordVisibility() {
      var passwordField = document.querySelector("input[name='password']");
      var icon = document.querySelector(".fas.fa-eye");

      if (passwordField.type === "password") {
        passwordField.type = "text";
        icon.classList.replace("fa-eye", "fa-eye-slash");
      } else {
        passwordField.type = "password";
        icon.classList.replace("fa-eye-slash", "fa-eye");
      }
    }
  </script>

</body>

</html>