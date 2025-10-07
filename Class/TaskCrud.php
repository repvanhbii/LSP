<?php

class TaskCrud
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function addTask($task_name, $deskripsi, $prioritas, $status = 0, $deadline = null)
    {
        // Sanitasi input untuk keamanan
        $task_name = htmlspecialchars($task_name, ENT_QUOTES, 'UTF-8');
        $deskripsi = htmlspecialchars($deskripsi, ENT_QUOTES, 'UTF-8');
        $prioritas = htmlspecialchars($prioritas, ENT_QUOTES, 'UTF-8');
        
        $sql = "INSERT INTO tasks (task_name, deskripsi, prioritas, status, deadline) VALUES (:task_name, :deskripsi, :prioritas, :status, :deadline)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':task_name', $task_name);
        $stmt->bindParam(':deskripsi', $deskripsi);
        $stmt->bindParam(':prioritas', $prioritas);
        $stmt->bindParam(':status', $status, PDO::PARAM_INT);
        $stmt->bindParam(':deadline', $deadline);
        
        return $stmt->execute();
    }

    // Perbaikan: Tambahkan parameter pencarian dan pengurutan
    public function getTask($sort_by = 'created_at', $order = 'DESC', $search = '')
    {
        $allowed_sorts = ['prioritas', 'created_at', 'deadline'];
        $allowed_orders = ['ASC', 'DESC'];

        // Sanitasi dan validasi input pengurutan
        $sort_by = in_array($sort_by, $allowed_sorts) ? $sort_by : 'created_at';
        $order = in_array(strtoupper($order), $allowed_orders) ? strtoupper($order) : 'DESC';

        // Query dasar dengan fitur pencarian
        $sql = "SELECT id, task_name, deskripsi, prioritas, status, created_at, deadline FROM tasks";
        $params = [];
        
        if (!empty($search)) {
            $sql .= " WHERE task_name LIKE :search OR deskripsi LIKE :search";
            $params[':search'] = '%' . $search . '%';
        }
        
        $sql .= " ORDER BY {$sort_by} {$order}";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTaskById($id)
    {
        $sql = "SELECT * FROM tasks WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateTask($id, $task_name, $deskripsi, $prioritas, $status, $deadline)
    {
        // Sanitasi input
        $task_name = htmlspecialchars($task_name, ENT_QUOTES, 'UTF-8');
        $deskripsi = htmlspecialchars($deskripsi, ENT_QUOTES, 'UTF-8');
        $prioritas = htmlspecialchars($prioritas, ENT_QUOTES, 'UTF-8');
        
        $sql = "UPDATE tasks SET task_name = :task_name, deskripsi = :deskripsi, prioritas = :prioritas, status = :status, deadline = :deadline WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':task_name', $task_name);
        $stmt->bindParam(':deskripsi', $deskripsi);
        $stmt->bindParam(':prioritas', $prioritas);
        $stmt->bindParam(':status', $status, PDO::PARAM_INT);
        $stmt->bindParam(':deadline', $deadline);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function updateStatusTask($id, $status)
    {
        $sql = "UPDATE tasks SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':status', $status, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function deleteTask($id)
    {
        $sql = "DELETE FROM tasks WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}