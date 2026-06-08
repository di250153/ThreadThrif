<?php 
include('db.php'); 
session_start();

// Pastikan pengguna sudah log masuk
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// ==========================================
// LOGIK PROSES PEMBAYARAN & UPDATE SOLD OUT
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action == 'checkout_cart') {
        $kaedah_bayar = $conn->real_escape_string($_POST['kaedah_pembayaran']);

        // 1. Ambil semua item_id yang ada dalam cart pengguna ini yang belum 'Sold Out'
        $cart_items_sql = "SELECT cart.item_id FROM cart 
                           JOIN pakaian ON cart.item_id = pakaian.id 
                           WHERE cart.user_id = $user_id AND pakaian.status != 'Sold Out'";
        $cart_items_result = $conn->query($cart_items_sql);

        if ($cart_items_result->num_rows > 0) {
            $conn->begin_transaction(); // Mula transaksi pangkalan data demi keselamatan data
            
            try {
                while ($item = $cart_items_result->fetch_assoc()) {
                    $item_id = $item['item_id'];
                    
                    // 2. Kemaskini status item kepada 'Sold Out' dan set pembeli_id
                    $conn->query("UPDATE pakaian SET status = 'Sold Out', pembeli_id = $user_id WHERE id = $item_id");
                }
                
                // 3. Kosongkan cart pengguna selepas pembelian berjaya
                $conn->query("DELETE FROM cart WHERE user_id = $user_id");
                
                $conn->commit(); // Sahkan transaksi jika tiada ralat

                $_SESSION['status_popup'] = [
                    'tajuk' => 'Pembayaran Berjaya!',
                    'mesej' => 'Semua barangan di dalam bakul anda telah berjaya dibeli menggunakan ' . $kaedah_bayar . '. Status barangan kini ditukar kepada Sold Out.',
                    'jenis' => 'sukses'
                ];
            } catch (Exception $e) {
                $conn->rollback(); // Batalkan transaksi jika ada masalah
                $_SESSION['status_popup'] = [
                    'tajuk' => 'Ralat!',
                    'mesej' => 'Gagal memproses pembayaran bakul. Sila cuba lagi.',
                    'jenis' => 'info'
                ];
            }
        } else {
            $_SESSION['status_popup'] = [
                'tajuk' => 'Bakul Kosong',
                'mesej' => 'Tiada barangan aktif yang boleh dibayar di dalam bakul anda.',
                'jenis' => 'info'
            ];
        }
        
        header("Location: cart.php");
        exit();
    }

    // LOGIK BUANG ITEM DARI CART
    if ($action == 'remove_item') {
        $cart_id = intval($_POST['cart_id']);
        if ($conn->query("DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id")) {
            $_SESSION['status_popup'] = [
                'tajuk' => 'Berjaya Dibuang',
                'mesej' => 'Barangan tersebut telah dikeluarkan daripada bakul membeli-belah anda.',
                'jenis' => 'sukses'
            ];
        }
        header("Location: cart.php");
        exit();
    }
}

// Ambil data senarai barangan dalam bakul pengguna
$sql = "SELECT cart.id AS cart_id, pakaian.* FROM cart 
        JOIN pakaian ON cart.item_id = pakaian.id 
        WHERE cart.user_id = $user_id";
$result = $conn->query($sql);

