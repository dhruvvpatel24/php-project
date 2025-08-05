<?php
include 'config.php';

if (isset($_POST['register'])) {
    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $hobbies = isset($_POST['hobbies']) ? implode(", ", $_POST['hobbies']) : '';
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    $role = $_POST['role'];

    if ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $check = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $res = $check->get_result();

        if ($res->num_rows > 0) {
            $error = "Email already exists!";
        } else {
            $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, phone, hobbies, password, role) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssss", $first, $last, $email, $phone, $hobbies, $hashed, $role);
            if ($stmt->execute()) {
                header("Location: login.php");
                exit;
            } else {
                $error = "Registration failed!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Basic Validation Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header text-center bg-success text-white">
                    <h4>Register</h4>
                </div>
                <div class="card-body">
                    <?php if (!empty($error)) : ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    <form method="post" id="registerForm" onsubmit="return validateForm();">
                        <div class="mb-3">
                            <input type="text" name="first_name" id="first_name" class="form-control" placeholder="First Name">
                        </div>
                        <div class="mb-3">
                            <input type="text" name="last_name" id="last_name" class="form-control" placeholder="Last Name">
                        </div>
                        <div class="mb-3">
                            <input type="text" name="email" id="email" class="form-control" placeholder="Email">
                        </div>
                        <div class="mb-3">
                            <input type="text" name="phone" id="phone" class="form-control" placeholder="Phone">
                        </div>
                        <div class="mb-3">
                            <label>Hobbies:</label><br>
                            <input type="checkbox" name="hobbies[]" value="Playing" class="hobby"> Playing
                            <input type="checkbox" name="hobbies[]" value="Singing" class="hobby"> Singing
                            <input type="checkbox" name="hobbies[]" value="Learning" class="hobby"> Learning
                            <input type="checkbox" name="hobbies[]" value="Reading" class="hobby"> Reading
                        </div>
                        <div class="mb-3">
                            <input type="password" name="password" id="password" class="form-control" placeholder="Password">
                        </div>
                        <div class="mb-3">
                            <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Confirm Password">
                        </div>
                        <div class="mb-3">
                            <select name="role" id="role" class="form-select">
                                <option value="">-- Select Role --</option>
                                <option value="user">User</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div id="error" class="text-danger mb-3"></div>
                        <button type="submit" name="register" class="btn btn-success w-100">Register</button>
                    </form>
                </div>
                <div class="card-footer text-center">
                    Already have an account? <a href="login.php">Login</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function validateForm() {
    let first = document.getElementById("first_name").value.trim();
    let last = document.getElementById("last_name").value.trim();
    let email = document.getElementById("email").value.trim();
    let phone = document.getElementById("phone").value.trim();
    let password = document.getElementById("password").value;
    let confirm = document.getElementById("confirm_password").value;
    let role = document.getElementById("role").value;
    let hobbies = document.querySelectorAll(".hobby:checked");
    let errorBox = document.getElementById("error");

    if (first === "" || last === "" || email === "" || phone === "" || password === "" || confirm === "" || role === "") {
        errorBox.innerText = "All fields are required.";
        return false;
    }

    if (hobbies.length === 0) {
        errorBox.innerText = "Please select at least one hobby.";
        return false;
    }

    if (password !== confirm) {
        errorBox.innerText = "Passwords do not match.";
        return false;
    }

    return true; // allow form submit
}
</script>

</body>
</html>
