<?php
include "db_connect.php";

$phone = trim($_GET['phone'] ?? '');
$appointments = null;
$error = '';
$summaryCount = 0;
$summaryRevenue = 0.0;
$summaryNext = null;

if ($phone !== '') {
    try {
        $like = "%" . $phone . "%";
        $stmt = $conn->prepare("SELECT t.Appointment_ID, t.Appointment_Date, t.Description, t.Cost,
                                   p.Name AS patient, d.Name AS dentist
                            FROM treatments t
                            JOIN patients p ON t.Patient_id = p.Patient_id
                            JOIN dentists d ON t.Dentist_ID = d.Dentist_ID
                            WHERE p.Phone LIKE ?
                            ORDER BY t.Appointment_Date DESC");
        $stmt->bind_param("s", $like);
        $stmt->execute();
        $appointments = $stmt->get_result();
        $stmt->close();

        // Summary
        $sum = $conn->prepare("SELECT COUNT(*) AS c, COALESCE(SUM(t.Cost),0) AS r,
                                      MIN(CASE WHEN t.Appointment_Date >= CURDATE() THEN t.Appointment_Date END) AS next_dt
                               FROM treatments t JOIN patients p ON t.Patient_id = p.Patient_id
                               WHERE p.Phone LIKE ?");
        $sum->bind_param("s", $like);
        $sum->execute();
        $sres = $sum->get_result()->fetch_assoc();
        $summaryCount = (int)($sres['c'] ?? 0);
        $summaryRevenue = (float)($sres['r'] ?? 0);
        $summaryNext = $sres['next_dt'] ?? null;
        $sum->close();
    } catch (Exception $e) {
        $error = 'Failed to fetch appointments.';
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Patient Information</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
    
        .container {
            max-width: 980px;
            margin: 30px auto;
        }

        .card {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, .08);
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .title {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #2c3e50;
        }

        .title i {
            color: #3498db;
        }

        .search {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .search input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        .btn {
            background: #3498db;
            color: #fff;
            padding: 10px 14px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .btn.secondary {
            background: #7f8c8d;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 12px;
            margin: 14px 0;
        }

        .stat {
            background: #f8fbff;
            border: 1px solid #e6f0fb;
            padding: 14px;
            border-radius: 8px;
        }

        .stat .label {
            color: #5f6b7a;
            font-size: 12px;
        }

        .stat .value {
            color: #2c3e50;
            font-weight: bold;
            font-size: 20px;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="topbar">
                <div class="title"><i class="fas fa-user"></i>
                    <h2 style="margin:0;">Patient Information</h2>
                </div>
                <div style="display:flex; gap:8px;">
                    <a href="Login.php" class="btn secondary">&larr; Back</a>
                </div>
            </div>
            <form class="search" method="get">
                <input type="text" name="phone" placeholder="Enter your phone number" value="<?php echo htmlspecialchars($phone); ?>" required>
                <button class="btn" type="submit"><i class="fas fa-search"></i> Search</button>
            </form>

            <?php if ($phone !== ''): ?>
                <div class="stats">
                    <div class="stat">
                        <div class="label">Appointments Found</div>
                        <div class="value"><?php echo $summaryCount; ?></div>
                    </div>
                    <div class="stat">
                        <div class="label">Total Cost (all time)</div>
                        <div class="value">$<?php echo number_format($summaryRevenue, 2); ?></div>
                    </div>
                    <div class="stat">
                        <div class="label">Next Appointment</div>
                        <div class="value"><?php echo $summaryNext ? htmlspecialchars(date('F j, Y', strtotime($summaryNext))) : '—'; ?></div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <?php if ($appointments && $appointments->num_rows > 0): ?>
                <table>
                    <tr>
                        <th>Appointment ID</th>
                        <th>Date</th>
                        <th>Dentist</th>
                        <th>Description</th>
                        <th>Cost</th>
                    </tr>
                    <?php while ($row = $appointments->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo (int)$row['Appointment_ID']; ?></td>
                            <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($row['Appointment_Date']))); ?></td>
                            <td><?php echo htmlspecialchars($row['dentist']); ?></td>
                            <td><?php echo htmlspecialchars($row['Description']); ?></td>
                            <td>$<?php echo number_format((float)$row['Cost'], 2); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
                <p style="color:#7f8c8d; font-size:12px;">Tip: If multiple people share your name, include your middle name when searching.</p>
            <?php elseif ($phone !== ''): ?>
                <p>No appointments found for that name.</p>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>
<?php $conn->close(); ?>