<?php
include "db_connect.php";

//Here we use join operation for joining the table to another table as foreign key relation
$sql = "SELECT t.Appointment_ID, p.Name AS Patient_name, d.Name AS Dentist_name, 
               t.Appointment_date, t.Description, t.Cost
        FROM treatments t
        JOIN patients p ON t.Patient_id = p.Patient_id
        JOIN dentists d ON t.Dentist_ID = d.Dentist_ID
        ORDER BY t.Appointment_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>

<head>
  <title>View Appointments</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div style="max-width:1200px;margin:10px auto 0;">
    <a href="<?php echo isset($_SERVER['HTTP_REFERER']) ? htmlspecialchars($_SERVER['HTTP_REFERER']) : 'dashboard_admin.php'; ?>" style="display:inline-block;background:#3498db;color:#fff;padding:8px 12px;border-radius:6px;text-decoration:none;">&larr; Back</a>
  </div>
  <h1 style="text-align:center; color:#0a0a0a; font-weight:bold; margin-top:15px;">Treatment List</h1>
  <?php

  //For the table row heading of the table
  if ($result->num_rows > 0) {
    echo "<table>
            <tr>
              <th>Appointment_ID</th>
              <th>Patient Name</th>
              <th>Dentist Name</th>
              <th>Appointment Date</th>
              <th>Description</th>
              <th>Cost (BDT)</th>
              <th>Actions</th>
            </tr>";

    //Now run the condition for viewing the data in the table
    while ($row = $result->fetch_assoc()) {
      echo "<tr>
            <td>" . $row['Appointment_ID'] . "</td>
            <td>" . $row['Patient_name'] . "</td>
            <td>" . $row['Dentist_name'] . "</td>
            <td>" . $row['Appointment_date'] . "</td>
            <td>" . $row['Description'] . "</td>
            <td>" . $row['Cost'] . "</td>
            <td><a href='edit_appointment.php?id=" . $row['Appointment_ID'] . "' style='color:#3498db;'>Edit</a></td>
          </tr>";
    }
    echo "</table>";
  } else {
    echo "<p style='text-align:center;color:red;'>No treatments found.</p>";
  }
  ?>
</body>

</html>