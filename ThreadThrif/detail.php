<?php 
include('db.php'); 
session_start();

if (isset($_GET['id'])) {
    $id = $conn->real_escape_string($_GET['id']);
    
    $sql = "SELECT pakaian.*, users.username, users.id AS penjual_id, users.gambar_profil,
            (SELECT AVG(bintang) FROM ratings WHERE penjual_id = users.id) AS rating_purata 
            FROM pakaian 
            JOIN users ON pakaian.user_id = users.id 
            WHERE pakaian.id = $id";
            
    $result = $conn->query($sql);
    if($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $rating_penjual_semasa = !empty($row['rating_purata']) ? number_format($row['rating_purata'], 1) : "5.0";
        
        // ==========================================
        // LOGIK PROSES CART, WISHLIST & PEMBAYARAN LANGSUNG
        // ==========================================
        $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0; 
        $item_id = $row['id']; 

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
            if ($user_id == 0) {
                echo "<script>alert('Sila log masuk terlebih dahulu!'); window.location.href='auth.php';</script>";
                exit();
            }

            $action = $_POST['action'];

            // LOGIK UNTUK BELI SEKARANG (PEMBAYARAN TERUS)
            if ($action == 'buy_now_direct') {
                $kaedah_bayar = $conn->real_escape_string($_POST['kaedah_pembayaran']);

                // Semak semula jika status barang sudah sold out sebelum diproses
                if ($row['status'] !== 'Sold Out') {
                    // Update status item kepada Sold Out dan set pembeli_id
                    $update_sql = "UPDATE pakaian SET status = 'Sold Out', pembeli_id = $user_id WHERE id = $item_id";
                    
                    if ($conn->query($update_sql)) {
                        // Jika barang ini ada di dalam cart pembeli, buang ia secara automatik
                        $conn->query("DELETE FROM cart WHERE user_id = $user_id AND item_id = $item_id");

                        $_SESSION['status_popup'] = [
                            'tajuk' => 'Pembayaran Berjaya!',
                            'mesej' => 'Anda telah berjaya membeli ' . $row['nama'] . ' bernilai RM ' . number_format($row['harga'], 2) . ' melalui ' . $kaedah_bayar . '. Barangan ini kini milik anda!',
                            'jenis' => 'sukses'
                        ];
                    } else {
                        $_SESSION['status_popup'] = [
                            'tajuk' => 'Ralat Pembayaran',
                            'mesej' => 'Gagal memproses pembayaran. Sila cuba sekali lagi.',
                            'jenis' => 'info'
                        ];
                    }
                } else {
                    $_SESSION['status_popup'] = [
                        'tajuk' => 'Maaf!',
                        'mesej' => 'Barangan ini telah pun terjual kepada pengguna lain.',
                        'jenis' => 'info'
                    ];
                }
                header("Location: detail.php?id=" . $item_id);
                exit();
            }

            // LOGIK MASUK BAKUL
            if ($action == 'add_to_cart') {
                $check = $conn->query("SELECT * FROM cart WHERE user_id = $user_id AND item_id = $item_id");
                if ($check->num_rows == 0) {
                    $conn->query("INSERT INTO cart (user_id, item_id) VALUES ($user_id, $item_id)");
                    $_SESSION['status_popup'] = [
                        'tajuk' => 'Berjaya!',
                        'mesej' => 'Barangan telah berjaya dimasukkan ke dalam Bakul anda.',
                        'jenis' => 'sukses'
                    ];
                } else {
                    $_SESSION['status_popup'] = [
                        'tajuk' => 'Info',
                        'mesej' => 'Barang ini sudah ada di dalam Bakul anda.',
                        'jenis' => 'info'
                    ];
                }
                header("Location: detail.php?id=" . $item_id);
                exit();
            }

            // LOGIK MASUK WISHLIST
            if ($action == 'add_to_wishlist') {
                $check = $conn->query("SELECT * FROM wishlist WHERE user_id = $user_id AND item_id = $item_id");
                if ($check->num_rows == 0) {
                    $conn->query("INSERT INTO wishlist (user_id, item_id) VALUES ($user_id, $item_id)");
                    $_SESSION['status_popup'] = [
                        'tajuk' => 'Berjaya!',
                        'mesej' => 'Barangan telah berjaya dimasukkan ke dalam Wishlist anda.',
                        'jenis' => 'sukses'
                    ];
                } else {
                    $_SESSION['status_popup'] = [
                        'tajuk' => 'Info',
                        'mesej' => 'Barang ini sudah ada di dalam Wishlist anda.',
                        'jenis' => 'info'
                    ];
                }
                header("Location: detail.php?id=" . $item_id);
                exit();
            }
        }

    } else {
        header("Location: products.php");
        exit();
    }
}

