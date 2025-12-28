<?php
session_start();
require_once("config.php");

/* Must be logged in */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$current_user_id = $_SESSION['user_id'];
$current_role = $_SESSION['role'];

/* Get target user ID */
$user_id = $_GET['id'] ?? null;
if (!$user_id) {
    header("Location: profile.php");
    exit();
}

/* Fetch target user */
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    header("Location: profile.php");
    exit();
}

/* ACCESS CONTROL
   - Director: edit anyone
   - Others: only self
*/
if ($current_role !== 'director' && $current_user_id != $user_id) {
    header("Location: profile.php");
    exit();
}

$message = "";

/* Handle form submit */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $age = $_POST['age'] ?? null;
    $education = $_POST['education'] ?? null;

    /* Role change only allowed for director */
    $role = ($current_role === 'director') ? $_POST['role'] : $user['role'];

    /* PASSWORD CHANGE */
    if (!empty($_POST['old_password']) && !empty($_POST['new_password'])) {

        if (password_verify($_POST['old_password'], $user['password'])) {

            $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "UPDATE users 
                 SET name=?, email=?, age=?, education=?, role=?, password=? 
                 WHERE id=?"
            );
            $stmt->bind_param(
                "ssssssi",
                $name,
                $email,
                $age,
                $education,
                $role,
                $new_password,
                $user_id
            );

            $message = $stmt->execute()
                ? "Profile updated successfully."
                : "Failed to update profile.";

        } else {
            $message = "Old password is incorrect.";
        }

    } else {
        /* UPDATE WITHOUT PASSWORD */
        $stmt = $conn->prepare(
            "UPDATE users 
             SET name=?, email=?, age=?, education=?, role=? 
             WHERE id=?"
        );
        $stmt->bind_param(
            "sssssi",
            $name,
            $email,
            $age,
            $education,
            $role,
            $user_id
        );

        $message = $stmt->execute()
            ? "Profile updated successfully."
            : "Failed to update profile.";
    }

    /* Refresh data */
    $stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="d-flex">
    <?php include('sidebar.php'); ?>

    <div class="content-wrapper">
        <h1 class="welcome-header">Edit Profile</h1>

        <?php if ($message): ?>
            <p style="font-weight:600; color:#2e7d32;">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php endif; ?>

        <div class="form-card">
            <form method="POST">

                <label>Full Name</label>
                <input type="text" name="name"
                       value="<?php echo htmlspecialchars($user['name']); ?>" required>

                <label>Email</label>
                <input type="email" name="email"
                       value="<?php echo htmlspecialchars($user['email']); ?>" required>

                <label>Age</label>
                <input type="number" name="age"
                       value="<?php echo htmlspecialchars($user['age'] ?? ''); ?>">

                <label>Education Level</label>
                <input type="text" name="education"
                       value="<?php echo htmlspecialchars($user['education'] ?? ''); ?>">

                <?php if ($current_role === 'director'): ?>
                    <label>Role</label>
                    <select name="role">
                        <option value="director" <?php if ($user['role']=='director') echo 'selected'; ?>>Director</option>
                        <option value="admin" <?php if ($user['role']=='admin') echo 'selected'; ?>>Admin</option>
                        <option value="staff" <?php if ($user['role']=='staff') echo 'selected'; ?>>Staff</option>
                    </select>
                <?php endif; ?>

                <hr>

                <h3>Change Password</h3>

                <label>Old Password</label>
                <input type="password" name="old_password">

                <label>New Password</label>
                <input type="password" name="new_password">

                <div class="form-actions">
                    <button type="submit" class="btn-primary">Save Changes</button>

                    <a href="<?php echo ($current_role === 'director') 
                        ? 'director_staff_list.php' 
                        : 'profile.php'; ?>" 
                       class="btn-secondary">
                        Back
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

</body>
</html>
