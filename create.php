<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $task = trim($_POST['task']);
    $prioritas = $_POST['prioritas'];
    
    if ($task != '') {
        $_SESSION['tasks'][] = [
            'nama' => $task,
            'priority' => $priority,
            'selesai' => false,
            'buat_at' => date('Y-m-d H:i:s')
        ];
    }
    
    header("Location: index.php");
    exit;
}
?>