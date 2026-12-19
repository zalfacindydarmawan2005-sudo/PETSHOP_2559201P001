<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "dbpet_shop_2559201p001";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}