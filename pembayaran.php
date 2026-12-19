<?php
$conn = mysqli_connect("localhost", "root", "", "dbpet_shop_2559201p001");
if (!$conn) { die("Koneksi gagal: " . mysqli_connect_error()); }

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM tbl_pembayaran_p001 WHERE id_pembayaran='$id'");
    header("Location: pembayaran.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $id = $_POST['id_pembayaran'];
    $id_penitipan = $_POST['id_penitipan'];
    $tgl_bayar = $_POST['tgl_bayar'];
    $metode = $_POST['metode'];
    $status = $_POST['status_bayar'];
    $aksi = $_POST['aksi'];

    if ($aksi == "tambah") {
        mysqli_query($conn, "INSERT INTO tbl_pembayaran_p001 VALUES ('$id','$id_penitipan','$tgl_bayar','$metode','$status')");
    } else {
        mysqli_query($conn, "UPDATE tbl_pembayaran_p001 SET id_penitipan='$id_penitipan', tgl_bayar='$tgl_bayar', metode='$metode', status_bayar='$status' WHERE id_pembayaran='$id'");
    }
    header("Location: pembayaran.php");
    exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tbl_pembayaran_p001 WHERE id_pembayaran='$id'"));
}
$data = mysqli_query($conn, "SELECT * FROM tbl_pembayaran_p001 ORDER BY id_pembayaran ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Pembayaran - PETSHOP SAYA</title>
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
    input::placeholder{color:#bbb}
    .btn-tambah-form{background:#FF7A29;color:#fff;border:none;padding:10px 22px;border-radius:20px;font-weight:bold;cursor:pointer;margin-top:15px;font-size:14px}
    .btn-tambah-form:hover{background:#4A2C1A}
    .btn-batal{background:#eee;color:#4A2C1A;padding:10px 18px;border-radius:20px;font-weight:bold;display:inline-block;margin-left:5px;font-size:14px}
    .table-wrap{overflow-x:auto}
    table{width:100%;border-collapse:collapse;overflow:hidden;border-radius:10px;margin-top:5px;min-width:700px}
    th{background:#FF7A29;color:#fff;padding:12px;text-align:left;font-size:14px}
    th:first-child{border-radius:10px 0 0 0}
    th:last-child{border-radius:0 10px 0 0}
    td{padding:13px 12px;border-bottom:1px solid #FFE3C7;font-size:14px;vertical-align:top}
    tr:hover td{background:#FFF6EC}
    .btn-kecil{display:inline-block;padding:7px 15px;border-radius:20px;font-size:12px;font-weight:bold;margin-right:5px}
    .edit{background:#FFB26B;color:#4A2C1A}
    .hapus{background:#FFE3C7;color:#B33A00}
    .badge-proses{background:#FFE3C7;color:#B33A00;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:bold}
    .badge-berhasil{background:#DFF5E1;color:#2E7D32;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:bold}
    .badge-gagal{background:#FFEBEE;color:#C62828;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:bold}
    .btn-kembali{display:inline-block;background:#4A2C1A;color:#fff;padding:9px 20px;border-radius:25px;font-weight:bold;font-size:13px;margin-top:20px}
    footer{background:#4A2C1A;color:#fff;text-align:center;padding:30px 20px;margin-top:40px;line-height:2;font-size:14px}
    footer a{color:#FFB26B;font-weight:700;margin:0 8px}
    footer a:hover{color:#fff}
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
                <li><a href="kandang_hewan.php">Data Kandang Hewan</a></li>
                <li><a href="pembayaran.php" class="active">Data Pembayaran</a></li>
                <li><a href="layanan.php">Data Layanan</a></li>
                <li><a href="detail_layanan.php">Data Detail Layanan</a></li>
                <li><a href="hewan.php">Data Hewan</a></li>
            </ul>
        </nav>
    </div>
</header>

<div class="wrap">
    <h2>💳 Data Pembayaran</h2>

    <h3>+ <?php echo $edit ? "Edit Data Pembayaran" : "Tambah Data Pembayaran"; ?></h3>
    <form method="POST">
        <input type="hidden" name="aksi" value="<?php echo $edit ? "edit" : "tambah"; ?>">
        <div class="form-grid">
            <div class="form-group">
                <label>ID Pembayaran:</label>
                <input type="text" name="id_pembayaran" maxlength="4" placeholder="Contoh: B01" value="<?php echo $edit ? $edit['id_pembayaran'] : ""; ?>" <?php echo $edit ? "readonly" : "required"; ?>>
            </div>
            <div class="form-group">
                <label>ID Penitipan:</label>
                <input type="text" name="id_penitipan" maxlength="4" placeholder="Contoh: N01" value="<?php echo $edit ? $edit['id_penitipan'] : ""; ?>" required>
            </div>
            <div class="form-group">
                <label>Tgl Bayar:</label>
                <input type="date" name="tgl_bayar" value="<?php echo $edit ? $edit['tgl_bayar'] : ""; ?>" required>
            </div>
            <div class="form-group">
                <label>Metode:</label>
                <select name="metode" required>
                    <option value="">-- Pilih Metode --</option>
                    <option value="tunai" <?php echo ($edit && $edit['metode']=="tunai") ? "selected" : ""; ?>>Tunai</option>
                    <option value="transfer" <?php echo ($edit && $edit['metode']=="transfer") ? "selected" : ""; ?>>Transfer</option>
                    <option value="qris" <?php echo ($edit && $edit['metode']=="qris") ? "selected" : ""; ?>>QRIS</option>
                </select>
            </div>
            <div class="form-group full">
                <label>Status Bayar:</label>
                <select name="status_bayar" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="proses" <?php echo ($edit && $edit['status_bayar']=="proses") ? "selected" : ""; ?>>Proses</option>
                    <option value="berhasil" <?php echo ($edit && $edit['status_bayar']=="berhasil") ? "selected" : ""; ?>>Berhasil</option>
                    <option value="gagal" <?php echo ($edit && $edit['status_bayar']=="gagal") ? "selected" : ""; ?>>Gagal</option>
                </select>
            </div>
        </div>
        <button type="submit" name="simpan" class="btn-tambah-form">✓ <?php echo $edit ? "Update" : "Tambah"; ?></button>
        <?php if($edit){ ?><a href="pembayaran.php" class="btn-batal">Batal</a><?php } ?>
    </form>

    <h3 class="judul-tabel">📋 Daftar Pembayaran</h3>
    <div class="table-wrap">
    <table>
        <tr>
            <th>ID Pembayaran</th>
            <th>ID Penitipan</th>
            <th>Tgl Bayar</th>
            <th>Metode</th>
            <th>Status Bayar</th>
            <th>Aksi</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($data)){ ?>
        <tr>
            <td><?php echo $row['id_pembayaran']; ?></td>
            <td><?php echo $row['id_penitipan']; ?></td>
            <td><?php echo $row['tgl_bayar']; ?></td>
            <td><?php echo $row['metode']; ?></td>
            <td>
                <?php if($row['status_bayar']=="berhasil"){ ?>
                    <span class="badge-berhasil">Berhasil</span>
                <?php } elseif($row['status_bayar']=="gagal"){ ?>
                    <span class="badge-gagal">Gagal</span>
                <?php } else { ?>
                    <span class="badge-proses">Proses</span>
                <?php } ?>
            </td>
            <td>
                <a class="btn-kecil edit" href="pembayaran.php?edit=<?php echo $row['id_pembayaran']; ?>">Edit</a>
                <a class="btn-kecil hapus" href="pembayaran.php?hapus=<?php echo $row['id_pembayaran']; ?>" onclick="return confirm('Yakin mau hapus?')">Hapus</a>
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