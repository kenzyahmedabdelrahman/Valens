<!DOCTYPE html>
<html lang="en">
<head>
  <title>category</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
   <link rel="stylesheet" href="stylesheet.css" type="text/css">

</head>

<body class="auth-page">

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
<div class="main-content">
<div class="signup-wrapper">

    <div class="signup-container">

        <div class="signup-header">
            <h1>Add Category</h1>

            <p>
                Organise your products into elegant collections and curated aesthetics.
            </p>
        </div>

        <form method="POST" class="signup-form">

            <div class="form-row">
                <input type="text" name="category_keywords" placeholder="Category Name">

                <input type="number" name="no_products" placeholder="Number of Products">
            </div>

            <div class="form-row">
                <input type="text" name="color_pref" placeholder="Colour Preference">
            </div>

            <button type="submit" class="signup-btn" name="save">
                Save Category
            </button>

        </form>

<?php

if(isset($_POST['save']))
{
    $category = $_POST['category_keywords'];
    $products = $_POST['no_products'];
    $color = $_POST['color_pref'];

    if($category == null || $products == null || $color == null)
    {
        echo "<p style='color:#6D3A3C; margin-top:20px;'>Fill all required fields</p>";
    }

    else
    {

        $conn = mysqli_connect("localhost","root","","project");

        $stmt = "INSERT INTO category(category_keywords,no_products,color_pref)

        VALUES('$category','$products','$color')";

        $result = mysqli_query($conn,$stmt);

        if($result == TRUE)
        {
            echo "<p style='color:#361319; margin-top:20px;'>Category Added Successfully</p>";
        }

        else
        {
            echo "<p style='color:red; margin-top:20px;'>Error Adding Category</p>";
        }

    }

}

?>

    </div>

</div>
</div>
     

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>