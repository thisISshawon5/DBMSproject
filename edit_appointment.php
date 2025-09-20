<?php
require_once "admin_check.php";
include "db_connect.php";
checkAdminSession();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die('Invalid appointment id');
}

// Fetch appointment details
$stmt = $conn->prepare("SELECT Appointment_ID, Patient_id, Dentist_ID, Appointment_Date, Description, Cost FROM treatments WHERE Appointment_ID = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$appointment = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$appointment) {
    die('Appointment not found');
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id = $_POST['patient_id'] ?? null;
    $dentist_id = $_POST['dentist_id'] ?? null;
    $appointment_date = $_POST['appointment_date'] ?? null;
    $description = $_POST['description'] ?? '';
    $cost = $_POST['cost'] ?? null;

    $upd = $conn->prepare("UPDATE treatments SET Patient_id = ?, Dentist_ID = ?, Appointment_Date = ?, Description = ?, Cost = ? WHERE Appointment_ID = ?");
    $upd->bind_param("iissdi", $patient_id, $dentist_id, $appointment_date, $description, $cost, $id);
    if ($upd->execute()) {
        header("Location: view_appointment.php");
        exit();
    } else {
        $error = "Failed to update appointment";
    }
    $upd->close();
}

// Fetch options
$patients = $conn->query("SELECT Patient_id, Name FROM patients ORDER BY Name");
$dentists = $conn->query("SELECT Dentist_ID, Name FROM dentists ORDER BY Name");
?>
<!DOCTYPE html>
<html>

<head>
    <title>Edit Appointment</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div style="max-width:1200px;margin:10px auto 0;">
        <a href="dashboard_admin.php" style="display:inline-block;background:#3498db;color:#fff;padding:8px 12px;border-radius:6px;text-decoration:none;">&larr; Back to Dashboard</a>
        <a href="view_appointment.php" style="display:inline-block;background:#7f8c8d;color:#fff;padding:8px 12px;border-radius:6px;text-decoration:none;margin-left:8px;">&larr; Back to Appointments</a>
    </div>
    <center>
        <h2>Edit Appointment</h2>
        <?php if (!empty($error)) echo "<p style='color:red;'>" . htmlspecialchars($error) . "</p>"; ?>
        <form method="POST" style="max-width:520px;">
            <label>Patient:</label>
            <select name="patient_id" required>
                <?php if ($patients) {
                    while ($p = $patients->fetch_assoc()) { ?>
                        <option value="<?php echo $p['Patient_id']; ?>" <?php echo ($appointment['Patient_id'] == $p['Patient_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($p['Name']); ?>
                        </option>
                <?php }
                } ?>
            </select><br><br>

            <label>Dentist:</label>
            <select name="dentist_id" required>
                <?php if ($dentists) {
                    while ($d = $dentists->fetch_assoc()) { ?>
                        <option value="<?php echo $d['Dentist_ID']; ?>" <?php echo ($appointment['Dentist_ID'] == $d['Dentist_ID']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($d['Name']); ?>
                        </option>
                <?php }
                } ?>
            </select><br><br>

            <label>Appointment Date:</label>
            <input type="date" name="appointment_date" value="<?php echo htmlspecialchars(substr($appointment['Appointment_Date'], 0, 10)); ?>" required><br><br>

            <label>Description:</label>
            <textarea name="description" placeholder="Type Appointment Details Here...."><?php echo htmlspecialchars($appointment['Description']); ?></textarea><br><br>

            <label>Cost:</label>
            <input type="number" step="0.01" name="cost" value="<?php echo htmlspecialchars($appointment['Cost']); ?>" required><br><br>

            <input type="submit" value="Update Appointment">
        </form>
    </center>
</body>

</html>
<?php $conn->close(); ?>