<?php
require_once __DIR__ . "/koneksi.php";

function h($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}

function getOptions($pdo, $table, $id, $label) {
    $allowed = [
        "tbl_pemilik_p001",
        "tbl_hewan_p001",
        "tbl_kandang_hewan_p001",
        "tbl_petugas_p001",
        "tbl_layanan_p001",
        "tbl_penitipan_p001"
    ];

    if (!in_array($table, $allowed, true)) {
        return [];
    }

    $sql = "SELECT `$id` AS id, `$label` AS label
            FROM `$table` ORDER BY `$id`";

    return $pdo->query($sql)->fetchAll();
}

function pageHeader($title) {
    echo '<!doctype html>
    <html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>'.h($title).'</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
    <header>
        <h1>Pet Shop & Penitipan Hewan</h1>
        <nav>';

    $links = [
        "index.php" => "Beranda",
        "pemilik.php" => "Pemilik",
        "hewan.php" => "Hewan",
        "kandang.php" => "Kandang",
        "petugas.php" => "Petugas",
        "layanan.php" => "Layanan",
        "penitipan.php" => "Penitipan",
        "pembayaran.php" => "Pembayaran",
        "detail_layanan.php" => "Detail Layanan"
    ];

    foreach ($links as $url => $label) {
        echo '<a href="'.h($url).'">'.h($label).'</a>';
    }

    echo '</nav></header><main><h2>'.h($title).'</h2>';
}

function pageFooter() {
    echo '</main>
    <footer>Pet Shop &copy; '.date("Y").'</footer>
    </body></html>';
}

function renderCrud($config) {
    global $pdo;

    $table = $config["table"];
    $pk = $config["pk"];
    $fields = $config["fields"];
    $title = $config["title"];
    $message = "";

    if (isset($_GET["hapus"])) {
        try {
            $stmt = $pdo->prepare(
                "DELETE FROM `$table` WHERE `$pk` = ?"
            );
            $stmt->execute([$_GET["hapus"]]);

            header("Location: ".$_SERVER["PHP_SELF"]."?msg=deleted");
            exit;
        } catch (PDOException $e) {
            $message = "Data tidak bisa dihapus karena masih digunakan.";
        }
    }

    $editData = null;

    if (isset($_GET["edit"])) {
        $stmt = $pdo->prepare(
            "SELECT * FROM `$table` WHERE `$pk` = ?"
        );
        $stmt->execute([$_GET["edit"]]);
        $editData = $stmt->fetch();
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $values = [];

        foreach ($fields as $name => $meta) {
            $values[$name] = $_POST[$name] ?? "";
        }

        try {
            if (!empty($_POST["_old_pk"])) {
                $set = [];

                foreach ($fields as $name => $meta) {
                    $set[] = "`$name` = ?";
                }

                $sql = "UPDATE `$table` SET ".
                       implode(", ", $set).
                       " WHERE `$pk` = ?";

                $stmt = $pdo->prepare($sql);
                $stmt->execute(
                    array_merge(array_values($values), [$_POST["_old_pk"]])
                );

                header("Location: ".$_SERVER["PHP_SELF"]."?msg=updated");
                exit;
            } else {
                $columns = array_keys($fields);
                $quoted = array_map(
                    fn($c) => "`$c`",
                    $columns
                );
                $marks = array_fill(0, count($columns), "?");

                $sql = "INSERT INTO `$table` (".
                       implode(",", $quoted).
                       ") VALUES (".
                       implode(",", $marks).
                       ")";

                $stmt = $pdo->prepare($sql);
                $stmt->execute(array_values($values));

                header("Location: ".$_SERVER["PHP_SELF"]."?msg=saved");
                exit;
            }
        } catch (PDOException $e) {
            $message = "Gagal menyimpan data: ".$e->getMessage();
        }
    }

    pageHeader($title);

    if (isset($_GET["msg"])) {
        $message = $_GET["msg"] === "saved"
            ? "Data berhasil ditambahkan."
            : ($_GET["msg"] === "updated"
                ? "Data berhasil diubah."
                : "Data berhasil dihapus.");
    }

    if ($message) {
        echo '<div class="notice">'.h($message).'</div>';
    }

    echo '<section class="panel">';
    echo '<h3>'.($editData ? "Ubah Data" : "Tambah Data").'</h3>';
    echo '<form method="post" class="form-grid">';

    if ($editData) {
        echo '<input type="hidden" name="_old_pk" value="'.
             h($editData[$pk]).'">';
    }

    foreach ($fields as $name => $meta) {
        $value = $editData[$name] ?? "";

        echo '<label>'.h($meta["label"]).'</label>';

        if (isset($meta["options"])) {
            echo '<select name="'.h($name).'" required>';
            echo '<option value="">-- pilih --</option>';

            foreach ($meta["options"] as $option) {
                $selected = ((string)$value ===
                    (string)$option["value"]) ? "selected" : "";

                echo '<option value="'.h($option["value"]).'" '.
                     $selected.'>'.
                     h($option["label"]).'</option>';
            }

            echo '</select>';
        } else {
            $type = $meta["type"] ?? "text";
            $extra = isset($meta["step"])
                ? ' step="'.h($meta["step"]).'"'
                : "";

            if ($type === "textarea") {
                echo '<textarea name="'.h($name).'" required>'.
                     h($value).'</textarea>';
            } else {
                echo '<input type="'.h($type).'"
                    name="'.h($name).'"
                    value="'.h($value).'"
                    required'.$extra.'>';
            }
        }
    }

    echo '<div class="actions">
        <button type="submit">Simpan</button>';

    if ($editData) {
        echo ' <a class="button secondary"
            href="'.h($_SERVER["PHP_SELF"]).'">Batal</a>';
    }

    echo '</div></form></section>';

    $stmt = $pdo->query(
        "SELECT * FROM `$table` ORDER BY `$pk`"
    );
    $rows = $stmt->fetchAll();

    echo '<section class="panel">
        <h3>Daftar Data</h3>
        <div class="table-wrap">
        <table><thead><tr>';

    foreach (array_merge([$pk], array_keys($fields)) as $col) {
        echo '<th>'.h($col).'</th>';
    }

    echo '<th>Aksi</th></tr></thead><tbody>';

    foreach ($rows as $row) {
        echo '<tr>';

        foreach (array_merge([$pk], array_keys($fields)) as $col) {
            echo '<td>'.h($row[$col] ?? "").'</td>';
        }

        echo '<td>
            <a href="?edit='.rawurlencode($row[$pk]).'">Ubah</a> |
            <a class="danger"
               href="?hapus='.rawurlencode($row[$pk]).'"
               onclick="return confirm(\'Hapus data ini?\')">
               Hapus
            </a>
            </td></tr>';
    }

    if (!$rows) {
        echo '<tr><td colspan="'.(count($fields)+2).
             '">Belum ada data.</td></tr>';
    }

    echo '</tbody></table></div></section>';

    pageFooter();
}
?>