<?php
session_start();

// Redirect to login if user is not authenticated
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Get user name from session
$userName = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome Dashboard</title>
    <style>
        /* Inherit your existing style */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f8;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            padding: 20px;
        }

        .dashboard {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 50px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 1);
            width: 100%;
            max-width: 500px;
            text-align: center;
        }

        h1 {
            font-size: 28px;
            color: #4a13a8;
            margin-bottom: 20px;
        }

        p {
            font-size: 18px;
            color: #555;
            margin-bottom: 30px;
        }

        a.logout-btn {
            display: inline-block;
            background-color: #e74c3c;
            color: white;
            padding: 12px 20px;
            border-radius: 15px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        a.logout-btn:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>

<div class="dashboard">
    <h1>Welcome, <?= htmlspecialchars($userName) ?>!</h1>
    <p>You have successfully logged in to your dashboard.</p>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>

</body>
</html>
