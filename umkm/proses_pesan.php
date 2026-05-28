<?php
include 'config.php';

// Pastikan pembeli sudah login
if (!isset($_SESSION['login_pembeli'])) {
    header("Location: login_pembeli.php");
    exit;
}

$id_produk = isset($_GET['id_produk']) ? intval($_GET['id_produk']) : 0;

if ($id_produk > 0) {
    // Ambil ID Pembeli dari session (fleksibel sesuai key session Anda)
    $id_pembeli = $_SESSION['pembeli_id'] ?? $_SESSION['id_pembeli'] ?? $_SESSION['id'] ?? 1; 
    $nama_pembeli = $_SESSION['pembeli_nama'] ?? 'Pelanggan';
    
    // Ambil detail produk masakan
    $query_produk = mysqli_query($conn, "SELECT * FROM produk WHERE id = $id_produk");
    if (mysqli_num_rows($query_produk) > 0) {
        $produk = mysqli_fetch_assoc($query_produk);
        $nama_produk = mysqli_real_escape_string($conn, $produk['nama_produk']);
        $harga = intval($produk['harga']);
        
        // 1. Eksekusi simpan data pesanan ke database
        $query_insert = "INSERT INTO pesanan (id_pembeli, id_produk, nama_produk_tercatat, harga_satuan, jumlah, total_harga) 
                         VALUES ($id_pembeli, $id_produk, '$nama_produk', $harga, 1, $harga)";
                         
        mysqli_query($conn, $query_insert);
        
        // 2. Susun template pesan teks WhatsApp agar rapi
        $pesan_wa = "Halo Dapur UMKM, Saya *" . $nama_pembeli . "* ingin memesan hidangan:\n\n";
        $pesan_wa .= "🍱 *Menu:* " . $produk['nama_produk'] . "\n";
        $pesan_wa .= "💰 *Harga:* Rp " . number_format($harga, 0, ',', '.') . "\n\n";
        $pesan_wa .= "Mohon diproses ya, terima kasih!";
        
        // 3. Alihkan halaman langsung menuju WhatsApp milik Owner
        header("Location: https://wa.me/+6285691122841?text=" . urlencode($pesan_wa));
        exit;
    }
}

// Jika ada kecacatan data, kembalikan ke etalase utama
header("Location: index.php");
exit;
?>