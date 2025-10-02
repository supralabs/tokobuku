<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Pesanan</title>
</head>
<style>
    /* Reset CSS */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #e3f2fd, #bbdefb);
        color: #1a237e;
        line-height: 1.6;
        padding: 20px;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    h1 {
        text-align: center;
        color: #1a237e;
        margin: 30px 0;
        font-size: 2.5em;
        text-transform: uppercase;
        letter-spacing: 2px;
        animation: fadeInDown 0.8s ease-out;
    }

    .action-buttons {
        display: flex;
        justify-content: space-between;
        margin-bottom: 30px;
    }

    .btn {
        display: inline-block;
        padding: 12px 25px;
        border-radius: 5px;
        font-weight: 500;
        transition: all 0.3s ease;
        text-decoration: none;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .btn-primary {
        background-color: #1a237e;
        color: white !important;
    }

    .btn-primary:hover {
        background-color: #0d47a1;
        transform: translateY(-2px);
    }

    .btn-secondary {
        background-color: #e53935;
        color: white !important;
    }

    .btn-secondary:hover {
        background-color: #c62828;
        transform: translateY(-2px);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
        background-color: white;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        border-radius: 12px;
        overflow: hidden;
        animation: fadeIn 0.8s ease-out;
    }

    th, td {
        padding: 15px 20px;
        text-align: left;
    }

    th {
        background-color: #1a237e;
        color: white;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.8px;
    }

    tr {
        transition: background-color 0.3s ease;
    }

    tr:nth-child(even) {
        background-color: #f8f9ff;
    }

    tr:hover {
        background-color: #f1f3ff;
    }

    td a {
        display: inline-flex;
        align-items: center;
        padding: 8px 15px;
        border-radius: 4px;
        margin: 0 5px;
        font-size: 0.9em;
        transition: all 0.3s ease;
    }

    .edit-btn {
        background-color: #2196F3;
        color: white !important;
    }

    .edit-btn:hover {
        background-color: #1976D2;
    }

    .delete-btn {
        background-color: #e53935;
        color: white !important;
    }

    .delete-btn:hover {
        background-color: #c62828;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    </style>
<body>
    <h1>Kelola Pesanan</h1>
    <a href="tambah_pesanan.php">Tambah Pesanan</a>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>ID Pelanggan</th>
            <th>ID Buku</th>
            <th>Tanggal Pesan</th>
            <th>Jumlah</th>
            <th>Aksi</th>
        </tr>
        <?php
        $sql = "SELECT * FROM orders";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['customer_id']}</td>
                        <td>{$row['book_id']}</td>
                        <td>{$row['order_date']}</td>
                        <td>{$row['quantity']}</td>
                        <td>
                            <a href='edit_pesanan.php?id={$row['id']}'>Edit</a>
                            <a href='hapus_pesanan.php?id={$row['id']}'>Hapus</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='6'>Tidak ada data pesanan</td></tr>";
        }
        ?>
    </table>
    <br>
    <a href="index.php">Kembali ke Halaman Utama</a>
</body>
</html>