<?php

$conn = mysqli_connect("localhost","root","","project");

if(!$conn){
    die("Connection Failed");
}

/* ===== TOTAL PRODUCTS ===== */

$product_query = "SELECT COUNT(*) AS total_products FROM product";
$product_result = mysqli_query($conn, $product_query);
$product_data = mysqli_fetch_assoc($product_result);

$total_products = $product_data['total_products'];

/* ===== TOTAL CATEGORIES ===== */

$category_query = "SELECT COUNT(*) AS total_categories FROM category";
$category_result = mysqli_query($conn, $category_query);
$category_data = mysqli_fetch_assoc($category_result);

$total_categories = $category_data['total_categories'];

/* ===== TOTAL CUSTOMERS ===== */

$customer_query = "SELECT COUNT(*) AS total_customers FROM customer";
$customer_result = mysqli_query($conn, $customer_query);
$customer_data = mysqli_fetch_assoc($customer_result);

$total_customers = $customer_data['total_customers'];

/* ===== RECENT PRODUCTS ===== */

$recent_products = "SELECT * FROM product ORDER BY prod_id DESC LIMIT 5";
$recent_result = mysqli_query($conn, $recent_products);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Valens Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="stylesheet.css" rel="stylesheet">

</head>

<body>

<div class="dashboard-wrapper">

    <!-- SIDEBAR -->

    <div class="sidebar">

        <div class="sidebar-logo">
            VALENS
        </div>

        <ul class="sidebar-menu">

            <li>
                <a href="admin.php" class="active-link">
                    Dashboard
                </a>
            </li>

            <li>
                <a href="products.php">
                    Products
                </a>
            </li>

            <li>
                <a href="category.php">
                    Categories
                </a>
            </li>

            <li>
                <a href="reports.php">
                    Reports
                </a>
            </li>


            <li>
                <a href="homenew2.php">
                    Website Home
                </a>
            </li>

            <li>
                <a href="logout.php">
                    Logout
                </a>
            </li>

        </ul>

    </div>

    <!-- MAIN -->

    <div class="dashboard-main">

        <!-- TOP -->

        <div class="dashboard-top">

            <h1>Dashboard</h1>

            <div class="admin-profile">

                <div class="admin-circle"></div>

                <div>
                    <h5>Admin</h5>
                    <p>Valens Manager</p>
                </div>

            </div>

        </div>

        <!-- STATS -->

        <div class="stats-container">

            <div class="stat-card">
                <h3>Total Products</h3>
                <h2><?php echo $total_products; ?></h2>
                <p>Products inside database</p>
            </div>

            <div class="stat-card">
                <h3>Total Categories</h3>
                <h2><?php echo $total_categories; ?></h2>
                <p>Available categories</p>
            </div>

            <div class="stat-card">
                <h3>Total Customers</h3>
                <h2><?php echo $total_customers; ?></h2>
                <p>Registered users</p>
            </div>

        </div>

         <!-- GRID -->

<div class="dashboard-grid">

    <!-- RECENT ORDERS -->

    <div class="orders-box">

        <h2>Recent Orders</h2>

        <table class="table-ad">

            <thead>

                <tr>
                    <th>Order ID</th>
                    <th>Order Date</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>

            </thead>

            <tbody>

            <?php

            $orders_query = mysqli_query($conn,
            "SELECT * FROM `order`
             ORDER BY order_id DESC
             LIMIT 5");

            while($order = mysqli_fetch_assoc($orders_query)){

            ?>

                <tr>

                    <td>
                        #<?php echo $order['order_id']; ?>
                    </td>

                    <td>
                        <?php echo $order['order_date']; ?>
                    </td>

                    <td>
                        EGP <?php echo $order['total_price']; ?>
                    </td>

                    <td>

                        <span class="status completed">
                            Completed
                        </span>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

       
</div>

            </div>

        </div>

    </div>

</div>

</body>
</html>