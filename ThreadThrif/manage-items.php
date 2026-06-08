<?php 
include('db.php'); 
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit();
}
$my_user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Urus Barang Saya - ThreadThrif</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">

    <!-- HEADER HIJAU PREMIUM (BUYER SECTIONS) -->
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

    <div class="max-w-4xl mx-auto w-full p-4 sm:p-6 lg:p-8 flex-grow">
        <div class="mb-6">
            <h2 class="text-xl font-black text-gray-800 flex items-center gap-2"><i class="fa-solid fa-sliders text-emerald-600"></i> Pengurusan Iklan Jualan Saya</h2>
        </div>

        <div class="bg-white rounded-2xl shadow-xs border border-gray-100 p-4 sm:p-6 space-y-4">
            <?php
            $sql = "SELECT * FROM pakaian WHERE user_id = $my_user_id ORDER BY id DESC";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $is_sold = ($row['status'] === 'Sold Out');
                    echo '
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-gray-100 pb-4 last:border-0 last:pb-0 gap-4">
                        <div class="flex items-center gap-4">
                            <div class="relative w-16 h-16">
                                <img src="'.$row['gambar1'].'" class="w-full h-full object-cover rounded-xl border border-gray-100 shadow-2xs">
                                '.($is_sold ? '<span class="absolute -top-1 -left-1 bg-red-600 text-white text-[8px] font-black px-1.5 py-0.5 rounded shadow">SOLD</span>' : '').'
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-gray-900">'.$row['nama'].'</h4>
                                <p class="text-sm text-emerald-600 font-extrabold mt-0.5">RM '.number_format($row['harga'], 2).'</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 self-end sm:self-center">
                            <a href="edit-item.php?id='.$row['id'].'" class="bg-gray-50 text-gray-600 hover:bg-emerald-50 hover:text-emerald-600 py-2 px-4 rounded-xl transition text-xs font-bold flex items-center gap-1 border border-gray-200">
                                <i class="fa-solid fa-pen"></i> Edit
                            </a>
                            <button onclick="sahkanPadam('.$row['id'].', \''.addslashes($row['nama']).'\')" class="bg-red-50 text-red-600 hover:bg-red-100 py-2 px-4 rounded-xl transition text-xs font-bold flex items-center gap-1 border border-red-100 cursor-pointer">
                                <i class="fa-solid fa-trash-can"></i> Padam
                            </button>
                        </div>
                    </div>';
                }
            } else {
                echo "<p class='text-gray-400 text-center py-10 text-sm'>Anda belum meletakkan sebarang jualan lagi.</p>";
            }
            ?>
        </div>
    </div>

    <div id="custom-modal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl p-6 max-w-sm w-full text-center">
            <div id="modal-icon-bg" class="w-12 h-12 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-3 text-xl"><i id="modal-icon" class="fa-solid fa-trash-can"></i></div>
            <h3 id="modal-title" class="text-base font-bold text-gray-900 mb-2">Padam Jualan?</h3>
            <p id="modal-message" class="text-xs text-gray-500 mb-6">Mesej kandungan.</p>
            <div class="flex gap-3">
                <button id="modal-cancel-btn" onclick="tutupModal()" class="w-1/2 bg-gray-100 text-gray-700 font-medium py-2 rounded-lg cursor-pointer">Batal</button>
                <button id="modal-confirm-btn" class="w-1/2 bg-red-600 text-white font-bold py-2 rounded-lg">Ya, Padam</button>
            </div>
        </div>
    </div>

    <script src="app.js"></script>
</body>
</html>