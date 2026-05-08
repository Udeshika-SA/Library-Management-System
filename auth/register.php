<?php
session_start();
include '../config/db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // STEP 1: check if user is already a member
    $stmt = $conn->prepare("SELECT * FROM members WHERE email=?");
    $stmt->execute([$email]);
    $member = $stmt->fetch();

    if (!$member) {
        $message = "❌ You are not a registered member. Contact admin.";
    } else {

        // STEP 2: check if already registered in users table
        $check = $conn->prepare("SELECT * FROM users WHERE email=?");
        $check->execute([$email]);

        if ($check->fetch()) {
            $message = "⚠️ You are already registered. Please login.";
        } else {

            // STEP 3: create user account
            $stmt = $conn->prepare("
                INSERT INTO users (name, email, password, role, member_id)
                VALUES (?, ?, ?, 'user', ?)
            ");

            $stmt->execute([
                $member['name'],
                $email,
                $password,
                $member['member_id']
            ]);

            $message = "✅ Registration successful! You can login now.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>User Register</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #4e73df, #1cc88a);
    height: 100vh;
}

.card {
    border-radius: 15px;
}
</style>

</head>

<body>

<div class="container d-flex align-items-center justify-content-center vh-100">

<div class="card shadow-lg p-4 col-md-5">

<h3 class="text-center mb-3">User Registration</h3>

<?php if($message): ?>
<div class="alert alert-info text-center">
    <?= $message ?>
</div>
<?php endif; ?>

<form method="POST">

<div class="mb-3">
<label>Email (Use your member email)</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button class="btn btn-primary w-100">Register</button>

</form>

<hr>

<a href="login.php" class="btn btn-link w-100">Already have account? Login</a>

</div>

</div>

</body>
</html>