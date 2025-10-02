<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM books WHERE id = $id";

    if ($conn->query($sql)) {
        header("Location: kelola_buku.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>