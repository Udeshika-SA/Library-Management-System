<?php 
include '../auth/admin_check.php';
include '../includes/header.php'; 
include '../config/db.php';

if($_POST){
$conn->prepare("CALL AddBook(?,?,?,?)")->execute([
$_POST['title'],
$_POST['author'],
$_POST['category'],
$_POST['quantity']
]);
header("Location:index.php");
}
?>

<!-- <div class="card shadow p-4 col-md-6">
<h4>Add Book</h4>

<form method="POST">

<input class="form-control mb-2" name="title" placeholder="Title" required>
<input class="form-control mb-2" name="author" placeholder="Author" required>
<input class="form-control mb-2" name="category" placeholder="Category" required>
<input class="form-control mb-2" name="quantity" type="number" placeholder="Quantity" required>

<button class="btn btn-success">Save</button>

</form>
</div> -->

<div class="container mt-4">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow p-4 border-0" style="border-radius: 12px;">

                <h4 class="mb-3">Add Book</h4>

                <form method="POST">

                    <div class="mb-3">
                        <input class="form-control bg-light"
                               name="title"
                               placeholder="Book title"
                               required>
                    </div>

                    <div class="mb-3">
                        <input class="form-control bg-light"
                               name="author"
                               placeholder="Author name"
                               required>
                    </div>

                    <div class="mb-3">
                        <input class="form-control bg-light"
                               name="category"
                               placeholder="Category"
                               required>
                    </div>

                    <div class="mb-3">
                        <input class="form-control bg-light"
                               name="quantity"
                               type="number"
                               min="1"
                               placeholder="Quantity"
                               required>
                    </div>

                    <button class="btn btn-success w-100">
                        Save Book
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>