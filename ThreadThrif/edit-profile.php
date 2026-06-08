<?php
include('db.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$status_berjaya = false;

$user_data = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();

if (isset($_POST['simpan_profil'])) {
    $username_baru = $conn->real_escape_string($_POST['username']);
    $bio_baru = $conn->real_escape_string($_POST['bio']);
    $path_avatar = $user_data['gambar_profil'];

    if (!empty($_FILES["avatar"]["name"])) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
        
        $target_file = $target_dir . "avatar_" . time() . "_" . basename($_FILES["avatar"]["name"]);
        if (move_uploaded_file($_FILES["avatar"]["tmp_name"], $target_file)) {
            $path_avatar = $target_file;
        }
    }

    $update_sql = "UPDATE users SET username = '$username_baru', bio = '$bio_baru', gambar_profil = '$path_avatar' WHERE id = $user_id";
    if ($conn->query($update_sql) === TRUE) {
        $_SESSION['username'] = $username_baru;
        $status_berjaya = true;
        $user_data = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();
    }
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Edit Profil Saya - ThreadThrif</title>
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

    <main class="max-w-md mx-auto my-10 p-6 bg-white rounded-2xl shadow-xs border border-gray-100 w-full flex-grow-0">
        <h2 class="text-lg font-black text-gray-800 mb-1 flex items-center gap-2"><i class="fa-solid fa-user-gear text-emerald-600"></i> Pengaturan Profil</h2>
        <p class="text-xs text-gray-400 mb-6">Kemaskini maklumat awam diri atau jenama thrift anda di sini.</p>

        <?php if($status_berjaya): ?>
            <div class="mb-4 p-3 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-xl border border-emerald-100"><i class="fa-solid fa-circle-check mr-1"></i> Profil anda telah berjaya disimpan semula!</div>
        <?php endif; ?>

        <form action="edit-profile.php" method="POST" enctype="multipart/form-data" class="space-y-4">
            <div class="flex items-center gap-4 bg-gray-50 p-4 rounded-xl border border-gray-100">
                <img id="avatar-preview" src="<?php echo $user_data['gambar_profil']; ?>" class="w-16 h-16 rounded-full object-cover border border-gray-200 shadow-2xs">
                <div>
                    <label class="bg-white border border-gray-200 text-xs font-bold text-gray-700 py-1.5 px-3 rounded-lg cursor-pointer hover:bg-gray-50 transition shadow-3xs block">
                        Muat Naik Gambar Baru
                        <input type="file" name="avatar" accept=".jpg, .jpeg, .png" class="hidden" onchange="document.getElementById('avatar-preview').src = window.URL.createObjectURL(this.files[0])">
                    </label>
                    <p class="text-[10px] text-gray-400 mt-1">Sokongan: JPG, PNG (Maks 2MB)</p>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Nama Pengguna (Username)</label>
                <input type="text" name="username" value="<?php echo htmlspecialchars($user_data['username']); ?>" class="w-full p-2.5 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 font-bold text-gray-800" required>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Bio / Slogan Jualan</label>
                <textarea name="bio" placeholder="Contoh: Menjual barangan jeans bundle vintaj berkualiti tinggi..." class="w-full p-2.5 border border-gray-200 rounded-xl text-xs focus:outline-none focus:border-emerald-500 h-24 text-gray-600 leading-relaxed"><?php echo htmlspecialchars($user_data['bio'] ?? ''); ?></textarea>
            </div>

            <button type="submit" name="simpan_profil" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 rounded-xl text-xs shadow-sm transition mt-2 cursor-pointer">Simpan Perubahan Profil</button>
        </form>
    </main>
</body>
</html>