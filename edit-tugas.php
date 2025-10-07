<?php
session_start();
require_once 'config.php';
require_once 'class/TaskCrud.php';

$crud = new TaskCrud($conn);

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("location: daftar-tugas.php");
    exit();
}

$id = $_GET['id'];
$task = $crud->getTaskById($id);

if (!$task) {
    header("location: daftar-tugas.php");
    exit();
}

// Proses form saat disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update-task'])) {
        $task_name = trim($_POST['task_name'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $prioritas = $_POST['prioritas'] ?? '';
        $status = $_POST['status'] ?? 0;
        $deadline = $_POST['deadline'] ?? null;
        
        // Validasi server-side
        if (empty($task_name) || empty($deskripsi) || empty($prioritas) || empty($deadline)) {
            $_SESSION['error'] = "Semua field harus diisi.";
            header("location: edit-tugas.php?id=" . $id);
            exit();
        }

        if ($crud->updateTask($id, $task_name, $deskripsi, $prioritas, $status, $deadline)) {
            $_SESSION['success'] = "Tugas Berhasil Diperbarui";
            header("location: daftar-tugas.php");
            exit();
        } else {
            $_SESSION['error'] = "Gagal memperbarui tugas.";
            header("location: edit-tugas.php?id=" . $id);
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
    <title>Edit Tugas</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>

<body>
    <header class="header">
        <h1>EDIT TUGAS</h1>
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
        <form action="edit-tugas.php?id=<?= htmlspecialchars($task['id']) ?>" method="post">
            <input type="hidden" name="id" value="<?= htmlspecialchars($task['id']) ?>">
            <label>Nama Tugas</label>
            <input type="text" name="task_name" value="<?= htmlspecialchars($task['task_name']) ?>" required>
            <label>Deskripsi Tugas</label>
            <input type="text" name="deskripsi" value="<?= htmlspecialchars($task['deskripsi']) ?>" required>
            <label>Prioritas</label>
            <select name="prioritas" required>
                <option value="prioritas" <?= $task['prioritas'] == 'prioritas' ? 'selected' : '' ?>>Prioritaskan</option>
                <option value="tidak" <?= $task['prioritas'] == 'tidak' ? 'selected' : '' ?>>Tidak</option>
            </select>
            <label>Status</label>
            <select name="status">
                <option value="0" <?= $task['status'] == 0 ? 'selected' : '' ?>>Belum Selesai</option>
                <option value="1" <?= $task['status'] == 1 ? 'selected' : '' ?>>Selesai</option>
            </select>
            <label>Tanggal Jatuh Tempo</label>
            <input type="date" name="deadline" value="<?= htmlspecialchars($task['deadline']) ?>" required>
            <button type="submit" name="update-task">Simpan Perubahan</button>
        </form>
    </main>
</body>

</html>