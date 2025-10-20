<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_GET['index']) && is_numeric($_GET['index']) && isset($_SESSION['cart'][$_GET['index']])) {
    $index = (int)$_GET['index'];
    unset($_SESSION['cart'][$index]);
    $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex the array
}

header("Location: cart.php");
exit();
?>
