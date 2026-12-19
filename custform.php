<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="stylesheet.css">
</head>
<body class="report-page">
   <div class="sidebar">
        <div class="sidebar-logo">
            VALENS
        </div>
        <ul class="sidebar-menu">
            <li>
                <a href="admin.php">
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
                <a href="reports.php" class="active-link">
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
<div class="report-container">
    <a href="reports.php" class="back-btn">Back</a><br>
    <h1 class="report-title">Customer Report</h1>
    <p>Generated on: <?php echo date("Y-m-d H:i"); ?></p>

    <form action="" method="post" class="mb-4 bg-light p-3 rounded border">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-bold">Search by Username:</label>
                <input type="text" name="username" class="form-control" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Search by Email:</label>
                <input type="text" name="email" class="form-control" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Preferences:</label>
                <select name="preferences" class="form-select">
                    <?php $pref = isset($_POST['preferences']) ? $_POST['preferences'] : ''; ?>
                    <option value="" <?php echo $pref == '' ? 'selected' : ''; ?>>All Preferences</option>
                    <option value="modern" <?php echo $pref == 'modern' ? 'selected' : ''; ?>>Modern</option>
                    <option value="classic" <?php echo $pref == 'classic' ? 'selected' : ''; ?>>Classic</option>
                    <option value="vintage" <?php echo $pref == 'vintage' ? 'selected' : ''; ?>>Vintage</option>
                    <option value="minimalist" <?php echo $pref == 'minimalist' ? 'selected' : ''; ?>>Minimalist</option>
                    <option value="clean girl" <?php echo $pref == 'clean girl' ? 'selected' : ''; ?>>Clean Girl</option>
                </select>
            </div>
        </div>
        <div class="mt-3">
            <input type="submit" name="submit" value="Search" class="print-btn border-0 px-3 py-2 rounded " style="background-color: #280B0F;">
            <a href="custform.php" class="btn btn-secondary py-2 px-3">Reset</a>
        </div>
    </form>

    <?php
    if (isset($_POST["submit"])) {
        $conn = mysqli_connect("localhost", "root", "", "project");
        
        // Sanitize inputs slightly to avoid breaking query strings
        $username    = mysqli_real_escape_string($conn, $_POST["username"]);
        $email       = mysqli_real_escape_string($conn, $_POST["email"]);
        $preferences = mysqli_real_escape_string($conn, $_POST["preferences"]);

        $stmt = "SELECT customer_id, username, email, phone_num, preferences
                 FROM customer
                 WHERE 1=1";

        if ($username != "") {
            $stmt = $stmt . " AND username LIKE '%$username%'";
        }

        if ($email != "") {
            $stmt = $stmt . " AND email LIKE '%$email%'";
        }

        if ($preferences != "") {
            $stmt = $stmt . " AND preferences = '$preferences'";
        }

        $result = mysqli_query($conn, $stmt);

        echo "<h3>Results:</h3>";
        ?>
        
        <table border="2" cellspacing="2" cellpadding="5">
            <thead>
                <tr>
                    <th>customer_id</th>
                    <th>username</th>
                    <th>email</th>
                    <th>phone_num</th>
                    <th>preferences</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $found = false;
                if ($result) {
                    while ($row = mysqli_fetch_array($result)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['customer_id']) . "</td>"; //btsayev ay special char as string 3ady
                        echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['phone_num']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['preferences']) . "</td>";
                        echo "</tr>";
                        $found = true;
                    }
                }

                if (!$found) {
                    echo "<tr><td colspan='5'>No customers found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
        <?php
        $conn->close();
    }
    ?>
    
    <br>
    <button class="print-btn" onclick="window.print()">Print Report</button>
    <br><br>
    
</div>
</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>