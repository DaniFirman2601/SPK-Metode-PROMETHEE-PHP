<?php
// Mulai sesi hanya jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// Cek login, redirect jika belum login
if (!isset($_SESSION['nama'])) {
  header("Location: login.php");
  exit;
}
?>

<!-- Jangan ada HTML sebelum proses header() -->

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>PROMETHEE</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet" />
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }

    .sidebar-link {
      transition: all 0.3s ease;
    }

    .sidebar-link:hover {
      background-color: #dbeafe;
      color: #1e3a8a;
      transform: translateX(5px);
      border-left: 4px solid #1e3a8a;
    }

    ::-webkit-scrollbar {
      width: 6px;
    }

    ::-webkit-scrollbar-thumb {
      background-color: rgba(156, 163, 175, 0.4);
      border-radius: 12px;
    }
  </style>
</head>

<body class="bg-blue-50">
  <div class="flex h-screen">
    <!-- Sidebar -->
    <?php include('sidebar.php'); ?>

    <!-- Main Content -->
    <div class="flex-1 ml-64 flex flex-col">
      <!-- Navbar -->
      <?php include('navbar.php'); ?>