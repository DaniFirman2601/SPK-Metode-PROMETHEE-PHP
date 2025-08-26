<!-- header.php -->
<header class="bg-white shadow-md fixed top-0 left-0 w-full z-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center h-16">
      <div class="flex items-center space-x-4">
        <a href="index.php" class="text-2xl font-bold text-indigo-600 hover:text-indigo-700">🎓 SPK Beasiswa</a>
        <nav class="hidden md:flex space-x-6">
          <a href="histori.php" class="text-gray-700 hover:text-indigo-600 font-medium">📜 Histori</a>
          <a href="hasil2.php" class="text-gray-700 hover:text-indigo-600 font-medium">📊 Laporan</a>
        </nav>
      </div>
      <div class="flex items-center space-x-4">
        <span class="hidden sm:inline text-gray-500">Halo, <?= $_SESSION['nama'] ?? 'Pengguna' ?></span>
        <a href="logout.php" class="text-red-500 hover:text-red-600 font-semibold">🚪 Logout</a>
      </div>
    </div>
  </div>
</header>

<!-- Spacer agar konten tidak tertutup header -->
<div class="h-16"></div>