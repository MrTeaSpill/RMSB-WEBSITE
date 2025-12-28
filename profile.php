<?php
session_start();
require_once("config.php");

/* Security check */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* Fetch user info */
$stmt = $conn->prepare(
    "SELECT name, age, education, role, email 
     FROM users 
     WHERE id = ?"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="d-flex">
    <?php include('sidebar.php'); ?>

    <div class="content-wrapper">
        <h1 class="welcome-header">My Profile</h1>

        <div class="form-card">

            <label>Full Name</label>
            <input type="text" value="<?php echo htmlspecialchars($user['name']); ?>" disabled>

            <label>Age</label>
            <input type="text" value="<?php echo $user['age'] ?? '-'; ?>" disabled>

            <label>Education Level</label>
            <input type="text" value="<?php echo htmlspecialchars($user['education'] ?? '-'); ?>" disabled>

            <label>Role</label>
            <input type="text" value="<?php echo ucfirst($user['role']); ?>" disabled>

            <label>Email</label>
            <input type="text" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>

            <!-- ACTION BUTTONS -->
            <div class="form-actions">
                <a href="edit_user.php?id=<?php echo $_SESSION['user_id']; ?>" 
                   class="btn-primary">
                    Edit Profile
                </a>

                <a href="javascript:history.back()" 
                   class="btn-secondary">
                    Back
                </a>
            </div>

        </div>
    </div>
</div>

</body>
</html>
