<?php include("../config/db.php"); ?>

<?php
$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f6f9;
        }

        .edit-card{
            border-radius:15px;
            box-shadow:0 10px 25px rgba(0,0,0,0.1);
            border:none;
        }

        .header{
            background: linear-gradient(135deg, #4e73df, #224abe);
            color:white;
            padding:20px;
            border-radius:15px 15px 0 0;
            text-align:center;
        }

        .btn-custom{
            border-radius:10px;
            padding:10px;
            font-weight:600;
        }
    </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center" style="min-height:90vh;">

    <div class="card edit-card" style="width:420px;">

        <!-- HEADER -->
        <div class="header">
            <h4 class="mb-0">✏️ Edit Product</h4>
            <small>Update product information</small>
        </div>

        <div class="card-body p-4">

            <form method="POST">

                <label class="form-label">Product Name</label>
                <input type="text" name="name"
                       class="form-control mb-3"
                       value="<?= $product['name'] ?>"
                       required>

                <label class="form-label">Description</label>
                <input type="text" name="description"
                       class="form-control mb-3"
                       value="<?= $product['description'] ?>">

                <label class="form-label">Price</label>
                <input type="number" name="price"
                       class="form-control mb-4"
                       value="<?= $product['price'] ?>"
                       required>

                <button class="btn btn-primary w-100 btn-custom">
                    💾 Update Product
                </button>

                <a href="dashboard.php" class="btn btn-light w-100 mt-2 btn-custom">
                    ⬅ Back to Dashboard
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>

<?php
if($_SERVER["REQUEST_METHOD"]=="POST"){

$stmt=$conn->prepare("UPDATE products SET name=?,description=?,price=? WHERE id=?");
$stmt->bind_param(
    "ssdi",
    $_POST['name'],
    $_POST['description'],
    $_POST['price'],
    $id
);

$stmt->execute();

echo "<script>
alert('Product updated successfully!');
window.location='dashboard.php';
</script>";
}


require __DIR__ . '/../vendor/autoload.php';

$pusher = new Pusher\Pusher(
  $_ENV['PUSHER_KEY'],
  $_ENV['PUSHER_SECRET'],
  $_ENV['PUSHER_APP_ID'],
  ['cluster'=>$_ENV['PUSHER_CLUSTER'], 'useTLS'=>true]
);

$pusher->trigger('inventory-channel','stock-update',[]);

?>