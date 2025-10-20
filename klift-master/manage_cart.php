<?php

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_to_cart'])) {
    $product = [
        'name' => $_POST['product_name'],
        'type' => $_POST['product_type'],
        'price' => $_POST['product_price'],
        'size' => $_POST['product_size'],
        'quantity' => $_POST['product_quantity']
    ];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $_SESSION['cart'][] = $product; // Add new product to cart session

    header("Location: cart.php"); // Redirect to cart page
    exit();
}
?>
