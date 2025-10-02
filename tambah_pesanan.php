<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pesanan</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            flex-direction: column;
        }

        h1 {
            color: #333;
            margin-bottom: 20px;
        }

        form {
            background: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 300px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }

        button {
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }

        button:hover {
            background-color: #0056b3;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            color: #007bff;
            text-decoration: none;
            font-size: 14px;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h1>Tambah Pesanan</h1>
    <form action="proses_tambah_pesanan.php" method="POST">
        <label for="customer_id">ID Pelanggan:</label>
        <input type="number" name="customer_id" required><br><br>
        <label for="book_id">ID Buku:</label>
        <input type="number" name="book_id" required><br><br>
        <label for="order_date">Tanggal Pesan:</label>
        <input type="date" name="order_date" required><br><br>
        <label for="quantity">Jumlah:</label>
        <input type="number" name="quantity" required><br><br>
        <button type="submit">Simpan</button>
    </form>
    <br>
    <a href="kelola_pesanan.php">Kembali ke Kelola Pesanan</a>
</body>
</html>