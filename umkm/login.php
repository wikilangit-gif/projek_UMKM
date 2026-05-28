<?php
include 'config.php';

if (isset($_SESSION['login_admin'])) { header("Location: admin.php"); exit; }

$error = '';
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['login_admin'] = true;
            $_SESSION['admin_id']    = $row['id'];
            $_SESSION['admin_nama']  = $row['nama_lengkap'];
            header("Location: admin.php");
            exit;
        }
    }
    $error = 'Username atau password salah!';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Login Owner UMKM</title>
</head>
<body class="bg-amber-50 flex items-center justify-center h-screen p-4">
    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-sm border border-amber-100">
        <h2 class="text-2xl font-black text-center text-amber-700 mb-1">Owner Login</h2>
        <p class="text-xs text-gray-400 text-center mb-6">Panel khusus pengelola data menu makanan</p>
        
        <?php if (!empty($error)): ?><div class="bg-red-100 text-red-700 p-2 rounded text-xs font-bold text-center mb-4">❌ <?= $error ?></div><?php endif; ?>

        <form action="" method="POST" class="space-y-4">
            <input type="text" name="username" required placeholder="Username" class="w-full p-2.5 border rounded-lg text-sm bg-gray-50 focus:outline-amber-500">
            <input type="password" name="password" required placeholder="Password" class="w-full p-2.5 border rounded-lg text-sm bg-gray-50 focus:outline-amber-500">
            <button type="submit" name="login" class="w-full bg-amber-700 text-white p-2.5 rounded-lg text-sm font-bold hover:bg-amber-800 transition">Masuk Admin</button>
        </form>
        <div class="text-center mt-4"><a href="index.php" class="text-xs text-amber-600 hover:underline">← Kembali ke Toko</a></div>
    </div>
</body>
</html>