<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Valens - Home</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="stylesheetnew2.css">
</head>
<body>

 <nav class="navbar navbar-expand-lg bg-body-tertiary fixed-top">

  <div class="container-fluid">
   <a class="navbar-brand" href="#">
  <img src="ChatGPT_Image_Apr_29__2026__09_28_52_PM-removebg-preview.png" alt="ValensLogo" width="50" height="50" class="d-inline-block align-top">
</a>

<!-- home -->
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="homenew2.php">Home</a>
        </li>

        <!-- contact -->
        <li class="nav-item">
          <a class="nav-link" href="login.php">Contact</a>
        </li>

        <!-- dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link" href="login.php" role="button"  aria-expanded="false">
            Show products
          </a>

      

        <!-- about us -->
        <li class="nav-item">
          <a class="nav-link" href="login.php">About</a>
        </li>

        <!-- search -->
      </ul>
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search"  aria-label="Search" />
        <button class="btn btn-custom" type="submit">Search</button>
      </form>
    </div>

    <!-- Login/signup -->
    <li class="nav-item">
          <a class="nav-link1" href="login.php">Login</a>
        </li>
         <span class="seperator">/</span>
        <li class="nav-item">
          <a class="nav-link1" href="signup.php"> Signup</a>
        </li>



  </div>
</nav>

    <!-- <div class="text">
        <p >Welcome!</p>
    </div> -->
<!--carousel-->
    <id id="carouselExample" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="ChatGPT Image Apr 29, 2026, 08_31_57 PM.png" class="d-block w-100" alt="Slide 1" style="max-height: 500px; object-fit: cover;">
                <div class="overcarousel"> <!--over carousel-->


                  <din class="container">
                    <div class="carouseltextover">Shop Your 
                      </div>
                       <div class="carouseltextover1">Room Vibe  <i class="heart"></i> <!--heart shape-->
                      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-suit-heart-fill" viewBox="0 0 16 16">
  <path d="M4 1c2.21 0 4 1.755 4 3.92C8 2.755 9.79 1 12 1s4 1.755 4 3.92c0 3.263-3.234 4.414-7.608 9.608a.513.513 0 0 1-.784 0C3.234 9.334 0 8.183 0 4.92 0 2.755 1.79 1 4 1"/>
</svg><div>  <br> <br> <div class="carouseltextover2">
            Elevate your room with our decor
        </div>
    
        <div class="carouseltextover3">
            Mirrors, vases, lamps, and more!
        </div><a href="login.php" class="btn-inspocarousel">Inspiration</a> </div>
                      </div>
                         
                     
                  </din>
                </div>
            </div>
            <div class="carousel-item">
                <img src="clean.png" class="d-block w-100" alt="Slide 2" style="max-height: 500px; object-fit: cover;">
                <div class="overcarousel"> <!--over carousel-->
                      <!-- small/sale img over slide2 -->
        <img src="7622526b3b9987a763c3ec36e1d608e7-removebg-preview.png" class="floating-img" >
                </div>
            </div>
            <div class="carousel-item">
                <img src="ChatGPT Image Apr 29, 2026, 08_49_01 PM.png" class="d-block w-100" alt="Slide 3" style="max-height: 500px; object-fit: cover;">
                <div class="overcarousel"> <!--over carousel-->
                
                </div>
            </div>
        </div>
   
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
        </button>
    </div>

<!--cards/containers our aesthetic-->
<!--first card-->
<div class="container my-5">
  <div class="shop" text-center>
    <h2>Shop by aesthetic</h2>
    <p>Discover Vibe that speaks to you <i class="stars"></i><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="stars" viewBox="0 0 16 16">
  <path d="M7.657 6.247c.11-.33.576-.33.686 0l.645 1.937a2.89 2.89 0 0 0 1.829 1.828l1.936.645c.33.11.33.576 0 .686l-1.937.645a2.89 2.89 0 0 0-1.828 1.829l-.645 1.936a.361.361 0 0 1-.686 0l-.645-1.937a2.89 2.89 0 0 0-1.828-1.828l-1.937-.645a.361.361 0 0 1 0-.686l1.937-.645a2.89 2.89 0 0 0 1.828-1.828zM3.794 1.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387A1.73 1.73 0 0 0 4.593 5.69l-.387 1.162a.217.217 0 0 1-.412 0L3.407 5.69A1.73 1.73 0 0 0 2.31 4.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387A1.73 1.73 0 0 0 3.407 2.31zM10.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.16 1.16 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.16 1.16 0 0 0-.732-.732L9.1 2.137a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732z"/>
</svg></p>
  </div>
    <div class="row g-5">   <!--g for spaces between cards-->
        <!-- first card -->
        <div class="col-md-3">
            <div class="card">
                <img src="it all feels like a dream 💛.jpg" class="card-img-top" alt="...">
                <div class="card-img-overlay">
                    <h5 class="card-title1">Vintage</h5>
                    <a href="login.php" class="stretched-link"></a>
                </div>
            </div>
        </div>

        <!-- second card -->
        <div class="col-md-3">
            <div class="card">
                <img src="21 Minimalist Living Room Decor Ideas You’ll Want to Try Immediately.jpg" class="card-img-top" alt="...">
                <div class="card-img-overlay">
                    <h5 class="card-title2">Minimalist</h5>
                    <a href="login.php" class="stretched-link"></a>
                </div>
            </div>
        </div>

        <!-- third card -->
        <div class="col-md-3">
            <div class="card">
                <img src="Breathing Spring into Dark Academia _ A Seasonal Guide.jpg" class="card-img-top" alt="...">
                <div class="card-img-overlay">
                    <h5 class="card-title3">Classic</h5>
                    <a href="login.php" class="stretched-link"></a>
                </div>
            </div>
        </div>

        <!-- fourth card -->
        <div class="col-md-3">
            <div class="card">
                <img src="35 Adorable Cute Bedroom Ideas to Create Your Dreamy Sanctuary.jpg" class="card-img-top" alt="...">
                <div class="card-img-overlay">
                    <h5 class="card-title4">Clean</h5>
                    <a href="login.php" class="stretched-link"></a>
                </div>
            </div>
        </div>

    </div> 
</div> 
<?php include('footer.php'); ?>
 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>

</script>
</body>
</html>