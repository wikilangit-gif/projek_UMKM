<?php
include 'config.php';

// Pastikan yang mengakses halaman ini adalah admin yang sudah login
if (!isset($_SESSION['login_admin'])) { 
    header("Location: login.php"); 
    exit; 
}

$nama_admin = $_SESSION['admin_nama'];
$error = '';

// ==========================================
// PROSES 1: TAMBAH MENU MAKANAN BARU + UPLOAD FOTO
// ==========================================
if (isset($_POST['tambah_produk'])) {
    $nama_produk = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $id_kategori = intval($_POST['id_kategori']);
    $harga       = intval($_POST['harga']);
    $deskripsi   = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    $nama_gambar   = $_FILES['gambar']['name'];
    $ukuran_gambar = $_FILES['gambar']['size'];
    $tmp_gambar    = $_FILES['gambar']['tmp_name'];
    
    if(!empty($nama_gambar)){
        $ekstensi_boleh = array('png','jpg','jpeg');
        $x = explode('.', $nama_gambar);
        $ekstensi = strtolower(end($x));
        
        // Acak nama gambar agar tidak bentrok di folder img/
        $nama_gambar_baru = bin2hex(random_bytes(8)) . '.' . $ekstensi;

        if(in_array($ekstensi, $ekstensi_boleh) === true){
            if($ukuran_gambar < 2000000){ // Maksimal 2MB
                move_uploaded_file($tmp_gambar, 'img/'.$nama_gambar_baru);
                mysqli_query($conn, "INSERT INTO produk (nama_produk, id_kategori, harga, deskripsi, gambar, status_stok) VALUES ('$nama_produk', '$id_kategori', '$harga', '$deskripsi', '$nama_gambar_baru', 'tersedia')");
                header("Location: admin.php?status=sukses"); 
                exit;
            } else { 
                $error = 'Ukuran gambar terlalu besar! Maksimal 2MB.'; 
            }
        } else { 
            $error = 'Ekstensi file harus JPG, JPEG, atau PNG!'; 
        }
    } else {
        // Jika tidak upload gambar, otomatis pakai default
        mysqli_query($conn, "INSERT INTO produk (nama_produk, id_kategori, harga, deskripsi, status_stok) VALUES ('$nama_produk', '$id_kategori', '$harga', '$deskripsi', 'default_makanan.jpg', 'tersedia')");
        header("Location: admin.php?status=sukses"); 
        exit;
    }
}

// ==========================================
// PROSES 2: MENGUBAH STATUS STOK (ADA / HABIS)
// ==========================================
if (isset($_GET['toggle_id'])) {
    $id_target = intval($_GET['toggle_id']);
    $stok_sekarang = $_GET['current_stok'];
    $stok_baru = ($stok_sekarang == 'tersedia') ? 'habis' : 'tersedia';
    mysqli_query($conn, "UPDATE produk SET status_stok = '$stok_baru' WHERE id = $id_target");
    header("Location: admin.php"); 
    exit;
}

