<?php
session_start();
require_once("config.php");

// Check DB connection
if (!isset($conn) || $conn->connect_error) {
    die("Database connection failed. Please check config.php");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['psw']; // Must match your form field name

    // Query user by email
    $sql = "SELECT id, name, email, role, password FROM users WHERE email = ?";

    if ($stmt = $conn->prepare($sql)) {

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        // Check if email exists
        if ($result->num_rows === 1) {

            $row = $result->fetch_assoc();

            // Verify password
            if (password_verify($password, $row['password'])) {

                // Set session variables
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['name'] = $row['name'];
                $_SESSION['email'] = $row['email'];
                $_SESSION['role'] = $row['role'];

                // Redirect based on role
                switch ($row['role']) {
                    case 'admin':
                        header("Location: admin_home.php");
                        break;
                    case 'staff':
                        header("Location: staff_home.php");
                        break;
                    case 'director':
                        header("Location: director_home.php");
                        break;
                    default:
                        header("Location: user_home.php");
                }

                exit;

            } else {
                // Wrong password
                echo "<script>alert('Incorrect Password'); window.location.href='login_form.html';</script>";
            }

        } else {
            // Email not found
            echo "<script>alert('Email Not Found'); window.location.href='login_form.html';</script>";
        }

        $stmt->close();

    } else {
        echo "<script>alert('A database error occurred. Please contact support.'); window.location.href='login_form.html';</script>";
    }

} 
?>
