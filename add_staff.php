<?php
require_once "admin_check.php";
include "db_connect.php";
checkAdminSession();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $message = "Please provide username and password.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, password, Role) VALUES (?, ?, 'Staff')");
        $stmt->bind_param("ss", $username, $hash);
        if ($stmt->execute()) {
            $message = "<span style='color:green;'>Staff user added successfully.</span>";
        } else {
            $message = "<span style='color:red;'>Error: " . htmlspecialchars($conn->error) . "</span>";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Add Staff</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div style="max-width:1200px;margin:10px auto 0;">
        <a href="dashboard_admin.php" style="display:inline-block;background:#3498db;color:#fff;padding:8px 12px;border-radius:6px;text-decoration:none;">&larr; Back to Dashboard</a>
    </div>
    <center>
        <h2>Add Staff</h2>
        <?php if ($message) {
            echo "<p>" . $message . "</p>";
        } ?>
        <form method="POST" style="max-width:420px;">
            <input type="text" name="username" placeholder="Username" required><br><br>
            <input type="password" name="password" placeholder="Password" required><br><br>
            <input type="submit" value="Create Staff Account">
        </form>
    </center>
</body>

</html>
<?php $conn->close(); ?>