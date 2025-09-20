<?php
include("db_connect.php");

// Fetch all dentists from the database

$result = $conn->query("SELECT * FROM dentists");
?>

<!DOCTYPE html>
<html>

<head>
  <title>View Dentist</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div style="max-width:1200px;margin:10px auto 0;">
    <a href="dashboard_admin.php" style="display:inline-block;background:#3498db;color:#fff;padding:8px 12px;border-radius:6px;text-decoration:none;">&larr; Back to Dashboard</a>
  </div>
  <h2 style="text-align:center; color:#0a0a0a; text-align:Bold; margin-top:15px;">Dentist List</h2>

  <?php
  //Use this condition for the num_rows are how situated and is the condition is ok or not that why its work
  if ($result->num_rows > 0) {
    echo "<table><tr>
                  <th>Dentist_ID</th>
                  <th>Name</th>
                  <th>Specialization</th>
                  <th>Gender</th>
                  <th>Phone</th>
                  <th>Actions</th>
              </tr>";

    //Run the codition for the view the Dentist list
    while ($row = $result->fetch_assoc()) {
      echo "<tr>
            <td>" . $row['Dentist_ID'] . "</td>
            <td>" . $row['Name'] . "</td>
            <td>" . $row['Specialization'] . "</td>
            <td>" . $row['Gender'] . "</td>
            <td>" . $row['Phone'] . "</td>
            <td><a href='edit_dentist.php?id=" . $row['Dentist_ID'] . "' style='color:#3498db;'>Edit</a></td>
          </tr>";
    }
    echo "</table>";
  } else {
    echo "<p style='text-align:center;color:red;'>No dentist found!!</p>";
  }
  ?>
</body>

</html>