$rating_berjaya = false;
$ralat_rating = "";

if (isset($_POST['hantar_rating'])) {
    $pembeli_id = $_SESSION['user_id'];
    $penjual_id = $row['penjual_id'];
    $pakaian_id = $row['id'];
    $bintang = intval($_POST['rating_bintang']);
    $ulasan = $conn->real_escape_string($_POST['ulasan']);
    
    if ($row['pembeli_id'] != $pembeli_id) {
        $ralat_rating = "Maaf, hanya pembeli asal barangan ini sahaja dibenarkan membuat rating.";
    } else {
        $semak_rate = $conn->query("SELECT id FROM ratings WHERE pembeli_id = $pembeli_id AND pakaian_id = $pakaian_id");
        if($semak_rate->num_rows == 0) {
            $conn->query("INSERT INTO ratings (penjual_id, pembeli_id, pakaian_id, bintang, ulasan) VALUES ($penjual_id, $pembeli_id, $pakaian_id, $bintang, '$ulasan')");
            $rating_berjaya = true;
            
            $refresh_rating = $conn->query("SELECT AVG(bintang) AS rating_purata FROM ratings WHERE penjual_id = $penjual_id")->fetch_assoc();
            $rating_penjual_semasa = !empty($refresh_rating['rating_purata']) ? number_format($refresh_rating['rating_purata'], 1) : "5.0";
        } else {
            $ralat_rating = "Anda sudah pun memberikan rating untuk barangan ini.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title><?php echo $row['nama']; ?> - ThreadThrif</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>.star-rating i { cursor: pointer; transition: color 0.2s; }</style>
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
    
    <main class="max-w-4xl mx-auto bg-white my-6 p-6 rounded-2xl shadow-xs border border-gray-100 w-full grid grid-cols-1 md:grid-cols-2 gap-8 flex-grow">
        <div>
            <div class="w-full h-80 bg-gray-50 rounded-xl overflow-hidden border border-gray-100 relative">
                <?php if($row['status'] === 'Sold Out'): ?>
                    <div class="absolute top-3 left-3 bg-red-600 text-white text-xs font-black px-3 py-1 rounded-md z-20">SOLD OUT</div>
                <?php endif; ?>
                <img id="main-gallery-img" src="<?php echo $row['gambar1']; ?>" class="w-full h-full object-cover">
            </div>
        </div>

        <div class="flex flex-col justify-between">
            <div>
                <span class="text-xs font-bold text-red-600 bg-red-50 border border-red-100 px-2.5 py-1 rounded-md"><i class="fa-solid fa-triangle-exclamation mr-1"></i>Kerosakan: <?php echo $row['kerosakan']; ?></span>
                <h2 class="text-2xl font-bold text-gray-900 mt-4"><?php echo $row['nama']; ?></h2>
                <p class="text-3xl font-black text-emerald-600 mt-2">RM <?php echo number_format($row['harga'], 2); ?></p>
                
                <a href="profile.php?id=<?php echo $row['penjual_id']; ?>" class="mt-4 flex items-center justify-between bg-gray-50 hover:bg-emerald-50/50 rounded-xl p-4 border border-gray-100 transition group">
                    <div class="flex items-center gap-3">
                        <img src="<?php echo $row['gambar_profil']; ?>" class="w-10 h-10 rounded-full object-cover border border-emerald-200">
                        <div>
                            <p class="text-xs text-gray-400">Penjual</p>
                            <h4 class="text-sm font-bold text-gray-800 group-hover:text-emerald-600 transition">@<?php echo $row['username']; ?></h4>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-black text-emerald-600 flex items-center gap-1 justify-end"><i class="fa-solid fa-star text-yellow-500"></i> <?php echo $rating_penjual_semasa; ?></p>
                        <span class="text-[10px] text-gray-400 underline">Lihat Kedai</span>
                    </div>
                </a>

                <div class="mt-4">
                    <p class="text-sm text-gray-600 leading-relaxed"><?php echo nl2br(htmlspecialchars($row['deskripsi'])); ?></p>
                </div>
            </div>

            <div class="mt-6 border-t pt-4">
                <?php if($row['status'] !== 'Sold Out'): ?>
                    <button type="button" onclick="bukaModalBayarDetail()" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-3 rounded-xl font-bold transition cursor-pointer mb-3 text-center">
                        Beli Sekarang
                    </button>
                    
                    <form method="POST" class="flex gap-3">
                        <button type="submit" name="action" value="add_to_cart" class="flex-grow bg-emerald-100 hover:bg-emerald-200 text-emerald-800 py-2.5 px-4 rounded-xl text-sm font-bold transition flex items-center justify-center gap-2 cursor-pointer">
                            <i class="fa-solid fa-basket-shopping"></i> Masuk Bakul
                        </button>
                        
                        <button type="submit" name="action" value="add_to_wishlist" class="bg-gray-100 hover:bg-red-50 text-red-500 py-2.5 px-4 rounded-xl text-sm font-bold transition flex items-center justify-center gap-2 cursor-pointer border border-gray-200/60">
                            <i class="fa-solid fa-heart"></i> Wishlist
                        </button>
                    </form>
                <?php else: ?>
                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                        <p class="text-xs font-bold text-gray-400 mb-2"><i class="fa-solid fa-lock mr-1"></i> Barangan ini telah terjual</p>
                        
                        <?php 
                        if(isset($_SESSION['user_id'])) {
                            if ($_SESSION['user_id'] == $row['pembeli_id']) {
                                $semak_terdahulu = $conn->query("SELECT id FROM ratings WHERE pembeli_id = ".$_SESSION['user_id']." AND pakaian_id = ".$row['id']);
                                if ($semak_terdahulu->num_rows == 0) {
                        ?>
                                    <form action="detail.php?id=<?php echo $row['id']; ?>" method="POST" class="mt-2 pt-2 border-t border-gray-200 text-left">
                                        <label class="block text-xs font-bold text-gray-700 mb-1">Berikan Penilaian Anda:</label>
                                        
                                        <div class="star-rating flex gap-1.5 text-xl text-gray-300 my-2">
                                            <i class="fa-solid fa-star text-amber-400" data-value="1"></i>
                                            <i class="fa-solid fa-star text-amber-400" data-value="2"></i>
                                            <i class="fa-solid fa-star text-amber-400" data-value="3"></i>
                                            <i class="fa-solid fa-star text-amber-400" data-value="4"></i>
                                            <i class="fa-solid fa-star text-amber-400" data-value="5"></i>
                                        </div>
                                        <input type="hidden" name="rating_bintang" id="rating_bintang_val" value="5">

                                        <textarea name="ulasan" placeholder="Tulis ulasan anda tentang penjual / kualiti pakaian di sini..." class="w-full p-2.5 bg-white border border-gray-200 rounded-xl text-xs focus:outline-none focus:border-emerald-500 h-16 mt-1" required></textarea>
                                        
                                        <button type="submit" name="hantar_rating" class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-2 rounded-xl text-xs mt-2 transition cursor-pointer">Hantar Ulasan</button>
                                    </form>
                        <?php 
                                } else { echo '<p class="text-xs text-emerald-600 font-bold"><i class="fa-solid fa-circle-check"></i> Anda sudah memberikan rating bagi barangan ini.</p>'; }
                            } else { echo '<p class="text-xs text-red-500 bg-red-50 p-2 rounded-lg border border-red-100 font-medium"><i class="fa-solid fa-circle-xmark"></i> Sekatan: Hanya pembeli item ini sahaja layak membuat ulasan.</p>'; }
                        } 
                        ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <div id="modal-bayar-detail" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 p-4 transition-all opacity-0 duration-300">
        <div class="bg-white rounded-2xl p-6 max-w-md w-full shadow-2xl border border-gray-100 transform scale-95 transition-transform duration-300 space-y-4">
            <div class="w-12 h-12 bg-emerald-50 rounded-full flex items-center justify-center text-emerald-600 text-xl mx-auto">
                <i class="fa-solid fa-shield-checkmark"></i>
            </div>
            <div class="text-center space-y-1">
                <h3 class="text-lg font-black text-gray-900">Gerbang Pembayaran Selamat</h3>
                <p class="text-xs text-gray-500">Sila pilih kaedah pembayaran anda untuk <span class="font-bold text-emerald-600">RM <?php echo number_format($row['harga'], 2); ?></span></p>
            </div>
            
            <form id="form-pembayaran-detail" method="POST" action="detail.php?id=<?php echo $row['id']; ?>" class="space-y-2 pt-2">
                <input type="hidden" name="action" value="buy_now_direct">
                <input type="hidden" name="kaedah_pembayaran" id="kaedah_pembayaran_detail_field" value="">

                <button type="button" onclick="prosesBayarDetail('FPX Online Banking')" class="w-full border border-gray-200 hover:border-emerald-500 hover:bg-emerald-50/30 p-3 rounded-xl flex items-center justify-between text-left transition text-xs font-bold text-gray-700 cursor-pointer">
                    <span><i class="fa-solid fa-university mr-2 text-emerald-600"></i> FPX Online Banking</span>
                    <i class="fa-solid fa-chevron-right text-gray-400 text-[10px]"></i>
                </button>
                <button type="button" onclick="prosesBayarDetail('Kad Kredit / Debit')" class="w-full border border-gray-200 hover:border-emerald-500 hover:bg-emerald-50/30 p-3 rounded-xl flex items-center justify-between text-left transition text-xs font-bold text-gray-700 cursor-pointer">
                    <span><i class="fa-solid fa-credit-card mr-2 text-emerald-600"></i> Kad Kredit / Kad Debit</span>
                    <i class="fa-solid fa-chevron-right text-gray-400 text-[10px]"></i>
                </button>
                <button type="button" onclick="prosesBayarDetail('E-Wallet')" class="w-full border border-gray-200 hover:border-emerald-500 hover:bg-emerald-50/30 p-3 rounded-xl flex items-center justify-between text-left transition text-xs font-bold text-gray-700 cursor-pointer">
                    <span><i class="fa-solid fa-wallet mr-2 text-emerald-600"></i> DuitNow / Touch 'n Go eWallet</span>
                    <i class="fa-solid fa-chevron-right text-gray-400 text-[10px]"></i>
                </button>
            </form>

            <div class="pt-2">
                <button onclick="tutupModalBayarDetail()" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold py-2.5 rounded-xl transition cursor-pointer">Batalkan</button>
            </div>
        </div>
    </div>

    <div id="custom-modal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl p-6 max-w-sm w-full text-center shadow-xl border border-gray-100">
            <div id="modal-icon-bg" class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-3 text-xl"><i id="modal-icon" class="fa-solid fa-circle-info"></i></div>
            <h3 id="modal-title" class="text-base font-bold text-gray-900 mb-2">Tajuk</h3>
            <p id="modal-message" class="text-xs text-gray-500 mb-6">Mesej</p>
            <div class="flex gap-3">
                <button id="modal-cancel-btn" onclick="tutupModal()" class="w-1/2 bg-gray-100 text-gray-700 font-medium py-2 rounded-lg text-xs hidden">Batal</button>
                <button id="modal-confirm-btn" class="w-full bg-emerald-600 text-white font-bold py-2 rounded-lg text-xs">Tutup</button>
            </div>
        </div>
    </div>

    <script src="app.js"></script>
    <script>
        // --- LOGIK MODAL PAYMENT DETAIL ---
        function bukaModalBayarDetail() {
            // Semak dahulu sama ada user sudah log masuk melalui JS demi mengelakkan ralat modal
            const userIdSemasa = <?php echo $user_id; ?>;
            if (userIdSemasa === 0) {
                alert('Sila log masuk terlebih dahulu untuk membuat pembelian!');
                window.location.href = 'auth.php';
                return;
            }

            const m = document.getElementById('modal-bayar-detail');
            m.classList.remove('hidden');
            m.classList.add('flex');
            setTimeout(() => { m.classList.remove('opacity-0'); }, 20);
        }

        function tutupModalBayarDetail() {
            const m = document.getElementById('modal-bayar-detail');
            m.classList.add('opacity-0');
            setTimeout(() => { m.classList.add('hidden'); m.classList.remove('flex'); }, 300);
        }

        function prosesBayarDetail(kaedah) {
            document.getElementById('kaedah_pembayaran_detail_field').value = kaedah;
            tutupModalBayarDetail();
            document.getElementById('form-pembayaran-detail').submit();
        }

        // --- STAR RATING ---
        const stars = document.querySelectorAll('.star-rating i');
        const inputVal = document.getElementById('rating_bintang_val');
        stars.forEach(star => {
            star.addEventListener('click', () => {
                const value = star.getAttribute('data-value');
                inputVal.value = value;
                stars.forEach(s => {
                    if(s.getAttribute('data-value') <= value) {
                        s.className = "fa-solid fa-star text-amber-400";
                    } else {
                        s.className = "fa-solid fa-star text-gray-300";
                    }
                });
            });
        });

        // --- FUNGSI UTK POP-UP TUTUP ---
        function tutupModal() {
            const modal = document.getElementById('custom-modal');
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }
    </script>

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

            if (cancelBtn) cancelBtn.style.display = 'none'; 
            confirmBtn.className = "w-full bg-emerald-600 text-white font-bold py-2 rounded-lg cursor-pointer text-xs";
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