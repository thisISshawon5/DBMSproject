<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Cure Dent Hospital</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .wrap {
            width: 100%;
            max-width: 960px;
            padding: 20px;
        }

        .hero {
            text-align: center;
            margin-bottom: 20px;
            background: rgba(255,255,255,0.95);
            border-radius: 16px;
            padding: 24px 10px 18px 10px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            display: inline-block;
        }

        .brand-icon {
            font-size: 44px;
            color: #3498db;
        }

        .brand-title {
            margin: 8px 0 6px;
            color: #2c3e50;
        }

        .brand-subtitle {
            color: #5f6b7a;
            font-size: 14px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
        }

        .card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(6px);
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            text-align: center;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
        }

        .login-buttons {
            display: grid;
            gap: 10px;
            margin-top: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: #3498db;
            color: #fff;
            padding: 12px;
            border-radius: 8px;
            text-decoration: none;
            transition: background .2s ease, transform .1s ease;
        }

        .btn:hover {
            background: #2d87c5;
        }

        .btn:active {
            transform: scale(0.98);
        }

        .btn-secondary {
            background: #2ecc71;
        }

        .btn-secondary:hover {
            background: #29b765;
        }

        .btn-neutral {
            background: #8e44ad;
        }

        .btn-neutral:hover {
            background: #7a3a96;
        }

        .footer-note {
            text-align: center;
            color: #6c7a89;
            font-size: 12px;
            margin-top: 16px;
        }
    </style>
</head>

<body>
    <div class="wrap">
        <div style="display: flex; justify-content: center;">
            <div class="hero">
                <i class="fas fa-tooth brand-icon"></i>
                <h2 class="brand-title">Cure Dent Hospital</h2>
                <div class="brand-subtitle">Welcome — choose how you want to continue</div>
            </div>
        </div>
        <div class="cards">
            <div class="card">
                <h3>Admin</h3>
                <div class="login-buttons">
                    <a class="btn" href="admin_login.php"><i class="fas fa-user-shield"></i> Admin Login</a>
                </div>
            </div>
            <div class="card">
                <h3>Staff</h3>
                <div class="login-buttons">
                    <a class="btn btn-secondary" href="staff_login.php"><i class="fas fa-user-tie"></i> Staff Login</a>
                </div>
            </div>
            <div class="card">
                <h3>Patients</h3>
                <div class="login-buttons">
                    <a class="btn btn-neutral" href="patient_info.php"><i class="fas fa-notes-medical"></i> Patient Information</a>
                </div>
            </div>
        </div>
        <div class="footer-note">Secure access • Passwords encrypted • Privacy protected</div>
    </div>
</body>

</html>