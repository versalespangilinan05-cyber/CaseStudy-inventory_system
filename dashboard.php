<?php 
require_once "../config/env.php";
include("../config/db.php"); 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inventory Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">
     
    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Inventory Dashboard</h3>

        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            Add Product
        </button>

        <a href="../auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>

    <!-- SUMMARY -->
    <div class="row mb-4" id="summaryBox">

        <?php
        $totalProducts = $conn->query("SELECT COUNT(*) as t FROM products")->fetch_assoc()['t'];
        $totalStock = $conn->query("SELECT SUM(quantity) as t FROM products")->fetch_assoc()['t'];
        $lowStock = $conn->query("SELECT COUNT(*) as t FROM products WHERE quantity <= 5")->fetch_assoc()['t'];
        ?>

        <div class="col-md-4 bg-primary text-white p-3 rounded">
            Products: <?= $totalProducts ?>
        </div>

        <div class="col-md-4 bg-success text-white p-3 rounded">
            Stock: <?= $totalStock ?? 0 ?>
        </div>

        <div class="col-md-4 bg-danger text-white p-3 rounded">
            Low: <?= $lowStock ?>
        </div>

    </div>

    <!-- TABLE -->
    <div class="card">
        <div class="card-header bg-dark text-white">Products</div>

        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th width="350">Actions</th>
                    </tr>
                </thead>

                <tbody id="productTable">
                    <?php include("fetch_products.php"); ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- ================= ADD MODAL ================= -->
<div class="modal fade" id="addModal">
<div class="modal-dialog">
<div class="modal-content">

<div class="modal-header bg-primary text-white">
    <h5>Add Product</h5>
</div>

<div class="modal-body">

<form id="addForm">

<input name="name" class="form-control mb-2" placeholder="Name" required>
<input name="desc" class="form-control mb-2" placeholder="Description">
<input name="price" type="number" class="form-control mb-2" placeholder="Price" required>

<button class="btn btn-success w-100">Save</button>

</form>

</div>

</div>
</div>
</div>

<!-- ================= EDIT MODAL ================= -->
<div class="modal fade" id="editModal">
<div class="modal-dialog">
<div class="modal-content">

<div class="modal-header bg-warning">
    <h5>Edit Product</h5>
</div>

<div class="modal-body">

<input type="hidden" id="edit_id">

<input id="edit_name" class="form-control mb-2">
<input id="edit_desc" class="form-control mb-2">
<input id="edit_price" class="form-control mb-2">

<button class="btn btn-primary w-100" onclick="updateProduct()">Update</button>

</div>

</div>
</div>
</div>

<!-- ================= PUSHER ================= -->
<script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>

<script>
var pusher = new Pusher('df4a1d3bc8f670ef0bb1', {
    cluster: 'ap1'
});

var channel = pusher.subscribe('my-channel');

channel.bind('my-event', function(data) {

    console.log("Event received:", data);

    if (!data.name || !data.price) {
        console.log("Invalid data:", data);
        return;
    }

    // 🔥 ADD ROW (NO REFRESH)
    let row = `
        <tr>
            <td>${data.name}</td>
            <td>${data.price}</td>
            <td>0</td>
            <td>Just Added</td>
        </tr>
    `;

    document.getElementById("productTable")
        .insertAdjacentHTML("afterbegin", row);

    // 🔥 UPDATE SUMMARY (simple + safe)
    let summary = document.querySelector("#summaryBox .bg-primary");

    if (summary) {
        let match = summary.innerText.match(/\d+/);
        let count = match ? parseInt(match[0]) : 0;

        summary.innerHTML = "Products: " + (count + 1);
    }

});
</script>

<!-- ================= JS ================= -->

<script>

// ADD PRODUCT (NO REFRESH)
document.getElementById("addForm").addEventListener("submit", function(e){
    e.preventDefault();

    fetch("add_product.php", {
        method: "POST",
        body: new FormData(this)
    }).then(() => {
        this.reset();
        bootstrap.Modal.getInstance(document.getElementById("addModal")).hide();
    });
});

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>