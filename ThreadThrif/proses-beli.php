<?php
include('db.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit();
}

if (isset($_GET['id'])) {
    $id_barang = $conn->real_escape_string($_GET['id']);
    $pembeli_id = $_SESSION['user_id'];
    
    // Kemaskini status menjadi Sold Out DAN simpan pembeli_id
    $sql_update = "UPDATE pakaian SET status = 'Sold Out', pembeli_id = $pembeli_id WHERE id = $id_barang";
    
    if ($conn->query($sql_update) === TRUE) {
        header("Location: detail.php?id=$id_barang");
        exit();
    } else {
        header("Location: products.php");
        exit();
    }
} else {
    header("Location: products.php");
    exit();
}
?>