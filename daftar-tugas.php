<?php
session_start();
require_once 'config.php';
require_once 'class/TaskCrud.php';

// Proteksi halaman: Arahkan pengguna ke halaman login jika belum masuk
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$crud = new TaskCrud($conn);

// Tangani aksi HAPUS
if (isset($_POST['delete-task'])) {
    $id = $_POST['id'] ?? null;
    if ($id && $crud->deleteTask($id)) {
        $_SESSION['success'] = "Tugas Berhasil Dihapus";
    } else {
        $_SESSION['error'] = "Gagal menghapus tugas. ID tidak valid.";
    }
    header("location: daftar-tugas.php");
    exit();
}

// Tangani aksi UPDATE STATUS
if (isset($_POST['edit-status'])) {
    $id = $_POST['id'] ?? null;
    $status = $_POST['status'] ?? null;
    if ($id !== null && $status !== null && $crud->updateStatusTask($id, $status)) {
        $_SESSION['success'] = "Status Tugas Berhasil Diperbarui";
    } else {
        $_SESSION['error'] = "Gagal memperbarui status tugas.";
    }
    header("location: daftar-tugas.php");
    exit();
}

// Dapatkan opsi pengurutan dan pencarian dari URL
$sort_by = $_GET['sort_by'] ?? 'created_at';
$order = $_GET['order'] ?? 'DESC';
$search = $_GET['search'] ?? '';

$tasks = $crud->getTask($sort_by, $order, $search);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tugas</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>

<body>
    <header class="header">
        <h1>DAFTAR TUGAS</h1>
        <nav class="nav">
            <ul class="nav-list">
                <li class="nav-item"><a href="daftar-tugas.php" class="nav-link">Daftar Tugas</a></li>
                <li class="nav-item"><a href="logout.php" class="nav-link">Logout</a></li>
            </ul>
        </nav>
    </header>
    <main class="main">
        <?php if (isset($_SESSION['success'])) : ?>
            <div class="message success">
                <?= htmlspecialchars($_SESSION['success']) ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])) : ?>
            <div class="message error">
                <?= htmlspecialchars($_SESSION['error']) ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <div class="controls">
            <a class="btn-add" href="tambah-tugas.php">+ TAMBAH TUGAS</a>

            <div class="sort-options">
                <label for="sort">Urutkan berdasarkan:</label>
                <a href="?sort_by=prioritas&order=ASC" class="sort-link <?= $sort_by === 'prioritas' ? 'active' : '' ?>">Prioritas</a> |
                <a href="?sort_by=created_at&order=DESC" class="sort-link <?= $sort_by === 'created_at' ? 'active' : '' ?>">Tanggal Dibuat</a> |
                <a href="?sort_by=deadline&order=ASC" class="sort-link <?= $sort_by === 'deadline' ? 'active' : '' ?>">Jatuh Tempo</a>
            </div>

            <div class="search-form">
                <form action="daftar-tugas.php" method="GET">
                    <input type="text" name="search" placeholder="Cari tugas..." value="<?= htmlspecialchars($search) ?>">
                    <button type="submit">Cari</button>
                </form>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Tugas</th>
                    <th>Deskripsi</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                    <th>Tanggal Dibuat</th>
                    <th>Tanggal Deadline</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($tasks)) : ?>
                    <?php foreach ($tasks as $key => $task) :
                        $is_completed = $task['status'] == 1;
                        $is_due_soon = !$is_completed && strtotime($task['deadline']) < strtotime('+3 days') && strtotime($task['deadline']) >= time();
                        $is_overdue = !$is_completed && strtotime($task['deadline']) < time();

                        $row_class = '';
                        if ($is_completed) {
                            $row_class = 'completed';
                        } elseif ($is_overdue) {
                            $row_class = 'overdue';
                        } elseif ($is_due_soon) {
                            $row_class = 'due-soon';
                        }
                    ?>
                        <tr class="<?= $row_class ?>">
                            <td><?= $key + 1 ?></td>
                            <td><?= htmlspecialchars($task['task_name']) ?></td>
                            <td><?= htmlspecialchars($task['deskripsi']) ?></td>
                            <td><?= htmlspecialchars($task['prioritas']) ?></td>
                            <td>
                                <form action="daftar-tugas.php" method="post" style="display:inline;">
                                    <input type="hidden" name="id" value="<?= htmlspecialchars($task['id']) ?>">
                                    <select name="status" onchange="this.form.submit()">
                                        <option value="0" <?= $task['status'] == 0 ? 'selected' : '' ?>>Belum Selesai</option>
                                        <option value="1" <?= $task['status'] == 1 ? 'selected' : '' ?>>Selesai</option>
                                    </select>
                                    <input type="hidden" name="edit-status">
                                </form>
                            </td>
                            <td><?= htmlspecialchars(date('d-m-Y', strtotime($task['created_at']))) ?></td>
                            <td><?= htmlspecialchars(date('d-m-Y', strtotime($task['deadline']))) ?></td>
                            <td>
                                <form action="daftar-tugas.php" method="post" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tugas ini?');">
                                    <input type="hidden" name="id" value="<?= htmlspecialchars($task['id']) ?>">
                                    <button type="submit" name="delete-task" class="btn-delete">Hapus</button>
                                </form>
                                <a href="edit-tugas.php?id=<?= htmlspecialchars($task['id']) ?>" class="btn-edit">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="8">Tidak ada tugas yang tersedia.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
    <footer class="footer">
        <p>&copy; All Right Reserve</p>
        <nav class="nav">
            <ul class="nav-list">
                <li class="nav-item"><a href="daftar-tugas.php" class="nav-link">Daftar Tugas</a></li>
                <li class="nav-item"><a href="logout.php" class="nav-link">Logout</a></li>
            </ul>
        </nav>
    </footer>
</body>

</html>