<?php
session_start();
require_once("config.php");

if (!isset($_GET['task_id'])) exit("Invalid");

$task_id = $_GET['task_id'];
$user_id = $_SESSION['user_id'];

$update = "UPDATE tasks 
           SET status='completed', completed_at=NOW()
           WHERE task_id=? AND assigned_to=?";
$stmt = $conn->prepare($update);
$stmt->bind_param("ii", $task_id, $user_id);
$stmt->execute();

header("Location: staff_home.php");
exit();
?>
