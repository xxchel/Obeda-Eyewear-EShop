<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$incPath = __DIR__ . '/misc/';


require_once $incPath . 'db.php';                
require_once $incPath . 'headernavfooter.php';    
require_once $incPath . 'disp_products.php';      
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>WEyewear - Home</title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link href="styles.css" rel="stylesheet">
  <script src="node_modules/jquery/dist/jquery.min.js"></script>
  <script src="js/login-modal.js"></script>
</head>

<body>

  <!-- NAVBAR -->
  <?php navbarcall(); ?>

  <!-- HERO -->
  <header class="text-center text-white py-3 bg-dark" style="background:url('https://i.pinimg.com/1200x/c7/af/c0/c7afc09064af70ab585bb939f40eecbc.jpg') center/cover no-repeat;">
    <div class="container">
      <h1 class="display-10">WEyewear</h1>
      <p class="lead">Elegance and protection for your eyes</p>
    </div>
  </header>

  <!-- LINYA -->
  <div class="hstack gap-3 text-center my-3">
    <div class="p-2">Vision Correction</div>
    <div class="p-2">Protective</div>
    <div class="p-2">Sunglasses</div>
    <div class="p-2">Fashion</div>
  </div>

  <!-- DESIGN LANG -->
  <section class="prescription-section d-flex align-items-center justify-content-center text-white" style="background:url('https://i.pinimg.com/736x/16/5d/7c/165d7c28d256eaafc63045847d9617ae.jpg') center/cover no-repeat;">
    <div class="container">
      <h3 class="text-center mt-3">Glasses for your everyday use</h3>
      <p class="text-center">Discover our wide range of stylish and affordable eyewear.</p>
    </div>
  </section>

  <!-- PRODUCTS -->
  <section class="py-5">
    <div class="container">
      <h2 class="feat text-center mb-4">Featured Products</h2>
      <div class="row g-4">
        <?php displayFeaturedProducts(); ?>
      </div>
    </div>
  </section>

  <!-- CAROUSEL -->
  <h6 class="text-center">Our Collection</h6>
  <div class="container mt-3">
    <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="https://i.pinimg.com/1200x/28/c2/c7/28c2c718470a1338db9892b913e9021b.jpg" class="d-block w-100" style="height:700px; object-fit:cover;" alt="Pic1">
          <div class="eme mt-3">
            <h2 class="emegaming">Comfort</h2>
            <p class="eme-sentence">Comfortable eyewear is designed to fit naturally, reducing pressure on the nose and ears for all-day wear.</p>
          </div>
        </div>
        <div class="carousel-item">
          <img src="https://i.pinimg.com/1200x/d6/39/dc/d639dcc32d640aa4572843c2b69cd780.jpg" class="d-block w-100" style="height:700px; object-fit:cover;" alt="Pic2">
          <div class="eme mt-3">
            <h2 class="emegaming">Sophisticated</h2>
            <p class="eme-sentence">Sophistication in eyewear is defined by timeless design, refined details, and premium craftsmanship.</p>
          </div>
        </div>
        <div class="carousel-item">
          <img src="https://i.pinimg.com/1200x/a3/c9/62/a3c96224fa981a996cce3e738f30138f.jpg" class="d-block w-100" style="height:700px; object-fit:cover;" alt="Pic3">
          <div class="eme mt-3">
            <h2 class="emegaming">Unique</h2>
            <p class="eme-sentence">Crafted with timeless elegance, each frame blends sophistication with subtle style.</p>
          </div>
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- ABOUT US -->
  <section class="down py-3">
    <div class="container">
      <h4 class="text-justify mb-4">WEyewear</h4>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">ADDRESS: GMA, Cavite</li>
        <li class="list-group-item">EMAIL: weyewear@gmail.com</li>
        <li class="list-group-item">CONTACT NO: (202) 345-6789</li>
        <li class="list-group-item">LEGAL & PRIVACY</li>
        <li class="list-group-item">FAQ</li>
      </ul>
    </div>
  </section>

  <!-- FOOTER -->
  <?php footer(); ?>

</body>
</html>
