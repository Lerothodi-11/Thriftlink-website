<?php
// createTable.php
// Checks if tblUser exists, drops it if it does, recreates it, and loads data from userdata.txt

// Include database connection
require_once 'DBConn.php';

echo "<h2 style='font-family:Arial;'>createTable.php — ThriftLink / ClothingStore</h2>";

// ── 1. Drop tblUser if it exists ──────────────────────────────────────────────
// Disable foreign key checks so dependent tables don't block the drop
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");

$dropSQL = "DROP TABLE IF EXISTS tblUser";
if (mysqli_query($conn, $dropSQL)) {
    echo "<p style='color:green; font-family:Arial;'>✔ tblUser dropped (or did not exist).</p>";
} else {
    mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");
    die("<p style='color:red; font-family:Arial;'>✘ Error dropping table: " . mysqli_error($conn) . "</p>");
}

// Re-enable foreign key checks
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");

// ── 2. Create tblUser ─────────────────────────────────────────────────────────
$createSQL = "
    CREATE TABLE tblUser (
        UserID       INT AUTO_INCREMENT PRIMARY KEY,
        FullName     VARCHAR(100)        NOT NULL,
        Email        VARCHAR(150)        NOT NULL UNIQUE,
        PasswordHash VARCHAR(255)        NOT NULL,
        PhoneNumber  VARCHAR(20),
        Location     VARCHAR(100),
        AccountType  ENUM('buyer','seller') DEFAULT 'buyer',
        IsVerified   TINYINT(1)          DEFAULT 0,
        CreatedAt    TIMESTAMP           DEFAULT CURRENT_TIMESTAMP
    )
";
if (mysqli_query($conn, $createSQL)) {
    echo "<p style='color:green; font-family:Arial;'>✔ tblUser created successfully.</p>";
} else {
    die("<p style='color:red; font-family:Arial;'>✘ Error creating table: " . mysqli_error($conn) . "</p>");
}

// ── 3. Load data from userdata.txt ────────────────────────────────────────────
$file = __DIR__ . '/userdata.txt';

if (!file_exists($file)) {
    die("<p style='color:red; font-family:Arial;'>✘ userdata.txt not found at: $file</p>");
}

$lines   = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$inserted = 0;

foreach ($lines as $line) {
    // Format: FullName|Email|PasswordHash|PhoneNumber|Location|AccountType
    $parts = explode('|', $line);
    if (count($parts) < 6) continue;

    list($fullName, $email, $passHash, $phone, $location, $accountType) = array_map('trim', $parts);

    // Sanitise inputs
    $fullName    = mysqli_real_escape_string($conn, $fullName);
    $email       = mysqli_real_escape_string($conn, $email);
    $passHash    = mysqli_real_escape_string($conn, $passHash);
    $phone       = mysqli_real_escape_string($conn, $phone);
    $location    = mysqli_real_escape_string($conn, $location);
    $accountType = mysqli_real_escape_string($conn, $accountType);

    $insertSQL = "
        INSERT INTO tblUser (FullName, Email, PasswordHash, PhoneNumber, Location, AccountType, IsVerified)
        VALUES ('$fullName', '$email', '$passHash', '$phone', '$location', '$accountType', 1)
    ";

    if (mysqli_query($conn, $insertSQL)) {
        $inserted++;
    } else {
        echo "<p style='color:orange; font-family:Arial;'>⚠ Skipped '$email': " . mysqli_error($conn) . "</p>";
    }
}

echo "<p style='color:green; font-family:Arial;'>✔ $inserted record(s) inserted from userdata.txt.</p>";

mysqli_close($conn);
echo "<p style='font-family:Arial;'>Done. <a href='login.php'>Go to Login</a></p>";
?>
