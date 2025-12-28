<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Welcome, <?php echo $user['name']; ?>!</h2>
<p>Role: <strong><?php echo strtoupper($user['role']); ?></strong></p>

<hr>

<?php
// ROLE-BASED ACCESS
if ($user['role'] == 'admin') 
{
    echo "<h3>Admin Menu</h3>";
    echo "<ul>
            <li><a href='views/tenders/list.php'>Manage Tenders</a></li>
            <li><a href='views/contracts/list.php'>Manage Contracts</a></li>
            <li><a href='users.php'>Manage Users</a></li>
          </ul>";
}

if ($user['role'] == 'staff') {
    echo "<h3>Staff Menu</h3>";
    echo "<ul>
            <li><a href='views/tenders/list.php'>View/Create Tenders</a></li>
          </ul>";
}

if ($user['role'] == 'director') {
    echo "<h3>Director Menu</h3>";
    echo "<ul>
            <li><a href='views/tenders/list.php'>View All Tenders</a></li>
            <li><a href='reports/tender_report.php'>Generate Reports</a></li>
          </ul>";
}
?>

<hr>

<a href="logout.php">Logout</a>

</body>
</html>