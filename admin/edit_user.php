<?php
// session_start();
include '../config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    echo "Access Denied.";
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: user_crud.php");
    exit;
}

$id = $_GET['id'];

// Update user
if (isset($_POST['update'])) {
    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $hobbies = isset($_POST['hobbies']) ? implode(', ', $_POST['hobbies']) : '';

    $stmt = $conn->prepare("UPDATE users SET first_name=?, last_name=?, email=?, phone=?, hobbies=? WHERE id=?");
    $stmt->bind_param("sssssi", $first, $last, $email, $phone, $hobbies, $id);
    $stmt->execute();
    header("Location: user_crud.php");
    exit;
}

// Get current user data
$user = $conn->query("SELECT * FROM users WHERE id = $id")->fetch_assoc();
$hobbyList = explode(', ', $user['hobbies']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-info text-white">
            <h4>Edit User</h4>
        </div>
        <div class="card-body">
            <form method="post">
                <div class="mb-3">
                    <input type="text" name="first_name" value="<?= $user['first_name'] ?>" class="form-control" required>
                </div>
                <div class="mb-3">
                    <input type="text" name="last_name" value="<?= $user['last_name'] ?>" class="form-control" required>
                </div>
                <div class="mb-3">
                    <input type="email" name="email" value="<?= $user['email'] ?>" class="form-control" required>
                </div>
                <div class="mb-3">
                    <input type="text" name="phone" value="<?= $user['phone'] ?>" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Hobbies:</label><br>
                    <?php
                    $allHobbies = ['Playing', 'Singing', 'Learning', 'Reading'];
                    foreach ($allHobbies as $hobby) {
                        $checked = in_array($hobby, $hobbyList) ? 'checked' : '';
                        echo "<input type='checkbox' name='hobbies[]' value='$hobby' $checked> $hobby ";
                    }
                    ?>
                </div>
                <button type="submit" name="update" class="btn btn-success">Update</button>
                <a href="user_crud.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
