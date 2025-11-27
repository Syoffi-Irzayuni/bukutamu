<?php

//include, require
require 'koneksi.php';

//Create data
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $komentar = $_POST['komentar'];

    $query = "INSERT INTO tamu(nama,email,komentar) VALUES ('$nama','$email','$komentar')";

    $sql = $koneksi->query($query); //eksekusi query

    if ($sql) {
        echo "Berhasil Menyimpan Data! <br>";
        echo "<a href='index.php?page=bukutamu'>Lihat Table</a>";
    } else {
        echo "Gagal Menyimpan Data! <br>";
    }
}

//Edit
if (isset($_POST['Edit'])) {
    $id = $_GET['id'];
    $edit = $koneksi->query("UPDATE tamu SET nama='$_POST[nama]', email='$_POST[email]', komentar='$_POST[komentar]' WHERE id = $id");
    if ($edit) {
        header("Location:index.php?page=bukutamu");
    } else {
        echo "Maaf, data gagal diubah ";
    }
}

//Delete
if (isset($_GET['aksi']) == 'hapus') {
    $id = $_GET['id'];

    $hapus = $koneksi->query("DELETE FROM tamu WHERE id = $id");

    if ($hapus) {
        header("location:index.php?page=bukutamu");
    } else {
        echo "Gagal Menghapus Data";
    }
}
