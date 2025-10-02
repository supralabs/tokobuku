<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $author = $_POST['author'];
    $price = $_POST['price'];
    $published_date = $_POST['published_date'];

    $sql = "UPDATE books SET 
            title = '$title', 
            author = '$author', 
            price = $price, 
            published_date = '$published_date' 
            WHERE id = $id";

    if ($conn->query($sql)) {
        header("Location: kelola_buku.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>