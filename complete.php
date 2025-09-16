<?php
session_start();

$id = $_GET['id'];
if (isset($_SESSION['tasks'][$id])) {
    $_SESSION['tasks'][$id]['completed'] = true;
}

header("Location: index.php");
exit;