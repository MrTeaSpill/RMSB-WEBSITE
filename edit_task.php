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

/* Fetch task */
$sql = "SELECT * FROM tasks WHERE id = ? AND created_by = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $task_id, $director_id);
$stmt->execute();
$task = $stmt->get_result()->fetch_assoc();

if (!$task) {
    header("Location: director_task.php");
    exit();
}

/* Existing attachments */
$file_path = $task['file_path'];
$existing_files = [];

if ($file_path) {
    $decoded = json_decode($file_path, true);
    $existing_files = is_array($decoded) ? $decoded : [$file_path];
}

/* Update task */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = $_POST['title'];
    $description = $_POST['description'];
    $assigned_to = $_POST['assigned_to'] ?: null;
    $due_date = $_POST['due_date'] ?: null;
    $status = $_POST['status'];

    /* Multiple file replacement */
    if (!empty($_FILES['attachment']['name'][0])) {

        $uploaded_files = [];
        $allowed_types = [
            'image/jpeg',
            'image/png',
            'image/jpg',
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        ];

        $upload_dir = "uploads/images/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        foreach ($_FILES['attachment']['name'] as $key => $name) {

            if (in_array($_FILES['attachment']['type'][$key], $allowed_types)) {

                $safe_name = time() . "_" . basename($name);
                $target_path = $upload_dir . $safe_name;

                if (move_uploaded_file($_FILES['attachment']['tmp_name'][$key], $target_path)) {
                    $uploaded_files[] = $target_path;
                }
            }
        }

        if (!empty($uploaded_files)) {
            $file_path = json_encode($uploaded_files);
        }
    }

    /* Update database */
    $sql = "UPDATE tasks
            SET title=?, description=?, file_path=?, assigned_to=?, due_date=?, status=?
            WHERE id=? AND created_by=?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssissii",
        $title,
        $description,
        $file_path,
        $assigned_to,
        $due_date,
        $status,
        $task_id,
        $director_id
    );

    $stmt->execute();
    header("Location: director_task.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="d-flex">
<?php include('sidebar.php'); ?>

<div class="content-wrapper">
<div class="form-card">

<h2>Edit Task</h2>

<form method="POST" enctype="multipart/form-data">

<label>Title</label>
<input type="text" name="title"
       value="<?php echo htmlspecialchars($task['title']); ?>" required>

<label>Description</label>
<textarea name="description"><?php echo htmlspecialchars($task['description']); ?></textarea>

<label>Assign To</label>
<select name="assigned_to">
    <option value="">Unassigned</option>
    <?php
    $users = $conn->query("
        SELECT id, name, role
        FROM users
        WHERE role IN ('staff', 'admin')
        ORDER BY role, name
    ");
    while ($u = $users->fetch_assoc()):
    ?>
        <option value="<?php echo $u['id']; ?>"
            <?php if ($task['assigned_to'] == $u['id']) echo 'selected'; ?>>
            <?php echo htmlspecialchars($u['name']) . " (" . ucfirst($u['role']) . ")"; ?>
        </option>
    <?php endwhile; ?>
</select>

<label>Replace Attachments</label>
<input type="file" name="attachment[]" multiple>

<?php if (!empty($existing_files)): ?>
    <label>Current Attachments</label>

    <table class="styled-table">
        <thead>
            <tr>
                <th>File Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($existing_files as $file): ?>
            <tr>
                <td><?php echo htmlspecialchars(basename($file)); ?></td>
                <td>
                    <a href="<?php echo htmlspecialchars($file); ?>"
                       target="_blank"
                       class="task-btn edit">
                        View
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<label>Status</label>
<select name="status">
    <option value="pending" <?php if ($task['status'] === 'pending') echo 'selected'; ?>>
        Pending
    </option>
    <option value="completed" <?php if ($task['status'] === 'completed') echo 'selected'; ?>>
        Completed
    </option>
</select>

<div class="form-actions">
    <button type="submit" class="btn-primary">Update Task</button>
    <a href="director_task.php" class="btn-secondary">Cancel</a>
</div>

</form>
</div>
</div>
</div>

</body>
</html>
