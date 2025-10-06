<?php
include "db.php";

// ADD USER
if (isset($_POST['add'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']); // basic hashing
    $role     = $_POST['role'];
    $status   = $_POST['status'];

    $sql = "INSERT INTO users (username, password, role, status) 
            VALUES ('$username', '$password', '$role', '$status')";
    if ($conn->query($sql)) {
        echo "✅ User added successfully!";
    } else {
        echo "❌ Error: " . $conn->error;
    }
}

// DELETE USER
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM users WHERE id=$id");
    echo "✅ User deleted!";
}

// UPDATE STATUS
if (isset($_GET['toggle'])) {
    $id = $_GET['toggle'];
    $conn->query("UPDATE users 
                  SET status = IF(status='active','inactive','active') 
                  WHERE id=$id");
    echo "🔄 Status updated!";
}
?>

<h2>User Management</h2>

<form method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <select name="role">
        <option value="user">User</option>
        <option value="admin">Admin</option>
    </select>
    <select name="status">
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
    </select>
    <button type="submit" name="add">Add User</button>
</form>

<hr>

<h3>All Users</h3>
<table border="1" cellpadding="5">
<tr><th>ID</th><th>Username</th><th>Role</th><th>Status</th><th>Actions</th></tr>

<?php
$res = $conn->query("SELECT * FROM users");
while ($row = $res->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['username']}</td>
        <td>{$row['role']}</td>
        <td>{$row['status']}</td>
        <td>
            <a href='users.php?delete={$row['id']}'>🗑 Delete</a> | 
            <a href='users.php?toggle={$row['id']}'>🔄 Toggle Status</a>
        </td>
    </tr>";
}
?>
</table>
