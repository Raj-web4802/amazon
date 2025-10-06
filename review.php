<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST["name"]));
    $rating = htmlspecialchars(trim($_POST["rating"]));
    $review = htmlspecialchars(trim($_POST["review"]));

    if (!empty($name) && !empty($rating) && !empty($review)) {
        // Save to text file
        file_put_contents("reviews.txt", "Name: $name | Rating: $rating | Review: $review\n", FILE_APPEND);

        // Save to CSV
        $csvFile = fopen("reviews.csv", "a");
        fputcsv($csvFile, [$name, $rating, $review]);
        fclose($csvFile);

        // Save to JSON
        $jsonFile = "reviews.json";
        $data = file_exists($jsonFile) ? json_decode(file_get_contents($jsonFile), true) : [];
        $data[] = ["name" => $name, "rating" => $rating, "review" => $review];
        file_put_contents($jsonFile, json_encode($data, JSON_PRETTY_PRINT));

        $success = "✅ Thanks $name! Your review has been saved.";
    } else {
        $error = "⚠️ Please fill all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Amazon - Reviews</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
    body { background-color: #fff; }
    header { background-color: #000; color: white; display: flex; align-items: center; justify-content: space-between; padding: 10px 20px; flex-wrap: wrap; }
    .logo img { height: 80px; }
    .site-title { font-size: 30px; font-weight: bold; }
    .nav-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .nav-right button { padding: 6px 10px; border: none; background-color: #f4f4f4; color: #232f3e; border-radius: 4px; cursor: pointer; }
    h2 { text-align: center; color: #232f3e; margin: 30px 0 10px; }
    table.review-table { margin: 0 auto 40px; border-collapse: separate; border-spacing: 20px; width: 90%; }
    table.review-table td { border: 1px solid #ccc; padding: 15px; vertical-align: top; background-color: #fafafa; }
    .review-title { font-weight: bold; color: #232f3e; margin-bottom: 5px; }
    .review-rating { color: #f3a847; font-weight: bold; }
    .review-text { margin-top: 10px; color: #333; }
    footer { text-align: center; padding: 20px; background-color: #f3f3f3; font-size: 14px; }
    footer a { text-decoration: none; color: #232f3e; margin: 0 10px; }
    form { max-width: 600px; margin: 20px auto; background: #fafafa; padding: 20px; border: 1px solid #ccc; border-radius: 6px; }
    input, textarea, select, button { width: 100%; padding: 10px; margin: 8px 0; }
    button { background: #232f3e; color: white; border: none; cursor: pointer; }
    button:hover { background: #007185; }
    .message { text-align: center; font-weight: bold; margin: 10px; }
    ul.user-reviews { max-width: 700px; margin: 20px auto; list-style: none; padding: 0; }
    ul.user-reviews li { border: 1px solid #ccc; padding: 15px; margin-bottom: 10px; background: #fafafa; }
    ul.user-reviews li b { color: #232f3e; }
  </style>
</head>
<body>

  <!-- Header -->
  <header>
    <div class="logo"><img src="amazon_logo.png" alt="Amazon Logo" /></div>
    <div class="site-title">AMAZON</div>
    <div class="nav-right">
      <a href="home.html"><button>Home</button></a>
      <a href="dashboard.html"><button>Dashboard</button></a>
      <a href="cart.html"><button>Cart</button></a>
      <a href="review.php"><button>Review</button></a>
      <a href="contact.html"><button>Contact</button></a>
    </div>
  </header>

  <!-- Static Reviews -->
  <h2>Customer Reviews</h2>
  <table class="review-table">
    <tr>
      <td>
        <div class="review-title">Samsung Galaxy S25 ULTRA</div>
        <div class="review-rating">★★★★★</div>
        <div class="review-text">Absolutely stunning phone! The camera and battery life are top-notch. Worth every rupee.</div>
      </td>
      <td>
        <div class="review-title">Bluetooth Earbuds</div>
        <div class="review-rating">★★★★☆</div>
        <div class="review-text">Great sound quality and battery life. Slightly bulky case but overall excellent value.</div>
      </td>
      <td>
        <div class="review-title">65W Fast Charger</div>
        <div class="review-rating">★★★★★</div>
        <div class="review-text">Charges my phone in under 30 minutes. Compact and reliable. Highly recommended!</div>
      </td>
    </tr>
    <tr>
      <td>
        <div class="review-title">iPhone 16 Pro Max</div>
        <div class="review-rating">★★★★★</div>
        <div class="review-text">Premium feel and performance. The display is gorgeous and the camera is unbeatable.</div>
      </td>
      <td>
        <div class="review-title">Fitness Smartwatch</div>
        <div class="review-rating">★★★☆☆</div>
        <div class="review-text">Good features but the strap quality could be better. Decent for the price.</div>
      </td>
      <td>
        <div class="review-title">Shockproof Phone Case</div>
        <div class="review-rating">★★★★☆</div>
        <div class="review-text">Protects well and fits perfectly. Looks stylish too. Would buy again.</div>
      </td>
    </tr>
  </table>

  <!-- Review Form -->
  <h2>Submit Your Review</h2>
  <?php if(isset($success)) echo "<p class='message' style='color:green;'>$success</p>"; ?>
  <?php if(isset($error)) echo "<p class='message' style='color:red;'>$error</p>"; ?>

  <form method="POST" action="">
    <label>Your Name</label>
    <input type="text" name="name" required>

    <label>Rating</label>
    <select name="rating" required>
      <option value="">Select</option>
      <option value="1">⭐</option>
      <option value="2">⭐⭐</option>
      <option value="3">⭐⭐⭐</option>
      <option value="4">⭐⭐⭐⭐</option>
      <option value="5">⭐⭐⭐⭐⭐</option>
    </select>

    <label>Your Review</label>
    <textarea name="review" required></textarea>

    <button type="submit">Submit Review</button>
  </form>

  <!-- User Reviews -->
  <h2>Latest User Reviews</h2>
  <ul class="user-reviews">
    <?php
    if (file_exists("reviews.json")) {
        $reviews = json_decode(file_get_contents("reviews.json"), true);
        $reviews = array_reverse($reviews); // newest first
        foreach ($reviews as $r) {
            echo "<li><b>{$r['name']}</b> ({$r['rating']}⭐): {$r['review']}</li>";
        }
    } else {
        echo "<li>No user reviews yet. Be the first!</li>";
    }
    ?>
  </ul>

  <!-- Footer -->
  <hr>
  <footer>
    <a href="#">Conditions of Use</a> |
    <a href="#">Privacy Notice</a> |
    <a href="#">Help</a><br>
    <p>© 1996–2025, Amazon.com, Inc. or its affiliates</p>
  </footer>

</body>
</html>
