<?php
include "db_connect.php";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $patient_id       = $_POST['patient_id'] ?? null;
  $dentist_id       = $_POST['dentist_id'] ?? null;
  $appointment_date = $_POST['appointment_date'] ?? null;
  $description      = $_POST['description'] ?? null;
  $cost             = $_POST['cost'] ?? null;

  // Use prepared statement and correct column names per SQL dump
  $stmt = $conn->prepare("INSERT INTO treatments (Patient_id, Dentist_ID, Appointment_Date, Description, Cost) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("iissd", $patient_id, $dentist_id, $appointment_date, $description, $cost);
  if ($stmt->execute()) {
    echo "<p style='color:green;text-align:center;'> Appointment added successfully!</p>";
  } else {
    echo "<p style='color:red;text-align:center;'> Error: " . $conn->error . "</p>";
  }
  $stmt->close();
}
?>

<!DOCTYPE html>
<html>

<head>
  <title>Appointment</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div style="max-width:1200px;margin:10px auto 0;">
    <a href="<?php echo isset($_SERVER['HTTP_REFERER']) ? htmlspecialchars($_SERVER['HTTP_REFERER']) : 'dashboard_admin.php'; ?>" style="display:inline-block;background:#3498db;color:#fff;padding:8px 12px;border-radius:6px;text-decoration:none;">&larr; Back</a>
  </div>
  <form method="POST">
    <h2>Appointment</h2>

    <!-- Patient Dropdown -->
    <label>Patient:</label>
    <select name="patient_id" required>
      <option value="">-- Select Patient --</option>
      <?php
      $patients = $conn->query("SELECT Patient_id, Name FROM patients");
      while ($row = $patients->fetch_assoc()) {
        echo "<option value='" . $row['Patient_id'] . "'>" . $row['Name'] . "</option>";
      }
      ?>
    </select>

    <!-- Dentist Dropdown -->
    <label>Dentist:</label>
    <select name="dentist_id" required>
      <option value="">-- Select Dentist --</option>
      <?php
      $dentists = $conn->query("SELECT Dentist_ID, Name FROM dentists");
      while ($row = $dentists->fetch_assoc()) {
        echo "<option value='" . $row['Dentist_ID'] . "'>" . $row['Name'] . "</option>";
      }
      ?>
    </select>

    <label>Appointment Date:</label>
    <input type="date" name="appointment_date" required>

    <label>Description:</label>
    <textarea name="description" placeholder="Type Appointment Details Here...."></textarea>

    <label>Cost:</label>
    <input type="number" step="0.01" name="cost" placeholder="Cost(BDT)" required>

    <input type="submit" value="Add Appointment">
  </form>
</body>

</html>