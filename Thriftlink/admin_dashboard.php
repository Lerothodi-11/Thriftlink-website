<?php
// admin_dashboard.php — Administrator Dashboard
session_start();
require_once 'DBConn.php';

// Handle admin logout
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: admin_login.php");
    exit();
}

// Protect: only accessible if admin is logged in
if (!isset($_SESSION['AdminID'])) {
    header("Location: admin_login.php");
    exit();
}

$message = "";
$messageType = "success";

// ── Handle Actions ─────────────────────────────────────────────────────────────

// 1. Verify a pending user
if (isset($_GET['verify'])) {
    $uid = (int)$_GET['verify'];
    $sql = "UPDATE tblUser SET IsVerified = 1 WHERE UserID = $uid";
    if (mysqli_query($conn, $sql)) {
        $message = "User verified successfully. They can now log in.";
    } else {
        $message = "Error verifying user: " . mysqli_error($conn);
        $messageType = "error";
    }
}

// 2. Delete a user
if (isset($_GET['delete'])) {
    $uid = (int)$_GET['delete'];
    $sql = "DELETE FROM tblUser WHERE UserID = $uid";
    if (mysqli_query($conn, $sql)) {
        $message = "User deleted.";
    } else {
        $message = "Error deleting user: " . mysqli_error($conn);
        $messageType = "error";
    }
}

// 3. Add new user (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $fullName    = mysqli_real_escape_string($conn, trim($_POST['fullName']));
    $email       = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password    = md5(trim($_POST['password']));
    $phone       = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $location    = mysqli_real_escape_string($conn, trim($_POST['location']));
    $accountType = mysqli_real_escape_string($conn, trim($_POST['accountType']));
    $isVerified  = isset($_POST['isVerified']) ? 1 : 0;

    $sql = "INSERT INTO tblUser (FullName, Email, PasswordHash, PhoneNumber, Location, AccountType, IsVerified)
            VALUES ('$fullName','$email','$password','$phone','$location','$accountType',$isVerified)";

    if (mysqli_query($conn, $sql)) {
        $message = "New user '$fullName' added successfully.";
    } else {
        $message = "Error adding user: " . mysqli_error($conn);
        $messageType = "error";
    }
}

// 4. Update user (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $uid         = (int)$_POST['userID'];
    $fullName    = mysqli_real_escape_string($conn, trim($_POST['fullName']));
    $email       = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone       = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $location    = mysqli_real_escape_string($conn, trim($_POST['location']));
    $accountType = mysqli_real_escape_string($conn, trim($_POST['accountType']));
    $isVerified  = isset($_POST['isVerified']) ? 1 : 0;

    $sql = "UPDATE tblUser SET
                FullName = '$fullName',
                Email = '$email',
                PhoneNumber = '$phone',
                Location = '$location',
                AccountType = '$accountType',
                IsVerified = $isVerified
            WHERE UserID = $uid";

    if (mysqli_query($conn, $sql)) {
        $message = "User updated successfully.";
    } else {
        $message = "Error updating user: " . mysqli_error($conn);
        $messageType = "error";
    }
}

// ── Fetch all users ────────────────────────────────────────────────────────────
$editUser = null;
if (isset($_GET['edit'])) {
    $uid    = (int)$_GET['edit'];
    $res    = mysqli_query($conn, "SELECT * FROM tblUser WHERE UserID = $uid LIMIT 1");
    $editUser = $res ? mysqli_fetch_assoc($res) : null;
}

