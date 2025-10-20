<?php
session_start();
include_once("config.php");
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header("Location: cart.php");
    exit();
}
$t_item = isset($_SESSION['t_item']) ? $_SESSION['t_item'] : 0;
$total = isset($_SESSION['total']) ? $_SESSION['total'] : 0;

if(isset($_POST["btn_order"]))
{
    $name=$_POST['name'];
    $phone=$_POST['phone'];
    $email=$_POST['email'];
    $house=$_POST['address'];
    $pincode=$_POST['pincode'];
    $state=$_POST['state'];
    $address=$house.", ".$pincode.", ".$state;
    $payment_method="Cash on Delivery";

    $product_name = array_column($_SESSION['cart'], 'name');
    $product_name = implode(", ", $product_name);
    
    $product_qunatity = array_column($_SESSION['cart'], 'quantity');
    $product_qunatity = implode(", ", $product_qunatity);

    $product_size = array_column($_SESSION['cart'], 'size');
    $product_size = implode(", ", $product_size);

    $order = "INSERT INTO orders VALUES(NULL, '$name', '$phone', '$address','$email', '$payment_method', '$product_name', '$product_size', '$product_qunatity', $t_item, $total)";
    if($data=$c->query($order)==true)
    {
        unset($_SESSION['cart']);
        unset($_SESSION['t_item']);
        unset($_SESSION['total']);

        header("Location: notification.php");
        exit();
    }
    else
    {
        echo "Error: " . $c->error;
    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f5f5f5; margin: 0; padding: 20px; }
        .container { width: 50%; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0px 0px 10px gray; }
        h2 { text-align: center; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-top: 5px; }
        .form-row { display: flex; gap: 10px; margin-bottom: 15px; }
        .form-row .form-group { flex: 1; }
        .btn { background: black; color: white; padding: 10px; width: 100%; border: none; cursor: pointer; }
        .btn:hover { background: gray; }
        .summary { text-align: right; margin-top: 10px; }
        #creditCardField, #upiField { display: none; }
    </style>
</head>
<body>

<div class="container">
    <h2>Checkout</h2>
    <form action="" method="POST" onsubmit="return validatePayment()">
        
        <div class="form-row">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" required>
            </div>
        </div>

        <div class="form-row">
        <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="text" id="phone" name="phone" required>
        </div>
        <div class="form-group">
                <label for="phone">Email Address</label>
                <input type="text" id="phone" name="email" required>
        </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="address">House No, Street No</label>
                <input type="text" id="address" name="address" required>
            </div>
            <div class="form-group">
                <label for="city">City</label>
                <input type="text" id="city" name="city" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="pincode">Pincode</label>
                <input type="text" id="pincode" name="pincode" required>
            </div>
            <div class="form-group">
                <label for="state">State</label>
                <input type="text" id="state" name="state" required>
            </div>
        </div>

        <!-- Payment Method -->
        <div class="form-group">
            <label for="payment">Payment Method</label>
            <select id="payment" name="payment" required>
                <option value="cod">Cash on Delivery</option>
            </select>
        </div>

        <div class="summary">
            <p>Total Items: <strong><?php echo $t_item; ?></strong></p>
            <h5>Total: ₹ <strong><?php echo number_format($total, 2); ?></strong></h5>
        </div>
      
        <button type="submit" class="btn" name="btn_order">Place Order</button>
    </form>
</div>

</body>
</html>
