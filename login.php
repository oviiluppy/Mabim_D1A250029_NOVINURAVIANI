<?php
session_start();

// Data login sementara (nanti bisa diganti dengan database)
$users = [
    'admin' => 'password',
    'mabim2026' => 'fasilkom2026',
    'user' => 'user123'
];

// Ambil data dari form
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// Validasi
if (empty($username) || empty($password)) {
    header("Location: index.php");
    exit();
}

// Cek kredensial
if (isset($users[$username]) && $users[$username] === $password) {
    // Login berhasil
    $_SESSION['loggedin'] = true;
    $_SESSION['username'] = $username;
    $_SESSION['login_time'] = time();
    
    header("Location: dashboard.php");
    exit();
} else {
    // Login gagal
    header("Location: index.php");
    exit();
}
?>