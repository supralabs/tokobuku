<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_id = $_POST['customer_id'];
    $book_id = $_POST['book_id'];
    $order_date = $_POST['order_date'];
    $quantity = $_POST['quantity'];

    // Periksa apakah ID ada di database
    $stmt1 = $conn->prepare("SELECT id FROM customers WHERE id = ?");
    $stmt1->bind_param("i", $customer_id);
    $stmt1->execute();
    $result1 = $stmt1->get_result();

    $stmt2 = $conn->prepare("SELECT id FROM books WHERE id = ?");
    $stmt2->bind_param("i", $book_id);
    $stmt2->execute();
    $result2 = $stmt2->get_result();

    if ($result1->num_rows == 0) {
        die("Error: ID pelanggan tidak ditemukan.");
    }

    if ($result2->num_rows == 0) {
        die("Error: ID buku tidak ditemukan.");
    }

    // Jika valid, masukkan data ke tabel orders
    $stmt = $conn->prepare("INSERT INTO orders (customer_id, book_id, order_date, quantity) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iisi", $customer_id, $book_id, $order_date, $quantity);

    if ($stmt->execute()) {
        header("Location: kelola_pesanan.php");
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
