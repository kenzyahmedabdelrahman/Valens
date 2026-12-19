<?php
// ==========================================
// Starting a session
// ==========================================
session_start();

if (!isset($_SESSION['cart'])) {    
    $_SESSION['cart'] = array();
}

// ==========================================
// Handle Remove Button Click trash
// ==========================================
if (isset($_POST['remove_id'])) {
    $remove_id = $_POST['remove_id'];

    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $remove_id) {
            if ($item['qunt'] > 1) {
                // If quantity > 1, just subtract 1 from the quantity,total and cart item count
                $_SESSION['cart'][$key]['qunt']--;
                $_SESSION['cartItemCount']--;
                $_SESSION['total'] -= $item['price'];
            } else {
                // If quantity is 1, remove the item completely by unsetting it, and update total and cart item count
                unset($_SESSION['cart'][$key]);
                $_SESSION['cartItemCount']--;
                $_SESSION['total'] -= $item['price'];
            }
            break; // Stop looping once we found the item
        }
    }

    // Redirect to the same page to avoid re-submitting on refresh
    header("Location: cart.php");
    exit();
}

// ==========================================
// Calculate total
// ==========================================
$total = 0;

foreach ($_SESSION['cart'] as $stored_product) {
    $total += $stored_product['qunt'] * $stored_product['price'];
}

$_SESSION['total'] = $total; //at the end we store the total in the session to use it in the confirmed page without calculating it again there  

// ==========================================
// Extract IDs and quantities
// ==========================================
$ids = [];
$q = [];

foreach ($_SESSION['cart'] as $stored_product) {
    $ids[] = $stored_product['id'];
    $q[] = $stored_product['qunt'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="stylesheet.css">
</head>
<body style="background-color: linen">

<!-- ==================== HEADER ==================== -->
<?php include('navbar.php') ?>

<?php
echo "<h1 align='center' class='text-center cart-title'>Your Cart</h1>";
//if cart is empty show empty cart message and image and link to products page
if (empty($_SESSION['cart'])) {
    echo "<div class='empty-cart'>
        <h3>Your cart is empty :(</h3>
        <img src='empty_cart.png' alt='Empty Cart' width='400' height='400'>
        <p>Add some products first.</p>
        <a href='all_products1.php' class='btn btn-warning'>Browse Products</a>
    </div>";

} else if (!empty($ids)) { //if cart is not empty show the products in the cart

    $conn1 = mysqli_connect("localhost", "root", "", "project");
    $stmt1 = "SELECT * FROM product WHERE prod_id IN (" . implode(",", $ids) . ")"; 
    $result2 = mysqli_query($conn1, $stmt1);

    echo "<table border='0' width='60%' align='center'>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Remove</th>
                </tr>
            </thead>
            <tbody>";

    while ($row = mysqli_fetch_array($result2)) { //7etet el cart table
        for ($i = 0; $i < count($ids); $i++) {
            if ($row['prod_id'] === $ids[$i]) {
                echo "<tr align='center'>
                        <td><img src='" . $row['prod_img'] . "' width='100' height='100'></td>
                        <td>" . $row['product_name'] . "</td>
                        <td>" . $row['price'] . "</td>
                        <td>" . $q[$i] . "</td>
                      <td>
                            <form method='post' action='cart.php'>
                                <input type='hidden' name='remove_id' value='" . $row['prod_id'] . "'>
                                <button type='submit' class='btn'>
                                    <img src='./trash.png' style='width: 30px; height: 30px;'>
                                </button>
                            </form>
                        </td>
                      </tr>";
            }
        }
    }
$overall_total = $total + 50; // Total + Shipping
    echo "</tbody>
       <tfoot>
            <tr align='center'>
               <td><a href='all_products1.php' class='btn btn-continue'>Continue Shopping</a></td>
               
               <td></td>
               
               <td></td>
               
               <td><span class='cart-total-span'><b>Cart Total: $$total</b></span></td>
               
               <td><span class='shipping-span'><b>Shipping: $50</b></span></td>
            </tr>
          </tfoot>
         </table>
         <h4 align='center'>Overall Total: $ $overall_total</h4>
         
<form action='confirmed.php' method='post'>
<h4><label>Select shipping area</label></h4>
<select name='shipping_area'>
    <option value='Select Area' default hidden>Select Area</option>
    <option value='Zayed'>Zayed</option>
    <option value='Tagamoa'>Tagamoa</option>
    <option value='Maadi'>Maadi</option>
    <option value='Alexandria'>Alexandria</option>
    </select> <input type='text' placeholder='Enter your address in detail' name='address' required>
<h4>Select your payment method</h4>
    <input type='radio' id='credit' name='payment' value='credit' required>
    <label>Credit Card</label><br>
    <input type='radio' id='paypal' name='payment' value='paypal' required>
    <label>InstaPay</label><br>
    <input type='radio' id='cash' name='payment' value='cash' required>
    <label>Cash on Delivery</label><br><br>
    <input type='submit' value='Confirm Order' class='btn btn-success' name='confirm'>
</form>";

}
?>
<?php include('footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
