<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Amazon - Create Account</title>
  <style>
   * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: Arial, sans-serif;
}
body {
  background-color: #fff;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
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
.nav-right button {
  padding: 6px 10px;
  border: none;
  background-color: #f4f4f4;
  color: #232f3e;
  border-radius: 4px;
  cursor: pointer;
  transition: background-color 0.3s;
}
.nav-right button:hover {
  background-color: #ddd;
}
.content-container {
  flex: 1;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 40px 20px;
}
.signup-box {
  border: 1px solid #ccc;
  padding: 30px;
  width: 100%;
  max-width: 450px;
  background-color: #fafafa;
  border-radius: 8px;
  box-shadow: 0 0 10px rgba(0,0,0,0.05);
}
.signup-box h2 {
  text-align: center;
  margin-bottom: 20px;
  color: #232f3e;
}
.signup-box label {
  display: block;
  margin-bottom: 5px;
  font-weight: bold;
}
.signup-box input,
.signup-box textarea {
  width: 100%;
  padding: 10px;
  margin-bottom: 5px;
  border: 1px solid #ccc;
  border-radius: 4px;
}
.signup-box small {
  font-size: 12px;
  color: #555;
  margin-bottom: 10px;
  display: block;
}
.signup-box input[type="submit"] {
  background-color: #febd69;
  color: #232f3e;
  border: none;
  font-weight: bold;
  cursor: pointer;
  transition: background-color 0.3s;
  padding: 12px;
  border-radius: 4px;
  margin-top: 10px;
}
.signup-box input[type="submit"]:hover {
  background-color: #f3a847;
}
.signup-box p {
  font-size: 14px;
  margin-top: 10px;
}
.signup-box a {
  color: #007185;
  text-decoration: none;
}
.signup-box a:hover {
  text-decoration: underline;
}
.error {
  color: red;
  font-size: 13px;
  margin-bottom: 10px;
  display: block;
}
footer {
  text-align: center;
  padding: 20px;
  background-color: #f3f3f3;
  font-size: 14px;
}
footer a {
  text-decoration: none;
  color: #232f3e;
  margin: 0 10px;
}
  </style>
</head>
<body>

<?php
$nameErr = $dobErr = $emailErr = $addressErr = $passwordErr = $repasswordErr = "";
$name = $dob = $email = $address = "";

// Database connection
$servername = "localhost";
$username = "root"; // change if needed
$password = "";     // change if needed
$dbname = "amazon registration";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

function test_input($data) {
  return htmlspecialchars(stripslashes(trim($data)));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (empty($_POST["name"])) {
    $nameErr = "Name is required";
  } elseif (strlen($_POST["name"]) < 3) {
    $nameErr = "Name must be at least 3 characters.";
  } else {
    $name = test_input($_POST["name"]);
  }

  if (empty($_POST["dob"])) {
    $dobErr = "Date of Birth is required";
  } else {
    $dob = $_POST["dob"];
  }

  if (empty($_POST["email"])) {
    $emailErr = "Email or Mobile is required";
  } else {
    $email = test_input($_POST["email"]);
    $isEmail = filter_var($email, FILTER_VALIDATE_EMAIL);
    $isMobile = preg_match('/^\d{10}$/', $email);
    if (!$isEmail && !$isMobile) {
      $emailErr = "Enter a valid email or 10-digit mobile number.";
    }
  }

  if (empty($_POST["address"])) {
    $addressErr = "Address is required";
  } elseif (strlen($_POST["address"]) < 10) {
    $addressErr = "Address must be at least 10 characters.";
  } else {
    $address = test_input($_POST["address"]);
  }

  if (empty($_POST["password"])) {
    $passwordErr = "Password is required";
  } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\W).{6,}$/', $_POST["password"])) {
    $passwordErr = "Password must have uppercase, lowercase, special char and be 6+ chars";
  }

  if (empty($_POST["repassword"])) {
    $repasswordErr = "Please re-enter your password";
  } elseif ($_POST["password"] !== $_POST["repassword"]) {
    $repasswordErr = "Passwords do not match";
  }

  if (!$nameErr && !$dobErr && !$emailErr && !$addressErr && !$passwordErr && !$repasswordErr) {
    $hashedPassword = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $sql = "INSERT INTO t1 (name, dob, email, address, password)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $name, $dob, $email, $address, $hashedPassword);

    if ($stmt->execute()) {
      echo "<script>alert('Account created successfully!');</script>";
      $name = $dob = $email = $address = "";
    } else {
      echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }

    $stmt->close();
  }

  $conn->close();
}
?>

<header>
  <div class="logo">
    <img src="amazon_logo.png" alt="Amazon Logo" />
  </div>
  <div class="site-title">AMAZON</div>
  <div class="nav-right">
    <a href="home.html"><button>Home</button></a>
    <a href="service.html"><button>Service</button></a>
    <a href="review.html"><button>Review</button></a>
    <a href="contact.html"><button>Contact</button></a>
  </div>
</header>

<hr>

<div class="content-container">
  <div class="signup-box">
    <h2>Create Account</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
      <label for="name">Your name</label>
      <input type="text" id="name" name="name" placeholder="First and last name" value="<?php echo $name; ?>" required>
      <span class="error"><?php echo $nameErr; ?></span>

      <label for="dob">Date of Birth</label>
      <input type="date" id="dob" name="dob" value="<?php echo $dob; ?>" required>
      <span class="error"><?php echo $dobErr; ?></span>

      <label for="email">Mobile number or email</label>
      <input type="text" id="email" name="email" value="<?php echo $email; ?>" required>
      <span class="error"><?php echo $emailErr; ?></span>

      <label for="address">Address</label>
      <textarea id="address" name="address" rows="3" placeholder="Street, City, State, Pincode" required><?php echo htmlspecialchars($address); ?></textarea>
      <span class="error"><?php echo $addressErr; ?></span>

      <label for="password">Password</label>
      <input type="password" id="password" name="password"
        pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\W).{6,}" required>
      <small>Passwords must include uppercase, lowercase, special character & be at least 6 characters.</small>
      <span class="error"><?php echo $passwordErr; ?></span>

      <label for="repassword">Re-enter password</label>
      <input type="password" id="repassword" name="repassword" required>
      <span class="error"><?php echo $repasswordErr; ?></span>

      <input type="submit" value="Continue">

      <p>By creating an account, you agree to Amazon's
        <a href="#">Conditions of Use</a> and
        <a href="#">Privacy Notice</a>.
      </p>

      <p>Already have an account? <a href="login.html">Login</a></p>
    </form>
  </div>
</div>

<hr>

<footer>
  <a href="#">Conditions of Use</a> |
  <a href="#">Privacy Notice</a> |
  <a href="#">Help</a><br>
  <p>© 1996–2025, Amazon.com, Inc. or its affiliates</p>
</footer>

</body>
</html>