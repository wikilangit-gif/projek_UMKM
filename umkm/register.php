<?php
include 'config.php';

$error = ''; $sukses = '';

if (isset($_POST['register_admin'])) {
    $username     = mysqli_real_escape_string($conn, trim($_POST['username']));
    $nama_lengkap = mysqli_real_escape_string($conn, trim($_POST['nama_lengkap']));
    $password     = $_POST['password'];
    $konfirmasi   = $_POST['konfirmasi_password'];

    // Cek username kembar
    $cek_user = mysqli_query($conn, "SELECT username FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek_user) > 0) {
        $error = 'Username sudah digunakan, cari nama lain!';
    } elseif ($password !== $konfirmasi) {
        $error = 'Konfirmasi password tidak sesuai!';
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $insert = mysqli_query($conn, "INSERT INTO users (username, password, nama_lengkap) VALUES ('$username', '$password_hash', '$nama_lengkap')");
        if ($insert) {
            $sukses = 'Akun Admin berhasil dibuat!';
        } else {
            $error = 'Gagal mendaftar admin.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Daftar Admin Baru - UMKM</title>
</head>
<body class="bg-orange-50 flex items-center justify-center h-screen p-4">
    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-sm border border-orange-100">
        <h2 class="text-2xl font-black text-center text-orange-700 mb-1">Register Admin</h2>
        <p class="text-xs text-gray-400 text-center mb-6">Buat akun pengelola/owner baru</p>
        
        <?php if (!empty($error)): ?><div class="bg-red-100 text-red-700 p-2 rounded text-xs font-bold text-center mb-4">❌ <?= $error ?></div><?php endif; ?>
        <?php if (!empty($sukses)): ?><div class="bg-green-100 text-green-700 p-2 rounded text-xs font-bold text-center mb-4">✓ <?= $sukses ?> <a href="login.php" class="underline">Login Admin</a></div><?php endif; ?>

        <form action="" method="POST" class="space-y-4">
            <input type="text" name="nama_lengkap" required placeholder="Nama Lengkap Owner" class="w-full p-2.5 border rounded-lg text-sm bg-gray-50 focus:outline-orange-500">
            <input type="text" name="username" required placeholder="Username Admin" class="w-full p-2.5 border rounded-lg text-sm bg-gray-50 focus:outline-orange-500">
            <input type="password" name="password" required placeholder="Password" class="w-full p-2.5 border rounded-lg text-sm bg-gray-50 focus:outline-orange-500">
            <input type="password" name="konfirmasi_password" required placeholder="Konfirmasi Password" class="w-full p-2.5 border rounded-lg text-sm bg-gray-50 focus:outline-orange-500">
            <button type="submit" name="register_admin" class="w-full bg-orange-600 text-white p-2.5 rounded-lg text-sm font-bold hover:bg-orange-700 transition">Daftarkan Admin</button>
        </form>
        <div class="text-center mt-4"><a href="login.php" class="text-xs text-orange-600 hover:underline">← Kembali ke Login Admin</a></div>
    </div>
</body>
</html>