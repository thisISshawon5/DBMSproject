<?php
include "db_connect.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get and sanitize inputs
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        echo "<p style='color:red;text-align:center;'>Please enter both username and password. <a href='LogIn.php'>Try again</a></p>";
        exit();
    }

    try {
        // Use prepared statement to prevent SQL injection
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();

            if (password_verify($password, $row['password'])) {
                // Set session variables
                $_SESSION['User_ID'] = $row['User_ID'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['Role'] = $row['Role'];

                // Redirect based on role (normalize DB typo 'Parient' to 'patient')
                $normalizedRole = strtolower($row['Role']) === 'parient' ? 'patient' : strtolower($row['Role']);
                switch ($normalizedRole) {
                    case 'admin':
                        header("Location: dashboard_admin.php");
                        break;
                    case 'staff':
                        header("Location: dashboard_staff.php");
                        break;
                    case 'dentist':
                        header("Location: dashboard_dentist.php");
                        break;
                    case 'patient':
                        header("Location: dashboard_patient.php");
                        break;
                    default:
                        echo "<p style='color:red;text-align:center;'>Invalid user role. <a href='LogIn.php'>Try again</a></p>";
                        exit();
                }
                exit();
            } else {
                echo "<p style='color:red;text-align:center;'>Invalid password. <a href='LogIn.php'>Try again</a></p>";
            }
        } else {
            echo "<p style='color:red;text-align:center;'>No account found. <a href='signup.php'>Signup here</a></p>";
        }

        $stmt->close();
    } catch (Exception $e) {
        error_log("Login error: " . $e->getMessage());
        echo "<p style='color:red;text-align:center;'>An error occurred. Please try again. <a href='LogIn.php'>Go back</a></p>";
    }
}

$conn->close();
