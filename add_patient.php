<?php
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $age = $_POST['age'] ?? null;
    $gender = $_POST['gender'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';

    $stmt = $conn->prepare("INSERT INTO patients (Name, Age, Gender, Phone, Address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sisss", $name, $age, $gender, $phone, $address);
    if ($stmt->execute()) {
        echo "<p style='color:green;text-align:center;'> Patient added successfully!</p>";
    } else {
        echo "<p style='color:red;text-align:center;'> Error: " . htmlspecialchars($conn->error) . "</p>";
    }
    $stmt->close();
}
?>


<!DOCTYPE html>
<html>

<head>
    <title>Add Patient</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div style="max-width:1200px;margin:10px auto 0;">
        <a href="<?php echo isset($_SERVER['HTTP_REFERER']) ? htmlspecialchars($_SERVER['HTTP_REFERER']) : 'dashboard_admin.php'; ?>" style="display:inline-block;background:#3498db;color:#fff;padding:8px 12px;border-radius:6px;text-decoration:none;">&larr; Back</a>
    </div>
    <form method="POST">
        <center>
            <h2><B>Add Patient</B></h2>
            <input type="text" name="name" placeholder="Full Name" required><br><br>
            <input type="number" name="age" placeholder="Age"><br><br>
            <select name="gender" required>
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select><br><br>
            <input type="text" name="phone" placeholder="Phone"><br><br>
            <textarea name="address" placeholder="Address"></textarea><br><br>
            <input type="submit" value="Add Patient">
        </center>
    </form>
</body>

</html>