<?php 
include '../auth/admin_check.php';
include '../includes/header.php'; 
include '../config/db.php';

/* SEARCH */
$search = "";

if(isset($_GET['search']))
{
    $search = trim($_GET['search']);

    $stmt = $conn->prepare("
        SELECT * FROM books 
        WHERE title LIKE ? 
        OR author LIKE ?
        OR category LIKE ?
    ");

    $keyword = "%$search%";

    $stmt->execute([$keyword, $keyword, $keyword]);

    $books = $stmt->fetchAll();
}
else
{
    $books = $conn->query("SELECT * FROM books")->fetchAll();
}
?>

<div class="d-flex justify-content-between mb-3">
    <h4>Books</h4>
    <a href="add.php" class="btn btn-primary">+ Add Book</a>
</div>

<!-- SEARCH BAR -->
<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" 
               name="search" 
               class="form-control"
               placeholder="Search books..."
               value="<?= htmlspecialchars($search) ?>">

        <button type="submit" class="btn btn-dark">
            Search
        </button>
    </div>
</form>

<div class="card shadow p-3">

<table class="table table-hover">
<thead>
<tr>
<th>ID</th>
<th>Title</th>
<th>Author</th>
<th>Category</th>
<th>Qty</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php if(count($books) > 0): ?>

<?php foreach($books as $b): ?>
<tr>
<td><?= $b['book_id'] ?></td>
<td><?= $b['title'] ?></td>
<td><?= $b['author'] ?></td>
<td><?= $b['category'] ?></td>
<td><?= $b['quantity'] ?></td>
<td>
<a href="edit.php?id=<?= $b['book_id'] ?>" class="btn btn-warning btn-sm">Edit</a>

<a href="delete.php?id=<?= $b['book_id'] ?>" 
   class="btn btn-danger btn-sm"
   onclick="return confirm('Are you sure?')">
    Delete
</a>
</td>
</tr>
<?php endforeach; ?>

<?php else: ?>

<tr>
<td colspan="6" class="text-center">No books found</td>
</tr>

<?php endif; ?>

</tbody>
</table>

</div>

<?php include '../includes/footer.php'; ?>