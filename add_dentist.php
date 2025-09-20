<?php
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['name'] ?? '';
  $specialization = $_POST['specialization'] ?? '';
  $gender = $_POST['gender'] ?? '';
  $phone = $_POST['phone'] ?? '';

  $stmt = $conn->prepare("INSERT INTO dentists (Name, Specialization, Gender, Phone) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("ssss", $name, $specialization, $gender, $phone);
  if ($stmt->execute()) {
    echo "<p style='color:green;text-align:center;'> Dentist added successfully!</p>";
  } else {
    echo "<p style='color:red;text-align:center;'> Error: " . htmlspecialchars($conn->error) . "</p>";
  }
  $stmt->close();
}
?>

<!--Here write the html code for the add dentists form using css-->
<!DOCTYPE html>
<html>

<head>
  <title>Add Dentist</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div style="max-width:1200px;margin:10px auto 0;">
    <a href="dashboard_admin.php" style="display:inline-block;background:#3498db;color:#fff;padding:8px 12px;border-radius:6px;text-decoration:none;">&larr; Back to Dashboard</a>
  </div>
  <form method="POST">

    <center>
      <h2>Add Dentist</h2>
      <input type="text" name="name" placeholder="Full Name" required><br><br>
      <input type="text" name="specialization" placeholder="Specialization"><br><br>
      <select name="gender" required>
        <option value="">Select Gender</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
        <option value="Other">Other</option>
      </select><br><br>
      <input type="text" name="phone" placeholder="Phone"><br><br>
      <input type="submit" value="Add The Dentist Info">
    </center>

  </form>
</body>

</html>