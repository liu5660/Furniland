<?php
session_start();
require_once 'config/db.php';

$product_id = isset($_GET['id']) ? $_GET['id'] : 0;

$query = "SELECT p.*, v.vendorname, v.location 
          FROM products p 
          JOIN vendors v ON p.vendorid = v.vendorid 
          WHERE p.productid = ?";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);


if (isset($_POST['add_to_cart']) && $product) {
    
    if (!isset($_SESSION['userid'])) {
        header("Location: login.php");
        exit;
    }

    $userid = $_SESSION['userid'];
    $qty = $_POST['quantity'];

    $check_cart = mysqli_prepare($conn, "SELECT cartid, quantity FROM cart WHERE userid = ? AND productid = ?");
    mysqli_stmt_bind_param($check_cart, "ii", $userid, $product_id);
    mysqli_stmt_execute($check_cart);
    $cart_result = mysqli_stmt_get_result($check_cart);

    if ($cart_row = mysqli_fetch_assoc($cart_result)) {
        $new_qty = $cart_row['quantity'] + $qty;
        $update_stmt = mysqli_prepare($conn, "UPDATE cart SET quantity = ? WHERE cartid = ?");
        mysqli_stmt_bind_param($update_stmt, "ii", $new_qty, $cart_row['cartid']);
        mysqli_stmt_execute($update_stmt);
    } else {
        $insert_stmt = mysqli_prepare($conn, "INSERT INTO cart (userid, productid, quantity) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($insert_stmt, "iii", $userid, $product_id, $qty);
        mysqli_stmt_execute($insert_stmt);
    }

    header("Location: member/cart.php");
    exit;
}

include "templates/header.php";
include "templates/navbar.php";
?>

<link rel="stylesheet" href="furniland.css">

<main>
    <?php if ($product): ?>
        
        <section>
            <div class="containerdetail">
                <div class="card-image-wrapper">
                    <img class="imgdetail" src="<?= htmlspecialchars($product['image']); ?>" alt="<?= htmlspecialchars($product['productname']); ?>">
                </div>

                <div class="carddesc">
                    <h2><?= htmlspecialchars($product['productname']); ?></h2>
                    <p class="desc"><?= htmlspecialchars($product['description']); ?></p>
                    <h3 class="price">Rp <?= number_format($product['price'], 0, ',', '.'); ?></h3>
                    
                    <div class="vendor-info">
                        <p><strong>Vendor:</strong> <?= htmlspecialchars($product['vendorname']); ?></p>
                        <p><strong>Location:</strong> <?= htmlspecialchars($product['location']); ?></p>
                    </div>

                    <form method="POST" action="">
                        <div class="input-group">
                           <label for="quantity">Quantity:</label>
                            <input type="number" id="quantity" name="quantity" value="1" min="1" class="qty-input">
                        </div>
                        
                        <button type="submit" name="add_to_cart" class="btndetail">Add to Cart</button>
                    </form> 
            </div>
        </section>

    <?php else: ?>

        <section class="error-section">
            <div class="error-content">
                <h1 class="error-title">Product Not Found</h1>
                <p class="error-message">Please Add Product</p>
                <a href="catalog.php" class="btn-back">Back to Catalog</a>
            </div>
        </section>

    <?php endif; ?>
</main>

<?php include "templates/footer.php"; ?>