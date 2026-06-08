<?php
include('db.php');
session_start();

// Mengesan jika ada cubaan logout dari mana-mana page
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: index.php");
    exit();
}

// Pembolehubah untuk menyimpan status bagi kegunaan SweetAlert2
$alert_status = "";
$alert_message = "";
$redirect_url = "";

// 1. PROSES LOG MASUK (LOGIN)
if (isset($_POST['login'])) {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE username = '$username'");

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Semak kata laluan (Gunakan password_verify jika anda set hash sebelum ini, atau perbandingan biasa jika plain text)
        // Di bawah dipasang fungsi standard password_verify demi keselamatan. Sila sesuaikan mengikut cara anda simpan password.
        if (password_verify($password, $user['password']) || $password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            
            $alert_status = "success";
            $alert_message = "Log Masuk Berjaya! Selamat kembali, @" . $user['username'] . ".";
            $redirect_url = "index.php"; // Hantar ke index selepas klik OK
        } else {
            $alert_status = "error";
            $alert_message = "Kata laluan salah! Sila cuba lagi.";
        }
    } else {
        $alert_status = "error";
        $alert_message = "Nama pengguna tidak ditemui!";
    }
}

// 2. PROSES DAFTAR (SIGN UP)
if (isset($_POST['signup'])) {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password']; // Sebaiknya di-hash menggunakan password_hash($password, PASSWORD_DEFAULT)
    
    // Set gambar profil default & bio kosong untuk akaun baharu
    $default_avatar = "https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=150&h=150&q=80";
    $bio = "";

    // Semak jika username sudah wujud
    $check_user = $conn->query("SELECT id FROM users WHERE username = '$username'");
    if ($check_user->num_rows > 0) {
        $alert_status = "error";
        $alert_message = "Nama pengguna ini sudah diambil! Sila pilih nama lain.";
    } else {
        // Simpan ke database
        $insert = $conn->query("INSERT INTO users (username, password, gambar_profil, bio) VALUES ('$username', '$password', '$default_avatar', '$bio')");
        
        if ($insert) {
            $alert_status = "success";
            $alert_message = "Pendaftaran Akaun Berjaya! Sila log masuk menggunakan akaun baharu anda.";
        } else {
            $alert_status = "error";
            $alert_message = "Gagal mendaftar akaun akibat ralat sistem.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Akses Akaun - ThreadThrif</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CDN SWEETALERT2 UNTUK POP-UP CANTIK -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white rounded-2xl shadow-md border border-gray-100 max-w-4xl w-full overflow-hidden grid grid-cols-1 md:grid-cols-2">
        
        <!-- BAHAGIAN LOGIN -->
        <div class="p-8 sm:p-12 border-b md:border-b-0 md:border-r border-gray-100">
            <div class="mb-6">
                <span class="text-emerald-600 text-2xl font-black flex items-center gap-2 mb-2">
                    <i class="fa-solid fa-shirt"></i> ThreadThrif
                </span>
                <h2 class="text-xl font-bold text-gray-900">Log Masuk Kedai</h2>
                <p class="text-gray-400 text-xs mt-1">Masuk untuk mula menjual dan membeli pakaian preloved.</p>
            </div>

            <form action="auth.php" method="POST" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama Pengguna</label>
                    <input type="text" name="username" required placeholder="Contoh: amir_thrift" 
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-hidden focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Kata Laluan</label>
                    <input type="password" name="password" required placeholder="••••••••" 
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-hidden focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 transition">
                </div>
                <button type="submit" name="login" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-xl transition text-xs shadow-xs cursor-pointer">
                    Masuk Akaun <i class="fa-solid fa-right-to-bracket ml-1"></i>
                </button>
            </form>
        </div>

        <!-- BAHAGIAN SIGN UP (DAFTAR KEDAI) -->
        <div class="p-8 sm:p-12 bg-gray-50/50">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-gray-900">Daftar Akaun Baharu</h2>
                <p class="text-gray-400 text-xs mt-1">Sertai komuniti peminat bundle dan thrift terbesar sekarang.</p>
            </div>

            <form action="auth.php" method="POST" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Cipta Nama Pengguna</label>
                    <input type="text" name="username" required placeholder="Contoh: bundle_vintage" 
                        class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-xs focus:outline-hidden focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Cipta Kata Laluan</label>
                    <input type="password" name="password" required placeholder="Minima 6 karakter" 
                        class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-xs focus:outline-hidden focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 transition">
                </div>
                <button type="submit" name="signup" class="w-full bg-gray-900 hover:bg-gray-800 text-white font-bold py-3 rounded-xl transition text-xs shadow-xs cursor-pointer">
                    Daftar Kedai Saya <i class="fa-solid fa-user-plus ml-1"></i>
                </button>
            </form>
        </div>

    </div>

    <!-- PENGURUSAN JAVASCRIPT POP-UP SWEETALERT2 BERDASARKAN STATUS PHP -->
    <?php if (!empty($alert_status)): ?>
    <script>
        Swal.fire({
            icon: '<?php echo $alert_status; ?>', // Mengeluarkan icon 'success' atau 'error'
            title: '<?php echo ($alert_status === "success") ? "Berjaya!" : "Ops, Ralat!"; ?>',
            text: '<?php echo $alert_message; ?>',
            confirmButtonColor: '#059669', // Warna hijau emerald tema ThreadThrif
            confirmButtonText: 'Faham & Teruskan'
        }).then((result) => {
            // Jika ada URL lencongan (seperti ke index.php selepas login berjaya)
            <?php if (!empty($redirect_url)): ?>
                if (result.isConfirmed || result.isDismissed) {
                    window.location.href = '<?php echo $redirect_url; ?>';
                }
            <?php endif; ?>
        });
    </script>
    <?php endif; ?>

</body>
</html>