<?php
include('db.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit();
}

$my_user_id = $_SESSION['user_id'];

$user_query = $conn->query("SELECT username, gambar_profil, bio FROM users WHERE id = $my_user_id");
$profile = $user_query->fetch_assoc();

$rating_query = $conn->query("SELECT AVG(bintang) AS purata, COUNT(id) AS jumlah FROM ratings WHERE penjual_id = $my_user_id")->fetch_assoc();
$purata_bintang = !empty($rating_query['purata']) ? number_format($rating_query['purata'], 1) : "5.0";
$jumlah_review = $rating_query['jumlah'];
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya (@<?php echo $profile['username']; ?>) - ThreadThrif</title>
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

    <main class="max-w-5xl mx-auto p-4 sm:p-6 lg:p-8 w-full flex-grow">
        <div class="bg-white rounded-2xl shadow-xs border border-gray-100 p-6 flex flex-col md:flex-row items-center gap-6 mb-8">
            <img src="<?php echo $profile['gambar_profil']; ?>" class="w-24 h-24 rounded-full object-cover border-4 border-emerald-100 shadow-sm">
            <div class="text-center md:text-left flex-1">
                <div class="flex flex-col sm:flex-row sm:items-center gap-2 justify-center md:justify-start">
                    <h2 class="text-xl font-black text-gray-900">@<?php echo $profile['username']; ?></h2>
                    <span class="text-[10px] uppercase font-extrabold px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded border border-emerald-200 tracking-wider">Akaun Saya</span>
                </div>
                <p class="text-xs text-gray-500 mt-1 max-w-md"><?php echo !empty($profile['bio']) ? htmlspecialchars($profile['bio']) : 'Anda belum menulis bio kedai. Pergi ke halaman Edit Profil untuk mengemaskini.'; ?></p>
                
                <div class="flex flex-wrap gap-4 justify-center md:justify-start mt-3 text-xs">
                    <span class="bg-amber-50 text-amber-700 font-bold px-3 py-1 rounded-full border border-amber-100"><i class="fa-solid fa-star text-amber-400 mr-1"></i><?php echo $purata_bintang; ?> / 5.0 Penilaian</span>
                    <span class="bg-blue-50 text-blue-700 font-bold px-3 py-1 rounded-full border border-blue-100"><i class="fa-solid fa-comment-dots mr-1"></i><?php echo $jumlah_review; ?> Respon Pembeli</span>
                    <a href="edit-profile.php" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold px-3 py-1 rounded-full transition"><i class="fa-solid fa-pen mr-1"></i>Kemas kini Profil</a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">
                <h3 class="font-black text-gray-800 text-base border-b pb-2"><i class="fa-solid fa-boxes-stacked text-emerald-600 mr-1"></i> Rekod Item Jualan Saya</h3>
                <div class="grid grid-cols-2 gap-4">
                    <?php
                    // PENAPISAN SQL: Menyusun status 'Sold Out' ke bawah sekali, barang aktif di atas sekali
                    $items = $conn->query("SELECT * FROM pakaian WHERE user_id = $my_user_id ORDER BY FIELD(status, 'Sold Out') ASC, id DESC");
                    if($items->num_rows > 0) {
                        while($item = $items->fetch_assoc()) {
                            $is_sold = ($item['status'] === 'Sold Out');
                            echo '
                            <a href="detail.php?id='.$item['id'].'" class="bg-white rounded-xl overflow-hidden border border-gray-100 shadow-2xs block relative group">
                                '.($is_sold ? '<div class="absolute inset-0 bg-black/30 z-10 flex items-center justify-center"><span class="bg-red-600 text-white text-[10px] font-black px-3 py-1 rounded-md tracking-wider">SOLD OUT</span></div>' : '').'
                                <div class="w-full h-36 bg-gray-100"><img src="'.$item['gambar1'].'" class="w-full h-full object-cover"></div>
                                <div class="p-3">
                                    <h4 class="text-xs font-bold text-gray-800 truncate">'.$item['nama'].'</h4>
                                    <p class="text-emerald-600 font-black text-sm mt-1">RM '.number_format($item['harga'], 2).'</p>
                                </div>
                            </a>';
                        }
                    } else { echo '<p class="text-xs text-gray-400 col-span-2 py-6 text-center">Anda belum menyenaraikan sebarang barangan untuk dijual.</p>'; }
                    ?>
                </div>
            </div>

            <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-2xs h-fit">
                <h3 class="font-black text-gray-800 text-sm border-b pb-2 mb-4"><i class="fa-solid fa-comments text-amber-500 mr-1"></i> Ulasan Diterima</h3>
                <div class="space-y-4 max-h-96 overflow-y-auto pr-1">
                    <?php
                    $reviews = $conn->query("SELECT ratings.*, users.username FROM ratings JOIN users ON ratings.pembeli_id = users.id WHERE ratings.penjual_id = $my_user_id ORDER BY ratings.id DESC");
                    if($reviews->num_rows > 0) {
                        while($rev = $reviews->fetch_assoc()) {
                            echo '<div class="bg-gray-50/70 p-3 rounded-xl border border-gray-100/70">';
                            echo '<div class="flex justify-between items-center mb-1"><span class="text-xs font-bold text-gray-800">@'.$rev['username'].'</span>';
                            echo '<span class="text-amber-500 text-[10px] font-bold">'.str_repeat('⭐', $rev['bintang']).'</span></div>';
                            echo '<p class="text-xs text-gray-600 italic leading-relaxed mt-1">"'.htmlspecialchars($rev['ulasan']).'"</p>';
                            echo '</div>';
                        }
                    } else { echo '<p class="text-xs text-gray-400 text-center py-6">Anda belum menerima sebarang penilaian daripada pelanggan.</p>'; }
                    ?>
                </div>
            </div>
        </div>
    </main>
</body>
</html>