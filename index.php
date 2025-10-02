<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Manajemen Buku</title>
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
        color: #333;
        line-height: 1.6;
        padding: 20px;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    header {
        text-align: center;
        margin-bottom: 40px;
    }

    header h1 {
        color: #1a237e;
        font-size: 2.5em;
        text-transform: uppercase;
        letter-spacing: 2px;
        animation: fadeInDown 1s ease-in-out;
    }

    .main-nav {
        display: flex;
        justify-content: center;
        margin-bottom: 40px;
    }

    .main-nav a {
        text-decoration: none;
        color: #1a237e;
        font-size: 1.2em;
        margin: 0 15px;
        padding: 10px 20px;
        border-radius: 5px;
        transition: background-color 0.3s ease, color 0.3s ease;
        animation: fadeInUp 1s ease-in-out;
    }

    .main-nav a:hover {
        background-color: #1a237e;
        color: #ffffff;
    }

    .content {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }

    .card {
        background-color: #ffffff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        animation: fadeIn 1s ease-in-out;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
    }

    .card img {
        width: 100%;
        height: 200px; /* Tinggi gambar disesuaikan */
        object-fit: contain; /* Gambar tidak terpotong */
        border-radius: 8px;
        margin-bottom: 15px;
        background-color: #e0f7fa; /* Warna latar belakang gambar */
        padding: 10px;
    }

    .card h2 {
        font-size: 1.5em;
        margin-bottom: 10px;
        color: #1a237e;
    }

    .card p {
        font-size: 1em;
        color: #666;
        margin-bottom: 15px;
    }

    .card a {
        display: inline-block;
        padding: 10px 20px;
        background-color: #1a237e;
        color: #ffffff;
        text-decoration: none;
        border-radius: 5px;
        transition: background-color 0.3s ease;
    }

    .card a:hover {
        background-color: #0d47a1;
    }

    /* Animations */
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

    @keyframes fadeInUp {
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
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header>
            <h1>Selamat Datang di Sistem Manajemen Buku</h1>
        </header>
        <nav class="main-nav">
            <a href="kelola_buku.php">Kelola Buku</a>
            <a href="kelola_pelanggan.php">Kelola Pelanggan</a>
            <a href="kelola_pesanan.php">Kelola Pesanan</a>
        </nav>
        <div class="content">
            <div class="card">
                <img src="https://cdn-icons-png.flaticon.com/512/5402/5402751.png" alt="Kelola Buku">
                <h2>Kelola Buku</h2>
                <p>Kelola data buku dengan mudah.</p>
                <a href="kelola_buku.php">Lihat Detail</a>
            </div>
            <div class="card">
                <img src="https://cdn-icons-png.flaticon.com/512/9131/9131478.png" alt="Kelola Pelanggan">
                <h2>Kelola Pelanggan</h2>
                <p>Kelola data pelanggan dengan mudah.</p>
                <a href="kelola_pelanggan.php">Lihat Detail</a>
            </div>
            <div class="card">
                <img src="https://cdn-icons-png.flaticon.com/512/2311/2311399.png" alt="Kelola Pesanan">
                <h2>Kelola Pesanan</h2>
                <p>Kelola pesanan pelanggan dengan mudah.</p>
                <a href="kelola_pesanan.php">Lihat Detail</a>
            </div>
        </div>
    </div>
</body>
</html>