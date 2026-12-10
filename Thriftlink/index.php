<?php
// index.php - ThriftLink Homepage
session_start();

// If an admin session exists and they navigate here, log them out of admin
if (isset($_SESSION['AdminID'])) {
    session_unset();
    session_destroy();
    session_start();
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

require_once 'DBConn.php';

// ── Handle Add to Cart (PHP fallback) ─────────────────────────────────────────
$cartMessage = "";
$cartItem    = null;

if (isset($_POST['add_to_cart'])) {
    $clothesID = (int)$_POST['clothes_id'];
    $sql       = "SELECT * FROM tblClothes WHERE ClothesID = $clothesID LIMIT 1";
    $res       = mysqli_query($conn, $sql);
    if ($res && mysqli_num_rows($res) > 0) {
        $cartItem    = mysqli_fetch_assoc($res);
        $cartMessage = "SellPrice for <strong>" . htmlspecialchars($cartItem['ItemName']) . "</strong> is <strong>R " . number_format($cartItem['Price'], 2) . "</strong>";
    }
}

// ── Fetch all clothes with seller info ────────────────────────────────────────
$sql = "SELECT c.*, u.FullName AS SellerName, u.Location AS SellerLocation
        FROM tblClothes c
        JOIN tblUser u ON c.SellerID = u.UserID
        ORDER BY c.DateListed DESC";
$result  = mysqli_query($conn, $sql);
$clothes = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $clothes[] = $row;
    }
}

// ── Category filter and search ────────────────────────────────────────────────
$category = $_GET['category'] ?? 'All';
$search   = $_GET['search']   ?? '';

$filtered = array_filter($clothes, function($item) use ($category, $search) {
    $catMatch    = ($category === 'All') || ($item['Category'] === $category);
    $searchMatch = empty($search)
                   || stripos($item['ItemName'],    $search) !== false
                   || stripos($item['Description'], $search) !== false;
    return $catMatch && $searchMatch;
});

$categories = ['All', 'Tops', 'Bottoms', 'Dresses', 'Shoes', 'Outerwear'];

// ── Image map ─────────────────────────────────────────────────────────────────
$imageMap = [
    1 => 'images/levi-jeans.jpg',
    2 => 'images/floral-dress.jpg',
    3 => 'images/nike-airmax.jpg',
    4 => 'images/hm-hoodie.jpg',
    5 => 'images/blazer.jpg',
    6 => 'images/tshirt-bundle.jpg',
    7 => 'images/adidas-pants.jpg',
];

