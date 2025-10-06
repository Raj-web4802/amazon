<?php
// 🔹 DB Connection
$host = "localhost";
$user = "root";        // change if needed
$pass = "";            // your MySQL password
$db   = "   "; // your DB name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 🔹 Fetch User Info (assuming logged-in user_id = 1)
$userQuery = "SELECT name, email, prime_member, reward_points FROM users WHERE id=1";
$userResult = $conn->query($userQuery);
$user = $userResult->fetch_assoc();

// 🔹 Fetch Latest 5 Orders
$orderQuery = "SELECT order_id, item, order_date, status FROM orders WHERE user_id=1 ORDER BY order_date DESC LIMIT 5";
$orderResult = $conn->query($orderQuery);

// 🔹 Fetch Wishlist
$wishlistQuery = "SELECT item_name FROM wishlist WHERE user_id=1 LIMIT 5";
$wishlistResult = $conn->query($wishlistQuery);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Amazon - User Dashboard</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
    body { background-color: #fff; display: flex; flex-direction: column; min-height: 100vh; }
    header { background-color: #000; color: white; display: flex; align-items: center; justify-content: space-between; padding: 10px 20px; flex-wrap: wrap; }
    .logo img { height: 80px; }
    .site-title { font-size: 28px; font-weight: bold; }
    .nav-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .nav-right button { padding: 6px 10px; border: none; background-color: #f4f4f4; color: #232f3e; border-radius: 4px; cursor: pointer; transition: background-color 0.3s; }
    .nav-right button:hover { background-color: #ddd; }
    .search-form { display: flex; }
    .search-form input[type="text"] { padding: 6px; border: none; border-radius: 4px 0 0 4px; width: 180px; }
    .search-form button { padding: 6px 10px; border: none; background-color: #febd69; color: #232f3e; border-radius: 0 4px 4px 0; cursor: pointer; }
    main { flex: 1; padding: 30px 20px; max-width: 1000px; margin: auto; }
    h1, h2 { color: #232f3e; text-align: center; margin-bottom: 20px; }
    nav.dashboard-nav { text-align: center; margin-bottom: 30px; }
    nav.dashboard-nav a { margin: 0 12px; text-decoration: none; color: #007185; font-weight: bold; }
    nav.dashboard-nav a:hover { text-decoration: underline; }
    .section { margin-bottom: 40px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    table, th, td { border: 1px solid #ccc; }
    th, td { padding: 12px; text-align: center; }
    ul.wishlist { list-style: none; padding: 0; text-align: center; }
    ul.wishlist li { margin: 10px 0; font-size: 16px; }
    ul.wishlist a { color: #007185; text-decoration: none; margin-left: 10px; }
    ul.wishlist a:hover { text-decoration: underline; }
    footer { text-align: center; padding: 20px; background-color: #f3f3f3; font-size: 14px; }
    footer a { text-decoration: none; color: #232f3e; margin: 0 10px; }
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
      <form action="search.php" method="GET" class="search-form">
        <input type="text" name="query" placeholder="Search Amazon..." />
        <button type="submit">Search</button>
      </form>
      <a href="login.php"><button>Login/Sign up</button></a>
      <a href="home.php"><button>Home</button></a>
      <a href="cart.php"><button>Cart</button></a>
      <a href="service.php"><button>Service</button></a>
      <a href="review.php"><button>Review</button></a>
      <a href="contact.php"><button>Contact</button></a>
    </div>
  </header>

  <hr>

  <main>
    <h1>User Dashboard</h1>

    <!-- Dashboard Navigation -->
    <nav class="dashboard-nav">
      <a href="profile.php">Profile</a> |
      <a href="#">Orders</a> |
      <a href="#">Wish List</a> |
      <a href="#">Sign Out</a>
    </nav>

    <!-- Account Summary -->
    <section class="section">
      <h2>Account Summary</h2>
      <table>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Prime Member</th>
          <th>Rewards Points</th>
        </tr>
        <tr>
          <td><?php echo $user['name']; ?></td>
          <td><?php echo $user['email']; ?></td>
          <td><?php echo ($user['prime_member'] ? "Yes" : "No"); ?></td>
          <td><?php echo $user['reward_points']; ?></td>
        </tr>
      </table>
    </section>

    <!-- Recent Orders -->
    <section class="section">
      <h2>Recent Orders</h2>
      <table>
        <tr>
          <th>Order #</th>
          <th>Item</th>
          <th>Date</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
        <?php while($row = $orderResult->fetch_assoc()) { ?>
          <tr>
            <td><?php echo $row['order_id']; ?></td>
            <td><?php echo $row['item']; ?></td>
            <td><?php echo $row['order_date']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td><a href="#">View</a></td>
          </tr>
        <?php } ?>
      </table>
    </section>

    <!-- Wish List -->
    <section class="section">
      <h2>Your Wish List</h2>
      <ul class="wishlist">
        <?php while($wish = $wishlistResult->fetch_assoc()) { ?>
          <li><?php echo $wish['item_name']; ?> – <a href="#">Add to Cart</a></li>
        <?php } ?>
      </ul>
    </section>
  </main>

  <hr>

  <!-- Footer -->
  <footer>
    <a href="#">Conditions of Use</a> |
    <a href="#">Privacy Notice</a> |
    <a href="#">Help</a><br>
    <p>© 1996–2025, Amazon.com, Inc. or its affiliates</p>
  </footer>

</body>
</html>
