<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

if ($_SESSION['user']['role'] !== 'user') {
    header("Location: ../dashboard.php");
    exit();
}

$userId = $_SESSION['user']['user_id'];

$stmt = $conn->prepare("
SELECT u.name, u.email, m.member_id, m.phone, m.address
FROM users u
LEFT JOIN members m ON u.member_id = m.member_id
WHERE u.user_id = ?
");
$stmt->execute([$userId]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html>
<head>
<title>User Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    background: #f4f6f9;
}

/* Sidebar */
.sidebar {
    width: 250px;
    height: 100vh;
    position: fixed;
    background: #1f2937;
    color: white;
    padding-top: 20px;
}

.sidebar a {
    display: block;
    color: #cbd5e1;
    padding: 12px 20px;
    text-decoration: none;
    transition: 0.2s;
}

.sidebar a:hover {
    background: #374151;
    color: white;
}

/* Content */
.content {
    margin-left: 260px;
    padding: 20px;
}

/* Cards */
.stat-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
    }

    .content {
        margin-left: 0;
    }
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4 class="text-center mb-4">Library</h4>

    <a href="dashboard.php"><i class="fa fa-home me-2"></i> Dashboard</a>
    <a href="books.php"><i class="fa fa-book me-2"></i> View Books</a>
    <a href="mybooks.php"><i class="fa fa-bookmark me-2"></i> My Borrowed Books</a>
    <a href="../auth/logout.php"><i class="fa fa-sign-out-alt me-2"></i> Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Welcome, <?= htmlspecialchars($_SESSION['user']['name']); ?></h3>
    </div>

    <!-- USER INFO GRID -->
    <!-- PROFILE CARD -->
    <div class="card shadow-sm p-4 mb-4 border-0" style="border-radius: 12px;">

        <!-- <h5 class="mb-4"><i class="fa fa-user me-2"></i> Profile</h5> -->


        <div class="mb-3">
            <label class="form-label text-muted">
                <i class="fa fa-id-card me-2"></i> Member ID
            </label>
            <div class="form-control bg-light">
                <?= htmlspecialchars($user['member_id']) ?>
            </div>
        </div>

        
        <div class="mb-3">
            <label class="form-label text-muted">
                <i class="fa fa-user me-2"></i> Name
            </label>
            <div class="form-control bg-light">
                <?= htmlspecialchars($user['name']) ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label text-muted">
                <i class="fa fa-envelope me-2"></i> Email
            </label>
            <div class="form-control bg-light">
                <?= htmlspecialchars($user['email']) ?>
            </div>
        </div>

        
        <div class="mb-3">
            <label class="form-label text-muted">
                <i class="fa fa-phone me-2"></i> Phone
            </label>
            <div class="form-control bg-light">
                <?= htmlspecialchars($user['phone']) ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label text-muted">
                <i class="fa fa-location-dot me-2"></i> Address
            </label>
            <div class="form-control bg-light">
                <?= htmlspecialchars($user['address']) ?>
            </div>
        </div>

    </div>

</div>

</body>
</html>