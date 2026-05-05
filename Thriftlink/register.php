<?php
// register.php — User Registration
session_start();
require_once 'DBConn.php';

$error   = "";
$success = "";
$sFullName = $sEmail = $sPhone = $sLocation = "";
$sAccountType = "buyer";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fullName    = trim($_POST['fullName']    ?? '');
    $email       = trim($_POST['email']       ?? '');
    $password    = trim($_POST['password']    ?? '');
    $confirm     = trim($_POST['confirm']     ?? '');
    $phone       = trim($_POST['phone']       ?? '');
    $location    = trim($_POST['location']    ?? '');
    $accountType = trim($_POST['accountType'] ?? 'buyer');

    $sFullName = $fullName; $sEmail = $email;
    $sPhone = $phone; $sLocation = $location; $sAccountType = $accountType;

    if (empty($fullName) || empty($email) || empty($password) || empty($phone) || empty($location)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        $check = "SELECT UserID FROM tblUser WHERE Email = '" . mysqli_real_escape_string($conn, $email) . "'";
        $res   = mysqli_query($conn, $check);

        if (mysqli_num_rows($res) > 0) {
            $error = "An account with that email already exists. <a href='login.php'>Login?</a>";
        } else {
            $passwordHash = md5($password);
            $fName  = mysqli_real_escape_string($conn, $fullName);
            $fEmail = mysqli_real_escape_string($conn, $email);
            $fPhone = mysqli_real_escape_string($conn, $phone);
            $fLoc   = mysqli_real_escape_string($conn, $location);
            $fType  = mysqli_real_escape_string($conn, $accountType);

            $insert = "INSERT INTO tblUser (FullName, Email, PasswordHash, PhoneNumber, Location, AccountType, IsVerified)
                       VALUES ('$fName','$fEmail','$passwordHash','$fPhone','$fLoc','$fType', 0)";

            if (mysqli_query($conn, $insert)) {
                $success = "Registration successful! Your account is pending admin verification. You will be able to login once verified.";
                $sFullName = $sEmail = $sPhone = $sLocation = "";
                $sAccountType = "buyer";
            } else {
                $error = "Registration failed: " . mysqli_error($conn);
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
    <title>ThriftLink — Register</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; color: #333; }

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

        .page-wrap { display: flex; justify-content: center; padding: 40px 20px; }

        .card {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 36px;
            width: 100%;
            max-width: 460px;
        }

        h2 { font-size: 1.3rem; margin-bottom: 6px; color: #222; }
        .subtitle { font-size: 0.85rem; color: #888; margin-bottom: 24px; }

        .alert { padding: 10px 14px; border-radius: 4px; margin-bottom: 16px; font-size: 0.88rem; line-height: 1.5; }
        .alert.error   { background: #ffeaea; color: #c0392b; border-left: 3px solid #e74c3c; }
        .alert.success { background: #eafaf1; color: #1e8449; border-left: 3px solid #27ae60; }

        label { display: block; font-size: 0.83rem; font-weight: bold; color: #444; margin-bottom: 4px; margin-top: 14px; }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        select {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 0.9rem;
            outline: none;
            font-family: Arial, sans-serif;
        }

        input:focus, select:focus { border-color: #e05c3a; }

        input[type="submit"] {
            width: 100%;
            padding: 11px;
            margin-top: 20px;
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

        .footer-link { text-align: center; margin-top: 16px; font-size: 0.85rem; color: #888; }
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

    <h2>Create Account</h2>
    <div class="subtitle">Join ThriftLink for free</div>

    <?php if ($error):   echo "<div class='alert error'>$error</div>";   endif; ?>
    <?php if ($success): echo "<div class='alert success'>$success</div>"; endif; ?>

    <?php if (!$success): ?>
    <form method="POST" action="register.php">

        <label>Full Name</label>
        <input type="text" name="fullName"
               value="<?= htmlspecialchars($sFullName) ?>"
               placeholder="e.g. John Doe" required maxlength="100">

        <label>Email Address</label>
        <input type="email" name="email"
               value="<?= htmlspecialchars($sEmail) ?>"
               placeholder="e.g. john@example.com" required maxlength="150">

        <label>Phone Number</label>
        <input type="text" name="phone"
               value="<?= htmlspecialchars($sPhone) ?>"
               placeholder="e.g. 071 234 5678" required maxlength="20">

        <label>Location</label>
        <input type="text" name="location"
               value="<?= htmlspecialchars($sLocation) ?>"
               placeholder="e.g. Pretoria" required maxlength="100">

        <label>Account Type</label>
        <select name="accountType" required>
            <option value="buyer"  <?= $sAccountType === 'buyer'  ? 'selected' : '' ?>>Buyer</option>
            <option value="seller" <?= $sAccountType === 'seller' ? 'selected' : '' ?>>Seller</option>
        </select>

        <label>Password</label>
        <input type="password" name="password"
               placeholder="Minimum 6 characters" required minlength="6">

        <label>Confirm Password</label>
        <input type="password" name="confirm"
               placeholder="Re-enter your password" required minlength="6">

        <input type="submit" value="Create Account">
    </form>
    <?php endif; ?>

    <div class="footer-link">
        Already have an account? <a href="login.php">Login here</a>
    </div>

</div>
</div>
</body>
</html>