<?php
// admin_login.php — Administrator Login
session_start();
require_once 'DBConn.php';

if (isset($_SESSION['AdminID'])) {
    header("Location: admin_dashboard.php");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = "Both fields are required.";
    } else {
        $passwordHash = md5($password);
        $fUsername    = mysqli_real_escape_string($conn, $username);
        $sql          = "SELECT * FROM tblAdmin WHERE AdminUsername = '$fUsername' LIMIT 1";
        $result       = mysqli_query($conn, $sql);

        if (!$result || mysqli_num_rows($result) === 0) {
            $error = "Administrator account not found.";
        } else {
            $admin = mysqli_fetch_assoc($result);
            if ($passwordHash !== $admin['PasswordHash']) {
                $error = "Incorrect password.";
            } else {
                $_SESSION['AdminID']       = $admin['AdminID'];
                $_SESSION['AdminUsername'] = $admin['AdminUsername'];
                header("Location: admin_dashboard.php");
                exit();
            }
        }
    }
    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ThriftLink — Admin Login</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; color: #333; min-height: 100vh; }

        nav {
            background: #fff;
            border-bottom: 1px solid #ddd;
            padding: 0 30px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-logo { font-size: 1.3rem; font-weight: bold; color: #333; text-decoration: none; }
        .nav-logo span { color: #e05c3a; }
        nav a.back { font-size: 0.85rem; color: #555; text-decoration: none; }
        nav a.back:hover { color: #e05c3a; }

        .page-wrap {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 50px 20px;
        }

        .card {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 36px;
            width: 100%;
            max-width: 420px;
        }

        .admin-badge {
            display: inline-block;
            background: #333;
            color: #fff;
            font-size: 0.72rem;
            font-weight: bold;
            letter-spacing: 1px;
            padding: 3px 10px;
            border-radius: 3px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        h2 { font-size: 1.3rem; margin-bottom: 6px; color: #222; }
        .subtitle { font-size: 0.85rem; color: #888; margin-bottom: 24px; }

        .alert {
            padding: 10px 14px;
            border-radius: 4px;
            margin-bottom: 16px;
            font-size: 0.88rem;
            line-height: 1.5;
        }

        .alert.error { background: #ffeaea; color: #c0392b; border-left: 3px solid #e74c3c; }

        label {
            display: block;
            font-size: 0.83rem;
            font-weight: bold;
            color: #444;
            margin-bottom: 4px;
            margin-top: 14px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 0.9rem;
            outline: none;
            font-family: Arial, sans-serif;
        }

        input:focus { border-color: #e05c3a; }

        .btn-row { display: flex; gap: 8px; margin-top: 20px; }

        input[type="submit"] {
            flex: 1;
            padding: 10px;
            background: #333;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 0.9rem;
            font-weight: bold;
            cursor: pointer;
            font-family: Arial, sans-serif;
        }

        input[type="submit"]:hover { background: #e05c3a; }

        .btn-back {
            flex: 1;
            padding: 10px;
            background: #fff;
            color: #333;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 0.9rem;
            font-weight: bold;
            text-decoration: none;
            text-align: center;
            display: block;
        }

        .btn-back:hover { background: #f5f5f5; }

        .footer-link {
            text-align: center;
            margin-top: 18px;
            font-size: 0.85rem;
            color: #888;
        }

        .footer-link a { color: #e05c3a; text-decoration: none; }
    </style>
</head>
<body>

<nav>
    <a class="nav-logo" href="index.php">Thrift<span>Link</span></a>
    <a class="back" href="login.php">&larr; Back to Login</a>
</nav>

<div class="page-wrap">
<div class="card">

    <span class="admin-badge">Admin</span>
    <h2>Administrator Login</h2>
    <div class="subtitle">Sign in with your admin credentials</div>

    <?php if ($error): ?>
        <div class="alert error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" action="admin_login.php">

        <label for="username">Username</label>
        <input type="text" id="username" name="username"
               placeholder="Enter admin username"
               required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password"
               placeholder="Enter admin password"
               required>

        <div class="btn-row">
            <input type="submit" value="Login as Admin">
            <a class="btn-back" href="login.php">User Login</a>
        </div>
    </form>

    <div class="footer-link">
        <a href="index.php">&larr; Back to Shop</a>
    </div>

</div>
</div>

</body>
</html>