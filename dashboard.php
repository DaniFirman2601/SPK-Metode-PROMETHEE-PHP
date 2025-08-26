<?php
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}
if (!isset($_SESSION['nama']) || $_SESSION['role'] != 'admin') {
  header("Location: login.php");
  exit;
}
include 'header.php'; // Header sudah berisi sesi & auth check

?>

<div class="p-8 flex-1 bg-gradient-to-br from-purple-50 via-blue-50 to-pink-50 min-h-screen flex flex-col font-sans space-y-8">
  <!-- Header Dashboard -->
  <div class="flex items-center justify-between mb-8 px-4">
    <h1 class="flex items-center gap-3 text-3xl font-bold text-blue-800 tracking-wide">
      <div class="p-3 rounded-full bg-blue-100 shadow-lg hover:scale-110 transition-transform duration-300">
        <i class="fas fa-home text-blue-600"></i>
      </div>
      <span>Dashboard</span>
    </h1>
    <!-- Optional: Tambahkan icon/tombol lain di sini -->
  </div>

  <!-- Konten utama: tiga tabel dengan efek animasi dan desain keren -->
  <div class="flex flex-wrap justify-center gap-6 px-4">

    <!-- Tabel SubKriteria Nilai -->

    <!-- Tabel SubKriteria Penghasilan -->
    <div class="w-full max-w-sm bg-white rounded-xl shadow-lg hover:scale-105 hover:shadow-2xl transition-transform transition-shadow duration-300 p-4 space-y-4">
      <h2 class="text-xl font-semibold text-center text-gray-700 mb-4">SubKriteria Penghasilan</h2>
      <div class="overflow-x-auto rounded-lg border border-gray-300 shadow-sm hover:shadow-md transition-shadow duration-200">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gradient-to-r from-purple-200 via-blue-200 to-indigo-200">
            <tr>
              <th class="px-4 py-2 text-left text-sm font-semibold uppercase text-gray-700 tracking-wider">SubKriteria</th>
              <th class="px-4 py-2 text-left text-sm font-semibold uppercase text-gray-700 tracking-wider">Bobot</th>
              <th class="px-4 py-2 text-left text-sm font-semibold uppercase text-gray-700 tracking-wider">Keterangan</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 bg-white">
            <tr class="hover:bg-purple-50 transition-colors duration-200 cursor-pointer bg-gray-50">
              <td class="px-4 py-2">
                < Rp. 500.000 </td>
              <td class="px-4 py-2 font-semibold text-gray-800">4</td>
              <td class="px-4 py-2 font-semibold text-gray-800">Baik Sekali</td>
            </tr>
            <tr class="hover:bg-purple-50 transition-colors duration-200 cursor-pointer">
              <td class="px-4 py-2"> &ge; Rp. 500.000 - &lt; Rp. 1.000.000 </td>
              <td class="px-4 py-2 font-semibold text-gray-800">3</td>
              <td class="px-4 py-2 font-semibold text-gray-800">Baik</td>
            </tr>
            <tr class="hover:bg-purple-50 transition-colors duration-200 cursor-pointer bg-gray-50">
              <td class="px-4 py-2"> &ge; Rp. 1.000.000 - &le; Rp. 2.000.000 </td>
              <td class="px-4 py-2 font-semibold text-gray-800">2</td>
              <td class="px-4 py-2 font-semibold text-gray-800">Cukup</td>
            </tr>
            <tr class="hover:bg-purple-50 transition-colors duration-200 cursor-pointer">
              <td class="px-4 py-2"> &gt; Rp. 2.000.000 </td>
              <td class="px-4 py-2 font-semibold text-gray-800">1</td>
              <td class="px-4 py-2 font-semibold text-gray-800">Kurang</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>



    <!-- Tabel SubKriteria Ektrakurikuler -->
    <div class="w-full max-w-sm bg-white rounded-xl shadow-lg hover:scale-105 hover:shadow-2xl transition-transform transition-shadow duration-300 p-4 space-y-4">
      <h2 class="text-xl font-semibold text-center text-gray-700 mb-4">SubKriteria Ektrakurikuler</h2>
      <div class="overflow-x-auto rounded-lg border border-gray-300 shadow-sm hover:shadow-md transition-shadow duration-200">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gradient-to-r from-purple-200 via-blue-200 to-indigo-200">
            <tr>
              <th class="px-4 py-2 text-left text-sm font-semibold uppercase text-gray-700 tracking-wider">SubKriteria</th>
              <th class="px-4 py-2 text-left text-sm font-semibold uppercase text-gray-700 tracking-wider">Bobot</th>
              <th class="px-4 py-2 text-left text-sm font-semibold uppercase text-gray-700 tracking-wider">Keterangan</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 bg-white">
            <tr class="hover:bg-purple-50 transition-colors duration-200 cursor-pointer">
              <td class="px-4 py-2"> A </td>
              <td class="px-4 py-2 font-semibold text-gray-800">4</td>
              <td class="px-4 py-2 font-semibold text-gray-800">Baik Sekali</td>
            </tr>
            <tr class="hover:bg-purple-50 transition-colors duration-200 cursor-pointer bg-gray-50">
              <td class="px-4 py-2"> B </td>
              <td class="px-4 py-2 font-semibold text-gray-800">3</td>
              <td class="px-4 py-2 font-semibold text-gray-800">Baik</td>
            </tr>
            <tr class="hover:bg-purple-50 transition-colors duration-200 cursor-pointer">
              <td class="px-4 py-2"> C </td>
              <td class="px-4 py-2 font-semibold text-gray-800">2</td>
              <td class="px-4 py-2 font-semibold text-gray-800">Cukup</td>
            </tr>
            <tr class="hover:bg-purple-50 transition-colors duration-200 cursor-pointer bg-gray-50">
              <td class="px-4 py-2"> D </td>
              <td class="px-4 py-2 font-semibold text-gray-800">1</td>
              <td class="px-4 py-2 font-semibold text-gray-800">Kurang</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</div>