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
    <!-- beg style js -->
      <style>#page-loader { position:fixed; top:0; left:0; width:100%; height:100%; background:#C6B39A; z-index:9999; display:flex; flex-direction:column; align-items:center; justify-content:center; transition:opacity 0.2s ease; }

#page-loader.hidden { opacity:0; pointer-events:none; }

.loader-spinner { width:70px; height:70px; border:7px solid #e0e0e0; border-top-color:#361319; border-radius:50%; animation:spin 0.3s linear infinite; }

@keyframes spin { to { transform:rotate(360deg); } }

.loader-text { margin-top:16px; font-family:Cormorant Garamond Bold; font-size: 40px; color:#361319; font-weight: bolder; }
</style>
    <!-- end style js -->
</head>
<body>
<div id="page-loader"><div class="loader-spinner"></div><p class="loader-text">Welcome to Valens!</p></div>
 <nav class="navbar navbar-expand-lg bg-body-tertiary fixed-top">

 <!--offcanvas(filter)just the button the rest of code outside the nav to avoid overlap undercarousel-->
  <div class="container-fluid">
                 <button class="btn-filter" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight" style="border: none;"><i class="bi bi-list"></i><svg xmlns="http://www.w3.org/2000/svg" width="45" height="30" fill="currentColor" class="bi bi-list" viewBox="0 0 16 16">
  <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5"/>
</svg></button>
   <a class="navbar-brand" href="#">
  <img src="ChatGPT_Image_Apr_29__2026__09_28_52_PM-removebg-preview.png" alt="ValensLogo" width="50" height="50" class="d-inline-block align-top">
</a>

<!-- home -->
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="homenew3.php">Home</a>
        </li>

        <!-- contact -->
        <li class="nav-item">
          <a class="nav-link" href="contactus.php">Contact</a>
        </li>

        <!-- dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link" href="all_products1.php" role="button"  aria-expanded="false">
            Show products
          </a>

      

        <!-- about us -->
        <li class="nav-item">
          <a class="nav-link" href="about.php">About</a>
        </li>

        <!-- search -->
      </ul>
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search"  aria-label="Search" />
        <button class="btn btn-custom" type="submit">Search</button>
      </form>
    </div>
    <div><img src="profile_pic.png" alt="Profile Picture" width="40" height="40" class="profile-pic"></div>

    
       
<!--cart-->

<div>
  <a href="cart.php" class="btn-cart" style="text-decoration: none; display: inline-flex; align-items: center; gap: 5px;">
    
    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="#C6B39A" class="bi bi-cart-check-fill" viewBox="0 0 16 16">
      <path d="M.5 1a.5.5 0 0 0 0 1h1.11l.401 1.607 1.498 7.985A.5.5 0 0 0 4 12h1a2 2 0 1 0 0 4 2 2 0 0 0 0-4h7a2 2 0 1 0 0 4 2 2 0 0 0 0-4h1a.5.5 0 0 0 .491-.408l1.5-8A.5.5 0 0 0 14.5 3H2.89l-.405-1.621A.5.5 0 0 0 2 1zM6 14a1 1 0 1 1-2 0 1 1 0 0 1 2 0m7 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0m-1.646-7.646-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L8 8.293l2.646-2.647a.5.5 0 0 1 .708.708"/>
    </svg>
  <span style="color: #C6B39A; font-weight: bold;">
      (<?php echo isset($_SESSION['cartItemCount']) ? $_SESSION['cartItemCount'] : 0; ?>)
    </span>
  </a>
</div>
</nav>
<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasLeftLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="offcanvasRightLabel">HELLO,  <?php echo $_SESSION['username']?><i class="heart"></i> <!--heart shape-->
                      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-suit-heart-fill" viewBox="0 0 16 16">
  <path d="M4 1c2.21 0 4 1.755 4 3.92C8 2.755 9.79 1 12 1s4 1.755 4 3.92c0 3.263-3.234 4.414-7.608 9.608a.513.513 0 0 1-.784 0C3.234 9.334 0 8.183 0 4.92 0 2.755 1.79 1 4 1"/>
</svg></h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button><!--3lamet el x elly fo2-->
  </div>
  <hr>
  <div class="offcanvas-body"> <!--kol 7aga gowa el filter-->
    <div><a href="homenew2.php" class="btn-home"><i class="bi bi-house-heart-fill"></i><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-house-heart-fill" viewBox="0 0 16 16">
  <path d="M7.293 1.5a1 1 0 0 1 1.414 0L11 3.793V2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v3.293l2.354 2.353a.5.5 0 0 1-.708.707L8 2.207 1.354 8.853a.5.5 0 1 1-.708-.707z"/>
  <path d="m14 9.293-6-6-6 6V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5zm-6-.811c1.664-1.673 5.825 1.254 0 5.018-5.825-3.764-1.664-6.691 0-5.018"/>
</svg>  HOME</a></div>

<div> <a href="inspiration.php" class="btn-inspo"><i class="bi bi-shine"></i><svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" fill="currentColor" class="bi bi-shine" viewBox="0 0 16 16">
  <path d="m3.127 10.604 3.135-1.76.053-.153-.053-.085H6.11l-.525-.032-1.791-.048-1.554-.065-1.505-.08-.38-.081L0 7.832l.036-.234.32-.214.455.04 1.009.069 1.513.105 1.097.064 1.626.17h.259l.036-.105-.089-.065-.068-.064-1.566-1.062-1.695-1.121-.887-.646-.48-.327-.243-.306-.104-.67.435-.48.585.04.15.04.593.456 1.267.981 1.654 1.218.242.202.097-.068.012-.049-.109-.181-.9-1.626-.96-1.655-.428-.686-.113-.411a2 2 0 0 1-.068-.484l.496-.674L4.446 0l.662.089.279.242.411.94.666 1.48 1.033 2.014.302.597.162.553.06.17h.105v-.097l.085-1.134.157-1.392.154-1.792.052-.504.25-.605.497-.327.387.186.319.456-.045.294-.19 1.23-.37 1.93-.243 1.29h.142l.161-.16.654-.868 1.097-1.372.484-.545.565-.601.363-.287h.686l.505.751-.226.775-.707.895-.585.759-.839 1.13-.524.904.048.072.125-.012 1.897-.403 1.024-.186 1.223-.21.553.258.06.263-.218.536-1.307.323-1.533.307-2.284.54-.028.02.032.04 1.029.098.44.024h1.077l2.005.15.525.346.315.424-.053.323-.807.411-3.631-.863-.872-.218h-.12v.073l.726.71 1.331 1.202 1.667 1.55.084.383-.214.302-.226-.032-1.464-1.101-.565-.497-1.28-1.077h-.084v.113l.295.432 1.557 2.34.08.718-.112.234-.404.141-.444-.08-.911-1.28-.94-1.44-.759-1.291-.093.053-.448 4.821-.21.246-.484.186-.403-.307-.214-.496.214-.98.258-1.28.21-1.016.19-1.263.112-.42-.008-.028-.092.012-.953 1.307-1.448 1.957-1.146 1.227-.274.109-.477-.247.045-.44.266-.39 1.586-2.018.956-1.25.617-.723-.004-.105h-.036l-4.212 2.736-.75.096-.324-.302.04-.496.154-.162 1.267-.871z"/>
</svg>  To Inspire You</a> </div>

<div> <a href="bestsellers.php" class="btn-inspo"><i class="bi bi-arrow-through-heart"></i><svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" fill="currentColor" class="bi bi-arrow-through-heart" viewBox="0 0 16 16">
  <path fill-rule="evenodd" d="M2.854 15.854A.5.5 0 0 1 2 15.5V14H.5a.5.5 0 0 1-.354-.854l1.5-1.5A.5.5 0 0 1 2 11.5h1.793l.53-.53c-.771-.802-1.328-1.58-1.704-2.32-.798-1.575-.775-2.996-.213-4.092C3.426 2.565 6.18 1.809 8 3.233c1.25-.98 2.944-.928 4.212-.152L13.292 2 12.147.854A.5.5 0 0 1 12.5 0h3a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-.854.354L14 2.707l-1.006 1.006c.236.248.44.531.6.845.562 1.096.585 2.517-.213 4.092-.793 1.563-2.395 3.288-5.105 5.08L8 13.912l-.276-.182a22 22 0 0 1-2.685-2.062l-.539.54V14a.5.5 0 0 1-.146.354zm2.893-4.894A20.4 20.4 0 0 0 8 12.71c2.456-1.666 3.827-3.207 4.489-4.512.679-1.34.607-2.42.215-3.185-.817-1.595-3.087-2.054-4.346-.761L8 4.62l-.358-.368c-1.259-1.293-3.53-.834-4.346.761-.392.766-.464 1.845.215 3.185.323.636.815 1.33 1.519 2.065l1.866-1.867a.5.5 0 1 1 .708.708z"/>
</svg> Best Sellers</a> </div>

<hr>

<h5 class="offcanvas-title2" id="offcanvasRightLabel">Shop by Aesthetic <i class="stars"></i><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="stars" viewBox="0 0 16 16">
  <path d="M7.657 6.247c.11-.33.576-.33.686 0l.645 1.937a2.89 2.89 0 0 0 1.829 1.828l1.936.645c.33.11.33.576 0 .686l-1.937.645a2.89 2.89 0 0 0-1.828 1.829l-.645 1.936a.361.361 0 0 1-.686 0l-.645-1.937a2.89 2.89 0 0 0-1.828-1.828l-1.937-.645a.361.361 0 0 1 0-.686l1.937-.645a2.89 2.89 0 0 0 1.828-1.828zM3.794 1.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387A1.73 1.73 0 0 0 4.593 5.69l-.387 1.162a.217.217 0 0 1-.412 0L3.407 5.69A1.73 1.73 0 0 0 2.31 4.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387A1.73 1.73 0 0 0 3.407 2.31zM10.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.16 1.16 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.16 1.16 0 0 0-.732-.732L9.1 2.137a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732z"/>
</svg></h5>
<div> <a href="vintageproducts.php" class="btn-inspo1">Vintage     <i class="bi bi-arrow-right"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-arrow-right" viewBox="0 0 16 16">
  <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8"/>
</svg></i></a> </div>

<div> <a href="minimalist.php" class="btn-inspo1">Minimalist     <i class="bi bi-arrow-right1"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-arrow-right" viewBox="0 0 16 16">
  <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8"/>
</svg></i></a> </div>

<div> <a href="inspiration.php" class="btn-inspo1">Classic     <i class="bi bi-arrow-right2"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-arrow-right" viewBox="0 0 16 16">
  <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8"/>
</svg></i></a> </div>

<div> <a href="cleanproducts.php" class="btn-inspo1">Clean     <i class="bi bi-arrow-right3"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-arrow-right" viewBox="0 0 16 16">
  <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8"/>
</svg></i></a> </div> <hr>
 
<div> <a href="contactus.php" class="contact-us">Contact us    <i class="bi bi-telephone-inbound-fill"></i><svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" fill="currentColor" class="bi bi-telephone-inbound-fill" viewBox="0 0 16 16">
  <path fill-rule="evenodd" d="M1.885.511a1.745 1.745 0 0 1 2.61.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877zM15.854.146a.5.5 0 0 1 0 .708L11.707 5H14.5a.5.5 0 0 1 0 1h-4a.5.5 0 0 1-.5-.5v-4a.5.5 0 0 1 1 0v2.793L15.146.146a.5.5 0 0 1 .708 0"/>
</svg></a> </div>

 
<div> <a href="FAQ.php" class="contact-us">Help & FAQ    <i class="bi bi-question-diamond-fill"></i><svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" fill="currentColor" class="bi bi-question-diamond-fill" viewBox="0 0 16 16">
  <path d="M9.05.435c-.58-.58-1.52-.58-2.1 0L.436 6.95c-.58.58-.58 1.519 0 2.098l6.516 6.516c.58.58 1.519.58 2.098 0l6.516-6.516c.58-.58.58-1.519 0-2.098zM5.495 6.033a.237.237 0 0 1-.24-.247C5.35 4.091 6.737 3.5 8.005 3.5c1.396 0 2.672.73 2.672 2.24 0 1.08-.635 1.594-1.244 2.057-.737.559-1.01.768-1.01 1.486v.105a.25.25 0 0 1-.25.25h-.81a.25.25 0 0 1-.25-.246l-.004-.217c-.038-.927.495-1.498 1.168-1.987.59-.444.965-.736.965-1.371 0-.825-.628-1.168-1.314-1.168-.803 0-1.253.478-1.342 1.134-.018.137-.128.25-.266.25zm2.325 6.443c-.584 0-1.009-.394-1.009-.927 0-.552.425-.94 1.01-.94.609 0 1.028.388 1.028.94 0 .533-.42.927-1.029.927"/>
</svg></a> </div>

<div> <a href="logout.php" class="logout">logout    <i class="bi bi-box-arrow-left"></i><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-box-arrow-left" viewBox="0 0 16 16">
  <path fill-rule="evenodd" d="M6 12.5a.5.5 0 0 0 .5.5h8a.5.5 0 0 0 .5-.5v-9a.5.5 0 0 0-.5-.5h-8a.5.5 0 0 0-.5.5v2a.5.5 0 0 1-1 0v-2A1.5 1.5 0 0 1 6.5 2h8A1.5 1.5 0 0 1 16 3.5v9a1.5 1.5 0 0 1-1.5 1.5h-8A1.5 1.5 0 0 1 5 12.5v-2a.5.5 0 0 1 1 0z"/>
  <path fill-rule="evenodd" d="M.146 8.354a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L1.707 7.5H10.5a.5.5 0 0 1 0 1H1.707l2.147 2.146a.5.5 0 0 1-.708.708z"/>
</svg></a> </div>

<h4 class="offcanvas-title2" id="offcanvasRightLabel">Egypt <img src="Bandera de Egipto - Wikipedia, la enciclopedia libre.jpg" width="15" height="15"></h4>
  </div>
</div>
<!--endoffcanvas(filter)-->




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
        </div><a href="inspiration.php" class="btn-inspocarousel">Inspiration</a> </div>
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
                    <a href="vintageproducts.php" class="stretched-link"></a>
                </div>
            </div>
        </div>

        <!-- second card -->
        <div class="col-md-3">
            <div class="card">
                <img src="21 Minimalist Living Room Decor Ideas You’ll Want to Try Immediately.jpg" class="card-img-top" alt="...">
                <div class="card-img-overlay">
                    <h5 class="card-title2">Minimalist</h5>
                    <a href="minimalist.php" class="stretched-link"></a>
                </div>
            </div>
        </div>

        <!-- third card -->
        <div class="col-md-3">
            <div class="card">
                <img src="Breathing Spring into Dark Academia _ A Seasonal Guide.jpg" class="card-img-top" alt="...">
                <div class="card-img-overlay">
                    <h5 class="card-title3">Classic</h5>
                    <a href="classicproducts.php" class="stretched-link"></a>
                </div>
            </div>
        </div>

        <!-- fourth card -->
        <div class="col-md-3">
            <div class="card">
                <img src="35 Adorable Cute Bedroom Ideas to Create Your Dreamy Sanctuary.jpg" class="card-img-top" alt="...">
                <div class="card-img-overlay">
                    <h5 class="card-title4">Clean</h5>
                    <a href="cleanproducts.php" class="stretched-link"></a>
                </div>
            </div>
        </div>

    </div> 
</div> 


<?php include('footer.php'); ?> 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="homesou.js"></script>
    <script src="script.js"></script>
</body>
</html>