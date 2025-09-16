<?php
session_start();
if (!isset($_SESSION['tasks'])) {
    $_SESSION['tasks'] = [];
}
$tasks = $_SESSION['tasks'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Tugas Harian</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f7fa;
            color: #333;
        }
        h2 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 30px;
        }
        .container {
            background-color: white;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .add-task {
            display: flex;
            margin-bottom: 20px;
        }
        .add-task input {
            flex-grow: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px 0 0 4px;
            font-size: 16px;
        }
        .add-task button {
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 0 4px 4px 0;
            cursor: pointer;
            font-size: 16px;
        }
        .add-task button:hover {
            background-color: #2980b9;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            color: #2c3e50;
        }
        tr:hover {
            background-color: #f9f9f9;
        }
        .action-buttons a {
            display: inline-block;
            padding: 5px 10px;
            margin-right: 5px;
            text-decoration: none;
            border-radius: 3px;
            font-size: 14px;
        }
        .edit-btn {
            background-color: #f39c12;
            color: white;
        }
        .edit-btn:hover {
            background-color: #e67e22;
        }
        .delete-btn {
            background-color: #e74c3c;
            color: white;
        }
        .delete-btn:hover {
            background-color: #c0392b;
        }
        .complete-btn {
            background-color: #2ecc71;
            color: white;
        }
        .complete-btn:hover {
            background-color: #27ae60;
        }
        .priority-high {
            color: #e74c3c;
            font-weight: bold;
        }
        .priority-medium {
            color: #f39c12;
        }
        .priority-low {
            color: #27ae60;
        }
        .completed {
            text-decoration: line-through;
            color: #7f8c8d;
        }
        .no-tasks {
            text-align: center;
            padding: 20px;
            color: #7f8c8d;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Manajemen Tugas Harian</h2>
        
        <form method="post" action="create.php" class="add-task">
            <input type="text" name="task" placeholder="Tambahkan tugas baru..." required>
            <select name="priority" style="margin: 0 10px; padding: 10px;">
                <option value="low">Prioritas Rendah</option>
                <option value="medium" selected>Prioritas Medium</option>
                <option value="high">Prioritas Tinggi</option>
            </select>
            <button type="submit">Tambah Tugas</button>
        </form>

        <table>
            <tr>
                <th width="5%">No</th>
                <th width="55%">Tugas</th>
                <th width="15%">Prioritas</th>
                <th width="25%">Aksi</th>
            </tr>
            <?php if (count($tasks) > 0): ?>
                <?php foreach ($tasks as $i => $task): ?>
                    <tr>
                        <td><?= $i+1 ?></td>
                        <td class="<?= $task['completed'] ? 'completed' : '' ?>"><?= htmlspecialchars($task['name']) ?></td>
                        <td>
                            <span class="priority-<?= $task['priority'] ?>">
                                <?= 
                                    $task['priority'] == 'high' ? 'Tinggi' : 
                                    ($task['priority'] == 'medium' ? 'Medium' : 'Rendah')
                                ?>
                            </span>
                        </td>
                        <td class="action-buttons">
                            <?php if (!$task['completed']): ?>
                                <a href="complete.php?id=<?= $i ?>" class="complete-btn">Selesai</a>
                                <a href="edit.php?id=<?= $i ?>" class="edit-btn">Edit</a>
                            <?php endif; ?>
                            <a href="delete.php?id=<?= $i ?>" class="delete-btn" onclick="return confirm('Hapus tugas ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="no-tasks">Tidak ada tugas. Tambahkan tugas baru!</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>