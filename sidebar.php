<?php
// Safe session start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user_name = $_SESSION['name'] ?? 'User';
$user_role = $_SESSION['role'] ?? '';
?>

<div class="sidebar">

    <!-- Company Logo & User Info -->
    <div class="user-profile">
        <img
            src="RMSB LOGO.jpg"
            alt="Company Logo"
            style="width:120px; height:auto; margin-bottom:15px;"
        >

        <div class="user-name">
            <?php echo htmlspecialchars($user_name); ?>
        </div>

        <div class="user-role">
            <?php echo strtoupper(htmlspecialchars($user_role)); ?>
        </div>
    </div>

    <!-- Navigation Buttons -->
    <div class="menu-items">

        <!-- Dashboard -->
        <a href="<?php echo htmlspecialchars($user_role); ?>_home.php" class="menu-btn">
            Dashboard
        </a>

        
        <!-- DIRECTOR ONLY -->
        <?php if ($user_role === 'director'): ?>
            <a href="director_task.php" class="menu-btn">Task List</a>
            <a href="director_staff_list.php" class="menu-btn">Staff List</a>
            <a href="profile.php" class="menu-btn">Profile</a>
        <?php endif; ?>

        <!-- ADMIN ONLY -->
        <?php if ($user_role === 'admin'): ?>
            <a href="admin_task.php" class="menu-btn">My Tasks</a>
            <a href="profile.php" class="menu-btn">Profile</a>
        <?php endif; ?>

        <!-- STAFF ONLY -->
        <?php if ($user_role === 'staff'): ?>
            <a href="tasks_list.php" class="menu-btn">My Tasks</a>
            <a href="profile.php" class="menu-btn">Profile</a>
        <?php endif; ?>

        <!-- Logout -->
        <a href="logout.php" class="menu-btn btn-logout" 
        onclick="return confirm('Are you sure you want to logout?');">
        Logout
        </a>

    </div>
</div>