// ==========================================
// PROSES 3: MENGHAPUS MENU MAKANAN
// ==========================================
if (isset($_GET['hapus_id'])) {
    $id_hapus = intval($_GET['hapus_id']);
    $cari_gbr = mysqli_query($conn, "SELECT gambar FROM produk WHERE id = $id_hapus");
    $g = mysqli_fetch_assoc($cari_gbr);
    
    // Hapus file gambar asli di folder lokal agar hdd tidak penuh
    if($g['gambar'] != 'default_makanan.jpg' && file_exists('img/'.$g['gambar'])){ 
        unlink('img/'.$g['gambar']); 
    }
    
    mysqli_query($conn, "DELETE FROM produk WHERE id = $id_hapus");
    header("Location: admin.php"); 
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Admin Dashboard - Owner Panel</title>
</head>
<body class="bg-gray-100 text-gray-800">

    <nav class="bg-amber-700 p-4 text-white flex justify-between items-center shadow-md">
        <h1 class="text-lg font-black">🍱 UMKM CMS (OWNER)</h1>
        <div class="text-xs flex items-center gap-4">
            <span>Welcome, <strong><?= htmlspecialchars($nama_admin) ?></strong></span>
            <a href="logout.php" class="bg-red-500 px-3 py-1 rounded font-bold hover:bg-red-600 transition">Logout</a>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <div class="bg-white p-5 rounded-2xl shadow-sm border space-y-4 h-fit">
            <h2 class="text-base font-bold text-gray-700 border-b pb-2">➕ Input Menu Makanan</h2>
            <?php if(!empty($error)): ?><div class="bg-red-100 text-red-700 p-2 rounded text-xs font-bold text-center">❌ <?= $error ?></div><?php endif; ?>
            <?php if(isset($_GET['status'])): ?><div class="bg-green-100 text-green-700 p-2 rounded text-xs font-bold text-center">✓ Berhasil dipublikasikan!</div><?php endif; ?>
            
            <form action="" method="POST" enctype="multipart/form-data" class="space-y-3">
                <input type="text" name="nama_produk" required placeholder="Nama Makanan" class="w-full p-2 border rounded-lg text-xs focus:outline-amber-500">
                <select name="id_kategori" required class="w-full p-2 border rounded-lg text-xs bg-white focus:outline-amber-500">
                    <option value="">-- Pilih Kategori --</option>
                    <?php 
                    $k_drop = mysqli_query($conn, "SELECT * FROM kategori"); 
                    while($kd = mysqli_fetch_assoc($k_drop)) {
                        echo "<option value='{$kd['id']}'>{$kd['nama_kategori']}</option>"; 
                    }
                    ?>
                </select>
                <input type="number" name="harga" required placeholder="Harga Jual (Rp)" class="w-full p-2 border rounded-lg text-xs focus:outline-amber-500">
                <textarea name="deskripsi" required placeholder="Deskripsi Jalur Rasa..." class="w-full p-2 border rounded-lg text-xs h-20 focus:outline-amber-500"></textarea>
                <div>
                    <label class="text-[10px] font-bold text-gray-400 block mb-1">FOTO MASAKAN (JPG/PNG)</label>
                    <input type="file" name="gambar" class="text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:bg-amber-50 file:text-amber-700 font-semibold">
                </div>
                <button type="submit" name="tambah_produk" class="w-full bg-amber-600 text-white p-2 rounded-lg text-xs font-bold hover:bg-amber-700 transition">Publish Menu</button>
            </form>
        </div>

        <div class="md:col-span-2 bg-white p-5 rounded-2xl shadow-sm border">
            <div class="flex justify-between items-center border-b pb-2 mb-4">
                <h2 class="text-base font-bold text-gray-700">📋 Daftar Menu Aktif</h2>
                <a href="index.php" target="_blank" class="text-xs text-amber-600 font-bold hover:underline">Lihat Live Toko →</a>
            </div>
            <div class="overflow-x-auto rounded-lg border">
                <table class="w-full text-xs text-left bg-white">
                    <thead class="text-gray-700 bg-gray-50 border-b">
                        <tr>
                            <th class="px-4 py-3">Menu</th>
                            <th class="px-4 py-3">Harga</th>
                            <th class="px-4 py-3 text-center">Stok</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y text-gray-700">
                        <?php 
                        $admin_prod = mysqli_query($conn, "SELECT p.*, k.nama_kategori FROM produk p LEFT JOIN kategori k ON p.id_kategori = k.id ORDER BY p.id DESC");
                        while($ap = mysqli_fetch_assoc($admin_prod)):
                            $gambar_src = ($ap['gambar'] == 'default_makanan.jpg' || !file_exists('img/'.$ap['gambar'])) ? 'https://placehold.co/150x150?text=Food' : 'img/'.$ap['gambar'];
                        ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 flex items-center gap-3">
                                    <img src="<?= $gambar_src ?>" class="w-10 h-10 object-cover rounded-lg border bg-amber-50" alt="img">
                                    <div>
                                        <span class="font-bold text-gray-800 block"><?= htmlspecialchars($ap['nama_produk']) ?></span>
                                        <span class="text-[10px] text-gray-400 uppercase"><?= htmlspecialchars($ap['nama_kategori'] ?? 'Umum') ?></span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 font-semibold text-amber-700">Rp <?= number_format($ap['harga'], 0, ',', '.') ?></td>
                                <td class="px-4 py-3 text-center">
                                    <a href="admin.php?toggle_id=<?= $ap['id'] ?>&current_stok=<?= $ap['status_stok'] ?>" class="font-bold px-2 py-1 rounded border text-[11px] transition <?= $ap['status_stok'] == 'tersedia' ? 'bg-green-50 text-green-700 border-green-200 hover:bg-green-100' : 'bg-red-50 text-red-600 border-red-200 hover:bg-red-100' ?>">
                                        <?= $ap['status_stok'] == 'tersedia' ? '✓ Ada' : '❌ Habis' ?>
                                    </a>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <a href="admin.php?hapus_id=<?= $ap['id'] ?>" onclick="return confirm('Hapus menu dari aplikasi?')" class="text-red-500 font-bold hover:underline">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-6 pb-12">
        <div class="bg-white p-5 rounded-2xl shadow-sm border">
            <h2 class="text-base font-bold text-gray-700 border-b pb-3 mb-4">📈 Log Riwayat Klik Pesanan (WhatsApp Incoming)</h2>
            <div class="overflow-x-auto rounded-lg border">
                <table class="w-full text-xs text-left bg-white">
                    <thead class="bg-gray-800 text-white uppercase tracking-wider text-[10px]">
                        <tr>
                            <th class="px-4 py-3">Waktu Transaksi</th>
                            <th class="px-4 py-3">Nama Pembeli</th>
                            <th class="px-4 py-3">Menu Yang Dipesan</th>
                            <th class="px-4 py-3 text-right">Total Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y text-gray-700">
                        <?php 
                        // Mengambil seluruh riwayat pesanan langsung dari tabel induk pesanan
                        $query_pesanan = mysqli_query($conn, "SELECT * FROM pesanan ORDER BY id DESC");
                        
                        if(mysqli_num_rows($query_pesanan) == 0):
                        ?>
                            <tr><td colspan="4" class="text-center py-8 text-gray-400 italic">Belum ada aktivitas pembeli yang melakukan klik order ke WhatsApp.</td></tr>
                        <?php 
                        else:
                            while($row_p = mysqli_fetch_assoc($query_pesanan)):
                                
                                // Ambil ID pembeli yang tersimpan di baris pesanan tersebut
                                $id_pembeli_target = $row_p['id_pembeli'];
                                
                                // Cari namanya ke tabel pembeli secara aman menggunakan logika fleksibel
                                // KODE PERBAIKAN (Hanya menembak kolom 'id' yang pasti ada):
                                $cari_pembeli = mysqli_query($conn, "SELECT nama_lengkap FROM pembeli WHERE id = $id_pembeli_target LIMIT 1");
                                
                                if($cari_pembeli && mysqli_num_rows($cari_pembeli) > 0) {
                                    $data_pembeli = mysqli_fetch_assoc($cari_pembeli);
                                    $nama_pembeli_tampil = $data_pembeli['nama_lengkap'];
                                } else {
                                    // Fallback jika id pembeli tidak sinkron/tidak ketemu di DB
                                    $nama_pembeli_tampil = "Pelanggan Aktif (ID: " . $id_pembeli_target . ")";
                                }
                        ?>
                            <tr class="hover:bg-amber-50/40">
                                <td class="px-4 py-3 text-gray-500 font-mono"><?= $row_p['waktu_pesan'] ?></td>
                                <td class="px-4 py-3 font-bold text-gray-900">
                                    <?= htmlspecialchars($nama_pembeli_tampil) ?>
                                </td>
                                <td class="px-4 py-3 font-medium text-gray-800">
                                    <?= htmlspecialchars($row_p['nama_produk_tercatat']) ?> 
                                    <span class="text-gray-400 text-[11px]">(x<?= $row_p['jumlah'] ?>)</span>
                                </td>
                                <td class="px-4 py-3 text-right font-black text-emerald-700">
                                    Rp <?= number_format($row_p['total_harga'], 0, ',', '.') ?>
                                </td>
                            </tr>
                        <?php 
                            endwhile;
                        endif; 
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>