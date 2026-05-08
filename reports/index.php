<?php 
include '../auth/admin_check.php';
include '../config/db.php'; 
include '../includes/header.php';


$books = $conn->query("SELECT COUNT(*) FROM books")->fetchColumn();
$borrow = $conn->query("SELECT COUNT(*) FROM borrow")->fetchColumn();
// $fines = $conn->query("SELECT SUM(amount) FROM fines")->fetchColumn();
?>

<h4>Reports</h4>

<div class="row">

<div class="col-md-4">
<div class="card bg-primary text-white p-3 text-center shadow">
<h5>Total Books</h5>
<h2><?= $books ?></h2>
</div>
</div>

<div class="col-md-4">
<div class="card bg-success text-white p-3 text-center shadow">
<h5>Borrowed</h5>
<h2><?= $borrow ?></h2>
</div>
</div>

<!-- <div class="col-md-4">
<div class="card bg-danger text-white p-3 text-center shadow">
<h5>Total Fines</h5>
<h2><?= $fines ?? 0 ?></h2>
</div>
</div> -->

</div>

<hr>

<h5>Borrowed Books</h5>

<table class="table table-striped">

<tr>
<th>Book</th>
<th>Member</th>
<th>Status</th>
</tr>

<?php
$data = $conn->query("SELECT * FROM borrowed_books")->fetchAll();
foreach($data as $d):
?>

<tr>
<td><?= $d['title'] ?></td>
<td><?= $d['name'] ?></td>
<td><?= $d['status'] ?></td>
</tr>

<?php endforeach; ?>

</table>

<?php include '../includes/footer.php'; ?>