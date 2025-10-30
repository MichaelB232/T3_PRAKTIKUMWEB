<?php

include("koneksi.php");

$id = (int) $_POST['id'];
$nim = $_POST['nim'];
$nama = $_POST['name'];
$jk = $_POST['jk'];


// var_dump($_POST);
$query = "UPDATE mahasiswa SET nim = ?, nama = ?, jenis_kelamin = ? WHERE id = ?";
$stmt = $connection->prepare($query);
$stmt->bind_param("sssi", $nim, $nama, $jk, $id);

if ($stmt->execute()) {
    $message = "updated";
} else {
    $message = "failed";
}
header("location: index.php?message=$message");
