<?php
include('db.php');
session_start();

// Sekatan jika belum log masuk
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 1. Kira Jumlah Pendapatan (Hanya barangan yang Sold Out milik penjual ini)
$sql_sales = "SELECT SUM(harga) AS total_pendapatan FROM pakaian WHERE user_id = $user_id AND status = 'Sold Out'";
$res_sales = $conn->query($sql_sales)->fetch_assoc();
$total_pendapatan = !empty($res_sales['total_pendapatan']) ? $res_sales['total_pendapatan'] : 0.00;

// 2. Kira Jumlah Barangan Terjual
$sql_sold = "SELECT COUNT(id) AS total_terjual FROM pakaian WHERE user_id = $user_id AND status = 'Sold Out'";
$res_sold = $conn->query($sql_sold)->fetch_assoc();
$total_terjual = $res_sold['total_terjual'];

// 3. Kira Jumlah Barangan Masih Aktif (Belum Terjual)
$sql_active = "SELECT COUNT(id) AS total_aktif FROM pakaian WHERE user_id = $user_id AND (status IS NULL OR status != 'Sold Out')";
$res_active = $conn->query($sql_active)->fetch_assoc();
$total_aktif = $res_active['total_aktif'];

// 4. Kira Purata Rating Kedai Penjual dari jadual ratings
$sql_rating = "SELECT AVG(bintang) AS purata_bintang, COUNT(id) AS jumlah_ulasan FROM ratings WHERE penjual_id = $user_id";
$res_rating = $conn->query($sql_rating)->fetch_assoc();
$purata_rating = !empty($res_rating['purata_bintang']) ? number_format($res_rating['purata_bintang'], 1) : "5.0";
$jumlah_ulasan = $res_rating['jumlah_ulasan'];

// 5. Ambil Log Sejarah Transaksi Jualan (Barang yang sudah terjual)
$sql_history = "SELECT pakaian.*, users.username AS nama_pembeli FROM pakaian 
                LEFT JOIN users ON pakaian.pembeli_id = users.id
                WHERE pakaian.user_id = $user_id AND pakaian.status = 'Sold Out' 
                ORDER BY pakaian.id DESC";
$res_history = $conn->query($sql_history);
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Analisis & Jualan - ThreadThrif</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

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

    <!-- KANDUNGAN DASHBOARD ANALISIS -->
    <main class="max-w-5xl mx-auto w-full my-8 p-6 bg-white rounded-2xl shadow-xs border border-gray-100 flex-grow space-y-6">
        <div>
            <h2 class="text-2xl font-black text-gray-900">Analisis Prestasi Jualan</h2>
            <p class="text-xs text-gray-400 mt-0.5">Pantau pendapatan, barangan terjual, dan maklum balas pembeli kedai bundle anda.</p>
        </div>

        <!-- KAD METRIK UTAMA -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Kad 1: Jumlah Pendapatan -->
            <div class="border border-gray-100 bg-gray-50/50 p-4 rounded-xl flex items-center gap-3">
                <div class="w-10 h-10 bg-emerald-100 text-emerald-600 rounded-lg flex items-center justify-center text-lg"><i class="fa-solid fa-wallet"></i></div>
                <div>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Pendapatan</p>
                    <h3 class="text-base font-black text-gray-800">RM <?php echo number_format($total_pendapatan, 2); ?></h3>
                </div>
            </div>

            <!-- Kad 2: Terjual -->
            <div class="border border-gray-100 bg-gray-50/50 p-4 rounded-xl flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center text-lg"><i class="fa-solid fa-circle-check"></i></div>
                <div>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Terjual</p>
                    <h3 class="text-base font-black text-gray-800"><?php echo $total_terjual; ?> Pasang</h3>
                </div>
            </div>

            <!-- Kad 3: Aktif Listing -->
            <div class="border border-gray-100 bg-gray-50/50 p-4 rounded-xl flex items-center gap-3">
                <div class="w-10 h-10 bg-amber-100 text-amber-600 rounded-lg flex items-center justify-center text-lg"><i class="fa-solid fa-box-open"></i></div>
                <div>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Dalam Kedai</p>
                    <h3 class="text-base font-black text-gray-800"><?php echo $total_aktif; ?> Item Aktif</h3>
                </div>
            </div>

            <!-- Kad 4: Rating Kedai -->
            <div class="border border-gray-100 bg-gray-50/50 p-4 rounded-xl flex items-center gap-3">
                <div class="w-10 h-10 bg-yellow-100 text-yellow-600 rounded-lg flex items-center justify-center text-lg"><i class="fa-solid fa-star"></i></div>
                <div>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Rating Kedai</p>
                    <h3 class="text-base font-black text-gray-800"><?php echo $purata_rating; ?> <span class="text-[10px] text-gray-400 font-normal">(<?php echo $jumlah_ulasan; ?> ulasan)</span></h3>
                </div>
            </div>
        </div>

        <!-- JADUAL REKOD TRANSAKSI JUALAN -->
        <div class="border border-gray-100 rounded-xl overflow-hidden pt-4">
            <div class="px-4 pb-3 flex justify-between items-center">
                <h3 class="text-sm font-black text-gray-800"><i class="fa-solid fa-clock-rotate-left text-emerald-600 mr-1"></i> Sejarah Transaksi Jualan</h3>
                <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full">Kemas Kini Automatik</span>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-gray-100 text-gray-600 font-bold border-b border-gray-200">
                            <th class="p-3">Pakaian</th>
                            <th class="p-3">Harga Kos</th>
                            <th class="p-3">Pembeli</th>
                            <th class="p-3">Status Transaksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-gray-700">
                        <?php if ($res_history->num_rows == 0): ?>
                            <tr>
                                <td colspan="4" class="p-8 text-center text-gray-400 italic">Tiada rekod jualan ditemui setakat ini. Teruskan mempromosikan produk anda!</td>
                            </tr>
                        <?php else: ?>
                            <?php while ($row_hist = $res_history->fetch_assoc()): ?>
                                <tr class="hover:bg-gray-50/60 transition">
                                    <td class="p-3 flex items-center gap-2.5">
                                        <img src="<?php echo $row_hist['gambar1']; ?>" class="w-8 h-8 rounded object-cover border border-gray-200/80">
                                        <span class="font-bold text-gray-900"><?php echo $row_hist['nama']; ?></span>
                                    </td>
                                    <td class="p-3 font-bold text-emerald-600">RM <?php echo number_format($row_hist['harga'], 2); ?></td>
                                    <td class="p-3 font-semibold text-gray-500">@<?php echo htmlspecialchars($row_hist['nama_pembeli'] ?? 'Pengguna Sistem'); ?></td>
                                    <td class="p-3">
                                        <span class="bg-green-100 text-green-700 font-bold px-2 py-0.5 rounded text-[10px] uppercase tracking-wider"><i class="fa-solid fa-circle-check mr-0.5"></i> Berjaya</span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>


</body>
</html>