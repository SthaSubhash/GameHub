<?php
require '../includes/db.php';

$stmt = $pdo->query("
    SELECT 
        g.title AS game_title,
        COUNT(p.id) AS total_purchases,
        SUM(p.price) AS total_revenue,
        ROUND(AVG(p.price), 2) AS avg_price,
        MAX(p.purchased_at) AS last_purchase
    FROM purchases p
    JOIN games g ON p.game_id = g.id
    GROUP BY g.id
    ORDER BY total_purchases DESC
");

$stats = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sales Analytics</title>
    <link rel="stylesheet" href="../assets/css/style.css">
  <script src="../assets/js/scripts.js" defer></script>
</head>
<body>
<?php include 'includes/admin_header.php'; ?>
<br>
<center><h2>Sales Analytics</h2></center>

<?php if (empty($stats)): ?>
    <center><p>No sales data available.</p></center>
<?php else: ?>
    <table border="1" class="analytics-table">
        <thead>
            <tr>
                <th>Game</th>
                <th>Total Purchases</th>
                <th>Total Revenue</th>
                <th>Avg. Price</th>
                <th>Last Purchase</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($stats as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['game_title']) ?></td>
                    <td><?= $row['total_purchases'] ?></td>
                    <td>Rs. <?= number_format($row['total_revenue'], 2) ?></td>
                    <td>Rs. <?= number_format($row['avg_price'], 2) ?></td>
                    <td><?= date('Y-m-d H:i', strtotime($row['last_purchase'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

</body>
</html>