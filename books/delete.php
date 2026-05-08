<?php
include '../auth/admin_check.php';
include '../config/db.php';

$id = $_GET['id'];

// Check if book is used in borrow table
$check = $conn->prepare("SELECT COUNT(*) FROM borrow WHERE book_id=?");
$check->execute([$id]);
$count = $check->fetchColumn();

if($count > 0){
    // Book is in use → cannot delete
    header("Location:index.php?error=Book is used in borrow records");
    exit;
}

// Safe delete
$conn->prepare("DELETE FROM books WHERE book_id=?")
->execute([$id]);

header("Location:index.php?success=Book deleted");
exit;
?>