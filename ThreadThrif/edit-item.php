<?php 
include('db.php'); 
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit();
}

$my_user_id = $_SESSION['user_id'];
$show_update_popup = false;

if (isset($_GET['id'])) {
    $id_barang = $conn->real_escape_string($_GET['id']);
    $sql = "SELECT * FROM pakaian WHERE id = $id_barang AND user_id = $my_user_id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $item = $result->fetch_assoc();
    } else {
        header("Location: manage-items.php");
        exit();
    }
} else {
    header("Location: manage-items.php");
    exit();
}

if (isset($_POST['kemaskini_barang'])) {
    $nama = $conn->real_escape_string($_POST['nama']);
    $kerosakan = $conn->real_escape_string($_POST['kerosakan']);
    $deskripsi = $conn->real_escape_string($_POST['deskripsi']);
    $harga = $conn->real_escape_string($_POST['harga']);
    
    $paths = [$item['gambar1'], $item['gambar2'], $item['gambar3']];

    for($i = 1; $i <= 3; $i++) {
        $input_name = "gambar_fail" . $i;
        if (!empty($_FILES[$input_name]["name"])) {
            $target_dir = "uploads/";
            $target_file = $target_dir . time() . "_" . $i . "_" . basename($_FILES[$input_name]["name"]);
            
            if (move_uploaded_file($_FILES[$input_name]["tmp_name"], $target_file)) {
                if(!empty($paths[$i-1]) && file_exists($paths[$i-1])) {
                    unlink($paths[$i-1]);
                }
                $paths[$i-1] = $target_file;
            }
        }
    }

    $sql_update = "UPDATE pakaian SET nama = '$nama', kerosakan = '$kerosakan', deskripsi = '$deskripsi', harga = '$harga', gambar1 = '{$paths[0]}', gambar2 = '{$paths[1]}', gambar3 = '{$paths[2]}' WHERE id = $id_barang AND user_id = $my_user_id";
    if ($conn->query($sql_update) === TRUE) { $show_update_popup = true; }
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Edit Iklan - ThreadThrif</title>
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

    <main class="max-w-xl mx-auto my-8 p-6 bg-white rounded-2xl shadow-xs border border-gray-100 w-full flex-grow-0">
        <h2 class="text-xl font-black text-gray-800 mb-1 flex items-center gap-2"><i class="fa-solid fa-pen-to-square text-emerald-600"></i>Kemaskini Iklan Jualan</h2>
        <form action="edit-item.php?id=<?php echo $id_barang; ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 space-y-3">
                <div class="grid grid-cols-3 gap-3">
                    <?php for($i = 1; $i <= 3; $i++): ?>
                        <div class="flex flex-col items-center">
                            <div class="w-full h-24 bg-white border border-gray-200 rounded-lg overflow-hidden mb-1 relative flex items-center justify-center">
                                <?php if(!empty($item['gambar'.$i])): ?>
                                    <img id="prev<?php echo $i; ?>" src="<?php echo $item['gambar'.$i]; ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <img id="prev<?php echo $i; ?>" src="" class="hidden w-full h-full object-cover">
                                    <span id="label-kosong-<?php echo $i; ?>" class="text-[10px] text-gray-300">Tiada Fail</span>
                                <?php endif; ?>
                            </div>
                            <label class="bg-white border text-[10px] font-bold text-gray-600 py-1 px-2 rounded cursor-pointer w-full text-center truncate">
                                Tukar G<?php echo $i; ?>
                                <input type="file" name="gambar_fail<?php echo $i; ?>" accept=".png, .jpg, .jpeg" class="hidden" onchange="previewImage(event, 'prev<?php echo $i; ?>', 'label-kosong-<?php echo $i; ?>')">
                            </label>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700">Nama Pakaian</label>
                <input type="text" name="nama" value="<?php echo htmlspecialchars($item['nama']); ?>" class="mt-1 block w-full p-2.5 border border-gray-200 rounded-xl text-sm" required>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700">Jenis Kerosakan</label>
                <input type="text" name="kerosakan" value="<?php echo htmlspecialchars($item['kerosakan']); ?>" class="mt-1 block w-full p-2.5 border border-gray-200 rounded-xl text-sm" required>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700">Deskripsi Lengkap</label>
                <textarea name="deskripsi" class="mt-1 block w-full p-2.5 border border-gray-200 rounded-xl text-sm h-28" required><?php echo htmlspecialchars($item['deskripsi']); ?></textarea>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700">Harga Jualan (RM)</label>
                <input type="number" step="0.01" name="harga" value="<?php echo $item['harga']; ?>" class="mt-1 block w-full p-2.5 border border-gray-200 rounded-xl text-sm" required>
            </div>
            <div class="flex gap-2 pt-2">
                <a href="manage-items.php" class="w-1/3 bg-gray-100 text-gray-700 font-bold py-3 rounded-xl text-center text-sm">Batal</a>
                <button type="submit" name="kemaskini_barang" class="w-2/3 bg-emerald-600 text-white py-3 rounded-xl font-bold text-sm cursor-pointer">Simpan Perubahan</button>
            </div>
        </form>
    </main>

    <div id="update-modal" class="fixed inset-0 bg-black/50 backdrop-blur-sm <?php echo $show_update_popup ? 'flex' : 'hidden'; ?> items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl p-6 max-w-sm w-full text-center shadow-2xl">
            <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-3 text-xl"><i class="fa-solid fa-circle-check"></i></div>
            <h3 class="text-base font-bold text-gray-900 mb-1">Berjaya Dikemaskini!</h3>
            <p class="text-xs text-gray-500 mb-6">Data jualan anda telah disimpan semula.</p>
            <button onclick="window.location.href='manage-items.php'" class="w-full bg-emerald-600 text-white font-bold py-2.5 rounded-xl text-sm">Kembali ke Dashboard</button>
        </div>
    </div>
    <script src="app.js"></script>
</body>
</html>