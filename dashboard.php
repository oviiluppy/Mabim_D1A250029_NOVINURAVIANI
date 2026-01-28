<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: index.php?error=Silakan login terlebih dahulu!");
    exit();
}

$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Mabim Fasilkom 2026</title>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 class="welcome">Selamat Datang Mabim <?php echo htmlspecialchars($username); ?>! 👋</h1>
            <a href="logout.php" class="logout-btn">LOGOUT</a>
        </div>
    </div>
</body>
</html>