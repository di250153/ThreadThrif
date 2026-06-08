<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Lokasi - ThreadThrif</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">

    <nav class="bg-emerald-600 text-white p-4 shadow-md">
        <a href="index.php" class="text-2xl font-bold">ThreadThrif Map Tracker</a>
    </nav>

    <main class="max-w-5xl mx-auto p-6 flex-grow w-full text-center">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Peta Pusat Pengumpulan Kain/Baju Rosak (Integrasi Geocoding API)</h2>
        <div id="map" class="w-full h-96 rounded-lg shadow-md border border-gray-300"></div>
    </main>

    <footer class="bg-gray-800 text-gray-400 py-4 text-center text-sm mt-auto">
        <p>&copy; 2026 ThreadThrif - UTHM</p>
    </footer>

    <script>
        // Set koordinat peta pada kawasan UTHM Parit Raja [Latitude, Longitude]
        var map = L.map('map').setView([1.8532, 103.0864], 15); 
        
        // Memanggil API ubin peta terbuka
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Letakkan Marker Penanda Lokasi Projek
        L.marker([1.8532, 103.0864]).addTo(map)
            .bindPopup('<b>ThreadThrif Hub (UTHM)</b><br>Hantar atau ambil baju rosak komuniti di sini.')
            .openPopup();
    </script>
</body>
</html>