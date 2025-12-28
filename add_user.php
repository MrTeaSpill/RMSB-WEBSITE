<?php
session_start();
require_once("config.php");

/* Security check */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'director') {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $role = $_POST['role'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Optional fields: only if your table has them
    $age = $_POST['age'] ?? null;
    $education = $_POST['education'] ?? null;

    $stmt = $conn->prepare("INSERT INTO users (name, role, email, password, age, education) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $role, $email, $password, $age, $education);

    if ($stmt->execute()) {
        $message = "User added successfully.";
    } else {
        $message = "Failed to add user: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="d-flex">
    <?php include('sidebar.php'); ?>

    <div class="content-wrapper">
        <h1 class="welcome-header">Add New User</h1>

        <?php if ($message): ?>
            <p style="color:green; font-weight:600;"><?php echo $message; ?></p>
        <?php endif; ?>

        <div class="form-card">
            <form method="POST">
                <label>Full Name</label>
                <input type="text" name="name" required>

                <label>Age</label>
                <input type="number" name="age">

                <label>Education Level</label>
                <input type="text" name="education">

                <label>Role</label>
                <select name="role" required>
                    <option value="director">Director</option>
                    <option value="admin">Admin</option>
                    <option value="staff">Staff</option>
                </select>

                <label>Email</label>
                <input type="email" name="email" required>

                <label>Password</label>
                <input type="password" name="password" required>

                <div class="form-actions">
                    <button class="btn-primary" type="submit">Add User</button>
                    <a href="director_staff_list.php" class="btn-secondary">Back</a>
                </div>
            </form>
        </div>

    </div>
</div>

</body>
</html>
