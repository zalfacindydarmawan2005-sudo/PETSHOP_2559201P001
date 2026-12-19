<?php
// KONEKSI
$conn = mysqli_connect("localhost", "root", "", "dbpet_shop_2559201p001");
if (!$conn) { die("Koneksi gagal: " . mysqli_connect_error()); }

// HAPUS
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM tbl_pemilik_p001 WHERE id_pemilik='$id'");
    header("Location: pemilik.php");
    exit;
}

// SIMPAN
if (isset($_POST['simpan'])) {
    $id = $_POST['id_pemilik'];
    $nama = $_POST['nama_pemilik'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];
    $aksi = $_POST['aksi'];

    if ($aksi == "tambah") {
        mysqli_query($conn, "INSERT INTO tbl_pemilik_p001 VALUES ('$id','$nama','$no_hp','$alamat')");
    } else {
        mysqli_query($conn, "UPDATE tbl_pemilik_p001 SET nama_pemilik='$nama', no_hp='$no_hp', alamat='$alamat' WHERE id_pemilik='$id'");
    }
    header("Location: pemilik.php");
    exit;
}

// EDIT
$edit = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tbl_pemilik_p001 WHERE id_pemilik='$id'"));
}

$data = mysqli_query($conn, "SELECT * FROM tbl_pemilik_p001 ORDER BY id_pemilik ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Pemilik Hewan - PETSHOP SAYA</title>
<style>
    *{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
    body{background:#FFF6EC;color:#4A2C1A}
    a{text-decoration:none}

    /* HEADER ATAS - TADI BIRU, UDAH DIGANTI JADI PUTIH KAYA INDEX */
    header{background:#fff;box-shadow:0 2px 15px rgba(0,0,0,.08);position:sticky;top:0;z-index:10}
    .header-container{max-width:1200px;margin:auto;padding:15px 20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px}
    .logo{font-size:24px;font-weight:900;color:#4A2C1A}
    .logo span{color:#FF7A29}
    nav ul{list-style:none;display:flex;flex-wrap:wrap;gap:15px}
    nav ul li a{color:#4A2C1A;font-weight:700;font-size:14px;padding:6px 8px;border-radius:8px}
    nav ul li a:hover{color:#FF7A29;background:#FFF6EC}
    nav ul li a.active{color:#fff;background:#FF7A29}

    /* KOTAK UTAMA */
    .wrap{max-width:900px;margin:30px auto;background:#fff;border-radius:15px;padding:25px;box-shadow:0 2px 15px rgba(0,0,0,.08)}
    .wrap h2{font-size:22px;margin-bottom:20px}
    .wrap h3{font-size:17px;margin-bottom:12px}
    .wrap h3.judul-tabel{margin-top:25px}

    /* FORM - SAMA KAYA FOTO */
    label{display:block;font-weight:bold;margin:14px 0 6px;font-size:14px}
    input, textarea{width:100%;padding:12px;border:2px solid #FFE3C7;border-radius:10px;outline:none;background:#fff;font-size:14px}
    input:focus, textarea:focus{border-color:#FF7A29}
    input::placeholder, textarea::placeholder{color:#bbb}
    .btn-tambah-form{background:#FF7A29;color:#fff;border:none;padding:10px 22px;border-radius:20px;font-weight:bold;cursor:pointer;margin-top:15px;font-size:14px}
    .btn-tambah-form:hover{background:#4A2C1A}
    .btn-batal{background:#eee;color:#4A2C1A;padding:10px 18px;border-radius:20px;font-weight:bold;display:inline-block;margin-left:5px;font-size:14px}

    /* TABEL - HEADERNYA TADI BIRU, UDAH DIGANTI OREN KAYA INDEX */
    table{width:100%;border-collapse:collapse;overflow:hidden;border-radius:10px;margin-top:5px}
    th{background:#FF7A29;color:#fff;padding:12px;text-align:left;font-size:14px}
    th:first-child{border-radius:10px 0 0 0}
    th:last-child{border-radius:0 10px 0 0}
    td{padding:13px 12px;border-bottom:1px solid #FFE3C7;font-size:14px;vertical-align:top}
    tr:hover td{background:#FFF6EC}
    .btn-kecil{display:inline-block;padding:7px 15px;border-radius:20px;font-size:12px;font-weight:bold;margin-right:5px}
    .edit{background:#FFB26B;color:#4A2C1A}
    .hapus{background:#FFE3C7;color:#B33A00}

    /* TOMBOL KEMBALI - TADI BIRU TUA, UDAH DIGANTI COKLAT KAYA INDEX */
    .btn-kembali{display:inline-block;background:#4A2C1A;color:#fff;padding:9px 20px;border-radius:25px;font-weight:bold;font-size:13px;margin-top:20px}

    /* FOOTER - TADI BIRU, UDAH DIGANTI COKLAT KAYA INDEX */
    footer{background:#4A2C1A;color:#fff;text-align:center;padding:30px 20px;margin-top:40px;line-height:2;font-size:14px}
    footer a{color:#FFB26B;font-weight:700;margin:0 8px}
    footer a:hover{color:#fff}
</style>
</head>
<body>

<!-- HEADER -->
<header>
    <div class="header-container">
        <a href="index.php" class="logo">PETSHOP SAYA<span>.</span></a>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="pemilik.php" class="active">Data Pemilik</a></li>
                <li><a href="petugas.php">Data Petugas</a></li>
                <li><a href="penitipan.php">Data Penitipan</a></li>
                <li><a href="kandang_hewan.php">Data Kandang Hewan</a></li>
                <li><a href="pembayaran.php">Data Pembayaran</a></li>
                <li><a href="layanan.php">Data Layanan</a></li>
                <li><a href="detail_layanan.php">Data Detail Layanan</a></li>
                <li><a href="hewan.php">Data Hewan</a></li>
            </ul>
        </nav>
    </div>
</header>

<!-- ISI - PERSIS KAYA FOTO KAMU -->
<div class="wrap">
    <h2>👤 Data Pemilik Hewan</h2>

    <!-- FORM TAMBAH / EDIT -->
    <h3>+ <?php echo $edit ? "Edit Data Pemilik" : "Tambah Data Pemilik"; ?></h3>
    <form method="POST">
        <input type="hidden" name="aksi" value="<?php echo $edit ? "edit" : "tambah"; ?>">

        <label>ID Pemilik:</label>
        <input type="text" name="id_pemilik" maxlength="4" placeholder="Contoh: P01" value="<?php echo $edit ? $edit['id_pemilik'] : ""; ?>" <?php echo $edit ? "readonly" : "required"; ?>>

        <label>Nama Pemilik:</label>
        <input type="text" name="nama_pemilik" maxlength="25" placeholder="Masukkan Nama Pemilik" value="<?php echo $edit ? $edit['nama_pemilik'] : ""; ?>" required>

        <label>Alamat:</label>
        <input type="text" name="alamat" placeholder="Masukkan Alamat" value="<?php echo $edit ? $edit['alamat'] : ""; ?>" required>

        <label>No HP:</label>
        <input type="text" name="no_hp" maxlength="13" placeholder="Contoh: 081234567890" value="<?php echo $edit ? $edit['no_hp'] : ""; ?>" required>

        <button type="submit" name="simpan" class="btn-tambah-form">✓ <?php echo $edit ? "Update" : "Tambah"; ?></button>
        <?php if($edit){ ?><a href="pemilik.php" class="btn-batal">Batal</a><?php } ?>
    </form>

    <!-- TABEL DAFTAR -->
    <h3 class="judul-tabel">📋 Daftar Pemilik Hewan</h3>
    <table>
        <tr>
            <th>ID Pemilik</th>
            <th>Nama Pemilik</th>
            <th>Alamat</th>
            <th>No HP</th>
            <th>Aksi</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($data)){ ?>
        <tr>
            <td><?php echo $row['id_pemilik']; ?></td>
            <td><?php echo $row['nama_pemilik']; ?></td>
            <td><?php echo $row['alamat']; ?></td>
            <td><?php echo $row['no_hp']; ?></td>
            <td>
                <a class="btn-kecil edit" href="pemilik.php?edit=<?php echo $row['id_pemilik']; ?>">Edit</a>
                <a class="btn-kecil hapus" href="pemilik.php?hapus=<?php echo $row['id_pemilik']; ?>" onclick="return confirm('Yakin mau hapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <a href="index.php" class="btn-kembali">← Kembali ke Dashboard</a>
</div>

<!-- FOOTER -->
<footer>
    <p>© 2026 My Website. All rights reserved.</p>
    <p>
        <a href="https://www.instagram.com/fitriarviana__" target="_blank">Instagram</a>
        <a href="https://www.tiktok.com/@perikecill_01" target="_blank">Tiktok</a>
        <a href="https://www.youtube.com" target="_blank">youtube</a>
    </p>
    <p>Contact: <a href="mailto:2559201025@umko.ac.id">2559201025@umko.ac.id</a></p>
</footer>

</body>
</html>