<?php

session_start();

include "dp.php";

if (isset($_SESSION['admin'])) {
    header("Location: admin_dashboard.php");
    exit();
}

$error = "";

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $_SESSION['admin'] = $username;

        header("Location: admin_dashboard.php");
        exit();

    } else {

        $error = "Invalid Username or Password";

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | Smart Mall</title>

    <link rel="stylesheet" href="style.css">

    <style>

        body {
            background: #111;
        }

        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-box {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 40px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.4);
        }

        .login-logo {
            text-align: center;
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .login-logo span {
            color: #b18a32;
        }

        .login-title {
            text-align: center;
            color: #777;
            margin-bottom: 30px;
        }

        .login-box label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        .login-box input {
            width: 100%;
            padding: 13px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
        }

        .login-btn {
            width: 100%;
            padding: 14px;
            border: none;
            background: #111;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }

        .login-btn:hover {
            background: #b18a32;
        }

        .error {
            background: #ffe5e5;
            color: #c00;
            padding: 10px;
            margin-bottom: 20px;
            text-align: center;
        }

        .back-home {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #b18a32;
        }

    </style>

</head>

<body>

<div class="login-page">

    <div class="login-box">

        <div class="login-logo">
            SMART<span>MALL</span>
        </div>

        <p class="login-title">
            Admin Panel Login
        </p>

        <?php if ($error != "") { ?>

            <div class="error">
                <?php echo $error; ?>
            </div>

        <?php } ?>

        <form method="POST">

            <label>Username</label>

            <input
                type="text"
                name="username"
                placeholder="Enter username"
                required
            >

            <label>Password</label>

            <input
                type="password"
                name="password"
                placeholder="Enter password"
                required
            >

            <button
                type="submit"
                name="login"
                class="login-btn"
            >
                LOGIN
            </button>

        </form>

        <a href="index.php" class="back-home">
            ← Back to Website
        </a>

    </div>

</div>

</body>

</html>