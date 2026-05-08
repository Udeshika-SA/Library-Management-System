<?php 
include '../auth/admin_check.php';
include '../includes/header.php'; 
include '../config/db.php';

$id=$_GET['id'];

$book=$conn->prepare("SELECT * FROM books WHERE book_id=?");
$book->execute([$id]);
$data=$book->fetch();

if($_POST){
$conn->prepare("UPDATE books SET title=?,author=?,category=?,quantity=? WHERE book_id=?")
->execute([
$_POST['title'],
$_POST['author'],
$_POST['category'],
$_POST['quantity'],
$id
]);
header("Location:index.php");
}
?>

<div class="card shadow p-4 col-md-6">
<h4>Edit Book</h4>

<form method="POST">

<input class="form-control mb-2" name="title" value="<?= $data['title'] ?>">
<input class="form-control mb-2" name="author" value="<?= $data['author'] ?>">
<input class="form-control mb-2" name="category" value="<?= $data['category'] ?>">
<input class="form-control mb-2" name="quantity" value="<?= $data['quantity'] ?>">

<button class="btn btn-primary">Update</button>

</form>
</div>

<?php include '../includes/footer.php'; ?>