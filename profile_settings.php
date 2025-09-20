<?php
session_start();
include "db_connect.php";

// Only allow logged in users
if (!isset($_SESSION['User_ID'])) {
    header("Location: Login.php");
    exit();
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $current_password = trim($_POST['current_password'] ?? '');
    $new_password = trim($_POST['new_password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    if (empty($username)) {
        $error = "Username is required.";
    } else {
        // Get current user data
        $stmt = $conn->prepare("SELECT username, password FROM users WHERE User_ID = ?");
        $stmt->bind_param("i", $_SESSION['User_ID']);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$user) {
            $error = "User not found.";
        } else {
            // Check if password change is requested
            if (!empty($new_password)) {
                if (empty($current_password)) {
                    $error = "Current password is required to change password.";
                } elseif (!password_verify($current_password, $user['password'])) {
                    $error = "Current password is incorrect.";
                } elseif ($new_password !== $confirm_password) {
                    $error = "New passwords do not match.";
                } elseif (strlen($new_password) < 6) {
                    $error = "New password must be at least 6 characters long.";
                }
            }

            if (empty($error)) {
                // Update profile
                if (!empty($new_password)) {
                    // Update username and password
                    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("UPDATE users SET username = ?, password = ? WHERE User_ID = ?");
                    $stmt->bind_param("ssi", $username, $hashed_password, $_SESSION['User_ID']);
                } else {
                    // Update username only
                    $stmt = $conn->prepare("UPDATE users SET username = ? WHERE User_ID = ?");
                    $stmt->bind_param("si", $username, $_SESSION['User_ID']);
                }

                if ($stmt->execute()) {
                    $_SESSION['username'] = $username;
                    $message = "Profile updated successfully!";
                } else {
                    $error = "Failed to update profile: " . $conn->error;
                }
                $stmt->close();
            }
        }
    }
}

// Get current user data for form
$stmt = $conn->prepare("SELECT username FROM users WHERE User_ID = ?");
$stmt->bind_param("i", $_SESSION['User_ID']);
$stmt->execute();
$current_user = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Profile Settings</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: #f5f6fa;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 500px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #2c3e50;
            font-weight: 500;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .btn {
            background: #3498db;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }

        .btn:hover {
            background: #2980b9;
        }

        .back-btn {
            background: #7f8c8d;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin-bottom: 20px;
        }

        .back-btn:hover {
            background: #6c7b7d;
        }

        .message {
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>

<body>
    <div class="container">
        <a href="<?php echo isset($_SERVER['HTTP_REFERER']) ? htmlspecialchars($_SERVER['HTTP_REFERER']) : 'dashboard_staff.php'; ?>" class="back-btn">&larr; Back</a>

        <h2>Profile Settings</h2>

        <?php if ($message): ?>
            <div class="message success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="message error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($current_user['username']); ?>" required>
            </div>

            <div class="form-group">
                <label for="current_password">Current Password (required to change password):</label>
                <input type="password" id="current_password" name="current_password" placeholder="Enter current password to change">
            </div>

            <div class="form-group">
                <label for="new_password">New Password (leave blank to keep current):</label>
                <input type="password" id="new_password" name="new_password" placeholder="Enter new password">
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm New Password:</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm new password">
            </div>

            <button type="submit" class="btn">Update Profile</button>
        </form>
    </div>
</body>

</html>
<?php $conn->close(); ?>