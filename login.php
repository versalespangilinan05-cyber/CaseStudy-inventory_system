<?php
session_start();
include("../config/db.php");

if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role'] == 'admin') {
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../user/dashboard.php");
    }
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];
    $selected_role = $_POST['role'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {

        if ($user['role'] != $selected_role) {
            $error = "Wrong role selected!";
        } else {

            $_SESSION['user'] = $user;

            if ($user['role'] == 'admin') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../user/dashboard.php");
            }

            exit();
        }

    } else {
        $error = "Invalid login";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(120deg, #1e3c72, #2a5298);
    height: 100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.card {
    width:350px;
    padding:20px;
    border-radius:15px;
}
</style>
</head>

<body>

<div class="card">

<h3 class="text-center mb-3">Login</h3>

<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="POST">

<input type="email" name="email" class="form-control mb-2" placeholder="Email" required>

<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

<select name="role" class="form-control mb-3" required>
    <option value="">Login as...</option>
    <option value="user">User</option>
    <option value="admin">Admin</option>
</select>

<button class="btn btn-primary w-100">Login</button>

</form>

<p class="text-center mt-2">
    No account? <a href="register.php">Register</a>
</p>

</div>

</body>
</html>