<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM customers WHERE id = $id";

    if ($conn->query($sql)) {
        header("Location: kelola_pelanggan.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>