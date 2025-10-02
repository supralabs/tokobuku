<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $customer_id = $_POST['customer_id'];
    $book_id = $_POST['book_id'];
    $order_date = $_POST['order_date'];
    $quantity = $_POST['quantity'];

    $sql = "UPDATE orders SET 
            customer_id = $customer_id, 
            book_id = $book_id, 
            order_date = '$order_date', 
            quantity = $quantity 
            WHERE id = $id";

    if ($conn->query($sql)) {
        header("Location: kelola_pesanan.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>