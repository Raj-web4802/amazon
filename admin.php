<?php
session_start();
$conn = new mysqli("localhost", "root", "", "admin_portal");
if ($conn->connect_error) die("Connection failed");

// Login
if (isset($_POST['login'])) {
    $u = $conn->real_escape_string($_POST['username']);
    $p = md5($_POST['password']);
    $res = $conn->query("SELECT * FROM users WHERE username='$u' AND password='$p' AND status='active'");
    if ($res->num_rows == 1) {
        $_SESSION['user'] = $res->fetch_assoc();
        header("Location: admin.php");
        exit;
    } else {
        $error = "❌ Login failed! Invalid credentials or inactive account.";
    }
}

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

// If not logged in, show login form
if (!isset($_SESSION['user'])):
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Portal Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f3f3;
            margin: 0;
        }
        .header {
            background: #131921;
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 22px;
        }
        .login-box {
            background: white;
            width: 350px;
            margin: 80px auto;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        .login-box h2 {
            margin-bottom: 20px;
            text-align: center;
            color: #111;
        }
        input[type=text], input[type=password] {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            background: #f0c14b;
            border: 1px solid #a88734;
            color: #111;
            padding: 10px;
            width: 100%;
            font-weight: bold;
            cursor: pointer;
            border-radius: 4px;
        }
        button:hover {
            background: #ddb347;
        }
        .error {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="header">Amazon Admin Portal</div>
    <div class="login-box">
        <h2>Login</h2>
        <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>
    </div>
</body>
</html>
<?php exit; endif; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fafafa;
            margin: 0;
        }
        .header {
            background: #131921;
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h2 {
            margin: 0;
        }
        .header a {
            color: #f0c14b;
            text-decoration: none;
            font-weight: bold;
        }
        .container {
            padding: 20px;
        }
        h3 {
            margin-bottom: 15px;
            color: #111;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
        table th {
            background: #f0c14b;
            color: #111;
        }
        .role-admin {
            font-weight: bold;
            color: green;
        }
        .role-user {
            color: #555;
        }
        .status-active {
            color: green;
            font-weight: bold;
        }
        .status-inactive {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Welcome, <?= $_SESSION['user']['username'] ?> (<?= $_SESSION['user']['role'] ?>)</h2>
        <a href="?logout=1">Logout</a>
    </div>
    <div class="container">
        <?php if ($_SESSION['user']['role'] == 'admin'): ?>
            <h3>User Management</h3>
            <table>
                <tr>
                    <th>ID</th><th>Username</th><th>Role</th><th>Status</th>
                </tr>
                <?php
                $res = $conn->query("SELECT * FROM users");
                while ($row = $res->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['username'] ?></td>
                    <td class="role-<?= $row['role'] ?>"><?= $row['role'] ?></td>
                    <td class="status-<?= $row['status'] ?>"><?= $row['status'] ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p>You are logged in as a <strong>regular user</strong>. No admin privileges.</p>
        <?php endif; ?>
    </div>
</body>
</html>
