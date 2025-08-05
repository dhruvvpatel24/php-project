<?php
include 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$role = $user['role'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Welcome, <?= ucfirst($role) ?></h4>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>

        <div class="card-body">
            <?php if ($role === 'admin'): ?>
                <p class="fs-5">Admin Options:</p>
                <a href="admin/user_crud.php" class="btn btn-success mb-2">User Management</a>
                <a href="admin/profile.php" class="btn btn-info mb-2">My Profile</a>
            <?php else: ?>
                <p class="fs-5">User Options:</p>
                <a href="user/profile.php" class="btn btn-primary mb-2">My Profile</a>
            <?php endif; ?>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
