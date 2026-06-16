<?php
session_start(); 
require_once "config/db.php";

$baseUrl = "";

include "templates/header.php";
include "templates/navbar.php";


$q = "SELECT * FROM products ORDER BY productid ASC LIMIT 6";
$res = mysqli_query($conn, $q);
?>

<link rel="stylesheet" href="furniland.css">

<main class="home-container">
    
    <div class="hero-section">
        <h1>Furniland</h1>
        <p class="subtitle">Furnitures you might love</p>
    </div>

    <div class="product-grid">
        <?php while ($row = mysqli_fetch_assoc($res)): ?>
            
            <div class="product-card">
                <div class="card-img-top">
                    <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['productname']); ?>">
                </div>

                <div class="card-body">
                    <h3 class="card-title"><?php echo htmlspecialchars($row['productname']); ?></h3>
                    
                    <p class="card-desc">
                        <?php echo substr(htmlspecialchars($row['description']), 0, 80) . '...'; ?>
                    </p>
                    
                    <p class="card-price">Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></p>
                    
                    <a href="detail.php?id=<?php echo $row['productid']; ?>" class="btn-view">View Details</a>
                </div>
            </div>

        <?php endwhile; ?>
    </div>
</main>

<?php include "templates/footer.php"; ?>