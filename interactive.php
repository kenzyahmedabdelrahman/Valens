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
                <a href="login.php">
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
            <input type="submit" name="submit" value="Search" class="print-btn border-0 px-3 py-2 rounded text-white" style="background-color: #333;">
            <a href="interactive.php" class="btn btn-secondary py-2 px-3">Reset</a>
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
                        echo "<td>" . htmlspecialchars($row['customer_id']) . "</td>";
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

<footer class="main-footer">
    <div class="footer-container">
        <div class="footer-section about">
          <img src="ChatGPT_Image_Apr_29__2026__09_28_52_PM-removebg-preview.png" class="footer-img">
          <div class="footer-text">
            <h2 class="footer-logo">Valens</h2>
             <p>Where style meets comfort.<br> 
             Discover the perfect pieces to tell your home's story<br> 
             and elevate every corner of your life.</p>
          </div>
        </div>

        <div class="footer-section links">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="homenew2.php">Home</a></li>
                <li><a href="#">Shop</a></li>
                <li><a href="inspiration.php">Inspiration</a></li>
                <li><a href="contactus.php">Contact Us</a></li>
            </ul>
        </div>

        <div class="footer-section social">
            <h3>Follow Us</h3>
            <div class="social-icons">
                <a href="#"><i class="bi bi-instagram"></i><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-instagram" viewBox="0 0 16 16">
  <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.9 3.9 0 0 0-1.417.923A3.9 3.9 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.9 3.9 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.9 3.9 0 0 0-.923-1.417A3.9 3.9 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599s.453.546.598.92c.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.5 2.5 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.5 2.5 0 0 1-.92-.598 2.5 2.5 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233s.008-2.388.046-3.231c.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92s.546-.453.92-.598c.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92m-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217m0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334"/>
</svg>  Instagram</a><br>

 <a href="#"><i class="bi bi-facebook"></i><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-facebook" viewBox="0 0 16 16">
  <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951"/>
</svg>  Facebook</a><br>
                <a href="#"><i class="bi bi-whatsapp"></i><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-whatsapp" viewBox="0 0 16 16">
  <path d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232"/>
</svg>  Whatsapp</a><br>
               
                <a href="#"><i class="bi bi-envelope-fill"></i><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope-fill" viewBox="0 0 16 16">
  <path d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414zM0 4.697v7.104l5.803-3.558zM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586zm3.436-.586L16 11.801V4.697z"/>
</svg>  Gmail</a>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; 2026 Valens Decor. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>