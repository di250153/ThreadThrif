<?php
include('db.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit();
}

if (isset($_GET['id'])) {
    $id_barang = $_GET['id'];
    $my_user_id = $_SESSION['user_id'];

    // Pastikan barang tersebut memang kepunyaan pemilik yang sedang login sebelum dibenarkan padam
    $query_gambar = "SELECT gambar1, gambar2, gambar3 FROM pakaian WHERE id = $id_barang AND user_id = $my_user_id";
    $result_gambar = $conn->query($query_gambar);
    
    if ($result_gambar->num_rows > 0) {
        $row_gambar = $result_gambar->fetch_assoc();
        
        // Padam fail fizikal imej 1, 2, dan 3 jika wujud dalam folder uploads
        for($i = 1; $i <= 3; $i++) {
            $path = $row_gambar['gambar' . $i];
            if (!empty($path) && file_exists($path)) {
                unlink($path); 
            }
        }

        // Jalankan perintah padam dalam database MySQL
        $sql = "DELETE FROM pakaian WHERE id = $id_barang AND user_id = $my_user_id";
        $conn->query($sql);
    }
}

// Terus bawa balik ke dashboard
header("Location: manage-items.php");
exit();
?>  