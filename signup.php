<?php
session_start();
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  try {
    // Basic validation
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $name = trim($_POST['name']);
    $gender = $_POST['gender'];
    $phone = trim($_POST['phone']);
    $role = 'Patient'; // Default to Patient for security

    if (empty($username) || empty($password) || empty($name) || empty($gender) || empty($phone)) {
      throw new Exception("All fields are required!");
    }

    // Validate username length and characters
    if (!preg_match('/^[a-zA-Z0-9_]{4,20}$/', $username)) {
      throw new Exception("Username must be 4-20 characters and can only contain letters, numbers, and underscores");
    }

    // Validate password strength
    if (strlen($password) < 6) {
      throw new Exception("Password must be at least 6 characters long");
    }

    // Validate phone number
    if (!preg_match('/^[0-9]{10}$/', $phone)) {
      throw new Exception("Please enter a valid 10-digit phone number");
    }

    // Start transaction
    $conn->begin_transaction();

    // Check if username exists
    $stmt = $conn->prepare("SELECT username FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
      throw new Exception("Username already exists. Please choose another.");
    }

    // Insert into users table
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (username, password, Role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $hashed_password, $role);

    if (!$stmt->execute()) {
      throw new Exception("Error creating user account");
    }

    $user_id = $conn->insert_id;

    // Additional patient-specific fields
    $age = isset($_POST['age']) ? (int)$_POST['age'] : 0;
    $address = trim($_POST['address'] ?? '');

    if ($age <= 0 || $age > 150) {
      throw new Exception("Please enter a valid age");
    }

    if (empty($address)) {
      throw new Exception("Address is required");
    }

    // Insert into patients table
    $stmt = $conn->prepare("INSERT INTO patients (Name, Age, Gender, Phone, Address, User_ID) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sisssi", $name, $age, $gender, $phone, $address, $user_id);

    if (!$stmt->execute()) {
      throw new Exception("Error creating patient profile");
    }

    // Commit transaction
    $conn->commit();

    // Set success message and redirect
    $_SESSION['success'] = "Registration successful! Please login.";
    header("Location: LogIn.php");
    exit();
  } catch (Exception $e) {
    // Rollback on error
    if ($conn->connect_error !== TRUE) {
      $conn->rollback();
    }
    $_SESSION['error'] = $e->getMessage();
  }
}
?>

<!DOCTYPE html>
<html>

<head>
  <title>Patient Registration - Cure Dent</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .signup-container {
      max-width: 500px;
      margin: 40px auto;
      padding: 30px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      color: #333;
      font-weight: 500;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
      width: 100%;
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 4px;
      box-sizing: border-box;
      font-size: 14px;
    }

    .form-group textarea {
      height: 80px;
      resize: vertical;
    }

    .error-message {
      padding: 10px;
      margin-bottom: 20px;
      border-radius: 4px;
      background: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
    }

    .submit-btn {
      background: #3498db;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 4px;
      width: 100%;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s;
    }

    .submit-btn:hover {
      background: #2980b9;
    }

    .login-link {
      text-align: center;
      margin-top: 20px;
    }

    .login-link a {
      color: #3498db;
      text-decoration: none;
    }

    .login-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>

<body>
  <div class="signup-container">
    <h2 style="text-align: center; margin-bottom: 30px;">Patient Registration</h2>

    <?php if (isset($_SESSION['error'])): ?>
      <div class="error-message">
        <?php
        echo htmlspecialchars($_SESSION['error']);
        unset($_SESSION['error']);
        ?>
      </div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
      <div class="form-group">
        <label>Username:</label>
        <input type="text" name="username" required minlength="4" maxlength="20"
          pattern="[a-zA-Z0-9_]+"
          title="Username must be 4-20 characters and can only contain letters, numbers, and underscores"
          value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
      </div>

      <div class="form-group">
        <label>Password:</label>
        <input type="password" name="password" required minlength="6"
          title="Password must be at least 6 characters long">
      </div>

      <div class="form-group">
        <label>Full Name:</label>
        <input type="text" name="name" required
          value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
      </div>

      <div class="form-group">
        <label>Age:</label>
        <input type="number" name="age" required min="1" max="150"
          value="<?php echo isset($_POST['age']) ? htmlspecialchars($_POST['age']) : ''; ?>">
      </div>

      <div class="form-group">
        <label>Gender:</label>
        <select name="gender" required>
          <option value="">Select Gender</option>
          <option value="Male" <?php echo (isset($_POST['gender']) && $_POST['gender'] === 'Male') ? 'selected' : ''; ?>>Male</option>
          <option value="Female" <?php echo (isset($_POST['gender']) && $_POST['gender'] === 'Female') ? 'selected' : ''; ?>>Female</option>
          <option value="Other" <?php echo (isset($_POST['gender']) && $_POST['gender'] === 'Other') ? 'selected' : ''; ?>>Other</option>
        </select>
      </div>

      <div class="form-group">
        <label>Phone Number:</label>
        <input type="tel" name="phone" required pattern="[0-9]{10}"
          title="Please enter a valid 10-digit phone number"
          value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
      </div>

      <div class="form-group">
        <label>Address:</label>
        <textarea name="address" required><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
      </div>

      <button type="submit" class="submit-btn">Register</button>

      <div class="login-link">
        <p>Already have an account? <a href="LogIn.php">Login here</a></p>
      </div>
    </form>
  </div>
</body>

</html>