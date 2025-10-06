<?php



if (isset($_COOKIE['username_expire'])) {

    $expireTime = date("Y-m-d H:i:s", (int)$_COOKIE['username_expire']);

    echo "<p style='color:green;text-align:center;'>Cookie expires at: $expireTime</p>";

}



?>

  <!DOCTYPE html>

  <html lang="en">

  <head>

    <meta charset="UTF-8" />

    <title>Amazon - Home Page</title>

    <style>

      * {

        margin: 0;

        padding: 0;

        box-sizing: border-box;

        font-family: Arial, sans-serif;

      }



      body {

        background-color: #cbc8c8e2;

      }



      header {

        background-color: #000;

        color: white;

        display: flex;

        align-items: center;

        justify-content: space-between;

        padding: 10px 20px;

        flex-wrap: wrap;

      }



      .logo img {

        height: 80px;

      }



      .site-title {

        font-size: 28px;

        font-weight: bold;

      }



      .nav-right {

        display: flex;

        align-items: center;

        gap: 10px;

        flex-wrap: wrap;

      }



      .search-form {

        display: flex;

      }



      .search-form input[type="text"] {

        padding: 6px;

        border: none;

        border-radius: 4px 0 0 4px;

      }



      .search-form button {

        padding: 6px 16px;

        border: none;

        background: linear-gradient(to right, #f7971e, #f7971e);

        color: #232f3e;

        border-radius: 0 0 4px 4px;

        cursor: pointer;

        font-weight: bold;

        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);

        transition: all 0.3s ease;

      }



      .search-form button:hover {

        background-color: #e68a00;

      }



      .nav-right button {

        padding: 6px 10px;

        border: none;

        background-color: #f4f4f4;

        color: #232f3e;

        border-radius: 4px;

        cursor: pointer;

      }



      .dropdown {

        position: relative;

      }



      .dropdown-menu {

        display: none;

        position: absolute;

        background-color: white;

        border: 1px solid #ccc;

        border-radius: 4px;

        margin-top: 5px;

        width: 160px;

        z-index: 1000;

      }



      .dropdown-menu a {

        display: block;

        padding: 10px;

        text-decoration: none;

        color: #232f3e;

        border-bottom: 1px solid #eee;

      }



      .submenu-container {

        position: relative;

      }



      .submenu {

        display: none;

        position: absolute;

        left: 160px;

        top: 0;

        background-color: white;

        border: 1px solid #ccc;

        border-radius: 4px;

        width: 160px;

        z-index: 1001;

      }



      /* BANNER SLIDER STYLES */

     .banner-slider {

  position: relative;

  width: 100%;

  max-height: 300px;

  overflow: hidden;

}



.slides {

  display: flex;

  transition: transform 0.5s ease-in-out;

  width: 100%;

  height: 100%;

}



.slide {

  min-width: 100%;

  height: 300px;

  object-fit: cover;

  object-position: center;

  opacity: 0;

  transition: opacity 1s ease-in-out;

  position: absolute;

  top: 0;

  left: 0;

}



