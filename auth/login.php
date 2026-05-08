<?php
session_start();
include '../config/db.php';

/* =========================
   IF ALREADY LOGGED IN
========================= */
if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role'] === 'admin') {
        header("Location: ../dashboard.php");
    } else {
        header("Location: ../user/dashboard.php");
    }
    exit();
}

/* =========================
   LOGIN PROCESS
========================= */
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    $u = $stmt->fetch();

    if ($u && password_verify($password, $u['password'])) {

        $_SESSION['user'] = [
            'user_id' => $u['user_id'],
            'name' => $u['name'],
            'email' => $u['email'],
            'role' => $u['role']
        ];

        if ($u['role'] === 'admin') {
            header("Location: ../dashboard.php");
        } else {
            header("Location: ../user/dashboard.php");
        }
        exit();

    } else {
        $error = "Invalid email or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login - Library System</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #4e73df, #1cc88a);
    height: 100vh;
}

.login-card {
    border-radius: 15px;
}

.form-control:focus {
    box-shadow: none;
    border-color: #4e73df;
}

.btn-custom {
    background-color: #4e73df;
    color: white;
}

.btn-custom:hover {
    background-color: #2e59d9;
}

.logo {
    font-size: 28px;
    font-weight: bold;
    color: #4e73df;
}
</style>

</head>

<body>

<div class="container d-flex align-items-center justify-content-center vh-100">

<div class="card login-card shadow-lg p-4 col-md-4 col-sm-10">

<div class="text-center mb-4">
    <div class="logo">Library Management System</div>
    <p class="text-muted">Login to your account</p>
</div>


<?php if(!empty($error)): ?>
<div class="alert alert-danger text-center">
    <?= $error ?>
</div>
<?php endif; ?>

<form method="POST">

<div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" placeholder="Enter email" required>
</div>

<div class="mb-3">
    <label>Password</label>
    <input type="password" name="password" class="form-control" placeholder="Enter password" required>
</div>

<button class="btn btn-custom w-100">Login</button>

<div class="text-center mt-4">
    <a href="register.php" class="btn btn-link w-100"> Don't have an account? Register </a>
</div>

</form>

</div>

</div>

</body>
</html>