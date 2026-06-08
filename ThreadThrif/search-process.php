<?php
include('db.php');

// Ambil kata kunci dari JavaScript
$search = isset($_GET['keyword']) ? $conn->real_escape_string($_GET['keyword']) : '';

// QUERY DIKEMASKINI: Hanya ambil barang aktif. 'Sold Out' ditapis keluar sepenuhnya.
$sql = "SELECT * FROM pakaian WHERE (status IS NULL OR status != 'Sold Out') AND (nama LIKE '%$search%') ORDER BY id DESC";
$items = $conn->query($sql);

if($items->num_rows > 0) {
    while($item = $items->fetch_assoc()) {
        echo '
        <a href="detail.php?id='.$item['id'].'" class="bg-white rounded-xl overflow-hidden border border-gray-100 shadow-2xs block group hover:shadow-md transition">
            <div class="w-full h-44 bg-gray-100 overflow-hidden">
                <img src="'.$item['gambar1'].'" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
            </div>
            <div class="p-4">
                <h4 class="text-xs font-bold text-gray-800 truncate">'.$item['nama'].'</h4>
                <p class="text-emerald-600 font-black text-sm mt-1">RM '.number_format($item['harga'], 2).'</p>
            </div>
        </a>';
    }
} else {
    echo '<div class="col-span-full py-12 text-center text-gray-400 text-sm">
            <i class="fa-regular fa-face-frown text-3xl mb-2 block"></i>
            Tiada pakaian ditemui dengan nama tersebut.
          </div>';
}
?>