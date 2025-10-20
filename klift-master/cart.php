<?php
session_start();


if (isset($_POST['update_quantity'])) {
    $key = $_POST['product_key'];
    $new_quantity = intval($_POST['new_quantity']);
    if ($new_quantity > 0) {
        $_SESSION['cart'][$key]['quantity'] = $new_quantity;
    }
}


if (isset($_GET['remove'])) {
    $removeKey = $_GET['remove'];
    unset($_SESSION['cart'][$removeKey]);
    if (empty($_SESSION['cart'])) {
        unset($_SESSION['cart']);
    }
    header("Location: cart.php");
    exit;
}


include_once("header.php");


if (isset($_SESSION['any']) && !empty($_SESSION['any'])) {
    $link = "checkout.php"; 
} else {
    $link = "login.php"; 
}

$total = 0;
$t_item = 0;

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $key => $item) {
        $total += $item['price'] * $item['quantity'];
        $t_item += $item['quantity'];
    }
}

// Store values in session before proceeding to checkout
$_SESSION['t_item'] = $t_item;
$_SESSION['total'] = $total;

?>


<style>
       body {
        background: black;
        color: black;
    }
    .cart-container {
        width: 90%;
        margin: auto;
        padding: 20px;
        background: #aca8a5;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
        margin-top: 150px;
    }
    .cart-table {
        width: 100%;
        border-collapse: collapse;
    }
    .cart-table th, .cart-table td {
        padding: 15px;
        text-align: center;
        border-bottom: 1px solid #ddd;
    }
    .cart-table img {
        width: 80px;
        height: 80px;
        border-radius: 5px;
        border: 1px solid #ccc;
    }
    .cart-title {
        text-align: center;
        margin: 20px 0;
        font-size: 24px;
        font-weight: bold;
    }
    .btn-remove {
        padding: 8px 12px;
        background: black;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        font-size: 14px;
    }
    .btn-remove:hover {
        background:rgb(209, 209, 209);
        border: 1px solid black;
        color: rgb(103, 56, 56);
    }
    .btn-checkout {
        display: block;
        width: 200px;
        margin: 20px auto;
        padding: 10px;
        background: black;
        border: 1px solid white;
        color: white;
        text-align: center;
        text-decoration: none;
        border-radius: 5px;
        font-size: 16px;
    }
    .btn-checkout:hover {
        background:rgb(209, 209, 209);
        border: 1px solid black;
        color: rgb(103, 56, 56);
    }
    .cart_img {
        width: 100px;
        height: 100px;
        margin-left: 46%;
    }
    #cart_product_no_of_items{
    width: 150px;
    height: 25px;
    /* border: 1px solid black; */
    display: flex;
    margin-left: 100px;
}
#cart_number_add{
    width: 25px;
    height: 25px;
    border: 1px solid black;
    border-radius: 3px;
    text-align: center;
    background-color: transparent;
}
.cart_number_display{
    width: 80px;
    height: 25px;
    border: 1px solid black;
    margin-left: 10px;
    text-align: center;
    border-radius: 5px;
    background-color: transparent;
}
#cart_number_remove{
    width: 25px;
    height: 25px;
    border: 1px solid black;
    border-radius: 3px;
    margin-left: 10px;
    text-align: center;
    background-color: transparent;
}
</style>

<script>
    function product_count(action, id) {
        var inputField = document.getElementById('quantity_' + id);
        var newQuantity = parseInt(inputField.value) || 1;

        if (action === 'add') {
            newQuantity++;
        } else if (action === 'remove' && newQuantity > 1) {
            newQuantity--;
        }

        inputField.value = newQuantity;

        
        updateCartQuantity(id, newQuantity);
    }

    function updateCartQuantity(productKey, newQuantity) {
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "cart.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
                location.reload(); 
            }
        };
        xhr.send("update_quantity=1&product_key=" + productKey + "&new_quantity=" + newQuantity);
    }
</script>

<div class="cart-container">
    <h2 class="cart-title">Your Shopping Cart</h2>

    <?php if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])): ?>
        <img src="./images/cart1.jpg" alt="" class="cart_img">
        <p style="text-align:center; font-size:18px;">Your Cart Is Empty.</p>
        <p style="text-align:center; font-size:18px;"><a href="./product.php" style="color:black;">Please Add Some Products.</a></p>
    <?php else: ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Price</th>
                    <th>Size</th>
                    <th>Quantity</th>
                    <th>Remove</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total = 0;
                $t_item=0;
                foreach ($_SESSION['cart'] as $key => $item):
                    $total += $item['price'] * $item['quantity'];
                    $t_item=$t_item+$item['quantity'];
                ?>
                <tr>
                    <td><img src="<?php echo $item['image']; ?>" alt="Product"></td>
                    <td><?php echo $item['name']; ?></td>
                    <td><?php echo $item['type']; ?></td>
                    <td>₹ <?php echo number_format($item['price'], 2); ?></td>
                    <td><?php echo $item['size']; ?></td>
                    <td>
                        <div id="cart_product_no_of_items">
                            <input type="button" id="cart_number_add" value="+" onclick="product_count('add', '<?php echo $key; ?>')" />
                            <input type="text" class="cart_number_display" id="quantity_<?php echo $key; ?>" value="<?php echo $item['quantity']; ?>" readonly />
                            <input type="button" id="cart_number_remove" value="-" onclick="product_count('remove', '<?php echo $key; ?>')" />
                        </div>
                    </td>
                    <td><a href="cart.php?remove=<?php echo $key; ?>" class="btn-remove">Remove</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div style="display:inline;">
                <p style="text-align:right; margin-top:10px;">Total Item: <?php echo $t_item; ?></p>
                <h5 style="text-align:right; margin-top:10px;">Total: ₹ <?php echo number_format($total, 2); ?></h5>
        </div>

        <a href="<?php echo $link; ?>" class="btn-checkout">Proceed to Checkout</a>
    <?php endif; ?>
</div>

<?php include_once("footer.php"); ?>
