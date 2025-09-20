<?php
require_once "admin_check.php";
include "db_connect.php";
checkAdminSession();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Reports - Cure Dent Hospital</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 20px;
        }

        .card {
            background: rgba(136, 203, 225, 0.6);
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, .1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 10px;
            border: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #3498db;
            color: #fff;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .btn {
            background: #3498db;
            color: #fff;
            padding: 10px 15px;
            border-radius: 6px;
            text-decoration: none;
        }

        .btn:hover {
            background: #2980b9;
        }
    </style>
    <?php
    // Defaults: current month
    $start = isset($_GET['start']) ? $_GET['start'] : date('Y-m-01');
    $end   = isset($_GET['end'])   ? $_GET['end']   : date('Y-m-t');

    // Aggregate totals
    $totals = ['appointments' => 0, 'revenue' => 0.0];
    try {
        $stmt = $conn->prepare("SELECT COUNT(*) AS c, COALESCE(SUM(Cost),0) AS r FROM treatments WHERE Appointment_Date BETWEEN ? AND ?");
        $stmt->bind_param("ss", $start, $end);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        $totals['appointments'] = (int)$res['c'];
        $totals['revenue'] = (float)$res['r'];
        $stmt->close();

        // Top dentists by appointments
        $topDentists = $conn->prepare("SELECT d.Name, COUNT(*) AS cnt, COALESCE(SUM(t.Cost),0) AS revenue
                                       FROM treatments t JOIN dentists d ON t.Dentist_ID = d.Dentist_ID
                                       WHERE t.Appointment_Date BETWEEN ? AND ?
                                       GROUP BY d.Name ORDER BY cnt DESC LIMIT 10");
        $topDentists->bind_param("ss", $start, $end);
        $topDentists->execute();
        $dentistRows = $topDentists->get_result();

        // Recent treatments in range
        $recent = $conn->prepare("SELECT t.Appointment_ID, t.Appointment_Date, p.Name AS patient, d.Name AS dentist, t.Cost
                                  FROM treatments t JOIN patients p ON t.Patient_id = p.Patient_id
                                  JOIN dentists d ON t.Dentist_ID = d.Dentist_ID
                                  WHERE t.Appointment_Date BETWEEN ? AND ?
                                  ORDER BY t.Appointment_Date DESC LIMIT 20");
        $recent->bind_param("ss", $start, $end);
        $recent->execute();
        $recentRows = $recent->get_result();
    } catch (Exception $e) {
        error_log('Reports error: ' . $e->getMessage());
    }
    ?>
</head>

<body>
    <div class="container">
        <div class="actions">
            <a class="btn" href="dashboard_admin.php"><i class="fas fa-arrow-left"></i> Back</a>
        </div>

        <div class="card">
            <h2>Summary (<?php echo htmlspecialchars($start); ?> to <?php echo htmlspecialchars($end); ?>)</h2>
            <p><strong>Total Appointments:</strong> <?php echo (int)$totals['appointments']; ?></p>
            <p><strong>Total Revenue:</strong> $<?php echo number_format($totals['revenue'], 2); ?></p>
            <form method="get" style="margin-top:10px; display:flex; gap:10px; align-items:center;">
                <label>From <input type="date" name="start" value="<?php echo htmlspecialchars($start); ?>"></label>
                <label>To <input type="date" name="end" value="<?php echo htmlspecialchars($end); ?>"></label>
                <button class="btn" type="submit">Apply</button>
            </form>
        </div>

        <div class="card">
            <h3>Top Dentists</h3>
            <table>
                <tr>
                    <th>Dentist</th>
                    <th>Appointments</th>
                    <th>Revenue</th>
                </tr>
                <?php if (!empty($dentistRows) && $dentistRows->num_rows > 0) {
                    while ($r = $dentistRows->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($r['Name']); ?></td>
                            <td><?php echo (int)$r['cnt']; ?></td>
                            <td>$<?php echo number_format((float)$r['revenue'], 2); ?></td>
                        </tr>
                    <?php }
                } else { ?>
                    <tr>
                        <td colspan="3">No data</td>
                    </tr>
                <?php } ?>
            </table>
        </div>

        <div class="card">
            <h3>Recent Appointments</h3>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Patient</th>
                    <th>Dentist</th>
                    <th>Cost</th>
                </tr>
                <?php if (!empty($recentRows) && $recentRows->num_rows > 0) {
                    while ($r = $recentRows->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo (int)$r['Appointment_ID']; ?></td>
                            <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($r['Appointment_Date']))); ?></td>
                            <td><?php echo htmlspecialchars($r['patient']); ?></td>
                            <td><?php echo htmlspecialchars($r['dentist']); ?></td>
                            <td>$<?php echo number_format((float)$r['Cost'], 2); ?></td>
                        </tr>
                    <?php }
                } else { ?>
                    <tr>
                        <td colspan="5">No data</td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</body>

</html>
<?php $conn->close(); ?>