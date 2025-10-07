<?php
session_start();
require_once 'config.php';
require_once 'class/TaskCrud.php';

$crud = new TaskCrud($conn);

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add-task'])) {
        $task_name = trim($_POST['task_name'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $prioritas = $_POST['prioritas'] ?? '';
        $status = $_POST['status'] ?? 0;
        $deadline = $_POST['deadline'] ?? null;

        // Validasi server-side
        if (empty($task_name) || empty($deskripsi) || empty($prioritas) || empty($deadline)) {
            $_SESSION['error'] = "Semua field harus diisi.";
            header("location: tambah-tugas.php");
            exit();
        }

        if ($crud->addTask($task_name, $deskripsi, $prioritas, $status, $deadline)) {
            $_SESSION['success'] = "Tugas Berhasil Ditambahkan";
            header("location: daftar-tugas.php");
            exit();
        } else {
            $_SESSION['error'] = "Gagal menambahkan tugas. Coba lagi.";
            header("location: tambah-tugas.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tugas</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>

<body>
    <header class="header">
        <h1>TAMBAH TUGAS</h1>
        <nav class="nav">
            <ul class="nav-list">
                <li class="nav-item"><a href="#" class="nav-link">Home</a></li>
                <li class="nav-item"><a href="daftar-tugas.php" class="nav-link">Daftar Tugas</a></li>
                <li class="nav-item"><a href="#" class="nav-link">About</a></li>
            </ul>
        </nav>
    </header>
    <main class="main">
        <?php if (isset($_SESSION['error'])) : ?>
            <div class="message error">
                <?= htmlspecialchars($_SESSION['error']) ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <a class="btn-add" href="daftar-tugas.php">Kembali</a>
        <form action="tambah-tugas.php" method="post">
            <input type="text" name="task_name" placeholder="Masukan Nama Tugas" required>
            <input type="text" name="deskripsi" placeholder="Masukan Deskripsi Tugas" required>
            <label>Prioritas</label>
            <select name="prioritas" required>
                <option value="" disabled selected>Apakah tugas ini akan di prioritaskan?</option>
                <option value="prioritas">Prioritaskan</option>
                <option value="tidak">Tidak</option>
            </select><br>
            <label>Status</label>
            <select name="status">
                <option value="0">Belum Selesai</option>
                <option value="1">Selesai</option>
            </select>
            <label>Tanggal Jatuh Tempo</label>
            <input type="date" name="deadline" required>
            <button type="submit" name="add-task">Tambah</button>
        </form>
    </main>
</body>

</html>