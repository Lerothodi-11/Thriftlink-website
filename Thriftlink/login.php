<?php
// login.php — User Login Page
session_start();

// If an admin session exists and they navigate here, log them out of admin
if (isset($_SESSION['AdminID'])) {
    session_unset();
    session_destroy();
    session_start();
}

require_once 'DBConn.php';

$error        = "";
$loggedInUser = null;

// Sticky form values — preserved on wrong password so user doesn't retype
$sUsername = "";
$sEmail    = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    // Keep sticky values (username and email repopulate; password stays blank for security)
    $sUsername = $username;
    $sEmail    = $email;

    if (empty($username) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } else {
        // Create hash from submitted password to compare with stored hash
        $passwordHash = md5($password);
        $fUsername    = mysqli_real_escape_string($conn, $username);
        $fEmail       = mysqli_real_escape_string($conn, $email);

        $sql    = "SELECT * FROM tblUser WHERE FullName = '$fUsername' AND Email = '$fEmail' LIMIT 1";
        $result = mysqli_query($conn, $sql);

        if (!$result || mysqli_num_rows($result) === 0) {
            // User does not exist — prompt to register
            $error = "No account found with those details. You can <a href='register.php'><strong>register here</strong></a> to create your hash and login.";
        } else {
            $user = mysqli_fetch_assoc($result);

            if ($passwordHash !== $user['PasswordHash']) {
                // Incorrect password — sticky form shown below with fields repopulated
                $error = "Incorrect password. Please try again. Your details have been kept below — edit your password only.";
            } elseif ($user['IsVerified'] == 0) {
                // Not verified — admin must approve first
                $error = "Your account is <strong>pending administrator verification</strong>. A new user registration is pending until verified. Please check back later.";
            } else {
                // Valid password — set session and show user data
                $_SESSION['UserID']      = $user['UserID'];
                $_SESSION['FullName']    = $user['FullName'];
                $_SESSION['Email']       = $user['Email'];
                $_SESSION['AccountType'] = $user['AccountType'];
                $loggedInUser            = $user;
            }
        }
    }
    mysqli_close($conn);
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ThriftLink — Login</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; color: #333; min-height: 100vh; }

        /* ── "User X is logged in" top banner ── */
        .logged-in-topbar {
            background: #333;
            color: #fff;
            text-align: center;
            padding: 10px 20px;
            font-size: 0.95rem;
            font-weight: bold;
            letter-spacing: 0.3px;
        }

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
            padding: 40px 20px;
        }

        .card {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 36px;
            width: 100%;
            max-width: 440px;
        }

        h2 { font-size: 1.3rem; margin-bottom: 6px; color: #222; }
        .subtitle { font-size: 0.85rem; color: #888; margin-bottom: 24px; }

        .alert {
            padding: 10px 14px;
            border-radius: 4px;
            margin-bottom: 16px;
            font-size: 0.88rem;
            line-height: 1.6;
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
        input[type="email"],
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

        /* Highlight sticky fields so user knows they are pre-filled */
        input.sticky { background: #fffbf0; border-color: #f0c040; }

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

        .btn-admin {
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

        .btn-admin:hover { background: #f5f5f5; }

        .footer-link {
            text-align: center;
            margin-top: 18px;
            font-size: 0.85rem;
            color: #888;
        }

        .footer-link a { color: #e05c3a; text-decoration: none; }

        /* ── Associative data table ── */
        .section-label {
            font-size: 0.78rem;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #888;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
            margin-bottom: 20px;
        }

        th, td { padding: 9px 12px; border: 1px solid #ddd; text-align: left; }

        th {
            background: #f5f5f5;
            color: #555;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        tr:nth-child(even) td { background: #fafafa; }

        .action-links { display: flex; gap: 10px; justify-content: center; }

        .action-links a {
            padding: 9px 20px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: bold;
            border: 1px solid #ddd;
            color: #333;
            background: #fff;
        }

        .action-links a.primary { background: #e05c3a; color: #fff; border-color: #e05c3a; }
        .action-links a:hover { background: #f0f0f0; }
        .action-links a.primary:hover { background: #c94d2e; }
    </style>
</head>
<body>

<?php if ($loggedInUser): ?>
    <!-- Requirement: Display string at top of page that reads "User John Doe is logged in" -->
    <div class="logged-in-topbar">
        User <?= htmlspecialchars($loggedInUser['FullName']) ?> is logged in
    </div>
<?php endif; ?>

<nav>
    <a class="nav-logo" href="index.php">Thrift<span>Link</span></a>
    <a class="back" href="index.php">&larr; Back to Shop</a>
</nav>

<div class="page-wrap">
<div class="card">

    <?php if ($loggedInUser): ?>

        <h2>Welcome back!</h2>
        <div class="subtitle">You are now logged in to ThriftLink.</div>

        <!-- Requirement: Associative read — column names used as table headers -->
        <div class="section-label">Your Account Details</div>
        <table>
            <tr>
                <th>Column Name</th>
                <th>Value</th>
            </tr>
            <?php
            // Associative read: loop through column names and display values
            $cols = ['UserID', 'FullName', 'Email', 'PhoneNumber', 'Location', 'AccountType', 'CreatedAt'];
            foreach ($cols as $col):
                if (isset($loggedInUser[$col])):
            ?>
            <tr>
                <td><strong><?= $col ?></strong></td>
                <td><?= htmlspecialchars($loggedInUser[$col]) ?></td>
            </tr>
            <?php endif; endforeach; ?>
        </table>

        <div class="action-links">
            <a class="primary" href="index.php">Go to Shop</a>
            <a href="login.php?logout=1">Logout</a>
        </div>

    <?php else: ?>

        <h2>Sign In</h2>
        <div class="subtitle">Welcome back to ThriftLink</div>

        <?php if ($error): ?>
            <div class="alert error"><?= $error ?></div>
        <?php endif; ?>

        <!--
            Requirement: Sticky form — if password is incorrect, redisplay the
            details entered so the user can edit fields instead of retyping all fields.
            Username and email are pre-filled (sticky). Only password must be re-entered.
        -->
        <form method="POST" action="login.php">

            <label for="username">Full Name</label>
            <input type="text"
                   id="username"
                   name="username"
                   value="<?= htmlspecialchars($sUsername) ?>"
                   placeholder="e.g. John Doe"
                   class="<?= !empty($sUsername) ? 'sticky' : '' ?>"
                   required>

            <label for="email">Email Address</label>
            <input type="email"
                   id="email"
                   name="email"
                   value="<?= htmlspecialchars($sEmail) ?>"
                   placeholder="e.g. j.doe@abc.co.za"
                   class="<?= !empty($sEmail) ? 'sticky' : '' ?>"
                   required>

            <label for="password">Password</label>
            <input type="password"
                   id="password"
                   name="password"
                   placeholder="Enter your password"
                   required>

            <div class="btn-row">
                <input type="submit" value="Login">
                <a class="btn-admin" href="admin_login.php">Admin Login</a>
            </div>
        </form>

        <div class="footer-link">
            No account? <a href="register.php">Register here</a> to create your login.
        </div>

    <?php endif; ?>

</div>
</div>

</body>
</html>