<?php include("../includes/header.php"); ?>
<?php include("../config/db.php"); ?>

<div class="container mt-3">

<h3>Add Product</h3>

<div class="card p-3 shadow-sm">

<form method="POST">

    <input type="text" name="name" class="form-control mb-2" placeholder="Product Name" required>

    <input type="text" name="desc" class="form-control mb-2" placeholder="Description">

    <input type="number" name="price" class="form-control mb-3" placeholder="Price" required>

    <button class="btn btn-primary w-100">Save Product</button>

</form>

</div>

<?php
$name = $_POST['name'];
$desc = $_POST['desc'];
$price = $_POST['price'];

// SAVE TO DATABASE
$conn->query("
    INSERT INTO products (name, description, price, quantity)
    VALUES ('$name', '$desc', '$price', 0)
");

// PUSHER TRIGGER
require __DIR__ . '/../vendor/autoload.php';

$options = array(
    'cluster' => 'ap1',
    'useTLS' => true
);

$pusher = new Pusher\Pusher(
    'df4a1d3bc8f670ef0bb1',
    '18ef8e87ed15b7565128',
    '2141457',
    $options
);

$data['message'] = "New product added: $name";

$pusher->trigger('my-channel', 'my-event', $data);

echo "success";
exit;
?>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$("#productForm").submit(function(e){
    e.preventDefault();

    $.ajax({
        url: "add_product.php",
        type: "POST",
        data: $(this).serialize(),
        success: function(response){
            $("#result").html("<div class='alert alert-success'>Product Added Successfully!</div>");
            $("#productForm")[0].reset();
        }
    });
});
</script>