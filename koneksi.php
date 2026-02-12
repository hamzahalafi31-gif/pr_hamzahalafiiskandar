<?php
$koneksi = mysqli_connect("localhost", "root", "", "pr_hamzahalafiiskandar");

if (!$koneksi) {
    die("Koneksi database gagal");
}