.slide.active {

  opacity: 1;

  position: relative;

  z-index: 1;

}





      .nav {

        position: absolute;

        top: 50%;

        transform: translate(-50%);

        background-color: rgba(255, 255, 255, 0.8);

        border: none;

        font-size: 24px;

        cursor: pointer;

        padding: 10px;

        z-index: 10;

        border-radius: 50%;

      }



      .nav.prev {

        left: 10px;

      }



      .nav.next {

        right: 10px;

      }



      .nav:hover {

        background-color: #ccc;

      }



      .section-title {

        text-align: center;

        font-size: 24px;

        color: #232f3e;

        margin: 40px 0 20px;

      }



      .product-grid {

        display: flex;

        flex-wrap: wrap;

        justify-content: center;

        gap: 40px;

        padding: 20px;

        margin: auto;

      }



      .product-box {

        width: 320px;

        height: 500px;

        background-color: #f3f3f3;

        border: 1px solid #ccc;

        border-radius: 8px;

        padding: 15px;

        text-align: center;

        display: flex;

        flex-direction: column;

        justify-content: space-between;

      }



      .product-box h3 {

        font-size: 16px;

        color: #232f3e;

        margin-bottom: 10px;

      }



      .product-box img {

        width: 100%;

        height: 490px;

        object-fit: cover;

        border-radius: 4px;

      }



      .product-box a {

        text-decoration: none;

        color: #007185;

        font-weight: bold;

        margin-top: 10px;

      }



      .product-box a:hover {

        text-decoration: underline;

      }



      .product-box:hover {

        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);

        transform: translate(-5px);

        transition: transform 0.2s, box-shadow 0.2s;

      }



      footer {

        text-align: center;

        padding: 20px;

        background-color: #f3f3f3;

        font-size: 14px;

        margin-top: 75px;

      }



      footer a {

        text-decoration: none;

        color: #232f3e;

        margin: 0 10px;

      }

    </style>

  </head>

  <body>



    <!-- Header -->

    <header>

      <div class="logo">

        <img src="amazon_logo.png" alt="Amazon Logo" />

      </div>

      <div class="site-title">AMAZON</div>

      <div class="nav-right">

        <form action="search.html" method="GET" class="search-form">

          <input type="text" name="query" placeholder="Search Amazon..." />

          <button type="submit">Search</button>

        </form>

        <a href="login.html"><button>Login/Sign up</button></a>

        <a href="dashboard.html"><button>Dashboard</button></a>

        <a href="cart.html"><button>Cart</button></a>



        <div class="dropdown">

          <button onclick="toggleMenu('list-menu')">List</button>

          <div id="list-menu" class="dropdown-menu">

            <a href="mobile.html">Mobiles</a>

            <a href="accessories.html">Accessories</a>

            <div class="submenu-container">

              <a href="#" onclick="toggleMenu('clothes-submenu')">Clothes ▸</a>

              <div id="clothes-submenu" class="submenu">

                <a href="clothes-male.html">Men</a>

                <a href="clothes-female.html">Women</a>

                <a href="clothes-kids.html">Kids</a>

              </div>

            </div>

            <a href="electronics.html">Electronics</a>

            <a href="books.html">Books</a>

          </div>

        </div>



        <a href="sevice.html"><button>Service</button></a>

        <a href="review.html"><button>Review</button></a>

        <a href="contact.html"><button>Contact</button></a>

        <a href="faq.html"><button>FAQ</button></a>

      </div>

    </header>



    <!-- Banner Slider -->

    <div class="banner-slider">

      <div class="slides">

        <img src="hero_image.jpg" class="slide active" alt="Banner 1">

        <img src="Banner2.jpg" class="slide" alt="Banner 2">

        <img src="Banner3.jpg" class="slide" alt="Banner 3">

      </div>

      <button class="nav prev" onclick="prevSlide()">❮</button>

      <button class="nav next" onclick="nextSlide()">❯</button>

    </div>



    <h2 class="section-title">Shop by Category</h2>

    <div class="product-grid">

      <div class="product-box">

        <h3>Clothes</h3>

        <img src="box1_image.jpg" alt="Clothes">

        <a href="clothes-male.html">See more</a>

      </div>

      <div class="product-box">

        <h3>Health & Personal Care</h3>

        <img src="box2_image.jpg" alt="Health">

        <a href="#">See more</a>

      </div>

      <div class="product-box">

        <h3>Furniture</h3>

        <img src="box3_image.jpg" alt="Furniture">

        <a href="#">See more</a>

      </div>

      <div class="product-box">

        <h3>Electronics</h3>

        <img src="box4_image.jpg" alt="Electronics">

        <a href="mobile.html">See more</a>

      </div>

      <div class="product-box">

        <h3>Beauty Picks</h3>

        <img src="box5_image.jpg" alt="Beauty">

        <a href="#">See more</a>

      </div>

      <div class="product-box">

        <h3>Pet Supplies</h3>

        <img src="box6_image.jpg" alt="Pets">

        <a href="#">See more</a>

      </div>

      <div class="product-box">

        <h3>Toys</h3>

        <img src="box7_image.jpg" alt="Toys">

        <a href="#">See more</a>

      </div>

      <div class="product-box">

        <h3>Discover Fashion</h3>

        <img src="box8_image.jpg" alt="Fashion">

        <a href="#">See more</a>

      </div>

    </div>



    <!-- Footer -->

    <footer>

      <a href="#">Conditions of Use</a> |

      <a href="#">Privacy Notice</a> |

      <a href="#">Help</a><br>

      <p>© 1996–2025, Amazon.com, Inc. or its affiliates</p>

    </footer>



    <!-- Scripts -->

    <script>

      function toggleMenu(id) {

        const menu = document.getElementById(id);

        menu.style.display = menu.style.display === 'block' ? 'none' : 'block';

      }



      let currentIndex = 0;

      const slides = document.querySelectorAll('.slide');



      function showSlide(index) {

        slides.forEach((slide, I) => {

          slide.classList.remove('active');

        });

        slides[index].classList.add('active');

      }



      function nextSlide() {

        currentIndex = (currentIndex + 1) % slides.length;

        showSlide(currentIndex);

      }



      function prevSlide() {

        currentIndex = (currentIndex - 1 + slides.length) % slides.length;

        showSlide(currentIndex);

      }



    </script>



  </body>

  </html>

