<?php
// loadClothingStore.php
// Drops ALL tables in ClothingStore and recreates them with sample data

require_once 'DBConn.php';

echo "<h2 style='font-family:Arial;'>loadClothingStore.php — Initialising ClothingStore Database</h2>";

// Helper: run a query and echo result
function runSQL($conn, $sql, $label) {
    if (mysqli_query($conn, $sql)) {
        echo "<p style='color:green; font-family:Arial;'>✔ $label</p>";
    } else {
        echo "<p style='color:red; font-family:Arial;'>✘ $label — " . mysqli_error($conn) . "</p>";
    }
}

// ── 1. Disable FK checks during drops ────────────────────────────────────────
runSQL($conn, "SET FOREIGN_KEY_CHECKS = 0", "Foreign key checks disabled");

// ── 2. Drop all tables ────────────────────────────────────────────────────────
$tables = ['tblMessage', 'tblOrder', 'tblClothes', 'tblUser', 'tblAdmin'];
foreach ($tables as $tbl) {
    runSQL($conn, "DROP TABLE IF EXISTS $tbl", "Dropped $tbl");
}

// ── 3. Re-enable FK checks ────────────────────────────────────────────────────
runSQL($conn, "SET FOREIGN_KEY_CHECKS = 1", "Foreign key checks re-enabled");

echo "<hr style='margin:16px 0;'>";

