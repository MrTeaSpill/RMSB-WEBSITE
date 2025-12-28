<?php
session_start();
require_once("config.php");

// Security check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'director') {
    header("Location: login.php");
    exit();
}

$director_id = $_SESSION['user_id'];

// Fetch tasks created by this director
$sql = "SELECT 
            t.id, 
            t.title, 
            t.status, 
            t.due_date, 
            u.name AS assigned_name
        FROM tasks t
        LEFT JOIN users u ON t.assigned_to = u.id
        WHERE t.created_by = ? 
        ORDER BY t.due_date ASC 
        LIMIT 5";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $director_id);
$stmt->execute();
$tasks_result = $stmt->get_result();
$row_count = 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Director Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="d-flex">
        
        <?php include('sidebar.php'); ?>

        <div class="content-wrapper">
            <h1 class="welcome-header">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>.</h1>

            <div class="reminder-box">
                <div class="reminder-header">
                    <h2>REMINDER!</h2>
                </div>

                <div class="table-container">
                    <table class="styled-table">
                        <thead>
                            <tr>
                                <th>NO.</th>
                                <th>TITLE</th>
                                <th>DUE DATE</th>
                                <th>STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($tasks_result->num_rows > 0): ?>
                                <?php while ($t = $tasks_result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $row_count++; ?>)</td>
                                        <td>
                                            <?php echo htmlspecialchars($t['title']); ?>
                                            <br>
                                            <small style="color: #888;">Assigned to: 
                                                <?php echo htmlspecialchars($t['assigned_name']); ?>
                                            </small>
                                        </td>

                                        <td>
                                            <?php echo $t['due_date'] 
                                                ? date("M d, Y", strtotime($t['due_date'])) 
                                                : "<span style='color:#999;'>No due date</span>"; ?>
                                        </td>

                                        <td>
                                            <span class="<?php echo ($t['status'] == 'completed') ? 'status-completed' : 'status-pending'; ?>">
                                                <?php echo ucfirst($t['status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" style="text-align:center; padding: 30px; color: #888;">
                                        No active tasks found.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</body>
</html>
