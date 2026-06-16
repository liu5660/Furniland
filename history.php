<?php
session_start();
require_once "config/db.php";


if (!isset($_SESSION['userid']) || $_SESSION['role'] !== 'member') {
    header("Location: login.php");
    exit;
}

$userid = $_SESSION['userid'];


$query = "SELECT t.transactionid, t.transactiondate, t.totalprice,
                 td.quantity, td.subtotal,
                 p.productname
          FROM transactions t
          JOIN transaction_details td ON t.transactionid = td.transactionid
          JOIN products p ON td.productid = p.productid
          WHERE t.userid = ?
          ORDER BY t.transactionid DESC"; 

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $userid);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);


$history_data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $id = $row['transactionid']; 
    
    
    if (!isset($history_data[$id])) {
        $history_data[$id] = [
            'date'  => $row['transactiondate'],
            'total' => $row['totalprice'],
            'items' => []
        ];
    }
    
    
    $history_data[$id]['items'][] = [
        'name'     => $row['productname'],
        'qty'      => $row['quantity'],
        'subtotal' => $row['subtotal']
    ];
}

include "templates/header.php";
include "templates/navbar.php";
?>

<link rel="stylesheet" href="furniland.css">

<main>
    <section>
        <div class="history-container">
            <h1 class="page-title">Transaction History</h1>

            <?php if (empty($history_data)): ?>
                <div class="empty-history">
                    <p>You haven't made any transactions yet</p>
                </div>

            <?php else: ?>
                <?php foreach ($history_data as $trans_id => $data): ?>
                    
                    <div class="transaction-card">
                        
                        <div class="trans-header">
                            <div class="trans-info">
                                <h3>Transaction ID: <?= $trans_id; ?></h3>
                                <span class="trans-date">Date: <?= date('d M Y', strtotime($data['date'])); ?></span>
                            </div>
                            <div class="trans-total">
                                Total: Rp <?= number_format($data['total'], 0, ',', '.'); ?>
                            </div>
                        </div>

                        <table class="trans-table">
                            <thead>
                                <tr>
                                    <th class="text-left">Product</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-left">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($data['items'] as $item): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($item['name']); ?></td>
                                        <td class="text-center"><?= $item['qty']; ?></td>
                                        <td>Rp <?= number_format($item['subtotal'], 0, ',', '.'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include "templates/footer.php"; ?>