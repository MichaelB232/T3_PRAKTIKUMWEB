<?php

include("koneksi.php");

$id = (int) $_POST['id'];
$query = "DELETE FROM mahasiswa WHERE id = ?";
$stmt = $connection->prepare($query);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    // echo "aa";
    header("location:index.php");
}
