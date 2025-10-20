<?php
include_once("header.php"); 
include_once("config.php");

$select = "SELECT * FROM product";
$data = $c->query($select);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_to_cart'])) {
    $product = [
        'name' => $_POST['product_name'],
        'image' => $_POST['product_image'],
        'type' => $_POST['product_type'],
        'price' => $_POST['product_price'],
        'size' => $_POST['product_size'],
        'quantity' => 1 // Default quantity set to 1
    ];

    // Initialize cart if not set
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Check if product already exists in cart
    $product_exists = false;
    foreach ($_SESSION['cart'] as &$cart_item) {
        if ($cart_item['name'] === $product['name']) {
            $cart_item['quantity'] += 1; // Increase quantity
            $product_exists = true;
            break;
        }
    }

    // If product does not exist, add it
    if (!$product_exists) {
        $_SESSION['cart'][] = $product;
    }

    echo "<script>alert('Product added to cart!'); window.location='product.php';</script>";
}
?>

<style>
    .product-container {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        padding: 20px;
    }
    .card {
        width: 100%;
        max-width: 300px;
        height: 450px;
        padding: 15px;
        background-color: white;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        text-align: center;
    }
    body {
        background: #eee;
    }
    .btn-primary {
        margin-top: 15px;
    }
    .product_img {
        width: 250px;
        height: 200px;
        border: 1px solid blueviolet;
    }
</style>
</head>
<body>

<section class="home-slider js-fullheight owl-carousel">
  <div class="slider-item js-fullheight" style="background-image:url(images/living_room/img12.jpg);">
    <div class="overlay"></div>
    <div class="container">
      <div class="row slider-text justify-content-center align-items-center">
        <div class="col-md-7 col-sm-12 text-center ftco-animate">
          <h1 class="mb-3 mt-5 bread">Products</h1>
          <p class="breadcrumbs"><span class="mr-2"><a href="index.php">Home</a></span> <span>Products</span></p>
        </div>
      </div>
    </div>
  </div>
</section>

<div style="background-color: black;">
    <div class="container mt-5" style="width: 100%; margin-left:7%; border:1px solid black; background-color: black;">
        <div class="product-container">
            <?php while ($row = $data->fetch_assoc()) { 
                if ($row['Status'] == 1) { ?>
                <div class="card p-3 bg-white">
                    <img src="<?php echo $row['Image']; ?>" class="product_img">
                    <div class="stats mt-2">
                        <div class="d-flex justify-content-between p-price"><span>Name</span><span><?php echo $row['Name']; ?></span></div>
                        <div class="d-flex justify-content-between p-price"><span>Type</span><span><?php echo $row['Type']; ?></span></div>
                        <div class="d-flex justify-content-between p-price"><span>Price</span><span>₹ <?php echo $row['Price']; ?></span></div>
                        <div class="d-flex justify-content-between p-price"><span>Size</span><span><?php echo $row['Size']; ?></span></div>
                        <div class="d-flex justify-content-between p-price"><span>Quantity</span><span><?php echo $row['Quantity']; ?></span></div>
                    </div>
                    <form method="POST" action="">
                        <input type="hidden" name="product_name" value="<?php echo $row['Name']; ?>" />
                        <input type="hidden" name="product_image" value="<?php echo $row['Image']; ?>" />
                        <input type="hidden" name="product_type" value="<?php echo $row['Type']; ?>" />
                        <input type="hidden" name="product_price" value="<?php echo $row['Price']; ?>" />
                        <input type="hidden" name="product_size" value="<?php echo $row['Size']; ?>" />
                        <button type="submit" name="add_to_cart" class="btn btn-primary">Add to Cart</button>
                    </form>
                </div>
            <?php } } ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<div style="margin-top: 50px;"></div>

<?php include_once("footer.php"); ?>
