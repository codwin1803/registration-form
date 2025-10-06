<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "registration_form");
if (!$conn) die("Connection failed: " . mysqli_connect_error());

$email = $password = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = htmlspecialchars(trim($_POST['email']));
    $password = trim($_POST['password']);

    $query = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['name'];
        header("Location: loggedin.php");
        exit();
    } else {
        $error = "Invalid email or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        /* Base Reset */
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

        form {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 50px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 1);
            width: 100%;
            max-width: 400px;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: bold;
            font-size: 24px;
            color: #575555;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: rgba(0, 0, 0, 1);
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 12px;
            margin-bottom: 12px;
            font-size: 14px;
            background-color: #fff;
            color: #333;
            transition: border 0.3s ease, box-shadow 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #66afe9;
            outline: none;
            box-shadow: 0 0 4px rgba(102, 175, 233, 0.6);
        }

        .error {
            color: red;
            font-size: 13px;
            margin-top: -6px;
            margin-bottom: 10px;
            display: block;
            text-align: center;
        }

        input[type="submit"] {
            width: 100%;
            background-color: #4a13a8;
            color: white;
            border: none;
            padding: 12px;
            font-size: 16px;
            border-radius: 15px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            box-shadow: 0 0 4px rgba(219, 223, 226, 0.6);
        }

        input[type="submit"]:hover {
            background-color: #05b814d7;
        }

        .show-password {
            display: flex;
            align-items: center;
            font-size: 14px;
            margin-top: -8px;
            margin-bottom: 10px;
        }

        .show-password input {
            margin-right: 6px;
        }

        @media (max-width: 500px) {
            form {
                width: 90%;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<form method="POST">
    <h2>Login</h2>

    <label>Email:</label>
    <input type="text" name="email" required value="<?= htmlspecialchars($email) ?>">

    <label>Password:</label>
    <input type="password" name="password" required>

    <span class="error"><?= $error ?></span><br><br>

    <input type="submit" value="Login">
</form>

</body>
</html>