// Pass clothes data to JS as JSON
$clothesJson = json_encode($clothes);

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ThriftLink</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; color: #333; }

        /* ── NAV ── */
        nav {
            background: #fff;
            border-bottom: 1px solid #ddd;
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 56px;
        }

        .nav-logo { font-size: 1.3rem; font-weight: bold; color: #333; text-decoration: none; }
        .nav-logo span { color: #e05c3a; }
        .nav-right { display: flex; align-items: center; gap: 6px; }

        .nav-right a {
            color: #555;
            text-decoration: none;
            font-size: 0.88rem;
            padding: 7px 14px;
            border-radius: 4px;
            border: 1px solid #ddd;
            background: #fff;
        }

        .nav-right a:hover { background: #f0f0f0; }
        .nav-right .btn-main { background: #e05c3a; color: #fff; border-color: #e05c3a; }
        .nav-right .btn-main:hover { background: #c94d2e; }
        .nav-user { font-size: 0.85rem; color: #555; margin-right: 6px; }

        /* ── HERO ── */
        .hero {
            background: #fff;
            border-bottom: 1px solid #ddd;
            padding: 40px 30px;
            text-align: center;
        }

        .hero h1 { font-size: 1.8rem; margin-bottom: 10px; color: #222; }
        .hero p   { color: #777; font-size: 0.95rem; margin-bottom: 20px; }
        .hero-btns { display: flex; gap: 10px; justify-content: center; }

        .hero-btns a {
            padding: 10px 22px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: bold;
            border: 1px solid #ddd;
            color: #333;
            background: #fff;
        }

        .hero-btns a.primary { background: #e05c3a; color: #fff; border-color: #e05c3a; }
        .hero-btns a.primary:hover { background: #c94d2e; }
        .hero-btns a:hover { background: #f0f0f0; }

        /* ── MODAL OVERLAY ── */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal-overlay.active { display: flex; }

        .modal {
            background: #fff;
            border-radius: 6px;
            padding: 30px;
            width: 90%;
            max-width: 520px;
            border-top: 4px solid #e05c3a;
        }

        .modal h3 {
            font-size: 1.1rem;
            margin-bottom: 6px;
            color: #222;
        }

        .modal .sell-price {
            font-size: 1.6rem;
            font-weight: bold;
            color: #e05c3a;
            margin: 12px 0;
        }

        .modal p { font-size: 0.88rem; color: #777; margin-bottom: 16px; }

        /* Price table inside modal */
        .modal table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
            margin-bottom: 20px;
        }

        .modal th {
            background: #f5f5f5;
            color: #555;
            padding: 8px 10px;
            text-align: left;
            border: 1px solid #ddd;
            font-size: 0.75rem;
            text-transform: uppercase;
        }

        .modal td {
            padding: 8px 10px;
            border: 1px solid #ddd;
            color: #333;
        }

        .modal tr:nth-child(even) td { background: #fafafa; }
        .modal .price-cell { font-weight: bold; color: #e05c3a; }

        .modal-btns { display: flex; gap: 8px; }

        .modal-btns button {
            flex: 1;
            padding: 10px;
            border-radius: 4px;
            font-size: 0.88rem;
            font-weight: bold;
            cursor: pointer;
            border: 1px solid #ddd;
            font-family: Arial, sans-serif;
        }

        .btn-close-modal { background: #333; color: #fff; border-color: #333; }
        .btn-close-modal:hover { background: #555; }
        .btn-continue    { background: #fff; color: #333; }
        .btn-continue:hover { background: #f0f0f0; }

        /* ── PHP fallback banner (shown only without JS) ── */
        .php-banner {
            background: #fff;
            border: 2px solid #e05c3a;
            border-radius: 6px;
            padding: 14px 20px;
            margin: 16px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .php-banner p { font-size: 0.92rem; color: #333; }
        .php-banner strong { color: #e05c3a; }

        .php-close {
            padding: 6px 14px;
            background: #333;
            color: #fff;
            border-radius: 4px;
            font-size: 0.82rem;
            text-decoration: none;
        }

        /* ── CONTAINER ── */
        .container { max-width: 1100px; margin: 0 auto; padding: 30px 20px; }

        /* ── TOOLBAR ── */
        .toolbar {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .toolbar input[type="text"] {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 0.9rem;
            width: 220px;
            outline: none;
        }

        .toolbar input[type="text"]:focus { border-color: #e05c3a; }

        .toolbar input[type="submit"] {
            padding: 8px 16px;
            background: #e05c3a;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 0.88rem;
            cursor: pointer;
        }

        .toolbar input[type="submit"]:hover { background: #c94d2e; }

        .cat-filters { display: flex; gap: 8px; flex-wrap: wrap; }

        .cat-filters a {
            padding: 6px 14px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 0.82rem;
            text-decoration: none;
            color: #555;
            background: #fff;
        }

        .cat-filters a:hover { background: #f0f0f0; }
        .cat-filters a.active { background: #333; color: #fff; border-color: #333; }

        /* ── PRODUCT GRID ── */
        .section-heading {
            font-size: 1.1rem;
            font-weight: bold;
            margin-bottom: 16px;
            color: #222;
            border-bottom: 2px solid #e05c3a;
            padding-bottom: 6px;
            display: inline-block;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
            gap: 20px;
        }

        .product-card {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 6px;
            overflow: hidden;
        }

        .product-card:hover { border-color: #bbb; }

        .product-img {
            width: 100%;
            height: 210px;
            object-fit: cover;
            display: block;
            background: #eee;
        }

        .product-img-placeholder {
            width: 100%;
            height: 210px;
            background: #eee;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: #bbb;
        }

        .product-body { padding: 14px; }
        .product-cat { font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.5px; color: #e05c3a; margin-bottom: 4px; }
        .product-name { font-size: 0.95rem; font-weight: bold; color: #222; margin-bottom: 4px; }

        .product-desc {
            font-size: 0.8rem;
            color: #888;
            margin-bottom: 10px;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; }
        .product-price { font-size: 1rem; font-weight: bold; color: #222; }

        .condition-badge {
            font-size: 0.7rem;
            padding: 2px 8px;
            border-radius: 3px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .condition-new      { background: #e8f5e9; color: #2e7d32; }
        .condition-like-new { background: #e3f2fd; color: #1565c0; }
        .condition-good     { background: #fff8e1; color: #f57f17; }
        .condition-fair     { background: #fce4ec; color: #c62828; }
        .condition-poor     { background: #f3e5f5; color: #6a1b9a; }

        .product-seller { font-size: 0.78rem; color: #999; margin-bottom: 12px; }

        .btn-cart {
            display: block;
            width: 100%;
            padding: 9px;
            background: #e05c3a;
            color: #fff;
            text-align: center;
            border: none;
            border-radius: 4px;
            font-size: 0.85rem;
            font-weight: bold;
            cursor: pointer;
            font-family: Arial, sans-serif;
        }

        .btn-cart:hover { background: #c94d2e; }

        .btn-login-to-buy {
            display: block;
            width: 100%;
            padding: 9px;
            background: #333;
            color: #fff;
            text-align: center;
            text-decoration: none;
            border-radius: 4px;
            font-size: 0.85rem;
            font-weight: bold;
        }

        .btn-login-to-buy:hover { background: #555; }

        /* ── EMPTY ── */
        .empty { text-align: center; padding: 60px 20px; color: #aaa; }

        /* ── FOOTER ── */
        footer {
            background: #fff;
            border-top: 1px solid #ddd;
            padding: 20px 30px;
            text-align: center;
            font-size: 0.82rem;
            color: #aaa;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav>
    <a class="nav-logo" href="index.php">Thrift<span>Link</span></a>
    <div class="nav-right">
        <?php if (isset($_SESSION['UserID'])): ?>
            <span class="nav-user">Hello, <?= htmlspecialchars($_SESSION['FullName']) ?></span>
            <a href="index.php?logout=1" class="btn-main">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php" class="btn-main">Register</a>
            <a href="admin_login.php">Admin</a>
        <?php endif; ?>
    </div>
</nav>

<!-- HERO -->
<div class="hero">
    <h1>Pre-loved fashion, new to you</h1>
    <p>Buy and sell second-hand clothing from people in your community.</p>
    <div class="hero-btns">
        <a href="#shop" class="primary">Browse Listings</a>
        <?php if (!isset($_SESSION['UserID'])): ?>
            <a href="register.php">Start Selling</a>
        <?php endif; ?>
    </div>
</div>

<!-- ── JAVASCRIPT MODAL POPUP ── -->
<div class="modal-overlay" id="cartModal">
    <div class="modal">
        <h3 id="modalItemName">Item Name</h3>
        <div class="sell-price" id="modalPrice">R 0.00</div>
        <p>SellPrice has been returned to the table below:</p>

        <table>
            <tr>
                <th>ID</th>
                <th>Item</th>
                <th>Category</th>
                <th>Condition</th>
                <th>Sell Price</th>
            </tr>
            <tr>
                <td id="tblID">-</td>
                <td id="tblName">-</td>
                <td id="tblCategory">-</td>
                <td id="tblCondition">-</td>
                <td id="tblPrice" class="price-cell">-</td>
            </tr>
        </table>

        <div class="modal-btns">
            <button class="btn-close-modal" onclick="closeModal()">Close</button>
            <button class="btn-continue" onclick="closeModal()">Continue Shopping</button>
        </div>
    </div>
</div>

<!-- ── PHP FALLBACK BANNER (shown if POST was used) ── -->
<?php if ($cartMessage && $cartItem): ?>
<div class="php-banner">
    <p><?= $cartMessage ?></p>
    <a class="php-close" href="index.php">Close</a>
</div>
<?php endif; ?>

<!-- MAIN CONTENT -->
<div class="container" id="shop">

    <!-- Search & Filter -->
    <form method="GET" action="index.php">
        <div class="toolbar">
            <input type="text" name="search"
                   placeholder="Search items..."
                   value="<?= htmlspecialchars($search) ?>">
            <input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>">
            <input type="submit" value="Search">
            <div class="cat-filters">
                <?php foreach ($categories as $cat): ?>
                    <a href="index.php?category=<?= urlencode($cat) ?>&search=<?= urlencode($search) ?>"
                       class="<?= $category === $cat ? 'active' : '' ?>">
                        <?= $cat ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </form>

    <!-- Section heading -->
    <div class="section-heading">
        <?= $category === 'All' ? 'All Listings' : htmlspecialchars($category) ?>
        (<?= count($filtered) ?>)
    </div>

    <!-- Product Grid -->
    <?php if (empty($filtered)): ?>
        <div class="empty"><p>No items found. Try a different search or category.</p></div>
    <?php else: ?>
    <div class="product-grid">
        <?php foreach ($filtered as $item):
            $condClass = 'condition-' . str_replace(' ', '-', $item['Condition']);
            $imgSrc    = $imageMap[$item['ClothesID']] ?? null;
        ?>
        <div class="product-card">

            <?php if ($imgSrc && file_exists($imgSrc)): ?>
                <img class="product-img"
                     src="<?= htmlspecialchars($imgSrc) ?>"
                     alt="<?= htmlspecialchars($item['ItemName']) ?>">
            <?php else: ?>
                <div class="product-img-placeholder">👗</div>
            <?php endif; ?>

            <div class="product-body">
                <div class="product-cat"><?= htmlspecialchars($item['Category']) ?></div>
                <div class="product-name"><?= htmlspecialchars($item['ItemName']) ?></div>
                <div class="product-desc"><?= htmlspecialchars($item['Description']) ?></div>

                <div class="product-row">
                    <div class="product-price">R <?= number_format($item['Price'], 2) ?></div>
                    <span class="condition-badge <?= $condClass ?>">
                        <?= htmlspecialchars($item['Condition']) ?>
                    </span>
                </div>

                <div class="product-seller">
                    By <strong><?= htmlspecialchars($item['SellerName']) ?></strong>
                    &middot; <?= htmlspecialchars($item['SellerLocation']) ?>
                </div>

                <?php if (isset($_SESSION['UserID'])): ?>
                    <!-- JS-powered Add to Cart button -->
                    <button class="btn-cart"
                        onclick="addToCart(
                            <?= $item['ClothesID'] ?>,
                            '<?= addslashes($item['ItemName']) ?>',
                            <?= $item['Price'] ?>,
                            '<?= addslashes($item['Category']) ?>',
                            '<?= addslashes($item['Condition']) ?>'
                        )">
                        Add to Cart
                    </button>
                <?php else: ?>
                    <a href="login.php" class="btn-login-to-buy">Login to Buy</a>
                <?php endif; ?>

            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

</div>

<!-- FOOTER -->
<footer>
    &copy; 2026 ThriftLink &mdash; All rights reserved.
</footer>

<script>
    // Clothes data from PHP
    var clothesData = <?= $clothesJson ?>;

    // Open modal and populate with item data
    function addToCart(id, name, price, category, condition) {
        var formatted = 'R ' + parseFloat(price).toFixed(2);

        // Show popup with SellPrice
        document.getElementById('modalItemName').textContent = name;
        document.getElementById('modalPrice').textContent    = formatted;

        // Return price to table
        document.getElementById('tblID').textContent        = id;
        document.getElementById('tblName').textContent      = name;
        document.getElementById('tblCategory').textContent  = category;
        document.getElementById('tblCondition').textContent = condition;
        document.getElementById('tblPrice').textContent     = formatted;

        // Show modal
        document.getElementById('cartModal').classList.add('active');
    }

    // Close modal
    function closeModal() {
        document.getElementById('cartModal').classList.remove('active');
    }

    // Close modal when clicking outside of it
    document.getElementById('cartModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });
</script>

</body>
</html><!-- Two-stage CI/CD test -->