$total_harga = 0;
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Bakul Saya - ThreadThrif</title>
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
    
    <!-- KANDUNGAN HALAMAN BAKUL -->
    <main class="max-w-4xl mx-auto bg-white my-6 p-6 rounded-2xl shadow-xs border border-gray-100 w-full flex-grow">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
            <i class="fa-solid fa-basket-shopping text-emerald-600"></i> Bakul Membeli-Belah Anda
        </h2>

        <?php if ($result->num_rows > 0): ?>
            <div class="space-y-4">
                <?php while($row = $result->fetch_assoc()): 
                    if ($row['status'] !== 'Sold Out') {
                        $total_harga += $row['harga'];
                    }
                ?>
                    <div class="flex items-center justify-between border border-gray-100 rounded-xl p-4 bg-gray-50/50">
                        <div class="flex items-center gap-4">
                            <img src="<?php echo $row['gambar1']; ?>" class="w-20 h-20 object-cover rounded-lg border bg-white">
                            <div>
                                <h4 class="font-bold text-gray-800 text-base"><?php echo htmlspecialchars($row['nama']); ?></h4>
                                <p class="text-sm font-black text-emerald-600 mt-1">RM <?php echo number_format($row['harga'], 2); ?></p>
                                <?php if($row['status'] === 'Sold Out'): ?>
                                    <span class="text-[10px] font-bold text-white bg-red-500 px-2 py-0.5 rounded mt-1 inline-block">SOLD OUT</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- BUTANG PANGGIL CUSTOM CONFIRM POP-UP HAPUS -->
                        <button type="button" onclick="mintaPengesahanHapus(<?php echo $row['cart_id']; ?>, '<?php echo htmlspecialchars(addslashes($row['nama'])); ?>')" class="text-gray-400 hover:text-red-500 p-2 transition cursor-pointer">
                            <i class="fa-solid fa-trash-can text-lg"></i>
                        </button>
                    </div>
                <?php endwhile; ?>

                <!-- BORANG TERSEMBUNYI UNTUK PROSES HAPUS (DIPANGGIL OLEH JS POP-UP) -->
                <form id="form-hapus-item" method="POST" action="cart.php" class="hidden">
                    <input type="hidden" name="action" value="remove_item">
                    <input type="hidden" name="cart_id" id="cart_id_input" value="">
                </form>

                <!-- RINGKASAN JUMLAH & BUTANG CHECKOUT -->
                <div class="border-t pt-6 mt-6 flex flex-col items-end space-y-3">
                    <div class="text-right">
                        <p class="text-sm text-gray-500 font-medium">Jumlah Keseluruhan:</p>
                        <p class="text-3xl font-black text-emerald-600">RM <?php echo number_format($total_harga, 2); ?></p>
                    </div>

                    <?php if ($total_harga > 0): ?>
                        <button onclick="bukaModalBayar()" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-8 py-3 rounded-xl transition shadow-sm cursor-pointer w-full md:w-auto">
                            <i class="fa-solid fa-credit-card mr-1"></i> Bayar Sekarang
                        </button>
                    <?php else: ?>
                        <button disabled class="bg-gray-300 text-gray-500 font-bold px-8 py-3 rounded-xl w-full md:w-auto cursor-not-allowed">
                            Tiada Item Aktif Untuk Dibayar
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="text-center py-12 space-y-3">
                <div class="w-16 h-16 bg-gray-100 text-gray-400 rounded-full flex items-center justify-center mx-auto text-2xl">
                    <i class="fa-solid fa-basket-shopping"></i>
                </div>
                <p class="text-gray-500 text-sm font-medium">Bakul anda masih kosong.</p>
                <a href="products.php" class="text-sm text-emerald-600 font-bold underline hover:text-emerald-700">Mula melihat barangan di Marketplace</a>
            </div>
        <?php endif; ?>
    </main>

    <!-- ==================== CUSTOM POP-UP PAYMENT PREMIUM ==================== -->
    <div id="modal-bayar" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 p-4 transition-all opacity-0 duration-300">
        <div class="bg-white rounded-2xl p-6 max-w-md w-full shadow-2xl border border-gray-100 transform scale-95 transition-transform duration-300 space-y-4">
            <div class="w-12 h-12 bg-emerald-50 rounded-full flex items-center justify-center text-emerald-600 text-xl mx-auto">
                <i class="fa-solid fa-shield-checkmark"></i>
            </div>
            <div class="text-center space-y-1">
                <h3 class="text-lg font-black text-gray-900">Gerbang Pembayaran Selamat</h3>
                <p class="text-xs text-gray-500">Sila pilih kaedah pembayaran anda untuk <span class="font-bold text-emerald-600">RM <?php echo number_format($total_harga, 2); ?></span></p>
            </div>
            
            <form id="form-pembayaran-cart" method="POST" action="cart.php" class="space-y-2 pt-2">
                <input type="hidden" name="action" value="checkout_cart">
                <input type="hidden" name="kaedah_pembayaran" id="kaedah_pembayaran_field" value="">

                <button type="button" onclick="prosesBayarLuar('FPX Online Banking')" class="w-full border border-gray-200 hover:border-emerald-500 hover:bg-emerald-50/30 p-3 rounded-xl flex items-center justify-between text-left transition text-xs font-bold text-gray-700 cursor-pointer">
                    <span><i class="fa-solid fa-university mr-2 text-emerald-600"></i> FPX Online Banking</span>
                    <i class="fa-solid fa-chevron-right text-gray-400 text-[10px]"></i>
                </button>
                <button type="button" onclick="prosesBayarLuar('Kad Kredit / Debit')" class="w-full border border-gray-200 hover:border-emerald-500 hover:bg-emerald-50/30 p-3 rounded-xl flex items-center justify-between text-left transition text-xs font-bold text-gray-700 cursor-pointer">
                    <span><i class="fa-solid fa-credit-card mr-2 text-emerald-600"></i> Kad Kredit / Kad Debit</span>
                    <i class="fa-solid fa-chevron-right text-gray-400 text-[10px]"></i>
                </button>
                <button type="button" onclick="prosesBayarLuar('E-Wallet')" class="w-full border border-gray-200 hover:border-emerald-500 hover:bg-emerald-50/30 p-3 rounded-xl flex items-center justify-between text-left transition text-xs font-bold text-gray-700 cursor-pointer">
                    <span><i class="fa-solid fa-wallet mr-2 text-emerald-600"></i> DuitNow / Touch 'n Go eWallet</span>
                    <i class="fa-solid fa-chevron-right text-gray-400 text-[10px]"></i>
                </button>
            </form>

            <div class="pt-2">
                <button onclick="tutupModalBayar()" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold py-2.5 rounded-xl transition cursor-pointer">Batalkan</button>
            </div>
        </div>
    </div>

    <!-- ==================== CUSTOM MODAL STATUS & CONFIRMATION SYSTEM ==================== -->
    <div id="custom-modal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl p-6 max-w-sm w-full text-center shadow-xl border border-gray-100 transform transition-all">
            <div id="modal-icon-bg" class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-3 text-xl">
                <i id="modal-icon" class="fa-solid fa-circle-info"></i>
            </div>
            <h3 id="modal-title" class="text-base font-bold text-gray-900 mb-2">Tajuk</h3>
            <p id="modal-message" class="text-xs text-gray-500 mb-6">Mesej</p>
            
            <div class="flex gap-3">
                <button id="modal-cancel-btn" onclick="tutupModal()" class="w-1/2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold py-2.5 rounded-xl transition cursor-pointer">Batal</button>
                <button id="modal-confirm-btn" class="w-1/2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 rounded-xl transition cursor-pointer text-xs">Teruskan</button>
            </div>
        </div>
    </div>

    <script>
        // --- LOGIK MODAL PAYMENT ---
        function bukaModalBayar() {
            const m = document.getElementById('modal-bayar');
            m.classList.remove('hidden');
            m.classList.add('flex');
            setTimeout(() => { m.classList.remove('opacity-0'); }, 20);
        }

        function tutupModalBayar() {
            const m = document.getElementById('modal-bayar');
            m.classList.add('opacity-0');
            setTimeout(() => { m.classList.add('hidden'); m.classList.remove('flex'); }, 300);
        }

        function prosesBayarLuar(kaedah) {
            document.getElementById('kaedah_pembayaran_field').value = kaedah;
            tutupModalBayar();
            document.getElementById('form-pembayaran-cart').submit();
        }

        // --- LOGIK POP-UP CUSTOM UNTUK HAPUS ITEM (PENGESAHAN) ---
        function mintaPengesahanHapus(cartId, namaItem) {
            const modal = document.getElementById('custom-modal');
            const modalTitle = document.getElementById('modal-title');
            const modalMessage = document.getElementById('modal-message');
            const modalIconBg = document.getElementById('modal-icon-bg');
            const modalIcon = document.getElementById('modal-icon');
            const cancelBtn = document.getElementById('modal-cancel-btn');
            const confirmBtn = document.getElementById('modal-confirm-btn');

            // Set content khas untuk buang barang
            modalTitle.innerText = "Keluarkan Barang?";
            modalMessage.innerHTML = `Adakah anda pasti mahu membuang <span class="font-bold text-red-600">"${namaItem}"</span> dari bakul anda?`;
            
            // Tukar ikon ke amaran merah (danger)
            modalIconBg.className = "w-12 h-12 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-3 text-xl";
            modalIcon.className = "fa-solid fa-trash-can";

            // Tampilkan butang batal
            cancelBtn.style.display = 'block';

            // Tukar aksi butang teruskan untuk submit form hapus
            confirmBtn.className = "w-1/2 bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 rounded-xl text-xs transition cursor-pointer";
            confirmBtn.innerText = "Ya, Hapus";
            
            confirmBtn.onclick = function() {
                document.getElementById('cart_id_input').value = cartId;
                document.getElementById('form-hapus-item').submit();
            };

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutupModal() {
            const modal = document.getElementById('custom-modal');
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }
    </script>

    <!-- AUTOMATIK BUKA CUSTOM POP-UP NOTIFIKASI DARI PHP -->
    <?php if (isset($_SESSION['status_popup'])): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const modal = document.getElementById('custom-modal');
            const modalTitle = document.getElementById('modal-title');
            const modalMessage = document.getElementById('modal-message');
            const modalIconBg = document.getElementById('modal-icon-bg');
            const modalIcon = document.getElementById('modal-icon');
            const cancelBtn = document.getElementById('modal-cancel-btn');
            const confirmBtn = document.getElementById('modal-confirm-btn');

            modalTitle.innerText = "<?php echo $_SESSION['status_popup']['tajuk']; ?>";
            modalMessage.innerText = "<?php echo $_SESSION['status_popup']['mesej']; ?>";

            const jenis = "<?php echo $_SESSION['status_popup']['jenis']; ?>";
            if (jenis === 'sukses') {
                modalIconBg.className = "w-12 h-12 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-3 text-xl";
                modalIcon.className = "fa-solid fa-circle-check";
            } else {
                modalIconBg.className = "w-12 h-12 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-3 text-xl";
                modalIcon.className = "fa-solid fa-circle-info";
            }

            // Sembunyikan butang batal sebab ini notifikasi sahaja
            cancelBtn.style.display = 'none'; 
            confirmBtn.className = "w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 rounded-xl cursor-pointer text-xs";
            confirmBtn.innerText = "Tutup";
            confirmBtn.setAttribute("onclick", "tutupModal()");

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
    </script>
    <?php 
        unset($_SESSION['status_popup']); 
    endif; 
    ?>
</body>
</html>