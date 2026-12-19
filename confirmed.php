<?php
session_start();

if (isset($_POST['confirm'])) {
    $shipping_area = $_POST['shipping_area'];
    $address = $_POST['address'];
    $payment_method = $_POST['payment'];

    $total = 0;
    foreach ($_SESSION['cart'] as $stored_product) {
        $total += $stored_product['qunt'] * $stored_product['price'];
    }
    $overall_total = $total + 50;

    $conn2 = mysqli_connect("localhost", "root", "", "project");

    // Insert into order
    $stmt3 = "INSERT INTO `order` (`order_date`,`total_price`,`shipping`,`address`,`payment`,`customer_id`) 
              VALUES (NOW(), '$overall_total', '$shipping_area', '$address', '$payment_method', '".$_SESSION['customer_id']."')";
    mysqli_query($conn2, $stmt3);

    $order_id = mysqli_insert_id($conn2); // Capture order ID immediately

    // Insert each cart item into order_detail
    foreach ($_SESSION['cart'] as $stored_product) {
        $prod_id  = $stored_product['id'];
        $quantity = $stored_product['qunt'];
        $price    = $stored_product['price'];

        $stmt4 = "INSERT INTO `order_detail` (`prod_id`, `order_id`, `quantity`, `price`, `order_status`) 
                  VALUES ('$prod_id', '$order_id', '$quantity', '$price', 'Processing')";
        mysqli_query($conn2, $stmt4);
    }

    // Clear the cart
    $_SESSION['cart'] = array();
    $_SESSION['cartItemCount'] = 0;
    $_SESSION['total'] = 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="stylesheet.css" type="text/css">
</head>
<body>
    <div style="padding: 50px; text-align: center;">
        <h1 align="center" class="confirmed1">Thank You for Your Order, <?php echo $_SESSION['username']; ?>!</h1>
        <img src="confirm.png" alt="Order Approved" style="width: 300px; height: 300px; display: block; margin-left: auto; margin-right: auto;">
        <br>
        <?php 
        $conn = mysqli_connect("localhost", "root", "", "project");
        $stmt = "SELECT order_date FROM `order` WHERE customer_id = '".$_SESSION['customer_id']."' ORDER BY order_date DESC LIMIT 1";
        $result = mysqli_query($conn, $stmt);
        $date = mysqli_fetch_array($result);
        $TA = date('d-m-y', strtotime($date['order_date'] . ' + 5 days'));
        ?>
        <p align="center" class="confirmed2">Your order has been confirmed and is being processed. <br> Estimated delivery time is <?php echo $TA; ?></p>
        <span><a href="homenew3.php" class="btn print-btn">Continue Shopping</a></span>
        <span><a href="logout.php" class="btn print-btn">Logout</a></span>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>