<?php 
include('db.php'); 
session_start();
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ThreadThrif - Hub Pakaian Thrift Anda</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">

    <!-- HEADER HIJAU PREMIUM (INDEX PAGE) -->
    <nav class="bg-emerald-600 sticky top-0 z-40 shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex justify-between items-center">
            <!-- Logo -->
            <a href="index.php" class="text-2xl font-black tracking-tight text-white flex items-center gap-2 hover:opacity-90 transition">
                <i class="fa-solid fa-shirt"></i> ThreadThrif
            </a>
            
            <!-- Menu Navigasi -->
            <div class="flex items-center gap-4">
                <a href="products.php" class="text-sm font-semibold text-emerald-100 hover:text-white transition flex items-center gap-1.5">
                    <i class="fa-solid fa-store text-emerald-200"></i> Marketplace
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
                    
                    <!-- DROPDOWN PROFILE -->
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

    <!-- HERO SECTION -->
    <main class="flex-grow">
        <div class="bg-gradient-to-br from-emerald-600 to-teal-800 text-white py-20 px-4">
            <div class="max-w-4xl mx-auto text-center space-y-6">
                <h1 class="text-4xl sm:text-6xl font-black tracking-tight leading-tight">
                    Lubuk  Thrift <br><span class="text-yellow-300">Berkualiti & Mampu Milik</span>
                </h1>
                <p class="text-emerald-100 text-base sm:text-lg max-w-xl mx-auto font-medium">
                    Platform terbaik untuk menjual barang preloved anda dan mencari barangan bundle yang terbaik
                </p>
                <div class="pt-4">
                    <a href="products.php" class="bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-black px-8 py-4 rounded-xl shadow-md hover:shadow-lg transition inline-flex items-center gap-2 text-sm sm:text-base">
                        <i class="fa-solid fa-bag-shopping"></i> Mula Membeli-belah
                    </a>
                </div>
            </div>
        </div>

        <!-- CIRI-CIRI UTAMA -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-2xs text-center space-y-3">
                    <div class="w-12 h-12 bg-emerald-50 rounded-full flex items-center justify-center mx-auto text-emerald-600 text-xl">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 text-base">Penjual Sah</h3>
                    <p class="text-gray-500 text-xs leading-relaxed">Sistem rating telus memastikan anda berurusan dengan penjual preloved yang boleh dipercayai.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-2xs text-center space-y-3">
                    <div class="w-12 h-12 bg-emerald-50 rounded-full flex items-center justify-center mx-auto text-emerald-600 text-xl">
                        <i class="fa-solid fa-bolt"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 text-base">Urusan Pantas</h3>
                    <p class="text-gray-500 text-xs leading-relaxed">Hubungi penjual secara terus untuk menetapkan pembelian tanpa orang tengah.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-2xs text-center space-y-3">
                    <div class="w-12 h-12 bg-emerald-50 rounded-full flex items-center justify-center mx-auto text-emerald-600 text-xl">
                        <i class="fa-solid fa-leaf"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 text-base">Fesyen Lestari</h3>
                    <p class="text-gray-500 text-xs leading-relaxed">Sokong kelestarian alam dengan mengurangkan sisa tekstil melalui pemakaian baju thrift.</p>
                </div>
            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-gray-900 text-gray-400 py-6 border-t border-gray-800 text-center text-xs">
        <p>&copy; 2026 ThreadThrif Marketplace. Hak Cipta Terpelihara.</p>
    </footer>
                    
</body>
</html>