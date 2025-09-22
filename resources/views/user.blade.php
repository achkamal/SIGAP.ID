<?php
// Ini adalah bagian PHP. Anda bisa menambahkan logika server di sini,
// seperti koneksi database, validasi formulir, atau pemrosesan laporan.
// Untuk demonstrasi ini, kita hanya akan menggunakan bagian front-end (HTML/CSS/JS).

// Anda dapat memisahkan setiap halaman ke dalam file terpisah
// dan menggunakan 'include' atau 'require' untuk menyatukannya.
// Contoh: include 'pages/beranda.php';

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SIGAP.ID - Sistem Informasi Tanggap Api</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f3f4f6;
        }

        .emergency-btn {
            box-shadow: 0 4px 14px 0 rgba(239, 68, 68, 0.5);
            transition: all 0.3s ease;
        }

        .emergency-btn:active {
            transform: scale(0.95);
        }

        .emergency-btn:hover {
            box-shadow: 0 8px 18px 0 rgba(239, 68, 68, 0.6);
        }

        .nav-active {
            color: #ef4444;
        }
        
        /* Menyembunyikan halaman yang tidak aktif */
        .page {
            display: none;
        }
        
        .page.active {
            display: block;
        }
        
        /* Styling untuk peta */
        #map {
            height: 400px;
            border-radius: 12px;
            z-index: 1;
        }
        
        /* Legend peta */
        .map-legend {
            background: white;
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            margin-bottom: 5px;
        }
        
        .legend-color {
            width: 20px;
            height: 20px;
            margin-right: 8px;
            border-radius: 50%;
        }
        
        /* Heatmap overlay */
        .heatmap-overlay {
            position: absolute;
            bottom: 20px;
            left: 10px;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.9);
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        
        /* Filter controls */
        .map-controls {
            position: absolute;
            top: 80px;
            right: 10px;
            z-index: 1000;
            background: white;
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        
        /* Cluster markers */
        .cluster-small {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: rgba(239, 68, 68, 0.7);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        .cluster-medium {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: rgba(239, 68, 68, 0.8);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        .cluster-large {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: rgba(239, 68, 68, 0.9);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        /* Custom marker pulsing effect */
        .pulse-marker {
            border-radius: 50%;
            background: rgba(239, 68, 68, 0.6);
            border: 3px solid white;
            box-shadow: 0 0 0 rgba(239, 68, 68, 0.4);
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4);
            }
            70% {
                box-shadow: 0 0 0 15px rgba(239, 68, 68, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(239, 68, 68, 0);
            }
        }

        /* Selected severity button style */
        .severity-btn.selected {
            border: 2px solid #ef4444;
            transform: scale(1.05);
            transition: all 0.2s ease-in-out;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-gray-50">

    <div id="berandaPage" class="page active">
        <header class="bg-black text-white p-4 shadow-md">
            <div class="max-w-md mx-auto flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <div class="bg-red-600 w-10 h-10 rounded-lg flex items-center justify-center">
                        <i class="fas fa-fire-extinguisher text-white text-xl"></i>
                    </div>
                    <h1 class="text-xl font-bold">SIGAP.ID</h1>
                </div>
                <button class="p-2 rounded-full bg-gray-800">
                    <i class="fas fa-bell text-white"></i>
                </button>
            </div>
        </header>

        <main class="max-w-md mx-auto p-4 pb-24">
            <div class="text-center mb-8">
                <button class="emergency-btn bg-red-600 text-white rounded-full w-24 h-24 mx-auto flex flex-col items-center justify-center mb-2">
                    <i class="fas fa-fire text-3xl mb-1"></i>
                    <span class="text-sm font-medium">PANIC</span>
                </button>
                <p class="text-gray-600 text-sm">Tekan saat keadaan darurat kebakaran</p>
            </div>

            

            <div class="bg-white rounded-xl shadow p-4 mb-6">
                <div class="flex justify-between items-center mb-3">
                    <h2 class="font-bold text-lg">Status Kebakaran</h2>
                    <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full">Real-time</span>
                </div>
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="bg-red-500 w-3 h-3 rounded-full"></div>
                            <div>
                                <p class="font-medium">Tidak terdeteksi</p>
                                <p class="text-xs text-gray-500">-</p>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right text-gray-400"></i>
                    </div>
                    <div class="flex items-center justify-between p-3">
                        <div class="flex items-center space-x-3">
                            <div class="bg-yellow-500 w-3 h-3 rounded-full"></div>
                            <div>
                                <p class="font-medium">Tidak terdeteksi</p>
                                <p class="text-xs text-gray-500">-</p>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right text-gray-400"></i>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 mb-6">
                <a href="#" class="nav-link bg-white p-3 rounded-xl shadow flex flex-col items-center text-center" data-page="petaPage">
                    <div class="bg-red-100 w-10 h-10 rounded-lg flex items-center justify-center mb-1">
                        <i class="fas fa-map-marked-alt text-red-600 text-lg"></i>
                    </div>
                    <p class="font-medium text-xs">Peta Rawan</p>
                </a>
                <a href="#" class="bg-white p-3 rounded-xl shadow flex flex-col items-center text-center">
                    <div class="bg-blue-100 w-10 h-10 rounded-lg flex items-center justify-center mb-1">
                        <i class="fas fa-book text-blue-600 text-lg"></i>
                    </div>
                    <p class="font-medium text-xs">Edukasi</p>
                </a>
                <a href="#" class="nav-link bg-white p-3 rounded-xl shadow flex flex-col items-center text-center" data-page="laporPage">
                    <div class="bg-green-100 w-10 h-10 rounded-lg flex items-center justify-center mb-1">
                        <i class="fas fa-exclamation-triangle text-green-600 text-lg"></i>
                    </div>
                    <p class="font-medium text-xs">Laporkan Bahaya</p>
                </a>
                <a href="#" class="bg-white p-3 rounded-xl shadow flex flex-col items-center text-center">
                    <div class="bg-purple-100 w-10 h-10 rounded-lg flex items-center justify-center mb-1">
                        <i class="fas fa-calendar-check text-purple-600 text-lg"></i>
                    </div>
                    <p class="font-medium text-xs">Simulasi</p>
                </a>
            </div>

            <div class="bg-white rounded-xl shadow p-4">
                <div class="flex justify-between items-center mb-3">
                    <h2 class="font-bold text-lg">Tips Pencegahan</h2>
                    <a href="#" class="text-sm text-red-600">Lihat Semua</a>
                </div>
                <div class="flex space-x-4 overflow-x-auto pb-2 -mx-1 px-1">
                    <div class="flex-shrink-0 w-44">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/331d2e9c-9e2e-42cf-b52e-5eaa5058726d.png" class="w-full h-24 object-cover rounded-lg mb-1" />
                        <p class="font-medium text-xs">Periksa Instalasi Listrik</p>
                        <p class="text-[10px] text-gray-500 mt-1">Cek kondisi kabel secara berkala</p>
                    </div>
                    <div class="flex-shrink-0 w-44">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/a49c6b7f-dd33-44b6-9391-402e4ca8de89.png" class="w-full h-24 object-cover rounded-lg mb-1" />
                        <p class="font-medium text-xs">Gunakan APAR</p>
                        <p class="text-[10px] text-gray-500 mt-1">Cara tepat memadamkan api</p>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div id="laporPage" class="page">
        <header class="bg-black text-white p-4 shadow-md">
            <div class="max-w-md mx-auto flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <button class="back-button p-2">
                        <i class="fas fa-arrow-left text-white"></i>
                    </button>
                    <h1 class="text-xl font-bold">Laporkan Kebakaran</h1>
                </div>
                <button class="p-2 rounded-full bg-gray-800">
                    <i class="fas fa-bell text-white"></i>
                </button>
            </div>
        </header>

        <main class="max-w-md mx-auto p-4 pb-24">
            <div class="bg-white rounded-xl shadow p-4 mb-6">
                <h2 class="font-bold text-lg mb-4">Detail Laporan</h2>
                <form id="reportForm" action="#" method="POST" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-1">Lokasi Kejadian</label>
                        <div class="relative">
                            <input type="text" id="location" name="location" class="w-full p-3 pl-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500" placeholder="Cari atau pilih di peta..." required>
                            <i class="fas fa-map-pin absolute left-3 top-3.5 text-gray-400"></i>
                        </div>
                        <button type="button" id="useCurrentLocation" class="text-red-600 text-sm mt-2 font-semibold flex items-center">
                            <i class="fas fa-location-crosshairs mr-2"></i> Gunakan Lokasi Saat Ini
                        </button>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat</label>
                        <textarea id="description" name="description" rows="4" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500" placeholder="Jelaskan situasi yang Anda lihat (misal: asap tebal, sumber api, dll.)" required></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tingkat Bahaya</label>
                        <div class="grid grid-cols-3 gap-3">
                            <button type="button" class="severity-btn bg-green-100 text-green-800 py-2 px-3 rounded-lg text-sm font-medium" data-severity="ringan">Ringan</button>
                            <button type="button" class="severity-btn bg-yellow-100 text-yellow-800 py-2 px-3 rounded-lg text-sm font-medium" data-severity="sedang">Sedang</button>
                            <button type="button" class="severity-btn bg-red-100 text-red-800 py-2 px-3 rounded-lg text-sm font-medium" data-severity="darurat">Darurat</button>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label for="photo" class="block text-sm font-medium text-gray-700 mb-1">Unggah Foto (Opsional)</label>
                        <div class="flex items-center space-x-4">
                            <div class="w-24 h-24 bg-gray-200 rounded-lg flex items-center justify-center cursor-pointer hover:bg-gray-300 transition" onclick="document.getElementById('photo').click()">
                                <i class="fas fa-camera text-gray-500 text-2xl"></i>
                            </div>
                            <input type="file" id="photo" name="photo" accept="image/*" class="hidden">
                            <span class="text-gray-500 text-sm">Ketuk untuk mengambil foto</span>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-red-600 text-white py-3 rounded-lg font-semibold flex items-center justify-center">
                        <i class="fas fa-paper-plane mr-2"></i> Kirim Laporan
                    </button>
                </form>
            </div>
        </main>
    </div>

    <div id="akunPage" class="page">
        <header class="bg-black text-white p-4 shadow-md">
            <div class="max-w-md mx-auto flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <button class="back-button p-2">
                        <i class="fas fa-arrow-left text-white"></i>
                    </button>
                    <h1 class="text-xl font-bold">Informasi Akun</h1>
                </div>
                <button class="p-2 rounded-full bg-gray-800">
                    <i class="fas fa-bell text-white"></i>
                </button>
            </div>
        </header>

        <main class="max-w-md mx-auto p-4 pb-24">
            <div class="bg-white rounded-xl shadow p-4 mb-6">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="bg-red-100 w-16 h-16 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-red-600 text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="font-bold text-lg">Nama Pengguna</h2>
                        <p class="text-sm text-gray-500">user@example.com</p>
                    </div>
                </div>
                <div class="border-t border-gray-100 pt-3">
                    <div class="flex justify-between items-center py-2">
                        <span class="text-gray-600">Status Akun</span>
                        <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">Aktif</span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-gray-600">Terdaftar Sejak</span>
                        <span class="text-sm">01 Januari 2023</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow p-4 mb-6">
                <h2 class="font-bold text-lg mb-4">Pengaturan Akun</h2>
                <div class="space-y-3">
                    <a href="#" class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="bg-blue-100 w-8 h-8 rounded-lg flex items-center justify-center">
                                <i class="fas fa-user-edit text-blue-600"></i>
                            </div>
                            <p class="font-medium">Edit Profil</p>
                        </div>
                        <i class="fas fa-chevron-right text-gray-400"></i>
                    </a>
                    <a href="#" class="flex items-center justify-between p-3 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="bg-purple-100 w-8 h-8 rounded-lg flex items-center justify-center">
                                <i class="fas fa-shield-alt text-purple-600"></i>
                            </div>
                            <p class="font-medium">Keamanan</p>
                        </div>
                        <i class="fas fa-chevron-right text-gray-400"></i>
                    </a>
                    <a href="#" class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="bg-yellow-100 w-8 h-8 rounded-lg flex items-center justify-center">
                                <i class="fas fa-bell text-yellow-600"></i>
                            </div>
                            <p class="font-medium">Notifikasi</p>
                        </div>
                        <i class="fas fa-chevron-right text-gray-400"></i>
                    </a>
                    <a href="#" class="flex items-center justify-between p-3 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="bg-red-100 w-8 h-8 rounded-lg flex items-center justify-center">
                                <i class="fas fa-question-circle text-red-600"></i>
                            </div>
                            <p class="font-medium">Bantuan</p>
                        </div>
                        <i class="fas fa-chevron-right text-gray-400"></i>
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow p-4">
                <h2 class="font-bold text-lg mb-4">Tentang Aplikasi</h2>
                <div class="space-y-3">
                    <div class="flex justify-between items-center py-2">
                        <span class="text-gray-600">Versi Aplikasi</span>
                        <span class="text-sm">1.0.0</span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-gray-600">Kebijakan Privasi</span>
                        <i class="fas fa-chevron-right text-gray-400"></i>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-gray-600">Syarat & Ketentuan</span>
                        <i class="fas fa-chevron-right text-gray-400"></i>
                    </div>
                </div>
            </div>

            <div class="mt-6">
                <button class="w-full bg-red-600 text-white py-3 rounded-lg font-semibold">
                    Keluar
                </button>
            </div>
        </main>
    </div>

    <div id="petaPage" class="page">
        <header class="bg-black text-white p-4 shadow-md">
            <div class="max-w-md mx-auto flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <button class="back-button p-2">
                        <i class="fas fa-arrow-left text-white"></i>
                    </button>
                    <h1 class="text-xl font-bold">Peta Rawan Kebakaran</h1>
                </div>
                <button class="p-2 rounded-full bg-gray-800">
                    <i class="fas fa-bell text-white"></i>
                </button>
            </div>
        </header>

        <main class="max-w-md mx-auto p-4 pb-24">
            <div class="mb-4 relative">
                <input type="text" placeholder="Cari lokasi..." class="w-full p-3 pl-10 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-red-500">
                <i class="fas fa-search absolute left-3 top-3.5 text-gray-400"></i>
            </div>

            <div class="bg-white rounded-xl shadow p-4 mb-4 relative">
                <div id="map"></div>
                
                <div class="map-controls">
                    <div class="flex flex-col space-y-2">
                        <button id="zoomIn" class="bg-white p-2 rounded-full shadow-md">
                            <i class="fas fa-plus text-red-600"></i>
                        </button>
                        <button id="zoomOut" class="bg-white p-2 rounded-full shadow-md">
                            <i class="fas fa-minus text-red-600"></i>
                        </button>
                        <button id="currentLocation" class="bg-white p-2 rounded-full shadow-md">
                            <i class="fas fa-location-arrow text-red-600"></i>
                        </button>
                    </div>
                </div>
                
                <div class="heatmap-overlay">
                    <div class="flex items-center">
                        <span class="text-sm mr-2">Heatmap:</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" id="heatmapToggle" class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-300 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-red-600"></div>
                        </label>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow p-4 mb-4">
                <h2 class="font-bold text-lg mb-3">Legenda Peta</h2>
                <div class="map-legend">
                    <div class="legend-item">
                        <div class="legend-color bg-red-500"></div>
                        <span class="text-sm">Titik Api Aktif</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color bg-yellow-500"></div>
                        <span class="text-sm">Area Rawan Kebakaran</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color bg-blue-500"></div>
                        <span class="text-sm">Pos Pemadam</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color bg-green-500"></div>
                        <span class="text-sm">Hidran / Sumber Air</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow p-4">
                <h2 class="font-bold text-lg mb-3">Filter Peta</h2>
                <div class="grid grid-cols-2 gap-3">
                    <button class="filter-btn bg-red-100 text-red-800 py-2 px-3 rounded-lg text-sm font-medium flex items-center justify-center">
                        <i class="fas fa-fire mr-2"></i> Titik Api
                    </button>
                    <button class="filter-btn bg-yellow-100 text-yellow-800 py-2 px-3 rounded-lg text-sm font-medium flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle mr-2"></i> Area Rawan
                    </button>
                    <button class="filter-btn bg-blue-100 text-blue-800 py-2 px-3 rounded-lg text-sm font-medium flex items-center justify-center">
                        <i class="fas fa-house-fire mr-2"></i> Pos Damkar
                    </button>
                    <button class="filter-btn bg-green-100 text-green-800 py-2 px-3 rounded-lg text-sm font-medium flex items-center justify-center">
                        <i class="fas fa-tint mr-2"></i> Sumber Air
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow p-4 mt-4">
                <h2 class="font-bold text-lg mb-3">Statistik Kebakaran</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-red-50 p-3 rounded-lg">
                        <p class="text-xs text-red-600">Kejadian Hari Ini</p>
                        <p class="text-xl font-bold">3</p>
                    </div>
                    <div class="bg-yellow-50 p-3 rounded-lg">
                        <p class="text-xs text-yellow-600">Kejadian Minggu Ini</p>
                        <p class="text-xl font-bold">12</p>
                    </div>
                    <div class="bg-orange-50 p-3 rounded-lg">
                        <p class="text-xs text-orange-600">Area Rawan</p>
                        <p class="text-xl font-bold">8</p>
                    </div>
                    <div class="bg-blue-50 p-3 rounded-lg">
                        <p class="text-xs text-blue-600">Pos Damkar</p>
                        <p class="text-xl font-bold">5</p>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <nav class="fixed bottom-0 w-full bg-white border-t border-gray-200 px-4 py-2 z-50">
        <div class="max-w-md mx-auto flex justify-around">
            <a href="#" class="nav-link flex flex-col items-center text-red-600" data-page="berandaPage">
                <i class="fas fa-home text-lg"></i>
                <span class="text-xs mt-1">Beranda</span>
            </a>
            <a href="#" class="nav-link flex flex-col items-center text-gray-500" data-page="laporPage">
                <i class="fas fa-exclamation-circle text-lg"></i>
                <span class="text-xs mt-1">Lapor</span>
            </a>
            <a href="#" class="nav-link flex flex-col items-center text-gray-500" data-page="petaPage">
                <i class="fas fa-map text-lg"></i>
                <span class="text-xs mt-1">Peta</span>
            </a>
            <a href="#" class="nav-link flex flex-col items-center text-gray-500" data-page="akunPage">
                <i class="fas fa-user text-lg"></i>
                <span class="text-xs mt-1">Akun</span>
            </a>
        </div>
    </nav>

    <div id="emergencyModal" class="fixed inset-0 bg-black bg-opacity-70 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl p-6 w-full max-w-sm">
            <h3 class="font-bold text-lg mb-4">Lapor Keadaan Darurat</h3>
            <p class="text-gray-600 mb-4">Anda akan melaporkan keadaan darurat kebakaran. Pastikan untuk memberikan informasi yang jelas.</p>
            <div class="space-y-3 mb-6">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-check-circle text-green-500"></i>
                    <span>Lokasi Anda terdeteksi: Jl. Merdeka No. 1</span>
                </div>
                <div class="flex items-center space-x-2">
                    <i class="fas fa-check-circle text-green-500"></i>
                    <span>Identitas terkirim ke Damkar</span>
                </div>
            </div>
            <button class="w-full bg-red-600 text-white py-3 rounded-lg font-semibold mb-2">
                Konfirmasi Laporan
            </button>
            <button id="cancelEmergency" class="w-full border border-gray-300 py-3 rounded-lg font-semibold">
                Batalkan
            </button>
        </div>
    </div>

    <script>
        // Fungsi untuk navigasi antar halaman
        function showPage(pageId) {
            // Sembunyikan semua halaman
            document.querySelectorAll('.page').forEach(page => {
                page.classList.remove('active');
            });
            
            // Tampilkan halaman yang dipilih
            document.getElementById(pageId).classList.add('active');
            
            // Update navigasi aktif
            document.querySelectorAll('.nav-link').forEach(link => {
                if (link.getAttribute('data-page') === pageId) {
                    link.classList.add('text-red-600');
                    link.classList.remove('text-gray-500');
                } else {
                    link.classList.remove('text-red-600');
                    link.classList.add('text-gray-500');
                }
            });
            
            // Jika peta ditampilkan, resize peta
            if (pageId === 'petaPage' && typeof map !== 'undefined') {
                setTimeout(() => {
                    map.invalidateSize();
                }, 100);
            }
        }
        
        // Event listener untuk navigasi
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const pageId = this.getAttribute('data-page');
                showPage(pageId);
            });
        });
        
        // Tombol kembali
        document.querySelectorAll('.back-button').forEach(button => {
            button.addEventListener('click', function() {
                showPage('berandaPage');
            });
        });
        
        // Emergency button
        const emergencyBtn = document.querySelector('.emergency-btn');
        const emergencyModal = document.getElementById('emergencyModal');
        const cancelEmergency = document.getElementById('cancelEmergency');
        
        emergencyBtn.addEventListener('click', () => {
            emergencyModal.classList.remove('hidden');
        });
        
        cancelEmergency.addEventListener('click', () => {
            emergencyModal.classList.add('hidden');
        });
        
        // Inisialisasi Peta
        let map, userMarker;
        
        function initMap() {
            // Buat peta dengan view ke Indonesia
            map = L.map('map').setView([-2.5489, 118.0149], 5);
            
            // Tambahkan tile layer (OpenStreetMap)
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);
            
            // Tambahkan kontrol zoom
            L.control.zoom({
                position: 'bottomright'
            }).addTo(map);
            
            // Simulasi data titik api
            const firePoints = [
                { lat: -6.200000, lng: 106.816666, intensity: 0.8 }, // Jakarta
                { lat: -6.917464, lng: 107.619125, intensity: 0.6 }, // Bandung
                { lat: -7.257472, lng: 112.752088, intensity: 0.9 }, // Surabaya
                { lat: -2.5489, lng: 118.0149, intensity: 0.7 },      // Kalimantan
                { lat: -4.1333, lng: 122.0833, intensity: 0.5 },      // Sulawesi
                { lat: -5.147665, lng: 119.432731, intensity: 0.4 }, // Makassar
            ];
            
            // Tambahkan marker untuk setiap titik api
            firePoints.forEach(point => {
                const fireIcon = L.divIcon({
                    className: 'pulse-marker',
                    iconSize: [20, 20]
                });
                
                L.marker([point.lat, point.lng], { icon: fireIcon })
                    .addTo(map)
                    .bindPopup(`<b>Titik Api</b><br>Intensitas: ${point.intensity * 100}%`);
            });
            
            // Simulasi data pos pemadam
            const fireStations = [
                { lat: -6.190000, lng: 106.820000, name: 'Pos Damkar Jakarta' },
                { lat: -6.907464, lng: 107.609125, name: 'Pos Damkar Bandung' },
                { lat: -7.247472, lng: 112.742088, name: 'Pos Damkar Surabaya' },
            ];
            
            // Tambahkan marker untuk setiap pos pemadam
            fireStations.forEach(station => {
                L.marker([station.lat, station.lng])
                    .addTo(map)
                    .bindPopup(`<b>${station.name}</b>`)
                    .setIcon(
                        L.icon({
                            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-blue.png',
                            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                            iconSize: [25, 41],
                            iconAnchor: [12, 41],
                            popupAnchor: [1, -34],
                            shadowSize: [41, 41]
                        })
                    );
            });
            
            // Coba dapatkan lokasi pengguna
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        const userLat = position.coords.latitude;
                        const userLng = position.coords.longitude;
                        
                        // Tambahkan marker untuk lokasi pengguna
                        userMarker = L.marker([userLat, userLng])
                            .addTo(map)
                            .bindPopup('<b>Lokasi Anda</b>')
                            .setIcon(
                                L.icon({
                                    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-green.png',
                                    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                                    iconSize: [25, 41],
                                    iconAnchor: [12, 41],
                                    popupAnchor: [1, -34],
                                    shadowSize: [41, 41]
                                })
                            );
                        
                        // Pusatkan peta ke lokasi pengguna
                        map.setView([userLat, userLng], 13);
                    },
                    function(error) {
                        console.log('Error getting location:', error);
                    }
                );
            }
            
            // Event listener untuk kontrol peta
            document.getElementById('zoomIn').addEventListener('click', () => {
                map.zoomIn();
            });
            
            document.getElementById('zoomOut').addEventListener('click', () => {
                map.zoomOut();
            });
            
            document.getElementById('currentLocation').addEventListener('click', () => {
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(
                        function(position) {
                            const userLat = position.coords.latitude;
                            const userLng = position.coords.longitude;
                            
                            if (userMarker) {
                                userMarker.setLatLng([userLat, userLng]);
                            } else {
                                userMarker = L.marker([userLat, userLng])
                                    .addTo(map)
                                    .bindPopup('<b>Lokasi Anda</b>')
                                    .setIcon(
                                        L.icon({
                                            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-green.png',
                                            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                                            iconSize: [25, 41],
                                            iconAnchor: [12, 41],
                                            popupAnchor: [1, -34],
                                            shadowSize: [41, 41]
                                        })
                                    );
                            }
                            
                            map.setView([userLat, userLng], 13);
                        },
                        function(error) {
                            alert('Tidak dapat mengakses lokasi Anda. Pastikan GPS aktif.');
                        }
                    );
                }
            });
        }
        
        // Inisialisasi peta setelah halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            initMap();
        });

        // JavaScript untuk halaman Lapor
        document.querySelector('.nav-link[data-page="laporPage"]').addEventListener('click', function(e) {
            e.preventDefault();
            showPage('laporPage');
        });

        document.querySelector('a[data-page="laporPage"]').addEventListener('click', function(e) {
            e.preventDefault();
            showPage('laporPage');
        });

        // Pilih tingkat bahaya
        document.querySelectorAll('.severity-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.severity-btn').forEach(b => {
                    b.classList.remove('selected');
                });
                this.classList.add('selected');
            });
        });

        // Ambil lokasi pengguna dan isikan ke input
        document.getElementById('useCurrentLocation').addEventListener('click', () => {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        document.getElementById('location').value = `Lokasi Saat Ini (${lat.toFixed(4)}, ${lng.toFixed(4)})`;
                    },
                    (error) => {
                        alert('Gagal mendapatkan lokasi Anda. Pastikan GPS aktif.');
                    }
                );
            } else {
                alert('Browser Anda tidak mendukung Geolocation API.');
            }
        });
    </script>
</body>
</html>