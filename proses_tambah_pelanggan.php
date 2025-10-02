<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "INSERT INTO customers (name, email, phone) 
            VALUES ('$name', '$email', '$phone')";

    if ($conn->query($sql)) {
        header("Location: kelola_pelanggan.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>