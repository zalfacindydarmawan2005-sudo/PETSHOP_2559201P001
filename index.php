<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PETSHOP SAYA</title>
<style>
    *{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
    body{background:#FFF6EC;color:#4A2C1A}
    a{text-decoration:none}

    /* HEADER */
    header{background:#fff;box-shadow:0 2px 15px rgba(0,0,0,.08);position:sticky;top:0;z-index:10}
    .header-container{max-width:1200px;margin:auto;padding:15px 20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px}
    .logo{font-size:24px;font-weight:900;color:#4A2C1A}
    .logo span{color:#FF7A29}
    nav ul{list-style:none;display:flex;flex-wrap:wrap;gap:15px}
    nav ul li a{color:#4A2C1A;font-weight:700;font-size:14px}
    nav ul li a:hover{color:#FF7A29}

    /* HERO - FOTO UTAMA */
    #rumah{padding:50px 20px}
    .hero-container{max-width:1100px;margin:auto;display:flex;align-items:center;gap:40px;flex-wrap:wrap}
    .hero-text{flex:1;min-width:280px}
    .hero-text h1{font-size:38px;line-height:1.2;margin-bottom:10px}
    .hero-text h2{font-size:20px;color:#FF7A29;margin-bottom:15px}
    .hero-text p{line-height:1.6;margin-bottom:20px;color:#666}
    .hero-image{flex:1;min-width:280px}
    .hero-image img{width:100%;border-radius:20px;object-fit:cover}
    .btn-hero{display:inline-block;background:#FF7A29;color:#fff;padding:12px 25px;border-radius:30px;font-weight:700;margin-right:10px}
    .btn-hero:hover{background:#4A2C1A}

    /* TENTANG - FOTO PETSHOP */
    #tentang{background:#fff;padding:50px 20px}
    .about-container{max-width:1100px;margin:auto;display:flex;align-items:center;gap:40px;flex-wrap:wrap}
    .about-image,.about-text{flex:1;min-width:280px}
    .about-image img{width:100%;border-radius:20px}
    .about-text h2{color:#FF7A29;margin-bottom:15px;font-size:26px}
    .about-text p{line-height:1.6;margin-bottom:10px;color:#555}

    /* LAYANAN */
    #foto{padding:50px 20px}
    .foto-container{max-width:1100px;margin:auto}
    .foto-header{text-align:center;margin-bottom:30px}
    .foto-header h2{font-size:26px;margin-bottom:10px}
    .foto-header p{color:#666}
    .foto-grid{list-style:none;display:flex;gap:20px;flex-wrap:wrap;justify-content:center}
    .foto-grid li{flex:1;min-width:260px;max-width:340px}
    .foto-card{background:#fff;border:2px solid #FFE3C7;border-radius:20px;overflow:hidden}
    .foto-wrapper img{width:100%;height:230px;object-fit:cover;display:block}
    .foto-card figcaption{padding:20px}
    .foto-card h3{color:#FF7A29;margin-bottom:8px}
    .foto-card p{color:#666;line-height:1.5;font-size:14px}

    /* FOOTER */
    footer{background:#4A2C1A;color:#fff;text-align:center;padding:30px 20px;line-height:2}
    footer a{color:#FFB26B;font-weight:700;margin:0 10px}
    footer a:hover{color:#fff}
</style>
</head>
<body>

    <header>
        <div class="header-container">
            <a href="#rumah" class="logo">PETSHOP SAYA<span>.</span></a>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="pemilik.php">Data Pemilik</a></li>
                    <li><a href="petugas.php">Data Petugas</a></li>
                    <li><a href="penitipan.php">Data Penitipan</a></li>
                    <li><a href="kandang.php">Data Kandang</a></li>
                    <li><a href="pembayaran.php">Data Pembayaran</a></li>
                    <li><a href="layanan.php">Data Layanan</a></li>
                    <li><a href="detail_layanan.php">Data Detail Layanan</a></li>
                    <li><a href="hewan.php">Data Hewan</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <!-- FOTO UTAMA : KUCING PAKE TOPI -->
        <section id="rumah">
            <div class="hero-container">
                <div class="hero-text">
                    <h1>Selamat datang di petshop kami</h1>
                    <h2>Tempat terbaik untuk merawat dan menyayangi hewan kesayangan anda.</h2>
                    <p>Kami hadir untuk memberikan berbagai kebutuhan hewan peliharaan, mulai dari produk pilihan, layanan perawatan, hingga informasi menarik seputar dunia hewan. Temukan berbagai layanan terbaik yang kami sediakan untuk sahabat berbulu anda.</p>
                    <a href="#tentang" class="btn-hero">Profile</a>
                    <a href="#foto" class="btn-hero">Galeri</a>
                </div>
                <div class="hero-image">
                    <img src="asset/gambar/hero.jpg" alt="Foto Utama - Kucing Pakai Topi">
                </div>
            </div>
        </section>

        <!-- FOTO PETSHOP : KUCING MASUK KARUNG -->
        <section id="tentang">
           <div class="about-container">
                <div class="about-image">
                    <img src="asset/gambar/petshop.jpg" alt="Foto Petshop - Kucing Masuk Karung">
                </div>
                <div class="about-text">
                    <h2>MENGENAL PETSHOP KAMI</h2>
                    <p>Petshop kami menyediakan berbagai kebutuhan hewan peliharaan, mulai dari makanan, perlengkapan, hingga perawatan untuk menjaga kesehatan dan kenyamanan hewan.</p>
                    <p>Kami berusaha menjadi tempat pilihan bagi para pecinta hewan dengan menghadirkan produk berkualitas dan pelayanan yang ramah. ✨</p>
                </div>
            </div>
        </section>

        <!-- LAYANAN -->
       <section id="foto">
            <div class="foto-container">
                <div class="foto-header">
                    <h2>Layanan Terbaik Untuk Hewan</h2>
                    <p>Kami menyediakan berbagai pilihan perawatan untuk menjaga kesehatan, kebersihan dan kebutuhan hewan peliharaan anda.</p>
                </div>
                
                <ul class="foto-grid">
                    <li>
                        <figure class="foto-card">
                            <div class="foto-wrapper">
                                <img src="asset/gambar/grooming.jpg" alt="Perawatan Bulu">
                            </div>
                            <figcaption>
                                <h3>1. Perawatan Bulu</h3>
                                <p>Layanan membersihkan dan merapikan bulu hewan agar tetap bersih, sehat, dan nyaman.</p>
                            </figcaption>
                        </figure>
                    </li>
                    <li>
                        <figure class="foto-card">
                            <div class="foto-wrapper">
                                <!-- FOTO MANDI : KUCING LAGI DISISIR / MANDI -->
                                <img src="asset/gambar/mandi.jpg" alt="Mandi">
                            </div>
                            <figcaption>
                                <h3>2. Mandi</h3>  
                                <p>Perawatan mandi untuk membantu menjaga kebersihan tubuh hewan peliharaan.</p>
                            </figcaption>                    
                        </figure>
                    </li>
                    <li>
                        <figure class="foto-card">
                            <div class="foto-wrapper">
                                <!-- FOTO VITAMIN : CANVIT -->
                                <img src="asset/gambar/vitamin.jpg" alt="Nutrisi dan Vitamin">
                            </div>
                            <figcaption>
                                <h3>3. Nutrisi dan Vitamin</h3>
                                <p>Menyediakan kebutuhan vitamin dan nutrisi untuk membantu menjaga kesehatan hewan kesayangan.</p>
                            </figcaption>
                        </figure>
                    </li>
                </ul>
            </div>
        </section>
    </main>

    <footer>
        <p>2026 PETSHOP SAYA. All rights reserved.</p>
        <p>
            <a href="https://www.instagram.com/fitriarviana__" target="_blank" rel="noopener">📸 Instagram</a>
            <a href="https://www.tiktok.com/@perikecill_01" target="_blank" rel="noopener">🎵 TikTok</a>
        </p>
        <p>Contact: <a href="mailto:2559201025@umko.ac.id">2559201025@umko.ac.id</a></p>
     </footer>
</body>
</html>