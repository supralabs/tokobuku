<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $price = $_POST['price'];
    $published_date = $_POST['published_date'];

    $sql = "INSERT INTO books (title, author, price, published_date) 
            VALUES ('$title', '$author', $price, '$published_date')";

    // Perbaikan: Tambahkan tanda ')' setelah $conn->query($sql)
    if ($conn->query($sql)) { 
        header("Location: kelola_buku.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>
