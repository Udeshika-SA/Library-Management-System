<?php
session_start();
include '../config/db.php';

/* =========================
   SECURITY CHECK
========================= */
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

/* =========================
   FETCH BOOKS ONLY
========================= */
$books = $conn->query("SELECT * FROM books")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Books</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    background: #f8f9fa;
}

/* SIDEBAR */
.sidebar {
    width: 250px;
    height: 100vh;
    position: fixed;
    background: #1f2937;
    color: white;
    padding-top: 20px;
}

.sidebar h4 {
    font-weight: 600;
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

/* CONTENT */
.content {
    margin-left: 260px;
    padding: 20px;
}

/* HEADER */
.page-title {
    font-weight: 600;
    color: #1f2937;
}

/* BOOK CARD */
.book-card {
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    transition: 0.2s;
    background: #fff;
}

.book-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.06);
    border-color: #d1d5db;
}

.book-title {
    font-weight: 600;
    color: #111827;
}

.book-meta {
    color: #6b7280;
    font-size: 14px;
}

.qty-badge {
    display: inline-block;
    padding: 4px 10px;
    font-size: 12px;
    border-radius: 20px;
    background: #f3f4f6;
    color: #374151;
}

/* MOBILE */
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

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="page-title">Available Books</h3>
        <span class="text-muted">
            Welcome, <?= htmlspecialchars($_SESSION['user']['name']); ?>
        </span>
    </div>

    <!-- BOOK GRID -->
    <div class="row">

        <?php foreach($books as $b): ?>
        <div class="col-md-4 mb-4">

            <div class="card book-card p-3">

                <h5 class="book-title">
                    <i class="fa fa-book me-2 text-secondary"></i>
                    <?= htmlspecialchars($b['title']) ?>
                </h5>

                <p class="book-meta mb-2">
                    <i class="fa fa-user me-2"></i>
                    <?= htmlspecialchars($b['author']) ?>
                </p>

                <span class="qty-badge">
                    Qty: <?= $b['quantity'] ?>
                </span>

            </div>

        </div>
        <?php endforeach; ?>

    </div>

</div>

</body>
</html>