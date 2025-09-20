<?php
include("db_connect.php");

// Fetch all patients from the database
$result = $conn->query("SELECT * FROM patients");
?>

<!DOCTYPE html>
<html>

<head>
  <title>View Patients</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div style="max-width:1200px;margin:10px auto 0;">
    <a href="dashboard_admin.php" style="display:inline-block;background:#3498db;color:#fff;padding:8px 12px;border-radius:6px;text-decoration:none;">&larr; Back to Dashboard</a>
  </div>
  <h2 style="text-align:center; color:#0a0a0a; text-align:Bold; margin-top:15px;">Patient List</h2>

  <?php
  if ($result && $result->num_rows > 0) {
    echo "<table><tr>
                  <th>Patient_ID</th>
                  <th>Name</th>
                  <th>Age</th>
                  <th>Gender</th>
                  <th>Phone</th>
                  <th>Address</th>
                  <th>Actions</th>
              </tr>";

    while ($row = $result->fetch_assoc()) {
      echo "<tr>
            <td>" . $row['Patient_id'] . "</td>
            <td>" . $row['Name'] . "</td>
            <td>" . $row['Age'] . "</td>
            <td>" . $row['Gender'] . "</td>
            <td>" . $row['Phone'] . "</td>
            <td>" . $row['Address'] . "</td>
            <td><a href='edit_patient.php?id=" . $row['Patient_id'] . "' style='color:#3498db;'>Edit</a></td>
          </tr>";
    }
    echo "</table>";
  } else {
    echo "<p style='text-align:center;color:red;'>No patient found!!</p>";
  }
  ?>
</body>

</html>