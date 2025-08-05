<?php
include '../config.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">My Profile</h4>
        </div>
        <div class="card-body">
            <p><strong>Name:</strong> <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($user['phone']) ?></p>
            <p><strong>Hobbies:</strong> <?= htmlspecialchars($user['hobbies']) ?></p>
            <p><strong>Role:</strong> <?= ucfirst(htmlspecialchars($user['role'])) ?></p>
        </div>
        <div class="card-footer text-end">
            <a href="../dashboard.php" class="btn btn-secondary btn-sm">Back to Dashboard</a>
            <a href="../logout.php" class="btn btn-danger btn-sm">Logout</

