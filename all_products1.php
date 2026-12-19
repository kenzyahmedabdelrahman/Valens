<?php
session_start();

// 1. DATABASE CONNECTION
$conn = mysqli_connect("localhost", "root", "", "project");
if (!$conn) {
    die("Connection Failed");
}

// 2. GET USER INFO FROM SESSION
$customer_id = $_SESSION['customer_id'];
$username = $_SESSION['username'];

// 3. CART LOGIC
if (isset($_POST['AddToCart'])) {
    $prodcode = $_POST['prodcode'];
    $qty = (isset($_POST['quantity']) && (int)$_POST['quantity'] >= 1) ? (int)$_POST['quantity'] : 1; // ADD THIS
    $product_info_stmt = "SELECT * FROM `product` WHERE `prod_id` = $prodcode";
    $result3 = mysqli_query($conn, $product_info_stmt);
    while($prodset = mysqli_fetch_array($result3)) {
        $product = [
            "id" => $prodset['prod_id'],
            "name" => $prodset['product_name'],
            "price" => $prodset['price'],
            "image" => $prodset['prod_img'],
            "qunt" => $qty          
        ];
    }
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
        $_SESSION['cart'][] = $product;
        $_SESSION['cartItemCount'] += $qty;  
    } else {
        $ids = [];
        foreach ($_SESSION['cart'] as $stortd_product) {
            $ids[] = $stortd_product['id'];
        }
        if (!in_array($product['id'], $ids)) {
            $_SESSION['cart'][] = $product;
            $_SESSION['cartItemCount'] += $qty;  
                    } else {
            foreach ($_SESSION['cart'] as $key => $stortd_product) {
                if ($product['id'] == $stortd_product['id']) {
                    $_SESSION['cart'][$key]['qunt'] += $qty;  
                }
            }
            $_SESSION['cartItemCount'] += $qty;  
        }
    }
}
if (isset($_POST['BuyNow'])) {
    $prodcode = $_POST['prodcode'];
    $qty = (isset($_POST['quantity']) && (int)$_POST['quantity'] >= 1) ? (int)$_POST['quantity'] : 1; 
    $product_info_stmt = "SELECT * FROM `product` WHERE `prod_id` = $prodcode";
    $result3 = mysqli_query($conn, $product_info_stmt);
    while($prodset = mysqli_fetch_array($result3)) {
        $product = [
            "id" => $prodset['prod_id'],
            "name" => $prodset['product_name'],
            "price" => $prodset['price'],
            "image" => $prodset['prod_img'],
            "qunt" => $qty          
        ];
    }
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
        $_SESSION['cart'][] = $product;
        $_SESSION['cartItemCount'] += $qty;  
    } else {
        $ids = [];
        foreach ($_SESSION['cart'] as $stortd_product) {
            $ids[] = $stortd_product['id'];
        }
        if (!in_array($product['id'], $ids)) {
            $_SESSION['cart'][] = $product;
            $_SESSION['cartItemCount'] += $qty;  
        } else {
            foreach ($_SESSION['cart'] as $key => $stortd_product) {
                if ($product['id'] == $stortd_product['id']) {
                    $_SESSION['cart'][$key]['qunt'] += $qty;  
                }
            }
            $_SESSION['cartItemCount'] += $qty; 
        }
    }header("Location: cart.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Clean Girl Collection</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="stylesheet.css" type="text/css">

</head>

<body>

<?php include('navbar.php'); ?>

<!-- ===== PRODUCTS PAGE ===== -->

<div class="products-page">

    <!-- HERO SECTION -->

    <div class="products-header2 all-prod-header">

       

    </div>

    <!-- PRODUCTS -->
            


    <div class="products-container">

        <div class="products-grid">

            <?php

            $conn = mysqli_connect("localhost", "root", "", "project");

            if(!$conn){
                die("Connection Failed");
            }

            $stmt = "SELECT * FROM product WHERE category_id IN ('3' , '4');";

            $result = mysqli_query($conn, $stmt);

            while($row = mysqli_fetch_array($result)){

            ?>

             <!-- PRODUCT FORM -->
            <form method="post" action="">

                <div class="product-card">

                    <!-- IMAGE -->
                    <div class="product-image-box">

                        <img src="<?php echo $row['prod_img']; ?>"
                             class="product-image"
                             alt="Product Image">

                    </div>

                    <!-- PRODUCT INFO -->
                    <div class="product-info">

                        <h2 class="product-title">

                            <?php echo $row['product_name']; ?>

                        </h2>

                          <!-- PRODUCT ID -->
        <input type="hidden"
               name="prodcode"
               value="<?php echo $row['prod_id']; ?>">

        <!-- QUANTITY INPUT -->
        <input type="hidden"
               name="quantity"
               id="qty-input<?php echo $row['prod_id']; ?>"
               value="1">

        <!-- QUANTITY -->
        <div class="qty-wrapper">

            <button type="button"
                    class="qty-btn"
                    onclick="changeQty<?php echo $row['prod_id']; ?>(-1)">

                -

            </button>

            <span class="qty-display"
                  id="qty-display<?php echo $row['prod_id']; ?>">

                1

            </span>

            <button type="button"
                    class="qty-btn"
                    onclick="changeQty<?php echo $row['prod_id']; ?>(1)">

                +

            </button>

        </div>

        <!-- TOTAL -->
        <p class="product-total">

            Total:
            EGP

            <span id="total<?php echo $row['prod_id']; ?>">

                <?php echo $row['price']; ?>

            </span>

        </p>
                        <!-- BUTTONS -->
                        <div class="product-buttons">

                            <!-- ADD TO CART -->
                            <input type="submit"
                                   class="btn-cart"
                                   value="Add To Cart"
                                   name="AddToCart">

                            <!-- BUY NOW -->
                            <input type="submit"  class="btn-buy" value="Buy Now" name="BuyNow">
                                  
                        </div>

                        <!-- VIEW DETAILS -->
                        <button type="button"
                                class="btn-details"
                                data-bs-toggle="modal"
                                data-bs-target="#productModal<?php echo $row['prod_id']; ?>">

                            View Details

                        </button>

                    </div>

                </div>

            </form>

            <!-- MODAL -->
            <div class="modal fade"
                 id="productModal<?php echo $row['prod_id']; ?>"
                 tabindex="-1">

                <div class="modal-dialog modal-dialog-centered modal-lg">

                    <div class="modal-content custom-modal">

                        <div class="modal-body">

                            <div class="row align-items-center">

                                <!-- IMAGE -->
                                <div class="col-md-6">

                                    <img src="<?php echo $row['prod_img']; ?>"
                                         class="img-fluid modal-product-image">

                                </div>

                                <!-- DETAILS -->
                                <div class="col-md-6">

                                    <h3 class="modal-product-name">

                                        <?php echo $row['product_name']; ?>

                                    </h3>

                                    <p class="modal-price">

                                        EGP <?php echo $row['price']; ?>

                                    </p>

                                    <p class="modal-description">

                                        <?php echo nl2br($row['description']); ?>

                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>
<!-- JS -->
<script>

let qty<?php echo $row['prod_id']; ?> = 1;

const price<?php echo $row['prod_id']; ?> =
<?php echo $row['price']; ?>;

function changeQty<?php echo $row['prod_id']; ?>(amount){

    qty<?php echo $row['prod_id']; ?> += amount;

    if(qty<?php echo $row['prod_id']; ?> < 1){

        qty<?php echo $row['prod_id']; ?> = 1;
    }

    document.getElementById(
    'qty-display<?php echo $row['prod_id']; ?>'
    ).innerText =
    qty<?php echo $row['prod_id']; ?>;

    document.getElementById(
    'qty-input<?php echo $row['prod_id']; ?>'
    ).value =
    qty<?php echo $row['prod_id']; ?>;

    let total =
    qty<?php echo $row['prod_id']; ?>
    *
    price<?php echo $row['prod_id']; ?>;

    document.getElementById(
    'total<?php echo $row['prod_id']; ?>'
    ).innerText = total;
}

</script>
            <?php
            }
            ?>

        </div>

    </div>

</div>
<!--pagination-->
<nav aria-label="Page navigation example">
  <ul class="pagination pagination-lg">
    <li class="page-item">
      <a class="page-link" href="all_products1.php" aria-label="Previous">
        <span aria-hidden="true">&laquo;</span>
      </a>
    </li>
    <li class="page-item"><a class="page-link" href="all_products1.php">1</a></li>
    <li class="page-item"><a class="page-link" href="all_products2.php">2</a></li>
    <li class="page-item">
      <a class="page-link" href="all_products2.php" aria-label="Next">
        <span aria-hidden="true">&raquo;</span>
      </a>
    </li>
  </ul>
</nav>

<?php include('footer.php'); ?>
<!-- ===== BOOTSTRAP ===== -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

<!--back-to-top js joudy-->
<!-- the actual button-->
<button id="back-top" onclick="scrollToTop()" title="Back to top" type="button">↑</button>

<!-- external bonding with js files-->
<script src="back-to-top.js"></script>
</body>

</html>