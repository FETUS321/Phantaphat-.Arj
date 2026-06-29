<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
require_once '../db_connect.php';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Portfolio</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f6f8; color: #333; margin: 0; display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: #111; color: #fff; display: flex; flex-direction: column; }
        .sidebar-header { padding: 20px; font-size: 20px; font-weight: bold; border-bottom: 1px solid #333; }
        .sidebar-menu { list-style: none; padding: 0; margin: 0; flex-grow: 1; }
        .sidebar-menu li a { display: block; padding: 15px 20px; color: #aaa; text-decoration: none; border-bottom: 1px solid #222; transition: 0.2s; }
        .sidebar-menu li a:hover, .sidebar-menu li a.active { background: #222; color: #fff; }
        .sidebar-footer { padding: 20px; border-top: 1px solid #333; }
        .sidebar-footer a { color: #ff4444; text-decoration: none; font-weight: 500; }
        .content { flex-grow: 1; padding: 30px; overflow-y: auto; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .top-bar h1 { margin: 0; font-size: 24px; font-weight: 600; }
        .card { background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 20px; margin-bottom: 20px; }
        .btn { display: inline-block; padding: 10px 16px; background: #111; color: #fff; text-decoration: none; border-radius: 6px; font-size: 14px; font-weight: 500; border: none; cursor: pointer; }
        .btn:hover { background: #333; }
        .btn-danger { background: #ff4444; }
        .btn-danger:hover { background: #cc0000; }
        .btn-sm { padding: 6px 12px; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #fafafa; font-weight: 600; color: #555; }
        tr:hover { background: #f9f9f9; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-family: 'Inter', sans-serif; box-sizing: border-box; }
        textarea.form-control { height: 100px; resize: vertical; }
        img.thumb { max-width: 80px; max-height: 80px; border-radius: 4px; object-fit: cover; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">Admin Panel</div>
        <ul class="sidebar-menu">
            <li><a href="index.php" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">Dashboard</a></li>
            <li><a href="manage_projects.php" class="<?= basename($_SERVER['PHP_SELF']) == 'manage_projects.php' ? 'active' : '' ?>">Manage Projects</a></li>
            <li><a href="manage_experiences.php" class="<?= basename($_SERVER['PHP_SELF']) == 'manage_experiences.php' ? 'active' : '' ?>">Manage Experience</a></li>
            <li><a href="manage_certificates.php" class="<?= basename($_SERVER['PHP_SELF']) == 'manage_certificates.php' ? 'active' : '' ?>">Manage Certificates</a></li>
            <li><a href="../index.php" target="_blank">View Website ↗</a></li>
        </ul>
        <div class="sidebar-footer">
            <a href="logout.php">Logout</a>
        </div>
    </div>
    <div class="content">
