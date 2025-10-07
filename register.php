<?php
session_start();
require_once 'config.php';

// Pastikan koneksi ke database berhasil
if (!$conn) {
    die("Koneksi database tidak tersedia.");
}

// Proses form saat disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    
    // Validasi input di sisi server
    if (empty($username) || empty($password) || empty($confirm)) {
        $error = "Mohon isi semua field.";
    } elseif ($password !== $confirm) {
        $error = "Password tidak sama.";
    } else {
        try {
            // Cek apakah username sudah ada di database
            $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                $error = "Username sudah digunakan. Silakan pilih username lain.";
            } else {
                // Hashing password menggunakan algoritma BCRYPT (default dan direkomendasikan)
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Masukkan data pengguna baru ke database menggunakan prepared statement
                $insert = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
                if ($insert->execute([$username, $hashed_password])) {
                    // Redirect ke halaman login dengan pesan sukses
                    $_SESSION['success_message'] = "Pendaftaran berhasil! Silakan login.";
                    header("Location: login.php");
                    exit;
                } else {
                    $error = "Pendaftaran gagal, coba lagi.";
                }
            }
        } catch (PDOException $e) {
            // Tangani error database dengan aman, jangan tampilkan detail sensitif
            $error = "Terjadi kesalahan. Mohon coba lagi nanti.";
            error_log("Registration error: " . $e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
    <header class="header">
        <h1>REGISTER</h1>
    </header>
    <main class="main">
        <h2>Buat Akun</h2>
        <?php if (isset($error)) : ?>
            <div class="message error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="register.php" method="post">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <label for="confirm_password">Konfirmasi Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
            <button type="submit">Daftar</button>
        </form>
        <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </main>
</body>
</html>