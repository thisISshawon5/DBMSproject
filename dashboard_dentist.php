<?php
session_start();

// Only allow dentist users
if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'dentist') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dentist Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (Dentist)</h1>
</header>

<div class="container">
    <h2>Menu</h2>
    <ul>
        <li><a href="view_appointment.php" class="menu-btn">View Appointments</a></li>
        <li><a href="view_patients.php" class="menu-btn">View Patients</a></li>
        <li><a href="profile_settings.php" class="menu-btn">Profile Settings</a></li>
    </ul>

    <p><a href="logout.php">Logout</a></p>
</div>
</body>
</html>