$allUsers   = mysqli_query($conn, "SELECT * FROM tblUser ORDER BY IsVerified ASC, CreatedAt DESC");
$totalUsers = mysqli_num_rows($allUsers);
$pending    = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM tblUser WHERE IsVerified = 0");
$pendingRow = mysqli_fetch_assoc($pending);
$pendingCount = $pendingRow['cnt'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ThriftLink — Admin Dashboard</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f4f5f7;
            color: #333;
        }

        /* ── Header ── */
        header {
            background: linear-gradient(135deg, #2c3e50, #4a235a);
            color: #fff;
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        header h1 { font-size: 1.5rem; font-weight: 800; }
        header p  { font-size: 0.85rem; opacity: 0.8; margin-top: 2px; }

        header a {
            color: #fff;
            text-decoration: none;
            font-size: 0.85rem;
            background: rgba(255,255,255,0.15);
            padding: 7px 14px;
            border-radius: 6px;
            transition: background 0.2s;
        }

        header a:hover { background: rgba(255,255,255,0.3); }

        /* ── Stats bar ── */
        .stats {
            display: flex;
            gap: 16px;
            padding: 20px 32px;
        }

        .stat-card {
            background: #fff;
            border-radius: 10px;
            padding: 16px 24px;
            flex: 1;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            text-align: center;
        }

        .stat-card .num { font-size: 2rem; font-weight: 800; color: #4a235a; }
        .stat-card .lbl { font-size: 0.82rem; color: #888; margin-top: 4px; }

        /* ── Content ── */
        .container { padding: 0 32px 40px; }

        .alert {
            padding: 12px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }

        .alert.success { background: #eafaf1; color: #1e8449; border-left: 4px solid #27ae60; }
        .alert.error   { background: #ffeaea; color: #c0392b; border-left: 4px solid #e74c3c; }

        h2 { font-size: 1.1rem; margin-bottom: 14px; color: #2c3e50; }

        /* ── Table ── */
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            font-size: 0.88rem;
        }

        th {
            background: #2c3e50;
            color: #fff;
            padding: 12px 14px;
            text-align: left;
            font-size: 0.78rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        td { padding: 11px 14px; border-bottom: 1px solid #f0f0f0; }
        tr:last-child td { border-bottom: none; }
        tr:nth-child(even) td { background: #fafafa; }

        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .badge.verified   { background: #eafaf1; color: #1e8449; }
        .badge.pending    { background: #fef9e7; color: #b7770d; }
        .badge.buyer      { background: #eaf3fb; color: #1a5276; }
        .badge.seller     { background: #f4ecf7; color: #6c3483; }

        .actions { display: flex; gap: 6px; flex-wrap: wrap; }

        .btn {
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            display: inline-block;
            transition: opacity 0.2s;
        }

        .btn:hover { opacity: 0.8; }
        .btn-verify  { background: #27ae60; color: #fff; }
        .btn-edit    { background: #2980b9; color: #fff; }
        .btn-delete  { background: #e74c3c; color: #fff; }

        /* ── Form panels ── */
        .panel {
            background: #fff;
            border-radius: 10px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            margin-bottom: 28px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: #555;
            margin-bottom: 4px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        select {
            width: 100%;
            padding: 9px 12px;
            border: 2px solid #e0e0e0;
            border-radius: 7px;
            font-size: 0.9rem;
            outline: none;
        }

        input:focus, select:focus { border-color: #4a235a; }

        .checkbox-row { display: flex; align-items: center; gap: 8px; margin-top: 10px; }

        button[type="submit"] {
            margin-top: 16px;
            padding: 10px 24px;
            background: linear-gradient(135deg, #2c3e50, #4a235a);
            color: #fff;
            font-size: 0.9rem;
            font-weight: 700;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        button[type="submit"]:hover { opacity: 0.85; }

        .section-gap { margin-top: 32px; }
    </style>
</head>
<body>

<header>
    <div>
        <h1>ThriftLink — Admin Dashboard</h1>
        <p>Logged in as: <strong><?= htmlspecialchars($_SESSION['AdminUsername']) ?></strong></p>
    </div>
    <a href="admin_dashboard.php?logout=1">Logout</a>
</header>

<!-- Stats -->
<div class="stats">
    <div class="stat-card">
        <div class="num"><?= $totalUsers ?></div>
        <div class="lbl">Total Users</div>
    </div>
    <div class="stat-card">
        <div class="num" style="color:#b7770d"><?= $pendingCount ?></div>
        <div class="lbl">Pending Verification</div>
    </div>
    <div class="stat-card">
        <div class="num" style="color:#1e8449"><?= $totalUsers - $pendingCount ?></div>
        <div class="lbl">Verified Users</div>
    </div>
</div>

<div class="container">

    <?php if ($message): ?>
        <div class="alert <?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <!-- ── Edit User Form ── -->
    <?php if ($editUser): ?>
    <div class="panel">
        <h2>✏️ Edit User — <?= htmlspecialchars($editUser['FullName']) ?></h2>
        <form method="POST" action="admin_dashboard.php">
            <input type="hidden" name="action"  value="update">
            <input type="hidden" name="userID"  value="<?= $editUser['UserID'] ?>">
            <div class="form-grid">
                <div>
                    <label>Full Name</label>
                    <input type="text" name="fullName" value="<?= htmlspecialchars($editUser['FullName']) ?>" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($editUser['Email']) ?>" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input type="text" name="phone" value="<?= htmlspecialchars($editUser['PhoneNumber']) ?>">
                </div>
                <div>
                    <label>Location</label>
                    <input type="text" name="location" value="<?= htmlspecialchars($editUser['Location']) ?>">
                </div>
                <div>
                    <label>Account Type</label>
                    <select name="accountType">
                        <option value="buyer"  <?= $editUser['AccountType'] === 'buyer'  ? 'selected' : '' ?>>Buyer</option>
                        <option value="seller" <?= $editUser['AccountType'] === 'seller' ? 'selected' : '' ?>>Seller</option>
                    </select>
                </div>
            </div>
            <div class="checkbox-row">
                <input type="checkbox" id="isVerified" name="isVerified" <?= $editUser['IsVerified'] ? 'checked' : '' ?>>
                <label for="isVerified" style="margin:0">Mark as Verified</label>
            </div>
            <button type="submit">Save Changes</button>
            <a class="btn btn-edit" href="admin_dashboard.php" style="margin-left:10px; padding: 10px 16px;">Cancel</a>
        </form>
    </div>
    <?php endif; ?>

    <!-- ── Add New User Form ── -->
    <div class="panel">
        <h2>➕ Add New Customer</h2>
        <form method="POST" action="admin_dashboard.php">
            <input type="hidden" name="action" value="add">
            <div class="form-grid">
                <div>
                    <label>Full Name</label>
                    <input type="text" name="fullName" placeholder="e.g. John Doe" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" placeholder="e.g. john@example.com" required>
                </div>
                <div>
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Minimum 6 characters" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input type="text" name="phone" placeholder="e.g. 071 234 5678">
                </div>
                <div>
                    <label>Location</label>
                    <input type="text" name="location" placeholder="e.g. Pretoria">
                </div>
                <div>
                    <label>Account Type</label>
                    <select name="accountType">
                        <option value="buyer">Buyer</option>
                        <option value="seller">Seller</option>
                    </select>
                </div>
            </div>
            <div class="checkbox-row">
                <input type="checkbox" id="addVerified" name="isVerified" checked>
                <label for="addVerified" style="margin:0">Verify immediately</label>
            </div>
            <button type="submit">Add Customer</button>
        </form>
    </div>

    <!-- ── All Users Table ── -->
    <div class="section-gap">
        <h2>👥 All Registered Users</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Location</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Registered</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
            mysqli_data_seek($allUsers, 0);
            while ($row = mysqli_fetch_assoc($allUsers)):
            ?>
            <tr>
                <td><?= $row['UserID'] ?></td>
                <td><?= htmlspecialchars($row['FullName']) ?></td>
                <td><?= htmlspecialchars($row['Email']) ?></td>
                <td><?= htmlspecialchars($row['PhoneNumber']) ?></td>
                <td><?= htmlspecialchars($row['Location']) ?></td>
                <td><span class="badge <?= $row['AccountType'] ?>"><?= ucfirst($row['AccountType']) ?></span></td>
                <td>
                    <?php if ($row['IsVerified']): ?>
                        <span class="badge verified">✔ Verified</span>
                    <?php else: ?>
                        <span class="badge pending">⏳ Pending</span>
                    <?php endif; ?>
                </td>
                <td><?= date('d M Y', strtotime($row['CreatedAt'])) ?></td>
                <td>
                    <div class="actions">
                        <?php if (!$row['IsVerified']): ?>
                            <a class="btn btn-verify" href="admin_dashboard.php?verify=<?= $row['UserID'] ?>">Verify</a>
                        <?php endif; ?>
                        <a class="btn btn-edit"   href="admin_dashboard.php?edit=<?= $row['UserID'] ?>">Edit</a>
                        <a class="btn btn-delete" href="admin_dashboard.php?delete=<?= $row['UserID'] ?>">Delete</a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>

<?php mysqli_close($conn); ?>
</body>
</html>