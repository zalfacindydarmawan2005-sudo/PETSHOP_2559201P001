<?php
$conn = mysqli_connect("localhost", "root", "", "dbpet_shop_2559201p001");
if (!$conn) { die("Koneksi gagal: " . mysqli_connect_error()); }

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM tbl_hewan_p001 WHERE id_hewan='$id'");
    header("Location: hewan.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $id = $_POST['id_hewan'];
    $id_pemilik = $_POST['id_pemilik'];
    $jenis = $_POST['jenis'];
    $nama = $_POST['nama_hewan'];
    $ras = $_POST['ras'];
    $umur = $_POST['umur'];
    $aksi = $_POST['aksi'];

    if ($aksi == "tambah") {
        mysqli_query($conn, "INSERT INTO tbl_hewan_p001 (id_hewan, id_pemilik, jenis, nama_hewan, ras, umur) VALUES ('$id','$id_pemilik','$jenis','$nama','$ras','$umur')");
    } else {
        mysqli_query($conn, "UPDATE tbl_hewan_p001 SET id_pemilik='$id_pemilik', jenis='$jenis', nama_hewan='$nama', ras='$ras', umur='$umur' WHERE id_hewan='$id'");
    }
    header("Location: hewan.php");
    exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tbl_hewan_p001 WHERE id_hewan='$id'"));
}
$data = mysqli_query($conn, "SELECT * FROM tbl_hewan_p001 ORDER BY id_hewan ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Hewan - PETSHOP SAYA</title>
<style>
    *{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
    body{background:#FFF6EC;color:#4A2C1A}
    a{text-decoration:none}
    header{background:#fff;box-shadow:0 2px 15px rgba(0,0,0,.08);position:sticky;top:0;z-index:10}
    .header-container{max-width:1200px;margin:auto;padding:15px 20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px}
    .logo{font-size:24px;font-weight:900;color:#4A2C1A}
    .logo span{color:#FF7A29}
    nav ul{list-style:none;display:flex;flex-wrap:wrap;gap:15px}
    nav ul li a{color:#4A2C1A;font-weight:700;font-size:14px;padding:6px 8px;border-radius:8px}
    nav ul li a:hover{color:#FF7A29;background:#FFF6EC}
    nav ul li a.active{color:#fff;background:#FF7A29}
    .wrap{max-width:950px;margin:30px auto;background:#fff;border-radius:15px;padding:25px;box-shadow:0 2px 15px rgba(0,0,0,.08)}
    .wrap h2{font-size:22px;margin-bottom:20px}
    .wrap h3{font-size:17px;margin-bottom:12px}
    .wrap h3.judul-tabel{margin-top:25px}
    .form-grid{display:flex;flex-wrap:wrap;gap:15px}
    .form-group{flex:1;min-width:200px}
    .form-group.full{flex-basis:100%}
    label{display:block;font-weight:bold;margin:14px 0 6px;font-size:14px}
    input, select{width:100%;padding:12px;border:2px solid #FFE3C7;border-radius:10px;outline:none;background:#fff;font-size:14px}
    input:focus, select:focus{border-color:#FF7A29}
    .btn-tambah-form{background:#FF7A29;color:#fff;border:none;padding:10px 22px;border-radius:20px;font-weight:bold;cursor:pointer;margin-top:15px;font-size:14px}
    .btn-tambah-form:hover{background:#4A2C1A}
    .btn-batal{background:#eee;color:#4A2C1A;padding:10px 18px;border-radius:20px;font-weight:bold;display:inline-block;margin-left:5px;font-size:14px}
    .table-wrap{overflow-x:auto}
    table{width:100%;border-collapse:collapse;overflow:hidden;border-radius:10px;margin-top:5px;min-width:750px}
    th{background:#FF7A29;color:#fff;padding:12px;text-align:left;font-size:14px}
    th:first-child{border-radius:10px 0 0 0}
    th:last-child{border-radius:0 10px 0 0}
    td{padding:13px 12px;border-bottom:1px solid #FFE3C7;font-size:14px}
    tr:hover td{background:#FFF6EC}
    .btn-kecil{display:inline-block;padding:7px 15px;border-radius:20px;font-size:12px;font-weight:bold;margin-right:5px}
    .edit{background:#FFB26B;color:#4A2C1A}
    .hapus{background:#FFE3C7;color:#B33A00}
    .btn-kembali{display:inline-block;background:#4A2C1A;color:#fff;padding:9px 20px;border-radius:25px;font-weight:bold;font-size:13px;margin-top:20px}
    footer{background:#4A2C1A;color:#fff;text-align:center;padding:30px 20px;margin-top:40px;line-height:2;font-size:14px}
    footer a{color:#FFB26B;font-weight:700;margin:0 8px}
</style>
</head>
<body>

<header>
    <div class="header-container">
        <a href="index.php" class="logo">PETSHOP SAYA<span>.</span></a>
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
                <li><a href="hewan.php" class="active">Data Hewan</a></li>
            </ul>
        </nav>
    </div>
</header>

<div class="wrap">
    <h2>🐶 Data Hewan</h2>

    <h3>+ <?php echo $edit ? "Edit Data Hewan" : "Tambah Data Hewan"; ?></h3>
    <form method="POST">
        <input type="hidden" name="aksi" value="<?php echo $edit ? "edit" : "tambah"; ?>">
        <div class="form-grid">
            <div class="form-group">
                <label>ID Hewan:</label>
                <input type="text" name="id_hewan" maxlength="4" placeholder="Contoh: H01" value="<?php echo $edit ? $edit['id_hewan'] : ""; ?>" <?php echo $edit ? "readonly" : "required"; ?>>
            </div>
            <div class="form-group">
                <label>ID Pemilik:</label>
                <input type="text" name="id_pemilik" maxlength="4" placeholder="Contoh: P01" value="<?php echo $edit ? $edit['id_pemilik'] : ""; ?>" required>
            </div>
            <div class="form-group">
                <label>Jenis:</label>
                <select name="jenis" required>
                    <option value="">-- Pilih Jenis --</option>
                    <option value="anjing" <?php echo ($edit && $edit['jenis']=="anjing") ? "selected" : ""; ?>>Anjing</option>
                    <option value="kucing" <?php echo ($edit && $edit['jenis']=="kucing") ? "selected" : ""; ?>>Kucing</option>
                    <option value="burung" <?php echo ($edit && $edit['jenis']=="burung") ? "selected" : ""; ?>>Burung</option>
                    <option value="kelinci" <?php echo ($edit && $edit['jenis']=="kelinci") ? "selected" : ""; ?>>Kelinci</option>
                </select>
            </div>
            <div class="form-group">
                <label>Nama Hewan:</label>
                <input type="text" name="nama_hewan" placeholder="Contoh: Titut" value="<?php echo $edit ? $edit['nama_hewan'] : ""; ?>" required>
            </div>
            <div class="form-group">
                <label>Ras:</label>
                <input type="text" name="ras" placeholder="Contoh: Husky" value="<?php echo $edit ? $edit['ras'] : ""; ?>" required>
            </div>
            <div class="form-group">
                <label>Umur:</label>
                <input type="number" name="umur" placeholder="Contoh: 6" value="<?php echo $edit ? $edit['umur'] : ""; ?>" required>
            </div>
        </div>
        <button type="submit" name="simpan" class="btn-tambah-form">✓ <?php echo $edit ? "Update" : "Tambah"; ?></button>
        <?php if($edit){ ?><a href="hewan.php" class="btn-batal">Batal</a><?php } ?>
    </form>

    <h3 class="judul-tabel">📋 Daftar Hewan</h3>
    <div class="table-wrap">
    <table>
        <tr>
            <th>ID Hewan</th>
            <th>ID Pemilik</th>
            <th>Jenis</th>
            <th>Nama Hewan</th>
            <th>Ras</th>
            <th>Umur</th>
            <th>Aksi</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($data)){ ?>
        <tr>
            <td><?php echo $row['id_hewan']; ?></td>
            <td><?php echo $row['id_pemilik']; ?></td>
            <td><?php echo $row['jenis']; ?></td>
            <td><?php echo $row['nama_hewan']; ?></td>
            <td><?php echo $row['ras']; ?></td>
            <td><?php echo $row['umur']; ?> tahun</td>
            <td>
                <a class="btn-kecil edit" href="hewan.php?edit=<?php echo $row['id_hewan']; ?>">Edit</a>
                <a class="btn-kecil hapus" href="hewan.php?hapus=<?php echo $row['id_hewan']; ?>" onclick="return confirm('Yakin mau hapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
    </div>

    <a href="index.php" class="btn-kembali">← Kembali ke Dashboard</a>
</div>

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