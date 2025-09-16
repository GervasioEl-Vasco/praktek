<?php
session_start();

$id = $_GET['id'];
if (!isset($_SESSION['tasks'][$id])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $task = trim($_POST['task']);
    $priority = $_POST['priority'];
    
    if ($task != '') {
        $_SESSION['tasks'][$id]['name'] = $task;
        $_SESSION['tasks'][$id]['priority'] = $priority;
    }
    
    header("Location: index.php");
    exit;
}

$task = $_SESSION['tasks'][$id];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Tugas</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f7fa;
        }
        .container {
            background-color: white;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 30px;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        input, select, button {
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        button {
            background-color: #3498db;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #2980b9;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #3498db;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Tugas</h2>
        <form method="post">
            <input type="text" name="task" value="<?= htmlspecialchars($task['name']) ?>" required>
            <select name="priority">
                <option value="low" <?= $task['priority'] == 'low' ? 'selected' : '' ?>>Prioritas Rendah</option>
                <option value="medium" <?= $task['priority'] == 'medium' ? 'selected' : '' ?>>Prioritas Medium</option>
                <option value="high" <?= $task['priority'] == 'high' ? 'selected' : '' ?>>Prioritas Tinggi</option>
            </select>
            <button type="submit">Update Tugas</button>
        </form>
        <a href="index.php" class="back-link">Kembali ke Daftar Tugas</a>
    </div>
</body>
</html>