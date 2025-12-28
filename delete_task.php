<?php
session_start();
require_once("config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'director') {
    header("Location: login.php");
    exit();
}

$director_id = $_SESSION['user_id'];
$task_id = $_GET['id'] ?? null;

if (!$task_id) {
    header("Location: director_task.php");
    exit();
}

$sql = "SELECT title FROM tasks WHERE id=? AND created_by=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $task_id, $director_id);
$stmt->execute();
$task = $stmt->get_result()->fetch_assoc();

if (!$task) {
    header("Location: director_task.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("DELETE FROM tasks WHERE id=? AND created_by=?");
    $stmt->bind_param("ii", $task_id, $director_id);
    $stmt->execute();
    header("Location: director_task.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Task</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="d-flex">
<?php include('sidebar.php'); ?>

<div class="content-wrapper">
<div class="delete-card">

<h2>Delete Task</h2>
<p>Are you sure you want to delete:</p>
<strong><?php echo htmlspecialchars($task['title']); ?></strong>

<form method="POST" class="delete-actions">
    <button class="task-btn delete">Delete</button>
    <a href="director_task.php" class="btn-secondary">Cancel</a>
</form>

</div>
</div>
</div>

</body>
</html>
