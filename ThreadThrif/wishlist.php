<?php 
include('db.php'); 
session_start();

// Sekatan jika belum log masuk
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// LOGIK BUANG DARI WISHLIST
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'remove_wishlist') {
    $wishlist_id = $conn->real_escape_string($_POST['wishlist_id']);
    
    $sql_delete = "DELETE FROM wishlist WHERE id = $wishlist_id AND user_id = $user_id";
    if ($conn->query($sql_delete)) {
        $_SESSION['status_popup'] = [
            'tajuk' => 'Berjaya Dibuang!',
            'mesej' => 'Barangan tersebut telah dikeluarkan daripada Wishlist anda.',
            'jenis' => 'sukses'
        ];
    } else {
        $_SESSION['status_popup'] = [
            'tajuk' => 'Ralat!',
            'mesej' => 'Gagal membuang barangan. Sila cuba lagi.',
            'jenis' => 'info'
        ];
    }
    header("Location: wishlist.php");
    exit();
}

// Ambil senarai wishlist berserta data pakaian
$sql = "SELECT wishlist.id AS wishlist_id, pakaian.* FROM wishlist 
        JOIN pakaian ON wishlist.item_id = pakaian.id 
        WHERE wishlist.user_id = $user_id ORDER BY wishlist.id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Wishlist Saya - ThreadThrif</title>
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

    <!-- KANDUNGAN WISHLIST -->
    <main class="max-w-4xl mx-auto w-full my-8 p-6 bg-white rounded-2xl shadow-xs border border-gray-100 flex-grow">
        <h2 class="text-2xl font-black text-gray-900 mb-6 flex items-center gap-2">
            <i class="fa-solid fa-heart text-red-500"></i> Wishlist Saya
        </h2>

        <?php if ($result->num_rows == 0): ?>
            <div class="text-center py-16 space-y-4">
                <div class="w-16 h-16 bg-red-50 text-red-500 rounded-full flex items-center justify-center mx-auto text-2xl">
                    <i class="fa-regular fa-heart"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold text-gray-800">Wishlist anda masih kosong</h3>
                    <p class="text-xs text-gray-400 mt-1">Belum jumpa baju thrift yang berkenan di hati?</p>
                </div>
                <a href="products.php" class="inline-block bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-6 py-2.5 rounded-xl transition shadow-xs">Cari Pakaian Sekarang</a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="border border-gray-100 rounded-xl p-3 flex gap-3 bg-gray-50/50 hover:bg-white transition relative">
                        
                        <!-- Gambar -->
                        <div class="w-24 h-24 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0 relative">
                            <img src="<?php echo $row['gambar1']; ?>" class="w-full h-full object-cover">
                            <?php if($row['status'] === 'Sold Out'): ?>
                                <div class="absolute inset-0 bg-black/40 flex items-center justify-center text-[10px] font-black text-white tracking-wider">SOLD OUT</div>
                            <?php endif; ?>
                        </div>

                        <!-- Info Item -->
                        <div class="flex flex-col justify-between flex-grow py-1">
                            <div>
                                <h4 class="text-sm font-bold text-gray-800 line-clamp-1"><?php echo $row['nama']; ?></h4>
                                <p class="text-xs text-red-600 font-semibold mt-0.5">Kerosakan: <?php echo $row['kerosakan']; ?></p>
                                <p class="text-base font-black text-emerald-600 mt-1">RM <?php echo number_format($row['harga'], 2); ?></p>
                            </div>
                            
                            <div class="flex gap-2">
                                <a href="detail.php?id=<?php echo $row['id']; ?>" class="bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold px-3 py-1.5 rounded-lg transition text-center flex-grow">
                                    Lihat Item
                                </a>
                                <!-- Butang Hapus Panggil Modal -->
                                <button type="button" onclick="bukaModalHapusWishlist(<?php echo $row['wishlist_id']; ?>)" class="bg-gray-100 hover:bg-red-50 text-gray-400 hover:text-red-500 p-1.5 rounded-lg transition border border-gray-200/50 cursor-pointer">
                                    <i class="fa-solid fa-trash-can text-sm"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </main>

    <!-- ==================== CUSTOM POP-UP CONFIRMATION (BUANG WISHLIST) ==================== -->
    <div id="modal-hapus-wishlist" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 p-4 transition-all opacity-0 duration-300">
        <div class="bg-white rounded-2xl p-6 max-w-sm w-full text-center shadow-2xl border border-gray-100 transform scale-95 transition-transform duration-300 space-y-4">
            <div class="w-12 h-12 bg-red-50 text-red-500 rounded-full flex items-center justify-center mx-auto text-xl">
                <i class="fa-solid fa-heart-crack"></i>
            </div>
            <div>
                <h3 class="text-base font-black text-gray-900">Keluarkan dari Wishlist?</h3>
                <p class="text-xs text-gray-400 mt-1">Barangan ini akan dikeluarkan daripada senarai pilihan kegemaran anda.</p>
            </div>
            <form id="form-hapus-wishlist" method="POST" action="wishlist.php" class="flex gap-3 pt-2">
                <input type="hidden" name="action" value="remove_wishlist">
                <input type="hidden" name="wishlist_id" id="wishlist_id_field" value="">
                
                <button type="button" onclick="tutupModalHapusWishlist()" class="w-1/2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold py-2.5 rounded-xl transition cursor-pointer">Batal</button>
                <button type="submit" class="w-1/2 bg-red-500 hover:bg-red-600 text-white text-xs font-bold py-2.5 rounded-xl transition cursor-pointer shadow-xs">Ya, Hapus</button>
            </form>
        </div>
    </div>

    <!-- SYSTEM ALERTS BANNER POP-UP -->
    <div id="custom-modal" class="fixed inset-0 bg-black/50 backdrop-blur-xs hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl p-6 max-w-sm w-full text-center shadow-xl">
            <div id="modal-icon-bg" class="w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-3 text-xl">
                <i id="modal-icon" class="fa-solid"></i>
            </div>
            <h3 id="modal-title" class="text-sm font-bold text-gray-900 mb-1"></h3>
            <p id="modal-message" class="text-xs text-gray-400 mb-5"></p>
            <button onclick="tutupModal()" class="w-full bg-emerald-600 text-white font-bold py-2 rounded-xl text-xs cursor-pointer">Tutup</button>
        </div>
    </div>

    <script>
        function bukaModalHapusWishlist(id) {
            document.getElementById('wishlist_id_field').value = id;
            const m = document.getElementById('modal-hapus-wishlist');
            m.classList.remove('hidden'); m.classList.add('flex');
            setTimeout(() => { m.classList.remove('opacity-0'); }, 20);
        }
        function tutupModalHapusWishlist() {
            const m = document.getElementById('modal-hapus-wishlist');
            m.classList.add('opacity-0');
            setTimeout(() => { m.classList.add('hidden'); m.classList.remove('flex'); }, 300);
        }
        function tutupModal() {
            document.getElementById('custom-modal').classList.replace('flex', 'hidden');
        }
    </script>

    <!-- NOTIFIKASI AUTO -->
    <?php if (isset($_SESSION['status_popup'])): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.getElementById('modal-title').innerText = "<?php echo $_SESSION['status_popup']['tajuk']; ?>";
            document.getElementById('modal-message').innerText = "<?php echo $_SESSION['status_popup']['mesej']; ?>";
            const jenis = "<?php echo $_SESSION['status_popup']['jenis']; ?>";
            
            if(jenis === 'sukses') {
                document.getElementById('modal-icon-bg').className = "w-12 h-12 bg-green-50 text-green-600 rounded-full flex items-center justify-center mx-auto mb-3 text-xl";
                document.getElementById('modal-icon').className = "fa-solid fa-circle-check";
            } else {
                document.getElementById('modal-icon-bg').className = "w-12 h-12 bg-amber-50 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-3 text-xl";
                document.getElementById('modal-icon').className = "fa-solid fa-circle-info";
            }
            document.getElementById('custom-modal').classList.replace('hidden', 'flex');
        });
    </script>
    <?php unset($_SESSION['status_popup']); endif; ?>
</body>
</html>