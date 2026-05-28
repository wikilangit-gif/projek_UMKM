<?php
include 'config.php';

if (isset($_SESSION['login_pembeli'])) { header("Location: index.php"); exit; }

$error = ''; $sukses = '';

if (isset($_POST['register'])) {
    $nama_lengkap = mysqli_real_escape_string($conn, trim($_POST['nama_lengkap']));
    $email        = mysqli_real_escape_string($conn, trim($_POST['email']));
    $no_hp        = mysqli_real_escape_string($conn, trim($_POST['no_hp']));
    $alamat       = mysqli_real_escape_string($conn, trim($_POST['alamat']));
    $password     = $_POST['password'];
    $konfirmasi   = $_POST['konfirmasi_password'];

    $cek_email = mysqli_query($conn, "SELECT email FROM pembeli WHERE email = '$email'");
    if (mysqli_num_rows($cek_email) > 0) {
        $error = 'Email sudah terdaftar!';
    } elseif ($password !== $konfirmasi) {
        $error = 'Konfirmasi password tidak cocok!';
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $insert = mysqli_query($conn, "INSERT INTO pembeli (nama_lengkap, email, no_hp, password, alamat) VALUES ('$nama_lengkap', '$email', '$no_hp', '$password_hash', '$alamat')");
        if ($insert) { $sukses = 'Akun sukses dibuat! Silakan login.'; } else { $error = 'Gagal mendaftar.'; }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Daftar Akun Pembeli</title>
</head>
<body class="bg-amber-50 flex items-center justify-center min-h-screen p-4">
    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md border border-amber-100">
        <h2 class="text-2xl font-black text-center text-amber-600 mb-1">Mulai Kulineran!</h2>
        <p class="text-xs text-gray-400 text-center mb-6">Buat akun pembeli untuk memesan hidangan</p>
        
        <?php if (!empty($error)): ?><div class="bg-red-100 text-red-700 p-2 rounded text-xs font-bold text-center mb-4">❌ <?= $error ?></div><?php endif; ?>
        <?php if (!empty($sukses)): ?><div class="bg-green-100 text-green-700 p-2 rounded text-xs font-bold text-center mb-4">✓ <?= $sukses ?> <a href="login_pembeli.php" class="underline">Login</a></div><?php endif; ?>

        <form action="" method="POST" class="space-y-3">
            <input type="text" name="nama_lengkap" required placeholder="Nama Lengkap" class="w-full p-2 border rounded-lg text-xs bg-gray-50 focus:outline-amber-500">
            <div class="grid grid-cols-2 gap-2">
                <input type="email" name="email" required placeholder="Email (nama@gmail.com)" class="w-full p-2 border rounded-lg text-xs bg-gray-50 focus:outline-amber-500">
                <input type="text" name="no_hp" required placeholder="No. HP / WhatsApp" class="w-full p-2 border rounded-lg text-xs bg-gray-50 focus:outline-amber-500">
            </div>
            <textarea name="alamat" required placeholder="Alamat Pengiriman Lengkap" class="w-full p-2 border rounded-lg text-xs h-16 bg-gray-50 focus:outline-amber-500"></textarea>
            <div class="grid grid-cols-2 gap-2">
                <input type="password" name="password" required placeholder="Password" class="w-full p-2 border rounded-lg text-xs bg-gray-50 focus:outline-amber-500">
                <input type="password" name="konfirmasi_password" required placeholder="Konfirmasi Paswd" class="w-full p-2 border rounded-lg text-xs bg-gray-50 focus:outline-amber-500">
            </div>
            <button type="submit" name="register" class="w-full bg-amber-600 text-white p-2.5 rounded-lg text-xs font-bold hover:bg-amber-700 transition">Daftar Sekarang</button>
        </form>
        <p class="text-center text-xs text-gray-500 mt-4">Sudah ada akun? <a href="login_pembeli.php" class="text-amber-600 font-bold hover:underline">Login disini</a></p>
    </div>
</body>
</html>