<?php
require_once '../../config/init.php';
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance Mode - VAMS</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .maintenance-container {
            max-width: 600px;
            text-align: center;
        }

        .maintenance-icon {
            font-size: 120px;
            margin-bottom: var(--spacing-lg);
            animation: bounce 2s ease-in-out infinite;
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        .maintenance-title {
            font-size: 2.5rem;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: var(--spacing-md);
        }

        .maintenance-message {
            font-size: 1.1rem;
            color: #6B7280;
            margin-bottom: var(--spacing-xl);
            line-height: 1.6;
        }

        .back-link {
            display: inline-block;
            padding: 12px 24px;
            background: var(--gradient-primary);
            color: white;
            text-decoration: none;
            border-radius: var(--radius-md);
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .back-link:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }
    </style>
</head>

<body>
    <div class="maintenance-container">
        <div class="maintenance-icon">🔧</div>
        <h1 class="maintenance-title">Under Maintenance</h1>
        <p class="maintenance-message">
            We're currently performing scheduled maintenance to improve your experience.<br>
            The Volleyball Association Management System will be back online shortly.<br><br>
            <strong>Thank you for your patience!</strong>
        </p>
        <p style="color: #9CA3AF; font-size: 0.9rem; margin-top: 20px;">
            Please check back later. The system will be available once maintenance is complete.
        </p>

        <div style="margin-top: 30px; padding-top: 30px; border-top: 1px solid #E5E7EB;">
            <p style="color: #6B7280; font-size: 0.9rem; margin-bottom: 15px;">
                <strong>Administrator Access</strong>
            </p>
            <a href="login.php" class="back-link"
                style="background: linear-gradient(135deg, #004E89 0%, #003A6B 100%);">
                🔐 Admin Login
            </a>
        </div>
    </div>
</body>

</html>