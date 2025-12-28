<?php
session_start();
require_once("config.php");

/* Security check */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'director') {
    header("Location: login.php");
    exit();
}

// Fetch all users
$sql = "SELECT * FROM users ORDER BY role ASC, name ASC";
$users = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="d-flex">
    <?php include('sidebar.php'); ?>

    <div class="content-wrapper">
        <h1 class="welcome-header">Staff List</h1>

        <!-- Add User Button -->
        <a href="add_user.php" class="menu-btn" style="margin-bottom:20px; display:inline-block;">
            + Add New User
        </a>

        <!-- User List Table -->
        <div class="table-container">
            <table class="styled-table">
                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>Full Name</th>
                        <th>Age</th>
                        <th>Education</th>
                        <th>Role</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($users->num_rows > 0): ?>
                    <?php $i=1; while ($u = $users->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo htmlspecialchars($u['name']); ?></td>
                            <td><?php echo isset($u['age']) ? $u['age'] : '-'; ?></td>
                            <td><?php echo isset($u['education']) ? htmlspecialchars($u['education']) : '-'; ?></td>
                            <td><?php echo ucfirst($u['role']); ?></td>
                            <td><?php echo htmlspecialchars($u['email']); ?></td>
                            <td>
                                <a href="edit_user.php?id=<?php echo $u['id']; ?>" class="task-btn edit">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center; padding:20px; color:#888;">
                            No users found.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

</body>
</html>
