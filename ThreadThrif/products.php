<?php
include('db.php');
session_start();
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Marketplace - ThreadThrif</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">

    <nav class="bg-emerald-600 sticky top-0 z-40 shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex justify-between items-center">
            <a href="index.php" class="text-2xl font-black tracking-tight text-white flex items-center gap-2 hover:opacity-90 transition">
                <i class="fa-solid fa-shirt"></i> ThreadThrif
            </a>
            
            <div class="flex items-center gap-4">
                <a href="products.php" class="text-sm font-bold text-white transition flex items-center gap-1.5 border-b-2 border-white pb-0.5">
                    <i class="fa-solid fa-store"></i> Marketplace
                </a>
                
                <?php if(isset($_SESSION['username'])): ?>
                    <a href="cart.php" class="text-sm font-semibold text-emerald-100 hover:text-white transition flex items-center gap-1.5">
                        <i class="fa-solid fa-basket-shopping text-emerald-200"></i> Bakul
                    </a>
                    <a href="wishlist.php" class="text-sm font-semibold text-emerald-100 hover:text-white transition flex items-center gap-1.5">
                        <i class="fa-solid fa-heart text-emerald-200"></i> Wishlist
                    </a>
                    <a href="manage-items.php" class="text-sm font-semibold text-emerald-100 hover:text-white transition flex items-center gap-1.5">
                        <i class="fa-solid fa-box-open text-emerald-200"></i> Urus Barang
                    </a>
                    <a href="dashboard-sales.php" class="text-sm font-semibold text-emerald-100 hover:text-white transition flex items-center gap-1.5">
                        <i class="fa-solid fa-chart-line text-emerald-200"></i> Analisis
                    </a>
                    <a href="add-item.php" class="bg-yellow-400 hover:bg-yellow-500 text-gray-900 text-sm font-bold px-4 py-2 rounded-full shadow-sm transition flex items-center gap-1">
                        <i class="fa-solid fa-plus"></i> Jual
                    </a>
                    
                    <div class="h-6 w-px bg-emerald-500"></div>
                    
                    <!-- DROPDOWN PROFILE (SAMA SEPERTI INDEX) -->
                    <div class="relative group py-2">
                        <button class="text-sm font-bold text-emerald-900 bg-emerald-100/90 hover:bg-white px-4 py-2 rounded-full flex items-center gap-1.5 border border-emerald-200 transition cursor-pointer">
                            Hi, <?php echo htmlspecialchars($_SESSION['username']); ?>
                            <i class="fa-solid fa-chevron-down text-xs text-emerald-700 group-hover:rotate-180 transition-transform duration-200"></i>
                        </button>
                        
                        <div class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-1 hidden group-hover:block z-50">
                            <a href="my-profile.php" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 font-semibold transition">
                                <i class="fa-solid fa-circle-user mr-2 text-gray-400"></i> Profil Saya
                            </a>
                            <a href="edit-profile.php" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 font-semibold transition">
                                <i class="fa-solid fa-user-gear mr-2 text-gray-400"></i> Edit Profil
                            </a>
                            <div class="h-px bg-gray-100 my-1"></div>
                            <a href="auth.php?action=logout" class="block px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 font-bold transition">
                                <i class="fa-solid fa-right-from-bracket mr-2"></i> Logout
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="auth.php" class="bg-white text-emerald-600 hover:bg-emerald-50 text-sm font-bold px-5 py-2 rounded-full shadow-xs transition">Login / Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8 w-full flex-grow">
        
        <div class="mb-8 max-w-xl mx-auto">
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" id="searchInput" placeholder="Taip nama pakaian untuk mencari terus..." 
                    class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-xl text-sm focus:outline-hidden focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 transition shadow-2xs">
            </div>
            <p class="text-[11px] text-gray-400 mt-1.5 text-center italic">Keputusan akan dikemaskini secara automatik sebaik sahaja anda menaip.</p>
        </div>

        <h3 class="font-black text-gray-800 text-base mb-4 flex items-center gap-2">
            <i class="fa-solid fa-sparkles text-yellow-500"></i> Pakaian Thrift Untuk Dijual
        </h3>
        
        <div id="productContainer" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
            <?php
            // QUERY PAPARAN UTAMA: Sekat status 'Sold Out' dari awal lagi
            $items = $conn->query("SELECT * FROM pakaian WHERE status IS NULL OR status != 'Sold Out' ORDER BY id DESC");
            if($items->num_rows > 0) {
                while($item = $items->fetch_assoc()) {
                    echo '
                    <a href="detail.php?id='.$item['id'].'" class="bg-white rounded-xl overflow-hidden border border-gray-100 shadow-2xs block group hover:shadow-md transition">
                        <div class="w-full h-44 bg-gray-100 overflow-hidden">
                            <img src="'.$item['gambar1'].'" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        </div>
                        <div class="p-4">
                            <h4 class="text-xs font-bold text-gray-800 truncate">'.$item['nama'].'</h4>
                            <p class="text-emerald-600 font-black text-sm mt-1">RM '.number_format($item['harga'], 2).'</p>
                        </div>
                    </a>';
                }
            } else {
                echo '<p class="text-xs text-gray-400 col-span-full py-12 text-center">Tiada barangan aktif di dalam pasaran sekarang.</p>';
            }
            ?>
        </div>
    </main>

    <script>
    document.getElementById('searchInput').addEventListener('input', function() {
        let keyword = this.value;
        let container = document.getElementById('productContainer');

        fetch('search-process.php?keyword=' + encodeURIComponent(keyword))
            .then(response => response.text())
            .then(data => {
                container.innerHTML = data; 
            })
            .catch(error => {
                console.error('Ralat sistem carian:', error);
            });
    });
    </script>

</body>
</html>