// ────────────────────────────────────────────────────────────────────────────
// ── 4. Create tblAdmin ────────────────────────────────────────────────────────
runSQL($conn, "
    CREATE TABLE tblAdmin (
        AdminID       INT AUTO_INCREMENT PRIMARY KEY,
        AdminUsername VARCHAR(100) NOT NULL UNIQUE,
        PasswordHash  VARCHAR(255) NOT NULL,
        CreatedAt     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
", "Created tblAdmin");

// Seed one admin account (username: admin | password: admin123)
runSQL($conn, "
    INSERT INTO tblAdmin (AdminUsername, PasswordHash) VALUES
    ('admin', MD5('admin123'))
", "Seeded tblAdmin (admin / admin123)");

// ── 5. Create tblUser ─────────────────────────────────────────────────────────
runSQL($conn, "
    CREATE TABLE tblUser (
        UserID       INT AUTO_INCREMENT PRIMARY KEY,
        FullName     VARCHAR(100) NOT NULL,
        Email        VARCHAR(150) NOT NULL UNIQUE,
        PasswordHash VARCHAR(255) NOT NULL,
        PhoneNumber  VARCHAR(20),
        Location     VARCHAR(100),
        AccountType  ENUM('buyer','seller') DEFAULT 'buyer',
        IsVerified   TINYINT(1)  DEFAULT 0,
        CreatedAt    TIMESTAMP   DEFAULT CURRENT_TIMESTAMP
    )
", "Created tblUser");

runSQL($conn, "
    INSERT INTO tblUser (FullName, Email, PasswordHash, PhoneNumber, Location, AccountType, IsVerified) VALUES
    ('John Doe',        'j.doe@abc.co.za',           MD5('John@2024'),    '0712345678', 'Pretoria',       'buyer',  1),
    ('Jane Smith',      'j.smith@gmail.com',          MD5('Jane@2024'),    '0823456789', 'Johannesburg',   'seller', 1),
    ('Koena Manoko',    'k.manoko@student.edu.za',    MD5('Koena@2024'),   '0634567890', 'Pretoria',       'buyer',  1),
    ('Tumi Nkosi',      't.nkosi@yahoo.com',          MD5('Tumi@2024'),    '0745678901', 'Cape Town',      'seller', 1),
    ('Lerato Dlamini',  'l.dlamini@outlook.com',      MD5('Lerato@2024'),  '0856789012', 'Durban',         'buyer',  1),
    ('Sipho Zulu',      's.zulu@webmail.co.za',       MD5('Sipho@2024'),   '0967890123', 'Bloemfontein',   'buyer',  0),
    ('Aisha Patel',     'a.patel@icloud.com',         MD5('Aisha@2024'),   '0778901234', 'Port Elizabeth', 'seller', 0)
", "Seeded tblUser (7 records)");

// ── 6. Create tblClothes ──────────────────────────────────────────────────────
runSQL($conn, "
    CREATE TABLE tblClothes (
        ClothesID   INT AUTO_INCREMENT PRIMARY KEY,
        SellerID    INT NOT NULL,
        ItemName    VARCHAR(200) NOT NULL,
        Description TEXT,
        Price       DECIMAL(10,2) NOT NULL,
        Category    VARCHAR(100),
        `Condition` ENUM('new','like new','good','fair','poor') DEFAULT 'good',
        ImageURL    VARCHAR(500),
        DateListed  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (SellerID) REFERENCES tblUser(UserID) ON DELETE CASCADE
    )
", "Created tblClothes");

runSQL($conn, "
    INSERT INTO tblClothes (SellerID, ItemName, Description, Price, Category, `Condition`, ImageURL) VALUES
    (2,  'Levi 501 Jeans',           'Classic straight-cut blue denim, size 32', 250.00, 'Bottoms',   'good',     'images/levi-jeans.jpg'),
    (2,  'Zara Floral Dress',        'Summer dress with floral print, size M',   180.00, 'Dresses',   'like new', 'images/floral-dress.jpg'),
    (4,  'Nike Air Max 90',          'Black sneakers, size 9, worn twice',       550.00, 'Shoes',     'like new', 'images/nike-airmax.jpg'),
    (4,  'H&M Oversized Hoodie',     'Grey cotton hoodie, size L',               130.00, 'Tops',      'good',     'images/hm-hoodie.jpg'),
    (7,  'Woolworths Blazer',        'Black formal blazer, size 40',             320.00, 'Outerwear', 'good',     'images/blazer.jpg'),
    (2,  'Cotton On T-Shirt Bundle', 'Set of 3 plain tees, size S',               90.00, 'Tops',      'fair',     'images/tshirt-bundle.jpg'),
    (4,  'Adidas Track Pants',       'Navy blue track pants, size M',            200.00, 'Bottoms',   'like new', 'images/adidas-pants.jpg')
", "Seeded tblClothes (7 records)");

// ── 7. Create tblOrder ────────────────────────────────────────────────────────
runSQL($conn, "
    CREATE TABLE tblOrder (
        OrderID         INT AUTO_INCREMENT PRIMARY KEY,
        BuyerID         INT NOT NULL,
        SellerID        INT NOT NULL,
        ClothesID       INT NOT NULL,
        PaymentStatus   ENUM('pending','paid','refunded') DEFAULT 'pending',
        DeliveryStatus  ENUM('processing','shipped','delivered','cancelled') DEFAULT 'processing',
        TransactionDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (BuyerID)   REFERENCES tblUser(UserID)    ON DELETE CASCADE,
        FOREIGN KEY (SellerID)  REFERENCES tblUser(UserID)    ON DELETE CASCADE,
        FOREIGN KEY (ClothesID) REFERENCES tblClothes(ClothesID) ON DELETE CASCADE
    )
", "Created tblOrder");

runSQL($conn, "
    INSERT INTO tblOrder (BuyerID, SellerID, ClothesID, PaymentStatus, DeliveryStatus) VALUES
    (1, 2, 1, 'paid',    'delivered'),
    (3, 4, 3, 'paid',    'shipped'),
    (5, 2, 2, 'pending', 'processing'),
    (1, 7, 5, 'paid',    'delivered'),
    (3, 2, 6, 'paid',    'processing'),
    (5, 4, 4, 'pending', 'processing'),
    (1, 4, 7, 'refunded','cancelled')
", "Seeded tblOrder (7 records)");

// ── 8. Create tblMessage ──────────────────────────────────────────────────────
runSQL($conn, "
    CREATE TABLE tblMessage (
        MessageID      INT AUTO_INCREMENT PRIMARY KEY,
        SenderID       INT NOT NULL,
        ReceiverID     INT NOT NULL,
        MessageContent TEXT NOT NULL,
        DateSent       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (SenderID)   REFERENCES tblUser(UserID) ON DELETE CASCADE,
        FOREIGN KEY (ReceiverID) REFERENCES tblUser(UserID) ON DELETE CASCADE
    )
", "Created tblMessage");

runSQL($conn, "
    INSERT INTO tblMessage (SenderID, ReceiverID, MessageContent) VALUES
    (1, 2, 'Hi, is the Levi jeans still available?'),
    (2, 1, 'Yes, still available! Would you like to buy?'),
    (3, 4, 'Are the Nike Air Max in good condition?'),
    (4, 3, 'Like new — only worn twice indoors.'),
    (5, 2, 'Can you do R150 for the floral dress?'),
    (2, 5, 'Best I can do is R170, deal?'),
    (1, 7, 'What size is the blazer exactly?')
", "Seeded tblMessage (7 records)");

echo "<hr style='margin:16px 0;'>";
echo "<p style='font-family:Arial; font-weight:bold; color:#2c3e50;'>
    ✅ All tables created and seeded successfully.<br><br>
    Admin login: <code>admin</code> / <code>admin123</code><br>
    User login (any): use their Full Name + Email + password <code>password123</code>
</p>";
echo "<p style='font-family:Arial; margin-top:12px;'><a href='login.php'>→ Go to Login</a> &nbsp;|&nbsp; <a href='admin_login.php'>→ Admin Login</a></p>";

mysqli_close($conn);
?>
