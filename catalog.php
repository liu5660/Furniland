<?php
session_start();
require_once 'config/db.php';

$vendors_query = "SELECT * FROM vendors";
$vendors_result = mysqli_query($conn, $vendors_query);

$search = isset($_GET['search']) ? $_GET['search'] : '';
$vendor_id = isset($_GET['vendor']) ? $_GET['vendor'] : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : '';

$query = "SELECT p.*, v.vendorname 
          FROM products p 
          JOIN vendors v ON p.vendorid = v.vendorid 
          WHERE 1=1";

$params = [];
$types = "";

if (!empty($search)) {
    $query .= " AND p.productname LIKE ?";
    $params[] = "%" . $search . "%";
    $types .= "s";
}

if (!empty($vendor_id)) {
    $query .= " AND p.vendorid = ?";
    $params[] = $vendor_id;
    $types .= "i";
}

if ($sort == 'price_asc') {
    $query .= " ORDER BY p.price ASC";
} elseif ($sort == 'price_desc') {
    $query .= " ORDER BY p.price DESC";
} elseif ($sort == 'name_asc') {
    $query .= " ORDER BY p.productname ASC";
} else {
    $query .= " ORDER BY p.productid DESC";
}

$stmt = mysqli_prepare($conn, $query);

if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

include "templates/header.php";
include "templates/navbar.php"; 
?>

<link rel="stylesheet" href="furniland.css">

<main>
    <div class="catalog-header">
        <h1>Product Catalog</h1>
        <h3 class="catalog-subtitle">Browse, filter, and sort furniture</h3>
    </div>

    <form method="GET" action="catalog.php" class="controls">
        <div class="selectoption">
            <select name="vendor" onchange="this.form.submit()" class="form-input">
                <option value="">All Vendors</option>
                <?php while($v = mysqli_fetch_assoc($vendors_result)): ?>
                    <option value="<?= $v['vendorid']; ?>" <?= ($vendor_id == $v['vendorid']) ? 'selected' : ''; ?>>
                        <?= $v['vendorname']; ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <select name="sort" onchange="this.form.submit()" class="form-input">
                <option value="">Sort by</option>
                <option value="price_asc" <?= ($sort == 'price_asc') ? 'selected' : ''; ?>>Price: Low to High</option>
                <option value="price_desc" <?= ($sort == 'price_desc') ? 'selected' : ''; ?>>Price: High to Low</option>
                <option value="name_asc" <?= ($sort == 'name_asc') ? 'selected' : ''; ?>>Name: A-Z</option>
            </select>
        </div>

        <div class="search">
            <input type="text" name="search" placeholder="Search products..." value="<?= htmlspecialchars($search); ?>" class="form-input">
            <button type="submit" class="btn-primary">Apply</button>
        </div>
    </form>

    <section class="container">
        <?php if(mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <div class="product">
                    <div class="product-image">
                        <img src="<?= htmlspecialchars($row['image']); ?>" alt="<?= htmlspecialchars($row['productname']); ?>">
                    </div>
                    
                    <div class="product-text">
                        <h3><?= htmlspecialchars($row['productname']); ?></h3>
                        <p class="vendor-name">Vendor: <?= htmlspecialchars($row['vendorname']); ?></p>
                        <p class="product-desc">
                            <?= htmlspecialchars(substr($row['description'], 0, 60)) . '...'; ?>
                        </p>
                        <h2 class="product-price">Rp <?= number_format($row['price'], 0, ',', '.'); ?></h2>
                    </div>

                    <div class="btn-container">
                        <a href="detail.php?id=<?= $row['productid']; ?>">
                            <button class="btn-primary">View Detail</button>
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="empty-message">No products found</p>
        <?php endif; ?>
    </section>
</main>

<?php include "templates/footer.php"; ?>