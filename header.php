<?php
session_start();
if (!isset($_SESSION['role'])) {
    header("Location: login_form.html");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Ragam Muhibbah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f5f6fa; }
        .sidebar {
            width: 240px;
            height: 100vh;
            position: fixed;
            background: #1c1c1c;
            color: #fff;
            padding-top: 20px;
        }
        .sidebar a { 
            color: #fff;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
        }
        .sidebar a:hover {
            background: #444;
        }
        .content {
            margin-left: 260px;
            padding: 40px;
        }
    </style>
</head>
<body>
