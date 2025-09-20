<?php
session_start();
include "db_connect.php";

// Only allow patient users
if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'patient') {
    header("Location: LogIn.php");
    exit();
}

// Update profile if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $new_username = $_POST['username'];
    $new_password = $_POST['password'];

    $password_sql = !empty($new_password) ? ", password='" . password_hash($new_password, PASSWORD_DEFAULT) . "'" : "";

    $sql = "UPDATE users SET username='$new_username' $password_sql WHERE User_ID=" . $_SESSION['User_ID'];
    
    if ($conn->query($sql)) {
        $_SESSION['username'] = $new_username;
        echo "<p style='color:green; text-align:center;'>Profile updated successfully!</p>";
    } else {
        echo "<p style='color:red; text-align:center;'>Error: ".$conn->error."</p>";
    }
}

// Determine page
$page = $_GET['page'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Patient Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (Patient)</h1>
</header>

<div class="container">
    <h2>Menu</h2>
    <ul><center>
        <li><a href="dashboard_patient.php?page=my_appointments" class="menu-btn">My Appointments</a></li>
        <li><a href="dashboard_patient.php?page=profile_settings" class="menu-btn">Profile Settings</a></li></center>
    </ul>

    <div class="dashboard-content">
    <?php
    switch($page) {
        case 'my_appointments':
            echo "<h3>My Appointments</h3>";
            include 'view_appointment.php'; 
            break;

        case 'profile_settings':
            ?>
            <h3>Profile Settings</h3>
            <form method="POST">
                <label>Username:</label>
                <input type="text" name="username" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" required>

                <label>New Password (leave blank to keep current):</label>
                <input type="password" name="password">

                <input type="submit" name="update_profile" value="Update Profile">
            </form>
            <?php
            break;

        default:
            echo "<p>Select a menu item to view content.</p>";
    }
    ?>
    </div>

    <p><a href="logout.php">Logout</a></p>
</div>
</body>
</html>