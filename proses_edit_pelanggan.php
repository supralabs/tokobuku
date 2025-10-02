<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "UPDATE customers SET 
            name = '$name', 
            email = '$email', 
            phone = '$phone' 
            WHERE id = $id";

    if ($conn->query($sql)) {
        header("Location: kelola_pelanggan.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>