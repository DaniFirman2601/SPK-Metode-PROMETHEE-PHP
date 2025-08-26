<aside class="w-64 bg-gradient-to-b from-blue-600 to-blue-800 text-white flex flex-col shadow-md fixed h-full top-0 left-0 z-50">
  <div class="flex items-center justify-center h-16 border-b border-blue-500 shadow">
    <span class="text-3xl font-bold tracking-wide">PROMETHEE</span>
  </div>
  <nav class="p-5 flex-1 text-sm space-y-3" x-data="{ uploadOpen: false }">

    <a href="dashboard.php" class="sidebar-link flex items-center p-2 rounded-md hover:shadow-md">
      <i class="fas fa-home mr-3"></i> <span>Dashboard</span>
    </a>

    <a href="seleksi.php" class="flex items-center p-2 rounded-md hover:bg-blue-700">
      <i class="fas fa-upload mr-3"></i> <span>Upload</span>
    </a>
    <a href="alternatif.php" class="flex items-center p-2 rounded-md hover:bg-blue-700">
      <i class="fas fa-user-tag mr-3"></i> <span>Data Alternatif</span>
    </a>
    <a href="kriteria.php" class="flex items-center p-2 rounded-md hover:bg-blue-700">
      <i class="fas fa-sliders-h mr-3"></i> <span>Data Kriteria</span>
    </a>


    <!-- Menu lainnya -->
    <a href="data_uji.php" class="sidebar-link flex items-center p-2 rounded-md hover:shadow-md">
      <i class="fas fa-vial mr-3"></i> <span>Data Uji</span>
    </a>
    <a href="data_baru.php" class="sidebar-link flex items-center p-2 rounded-md hover:shadow-md">
      <i class="fas fa-puzzle-piece mr-3"></i> <span>Data Baru</span>
    </a>
    <a href="preferensi.php" class="sidebar-link flex items-center p-2 rounded-md hover:shadow-md">
      <i class="fas fa-poll mr-3"></i> <span>Hasil</span>
    </a>
    <a href="riwayat.php" class="sidebar-link flex items-center p-2 rounded-md hover:shadow-md">
      <i class="fas fa-chart-line mr-3"></i> <span>History</span>
    </a>
    <a href="data_user.php" class="sidebar-link flex items-center p-2 rounded-md hover:shadow-md">
      <i class="fas fa-users-cog mr-3"></i> <span>Data User</span>
    </a>
    <hr class="border-blue-300 mt-4" />
    <a href="logout.php" class="sidebar-link flex items-center p-2 text-red-200 hover:text-white hover:bg-red-500 rounded-md">
      <i class="fas fa-sign-out-alt mr-3"></i> <span>Logout</span>
    </a>
  </nav>
</aside>

<!-- AlpineJS untuk dropdown -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>