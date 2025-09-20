<?php
require_once "admin_check.php";
include "db_connect.php";
checkAdminSession();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die('Invalid dentist id');
}

// Fetch dentist
$stmt = $conn->prepare("SELECT Dentist_ID, Name, Specialization, Gender, Phone FROM dentists WHERE Dentist_ID = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$dentist = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$dentist) {
    die('Dentist not found');
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $specialization = $_POST['specialization'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $phone = $_POST['phone'] ?? '';

    $upd = $conn->prepare("UPDATE dentists SET Name = ?, Specialization = ?, Gender = ?, Phone = ? WHERE Dentist_ID = ?");
    $upd->bind_param("ssssi", $name, $specialization, $gender, $phone, $id);
    if ($upd->execute()) {
        header("Location: view_dentists.php");
        exit();
    } else {
        $error = "Failed to update dentist";
    }
    $upd->close();
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Edit Dentist</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div style="max-width:1200px;margin:10px auto 0;">
        <a href="dashboard_admin.php" style="display:inline-block;background:#3498db;color:#fff;padding:8px 12px;border-radius:6px;text-decoration:none;">&larr; Back to Dashboard</a>
        <a href="view_dentists.php" style="display:inline-block;background:#7f8c8d;color:#fff;padding:8px 12px;border-radius:6px;text-decoration:none;margin-left:8px;">&larr; Back to Dentists</a>
    </div>
    <center>
        <h2>Edit Dentist</h2>
        <?php if (!empty($error)) echo "<p style='color:red;'>" . htmlspecialchars($error) . "</p>"; ?>
        <form method="POST" style="max-width:500px;">
            <input type="text" name="name" placeholder="Full Name" value="<?php echo htmlspecialchars($dentist['Name']); ?>" required><br><br>
            <input type="text" name="specialization" placeholder="Specialization" value="<?php echo htmlspecialchars($dentist['Specialization']); ?>"><br><br>
            <select name="gender" required>
                <option value="Male" <?php echo $dentist['Gender'] === 'Male' ? 'selected' : ''; ?>>Male</option>
                <option value="Female" <?php echo $dentist['Gender'] === 'Female' ? 'selected' : ''; ?>>Female</option>
                <option value="Other" <?php echo $dentist['Gender'] === 'Other' ? 'selected' : ''; ?>>Other</option>
            </select><br><br>
            <input type="text" name="phone" placeholder="Phone" value="<?php echo htmlspecialchars($dentist['Phone']); ?>"><br><br>
            <input type="submit" value="Update Dentist">
        </form>
    </center>
</body>

</html>
<?php $conn->close(); ?>