<?php
require_once "admin_check.php";
include "db_connect.php";

// Check admin session
checkAdminSession();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard - Cure Dent Hospital</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f5f6fa;
        }

        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .welcome-section {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .stat-card h3 {
            margin: 0 0 10px 0;
            color: #2c3e50;
        }

        .stat-card p {
            font-size: 24px;
            font-weight: bold;
            color: #3498db;
            margin: 0;
        }

        .action-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .action-button {
            background: #3498db;
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            text-decoration: none;
            text-align: center;
            transition: background-color 0.3s;
        }

        .action-button:hover {
            background: #2980b9;
        }

        .logout-button {
            background: #e74c3c;
        }

        .logout-button:hover {
            background: #c0392b;
        }

        .recent-activity {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .activity-list {
            list-style: none;
            padding: 0;
        }

        .activity-item {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .activity-item:last-child {
            border-bottom: none;
        }
    </style>
</head>

<body>
    <div class="dashboard-container">
        <div class="welcome-section">
            <div class="welcome-text">
                <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
                <p>Admin Dashboard - Cure Dent Hospital Management System</p>
            </div>
            <div class="user-actions">

                <a href="LogOut.php" class="action-button logout-button">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>

        <div class="stats-grid">
            <?php
            try {
                // Get total patients
                $result = $conn->query("SELECT COUNT(*) as total FROM patients");
                $patients = $result ? $result->fetch_assoc()['total'] : 0;

                // Get total dentists
                $result = $conn->query("SELECT COUNT(*) as total FROM dentists");
                $dentists = $result ? $result->fetch_assoc()['total'] : 0;

                // Get total appointments
                $result = $conn->query("SELECT COUNT(*) as total FROM treatments WHERE Appointment_date >= CURDATE()");
                $appointments = $result ? $result->fetch_assoc()['total'] : 0;

                // Get today's appointments
                $result = $conn->query("SELECT COUNT(*) as total FROM treatments WHERE DATE(Appointment_date) = CURDATE()");
                $today_appointments = $result ? $result->fetch_assoc()['total'] : 0;
            } catch (Exception $e) {
                error_log("Dashboard Error: " . $e->getMessage());
                $patients = $dentists = $appointments = $today_appointments = 0;
            }
            ?>
            <div class="stat-card">
                <h3><i class="fas fa-users"></i> Total Patients</h3>
                <p><?php echo $patients; ?></p>
                <div class="trend">Active Members</div>
            </div>
            <div class="stat-card">
                <h3><i class="fas fa-user-md"></i> Total Dentists</h3>
                <p><?php echo $dentists; ?></p>
                <div class="trend">Available Staff</div>
            </div>
            <div class="stat-card">
                <h3><i class="fas fa-calendar-check"></i> Upcoming Appointments</h3>
                <p><?php echo $appointments; ?></p>
                <div class="trend">Scheduled Sessions</div>
            </div>
            <div class="stat-card">
                <h3><i class="fas fa-clock"></i> Today's Appointments</h3>
                <p><?php echo $today_appointments; ?></p>
                <div class="trend">Current Day</div>
            </div>
        </div>

        <div class="action-buttons">
            <a href="view_patients.php" class="action-button">
                <i class="fas fa-user-injured"></i> Manage Patients
            </a>
            <a href="view_dentists.php" class="action-button">
                <i class="fas fa-user-md"></i> Manage Dentists
            </a>
            <a href="view_appointment.php" class="action-button">
                <i class="fas fa-calendar-alt"></i> View Appointments
            </a>
            <a href="appointment.php" class="action-button">
                <i class="fas fa-calendar-plus"></i> Make Appointment
            </a>
            <a href="add_dentist.php" class="action-button">
                <i class="fas fa-user-plus"></i> Add New Dentist
            </a>
            <a href="add_staff.php" class="action-button">
                <i class="fas fa-user-tie"></i> Add Staff
            </a>
            <a href="reports.php" class="action-button">
                <i class="fas fa-chart-bar"></i> View Reports
            </a>
        </div>

        <div class="dashboard-sections">
            <div class="recent-activity">
                <div class="section-header">
                    <h2>Recent Activity</h2>
                    <a href="view_appointment.php" class="view-all">View All</a>
                </div>
                <ul class="activity-list">
                    <?php
                    try {
                        $query = "SELECT t.*, 
                                 p.Name as patient_name,
                                 d.Name as dentist_name,
                                 t.Appointment_date,
                                 t.Description,
                                 t.Cost
                                 FROM treatments t 
                                 JOIN patients p ON t.Patient_id = p.Patient_id 
                                 JOIN dentists d ON t.Dentist_ID = d.Dentist_ID 
                                 ORDER BY t.Appointment_date DESC LIMIT 5";
                        $result = $conn->query($query);

                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $appointmentDate = new DateTime($row['Appointment_date']);
                                echo "<li class='activity-item'>";
                                echo "<div class='activity-icon'><i class='fas fa-calendar-check'></i></div>";
                                echo "<div class='activity-content'>";
                                echo "<div>Dr. " . htmlspecialchars($row['dentist_name']) .
                                    " with " . htmlspecialchars($row['patient_name']) . "</div>";
                                echo "<div class='activity-time'>" . $appointmentDate->format('F j, Y') .
                                    " - " . htmlspecialchars($row['Description']) . "</div>";
                                echo "<div class='activity-cost'>Cost: $" . number_format($row['Cost'], 2) . "</div>";
                                echo "</div>";
                                echo "</li>";
                            }
                        } else {
                            echo "<li class='activity-item'><div class='activity-content'>No recent appointments</div></li>";
                        }
                    } catch (Exception $e) {
                        error_log("Recent Activity Error: " . $e->getMessage());
                        echo "<li class='activity-item'><div class='activity-content'>Error loading recent activity</div></li>";
                    }
                    ?>
                </ul>
            </div>

            <div class="quick-stats">
                <div class="section-header">
                    <h2>Quick Stats (Next 7 Days by Dentist)</h2>
                </div>
                <?php
                try {
                    $query = "SELECT d.Name AS DentistName, COUNT(*) AS Cnt
                              FROM treatments t
                              JOIN dentists d ON t.Dentist_ID = d.Dentist_ID
                              WHERE DATE(t.Appointment_Date) BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
                              GROUP BY d.Name
                              ORDER BY Cnt DESC";
                    $result = $conn->query($query);

                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<div class='activity-item'>";
                            echo "<div class='activity-content'>";
                            echo "<div>" . htmlspecialchars($row['DentistName']) . "</div>";
                            echo "<div class='stat-number'>" . (int)$row['Cnt'] . " appointments</div>";
                            echo "</div>";
                            echo "</div>";
                        }
                    } else {
                        echo "<div class='activity-item'>No upcoming appointments this week</div>";
                    }
                } catch (Exception $e) {
                    error_log("Quick Stats Error: " . $e->getMessage());
                    echo "<div class='activity-item'>Error loading statistics</div>";
                }
                ?>
            </div>
        </div>
    </div>
</body>

</html>
<?php
$conn->close();
?>