<?php
include 'config.php';

$kategori_filter = isset($_GET['kategori']) ? intval($_GET['kategori']) : 0;

if ($kategori_filter > 0) {
    $query_produk = "SELECT p.*, k.nama_kategori FROM produk p JOIN kategori k ON p.id_kategori = k.id WHERE p.id_kategori = $kategori_filter ORDER BY p.id DESC";
} else {
    $query_produk = "SELECT p.*, k.nama_kategori FROM produk p LEFT JOIN kategori k ON p.id_kategori = k.id ORDER BY p.id DESC";
}
$ambil_produk = mysqli_query($conn, $query_produk);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dapur UMKM - Fullscreen Culinary Gallery</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav>
        <h1>DAPUR <span>UMKM</span></h1>
        <div class="nav-menu">
            <?php if (isset($_SESSION['login_pembeli'])): ?>
                <span>Pelanggan: <?= htmlspecialchars($_SESSION['pembeli_nama']) ?></span>
                <a href="logout.php" style="color: #EF4444;">Logout</a>
            <?php else: ?>
                <a href="login_pembeli.php">Login Pembeli</a>
                <a href="register_pembeli.php" style="color: #ffffff; border: 1px solid rgba(255,255,255,0.2); padding: 8px 16px; border-radius: 8px;">Daftar Akun</a>
            <?php endif; ?>
            <a href="login.php">Owner Portal →</a>
        </div>
    </nav>

    <div class="hero-zone">
        
        <div class="hero-left">
            <h2>Cita Rasa Nusantara, <br><span>Kualitas Bintang Lima.</span></h2>
            <p>Kami menghadirkan kelezatan kuliner tradisional Indonesia yang diproses secara higienis, fresh setiap hari, dan siap diantarkan langsung ke meja makan Anda.</p>
            
            <a href="#menu-utama" class="btn-pilih-makanan">
                🍽️ Pilih Makanan Sekarang
            </a>
        </div>

        <div class="hero-right">
            <div class="hero-image-wrapper" style="background-image: url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1200&q=80');">
            </div>
        </div>

    </div>

    <div class="folupi-section">
        <div class="folupi-container">
            <span class="folupi-tag">Our Philosophy</span>
            <h2>Mengenal Lebih Dekat <span>Dapur UMKM</span></h2>
            <p class="folupi-desc">Lebih dari sekadar pengisi perut, setiap hidangan yang kami racik membawa misi untuk melestarikan resep warisan leluhur sekaligus menggerakkan roda ekonomi kreatif lokal.</p>
            
            <div class="folupi-grid">
                <div class="folupi-card">
                    <div class="folupi-icon">🌿</div>
                    <h4>Bahan Alami Pilihan</h4>
                    <p>100% menggunakan rempah-rempah asli Indonesia tanpa pengawet buatan.</p>
                </div>
                <div class="folupi-card">
                    <div class="folupi-icon">✨</div>
                    <h4>Higienitas Terjamin</h4>
                    <p>Standar dapur bersih menjadi prioritas utama demi kesehatan keluarga Anda.</p>
                </div>
                <div class="folupi-card">
                    <div class="folupi-icon">🤝</div>
                    <h4>Dukung Komunitas</h4>
                    <p>Setiap pesanan Anda membantu memberdayakan petani dan UMKM lokal.</p>
                </div>
            </div>
        </div>
    </div>

    <main id="menu-utama">
        
        <div class="kategori-section-bawah">
            <h3 class="section-title">Eksplorasi Menu Kuliner</h3>
            <div class="kategori-container">
                <a href="index.php#menu-utama" class="btn-kategori <?= $kategori_filter == 0 ? 'aktif' : '' ?>">
                    🍽️ Semua Hidangan
                </a>
                
                <?php 
                $kat_list = mysqli_query($conn, "SELECT * FROM kategori");
                while($k = mysqli_fetch_assoc($kat_list)):
                ?>
                    <a href="index.php?kategori=<?= $k['id'] ?>#menu-utama" class="btn-kategori <?= $kategori_filter == $k['id'] ? 'aktif' : '' ?>">
                        🍲 <?= htmlspecialchars($k['nama_kategori']) ?>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>
        
        <section style="margin-top: 40px;">
            <?php if(mysqli_num_rows($ambil_produk) == 0): ?>
                <div style="text-align: center; padding: 100px 20px; color: #64748B;">
                    <h4 style="font-size: 20px; color: #94A3B8; margin-bottom: 8px; font-weight: 700;">Menu Tidak Ditemukan</h4>
                    <p style="font-size: 14px;">Maaf, belum ada hidangan aktif di dalam kategori pilihan Anda saat ini.</p>
                </div>
            <?php else: ?>
                <div class="grid-produk">
                    <?php while($p = mysqli_fetch_assoc($ambil_produk)): 
                        $pembeli_gambar = ($p['gambar'] == 'default_makanan.jpg' || !file_exists('img/'.$p['gambar'])) ? 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80' : 'img/'.$p['gambar'];
                    ?>
                        <div class="card">
                            <div>
                                <div class="card-img-frame">
                                    <img src="<?= $pembeli_gambar ?>" alt="<?= htmlspecialchars($p['nama_produk']) ?>">
                                    <span class="badge-stok <?= $p['status_stok'] == 'tersedia' ? 'tersedia' : 'habis' ?>">
                                        <?= $p['status_stok'] == 'tersedia' ? '✓ Tersedia' : '📋 Habis' ?>
                                    </span>
                                </div>
                                
                                <div class="card-body">
                                    <span class="card-kategori"><?= htmlspecialchars($p['nama_kategori'] ?? 'Umum') ?></span>
                                    <h4><?= htmlspecialchars($p['nama_produk']) ?></h4>
                                    <p><?= htmlspecialchars($p['deskripsi']) ?></p>
                                </div>
                            </div>

                            <div class="card-footer">
                                <div class="harga-box">
                                    <span>Harga Jual</span>
                                    <strong>Rp <?= number_format($p['harga'], 0, ',', '.') ?></strong>
                                </div>
                                
                                <?php if (!isset($_SESSION['login_pembeli'])): ?>
                                    <a href="login_pembeli.php" class="btn-order" style="background: #475569; border-color: #475569; color: #ffffff;">Mulai Order</a>
                                <?php else: ?>
                                    <a href="proses_pesan.php?id_produk=<?= $p['id'] ?>" class="btn-order <?= $p['status_stok'] == 'habis' ? 'disabled' : '' ?>">
                                        Order via WA
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <p><strong>🍱 DAPUR UMKM KULINER TRADISIONAL</strong></p>
        <p style="margin-top: 8px; font-size: 12px; color: #475569;">&copy; 2026 Dapur UMKM Platform Ecosystem. All Rights Reserved.</p>
    </footer>

</body>
</html>