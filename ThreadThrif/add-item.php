<?php 
include('db.php'); 
session_start();

// Tendang user keluar jika belum login
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit();
}

$show_success_popup = false;

if (isset($_POST['tambah_barang'])) {
    $nama = $_POST['nama'];
    $kerosakan = $_POST['kerosakan'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $user_id = $_SESSION['user_id'];
    $rating_random = rand(35, 50) / 10; // Generate rating mock automatik (3.5 - 5.0)

    $paths = ["", "", ""];
    
    // Proses upload bagi 3 fail gambar menggunakan loop
    for($i = 1; $i <= 3; $i++) {
        $input_name = "gambar_fail" . $i;
        if (!empty($_FILES[$input_name]["name"])) {
            $target_dir = "uploads/";
            $target_file = $target_dir . time() . "_" . $i . "_" . basename($_FILES[$input_name]["name"]);
            if (move_uploaded_file($_FILES[$input_name]["tmp_name"], $target_file)) {
                $paths[$i-1] = $target_file;
            }
        }
    }

    $sql = "INSERT INTO pakaian (user_id, nama, kerosakan, deskripsi, harga, rating_penjual, gambar1, gambar2, gambar3) 
            VALUES ('$user_id', '$nama', '$kerosakan', '$deskripsi', '$harga', '$rating_random', '{$paths[0]}', '{$paths[1]}', '{$paths[2]}')";
            
    if ($conn->query($sql) === TRUE) {
        $show_success_popup = true;
    }
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Letak Jualan - ThreadThrif</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 p-6">
    <main class="max-w-lg mx-auto bg-white p-6 rounded-xl shadow-md">
        <h2 class="text-2xl font-bold mb-4 text-emerald-600">Letak Barang Jualan Ala Carousell</h2>
        
        <form action="add-item.php" method="POST" enctype="multipart/form-data" class="space-y-4">
            <div class="grid grid-cols-1 gap-2 border p-3 rounded-lg bg-gray-50">
                <label class="block text-sm font-bold text-gray-700">Muat Naik Gambar (Maksimum 3)</label>
                <input type="file" name="gambar_fail1" accept=".png, .jpg, .jpeg" required>
                <input type="file" name="gambar_fail2" accept=".png, .jpg, .jpeg">
                <input type="file" name="gambar_fail3" accept=".png, .jpg, .jpeg">
            </div>

            <input type="text" name="nama" placeholder="Nama Barang" class="w-full p-2 border rounded-md" required>
            <input type="text" name="kerosakan" placeholder="Tag Kerosakan (Contoh: Zip Patah)" class="w-full p-2 border rounded-md" required>
            <textarea name="deskripsi" placeholder="Sebutkan deskripsi lengkap atau cara membaiki pakaian ini..." class="w-full p-2 border rounded-md h-24" required></textarea>
            <input type="number" step="0.01" name="harga" placeholder="Harga (RM)" class="w-full p-2 border rounded-md" required>

            <button type="submit" name="tambah_barang" class="w-full bg-emerald-600 text-white py-3 rounded-lg font-bold">Mula Mengiklan</button>
        </form>
    </main>

    <div id="success-modal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl p-6 max-w-sm w-full text-center shadow-lg">
            <h3 class="text-xl font-bold text-gray-900 mb-2">Iklan Berjaya Ditambah!</h3>
            <button onclick="window.location.href='products.php'" class="w-full bg-emerald-600 text-white font-bold py-2 rounded-lg mt-4">Lihat Marketplace</button>
        </div>
    </div>
    <?php if ($show_success_popup): ?>
        <script>document.getElementById('success-modal').classList.remove('hidden'); document.getElementById('success-modal').classList.add('flex');</script>
    <?php endif; ?>
</body>
</html>