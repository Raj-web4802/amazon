<?php
session_start();

$users = [
  "test@gmail.com" => "Test@123",
  "9876543210"     => "User@123"
];

$prefillUser = isset($_COOKIE['username']) ? $_COOKIE['username'] : "";
$error = "";

if (isset($_POST['login'])) {
  $username = trim($_POST['login-email']);
  $password = trim($_POST['login-password']);
  $remember = isset($_POST['remember']);

  if (isset($users[$username]) && $users[$username] === $password) {
    $_SESSION['username'] = $username;

    if ($remember) {
      setcookie("username", $username, time() + (7 * 24 * 60 * 60), "/");
    } else {
      setcookie("username", "", time() - 3600, "/");
    }

    header("Location: home.php");
    exit;
  } else {
    $error = "Invalid email/phone or password!";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Amazon - Login</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
    body { background-color: #fbf9f9; min-height: 100vh; display: flex; flex-direction: column; }
    header { background-color: #000; color: white; display: flex; align-items: center; justify-content: space-between; padding: 10px 20px; flex-wrap: wrap; }
    .logo img { height: 80px; }
    .site-title { font-size: 28px; font-weight: bold; }
    .nav-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .nav-right button { padding: 6px 10px; border: none; background-color: #f4f4f4; color: #232f3e; border-radius: 4px; cursor: pointer; transition: background-color 0.3s; }
    .nav-right button:hover { background-color: #ddd; }
    .login-container { flex: 1; display: flex; justify-content: center; align-items: center; padding: 40px 20px; }
    .login-box { border: 1px solid #ccc; padding: 30px; width: 100%; max-width: 350px; background-color: #fafafa; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05); }
    .login-box h2 { text-align: center; margin-bottom: 20px; }
    .login-box label { display: block; margin-bottom: 5px; font-weight: bold; }
    .login-box input[type="text"], .login-box input[type="password"] { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; }
    .login-box input[type="submit"] { width: 100%; padding: 10px; background-color: #febd69; color: #232f3e; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; transition: background-color 0.3s; }
    .login-box input[type="submit"]:hover { background-color: #f3a847; }
    .login-box a { text-decoration: none; color: #007185; font-size: 14px; }
    .login-box .new-customer { margin-top: 30px; text-align: center; }
    .new-customer .divider { border: none; border-top: 1px solid #ccc; margin: 20px 0; }
    .new-customer .new-title { font-size: 16px; margin-bottom: 10px; color: #111; font-weight: bold; }
    .create-account-btn { width: 100%; padding: 10px; background-color: #e7e9ec; color: #111; border: 1px solid #adb1b8; border-radius: 4px; font-weight: bold; cursor: pointer; transition: background-color 0.3s; }
    .create-account-btn:hover { background-color: #d6d9dc; }
    .login-box p.terms { font-size: 12px; text-align: center; margin-top: 15px; }
    .error { color: red; text-align: center; margin-bottom: 10px; }
    footer { text-align: center; padding: 20px; background-color: #f3f3f3; font-size: 14px; }
    footer a { text-decoration: none; color: #232f3e; margin: 0 10px; }
  </style>
</head>
<body>

  <header>
    <div class="logo">
      <img src="amazon_logo.png" alt="Amazon Logo" />
    </div>
    <div class="site-title">AMAZON</div>
    <div class="nav-right">
      <a href="#"><button>Home</button></a>
      <a href="#"><button>Service</button></a>
      <a href="#"><button>Review</button></a>
      <a href="#"><button>Contact</button></a>
    </div>
  </header>

  <hr>
+   
  <div class="login-container">
    <div class="login-box">
      <h2>Login</h2>

      <?php if ($error) echo "<p class='error'>$error</p>"; ?>

      <form method="POST" action="">
        <label for="login-email">Email or mobile phone number:</label>
        <input type="text" id="login-email" name="login-email" value="<?php echo htmlspecialchars($prefillUser); ?>" required>

        <label for="login-password">Password:</label>
        <input type="password" id="login-password" name="login-password" required>

        <label><input type="checkbox" name="remember"> Remember me</label><br><br>

        <a href="forgot.html">Forgot Password?</a><br><br>

        <input type="submit" name="login" value="Login">
      </form>

      <div class="new-customer">
        <hr class="divider" />
        <p class="new-title">New to Amazon?</p>
        <a href="signup.html">
          <button type="button" class="create-account-btn">Create your Amazon account</button>
        </a>
      </div>

      <p class="terms">
        By signing in, you agree to our
        <a href="#">Conditions of Use</a> and
        <a href="#">Privacy Notice</a>.
      </p>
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