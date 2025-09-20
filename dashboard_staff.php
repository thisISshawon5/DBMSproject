<?php
session_start();
include "db_connect.php";

// Only allow staff users (case-insensitive check)
if (!isset($_SESSION['Role']) || strtolower($_SESSION['Role']) !== 'staff') {
    header("Location: LogIn.php");
    exit();
}

// Update profile if form is submitted then
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $new_username = $_POST['username'];
    $new_password = $_POST['password'];

    $password_sql = !empty($new_password) ? ", password='" . password_hash($new_password, PASSWORD_DEFAULT) . "'" : "";

    $sql = "UPDATE users SET username='$new_username' $password_sql WHERE User_ID=" . $_SESSION['User_ID'];

    if ($conn->query($sql)) {
        $_SESSION['username'] = $new_username;
        echo "<p style='color:green; text-align:center;'>Profile updated successfully!</p>";
    } else {
        echo "<p style='color:red; text-align:center;'>Error: " . $conn->error . "</p>";
    }
}

// Determine which page to show you 
$page = $_GET['page'] ?? '';
?>

<!DOCTYPE html>
<html>

<head>
    <title>Staff Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Removed body background to allow bg1.jpg from style.css */

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 20px;
        }

        .welcome {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, .1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
            margin: 20px 0;
        }

        .btn {
            background: #3498db;
            color: #fff;
            padding: 14px;
            border-radius: 8px;
            text-decoration: none;
            text-align: center;
        }

        .btn:hover {
            background: #2980b9;
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
        }

        .card {
            background: #fff;
            padding: 18px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, .1);
        }

        .card h3 {
            margin: 0 0 8px 0;
            color: #2c3e50;
        }

        .card .num {
            font-size: 24px;
            font-weight: bold;
            color: #3498db;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
        }

        .logout {
            background: #e74c3c;
        }

        .logout:hover {
            background: #c0392b;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="welcome">
            <div>
                <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (Staff)</h2>
                <div>Quick actions and stats</div>
            </div>
            <div>
                <a class="btn logout" href="LogOut.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <div class="actions">
            <a class="btn" href="appointment.php"><i class="fas fa-calendar-plus"></i> Make New Appointment</a>
            <a class="btn" href="add_patient.php"><i class="fas fa-user-plus"></i> Add Patient</a>
            <a class="btn" href="view_appointment.php"><i class="fas fa-calendar-alt"></i> View Appointments</a>
        </div>

        <?php
        // Stats for staff view
        try {
            $res = $conn->query("SELECT COUNT(*) AS c FROM patients");
            $totalPatients = $res ? (int)$res->fetch_assoc()['c'] : 0;
            $res = $conn->query("SELECT COUNT(*) AS c FROM treatments WHERE Appointment_Date >= CURDATE()");
            $upcoming = $res ? (int)$res->fetch_assoc()['c'] : 0;
            $res = $conn->query("SELECT COUNT(*) AS c FROM treatments WHERE DATE(Appointment_Date) = CURDATE()");
            $today = $res ? (int)$res->fetch_assoc()['c'] : 0;
        } catch (Exception $e) {
            $totalPatients = $upcoming = $today = 0;
        }
        ?>
        <div class="stat-grid">
            <div class="card">
                <h3><i class="fas fa-users"></i> Total Patients</h3>
                <div class="num"><?php echo $totalPatients; ?></div>
            </div>
            <div class="card">
                <h3><i class="fas fa-calendar-check"></i> Upcoming Appointments</h3>
                <div class="num"><?php echo $upcoming; ?></div>
            </div>
            <div class="card">
                <h3><i class="fas fa-clock"></i> Today's Appointments</h3>
                <div class="num"><?php echo $today; ?></div>
            </div>
        </div>

        <div class="footer">
            <a class="btn" href="profile_settings.php">Profile Settings</a>
        </div>
    </div>
</body>

</html>