<?php
include 'config.php';

if (isset($_SESSION['login_pembeli'])) { header("Location: index.php"); exit; }

$error = '';
if (isset($_POST['login'])) {
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM pembeli WHERE email = '$email'");
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['login_pembeli'] = true;
            $_SESSION['pembeli_id']    = $row['id'];
            $_SESSION['pembeli_nama']  = $row['nama_lengkap'];
            header("Location: index.php");
            exit;
        }
    }
    $error = 'Email atau password salah!';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Login Pembeli</title>
</head>
<body class="bg-amber-50 flex items-center justify-center h-screen p-4">
    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-sm border border-amber-100">
        <h2 class="text-2xl font-black text-center text-amber-600 mb-1">Masuk Pembeli</h2>
        <p class="text-xs text-gray-400 text-center mb-6">Silakan masuk untuk mulai berbelanja</p>
        
        <?php if (!empty($error)): ?><div class="bg-red-100 text-red-700 p-2 rounded text-xs font-bold text-center mb-4">❌ <?= $error ?></div><?php endif; ?>

        <form action="" method="POST" class="space-y-4">
            <input type="email" name="email" required placeholder="Email" class="w-full p-2.5 border rounded-lg text-sm bg-gray-50 focus:outline-amber-500">
            <input type="password" name="password" required placeholder="Password" class="w-full p-2.5 border rounded-lg text-sm bg-gray-50 focus:outline-amber-500">
            <button type="submit" name="login" class="w-full bg-amber-600 text-white p-2.5 rounded-lg text-sm font-bold hover:bg-amber-700 transition">Masuk</button>
        </form>
        <p class="text-center text-xs text-gray-500 mt-5">Belum punya akun? <a href="register_pembeli.php" class="text-amber-600 font-bold hover:underline">Daftar sekarang</a></p>
    </div>
</body>
</html>