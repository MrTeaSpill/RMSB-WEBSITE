<?php
session_start();
require_once("config.php");

/* Security check */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'director') {
    header("Location: login.php");
    exit();
}

$message = "";

/* Handle form submission */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = $_POST['title'];
    $description = $_POST['description'];
    $assigned_to = $_POST['assigned_to'] ?: null;
    $due_date = $_POST['due_date'] ?: null;
    $director_id = $_SESSION['user_id'];

    /* --- FILE UPLOAD (MULTIPLE FILES, SINGLE SYSTEM) --- */
    $uploaded_files = [];

    if (!empty($_FILES['attachment']['name'][0])) {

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
    }

    /* Store multiple files as JSON */
    $file_path = !empty($uploaded_files) ? json_encode($uploaded_files) : null;

    /* --- INSERT TASK --- */
    $sql = "INSERT INTO tasks
            (title, description, file_path, assigned_to, created_by, status, due_date)
            VALUES (?, ?, ?, ?, ?, 'pending', ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssiss",
        $title,
        $description,
        $file_path,
        $assigned_to,
        $director_id,
        $due_date
    );

    if ($stmt->execute()) {
        header("Location: director_task.php");
        exit();
    } else {
        $message = "Failed to create task.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Task</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="d-flex">
    <?php include('sidebar.php'); ?>

    <div class="content-wrapper">
        <div class="form-card">
            <h2>Create Task</h2>

            <?php if ($message): ?>
                <p style="color:red;"><?php echo $message; ?></p>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">

                <label>Title</label>
                <input type="text" name="title" required>

                <label>Description</label>
                <textarea name="description"></textarea>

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
                        <option value="<?php echo $u['id']; ?>">
                            <?php echo htmlspecialchars($u['name']) . " (" . ucfirst($u['role']) . ")"; ?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <label>Due Date</label>
                <input type="date" name="due_date">

                <label>Attachment (Images / Documents)</label>
                <input type="file" name="attachment[]" multiple>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">Create Task</button>
                    <a href="director_task.php" class="btn-secondary">Cancel</a>
                </div>

            </form>
        </div>
    </div>
</div>

</body>
</html>
