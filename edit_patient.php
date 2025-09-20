<?php
require_once "admin_check.php";
include "db_connect.php";
checkAdminSession();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die('Invalid patient id');
}

// Fetch patient
$stmt = $conn->prepare("SELECT Patient_id, Name, Age, Gender, Phone, Address FROM patients WHERE Patient_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$patient = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$patient) {
    die('Patient not found');
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $age = $_POST['age'] ?? null;
    $gender = $_POST['gender'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';

    $upd = $conn->prepare("UPDATE patients SET Name = ?, Age = ?, Gender = ?, Phone = ?, Address = ? WHERE Patient_id = ?");
    $upd->bind_param("sisssi", $name, $age, $gender, $phone, $address, $id);
    if ($upd->execute()) {
        header("Location: view_patients.php");
        exit();
    } else {
        $error = "Failed to update patient";
    }
    $upd->close();
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Edit Patient</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div style="max-width:1200px;margin:10px auto 0;">
        <a href="dashboard_admin.php" style="display:inline-block;background:#3498db;color:#fff;padding:8px 12px;border-radius:6px;text-decoration:none;">&larr; Back to Dashboard</a>
        <a href="view_patients.php" style="display:inline-block;background:#7f8c8d;color:#fff;padding:8px 12px;border-radius:6px;text-decoration:none;margin-left:8px;">&larr; Back to Patients</a>
    </div>
    <center>
        <h2>Edit Patient</h2>
        <?php if (!empty($error)) echo "<p style='color:red;'>" . htmlspecialchars($error) . "</p>"; ?>
        <form method="POST" style="max-width:500px;">
            <input type="text" name="name" placeholder="Full Name" value="<?php echo htmlspecialchars($patient['Name']); ?>" required><br><br>
            <input type="number" name="age" placeholder="Age" value="<?php echo htmlspecialchars($patient['Age']); ?>"><br><br>
            <select name="gender" required>
                <option value="Male" <?php echo $patient['Gender'] === 'Male' ? 'selected' : ''; ?>>Male</option>
                <option value="Female" <?php echo $patient['Gender'] === 'Female' ? 'selected' : ''; ?>>Female</option>
                <option value="Other" <?php echo $patient['Gender'] === 'Other' ? 'selected' : ''; ?>>Other</option>
            </select><br><br>
            <input type="text" name="phone" placeholder="Phone" value="<?php echo htmlspecialchars($patient['Phone']); ?>"><br><br>
            <textarea name="address" placeholder="Address"><?php echo htmlspecialchars($patient['Address']); ?></textarea><br><br>
            <input type="submit" value="Update Patient">
        </form>
    </center>
</body>

</html>
<?php $conn->close(); ?>