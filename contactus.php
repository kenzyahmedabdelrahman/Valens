<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>contactus</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
   <link rel="stylesheet" href="stylesheet.css" type="text/css">

</head>
  
<body class="auth-page">

    <!-- NAVBAR --> 
    <?php include('navbar.php'); ?>
    <div class="contact-container">

        <div class="contact-left">
            <h1>Contact Us</h1>

            <p>
                We'd love to hear from you. Whether you have questions about products, orders, or collaborations, our team is here to help.
            </p>

            <div class="contact-info">
                <p>support@valens.com</p>
                <p> +20 123 456 7890</p>
                <p> Cairo, Egypt</p>
            </div>
        </div>

        <div class="contact-right">

            <input type="text" placeholder="Your Name">

            <input type="email" placeholder="Email Address">

            <textarea placeholder="Write your message here..."></textarea>
  

            <button class="contact-btn">
                Send Message
            </button>

        </div>

    </div>

</div>
<?php include('footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>