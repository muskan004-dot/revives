<?php
include 'check.php';
$user_id = $_SESSION['id'];
$orders = $query->rawQuery("SELECT * FROM orders WHERE user_id = $user_id ORDER BY order_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Artifact Orders | Revive 3D</title>
    <link rel="stylesheet" href="./src/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="./src/css/style.css">
</head>
<body>

    <?php include './includes/header.php'; ?>

    <div class="hero-3d" style="padding: 100px 0 60px;">
        <div class="container text-center">
            <h1 class="hero-title-3d" style="font-size: 64px;">Order Archives</h1>
            <p style="color: var(--slate); font-size: 18px;">Track your sustainable history and artifact acquisitions.</p>
        </div>
    </div>

    <section style="padding: 40px 0 120px;">
        <div class="container">
            <?php if (!empty($orders)): ?>
                <?php foreach ($orders as $order): 
                    $order_id = $order['id'];
                    $items = $query->rawQuery("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = $order_id");
                ?>
                <div class="info-card-3d mb-5" style="padding: 40px; transform: rotateX(1deg);">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                        <div>
                            <div style="font-size: 12px; font-weight: 800; color: var(--primary); text-transform: uppercase;">Order #<?= $order_id ?></div>
                            <h3 style="font-weight: 800; margin: 0;"><?= date('F d, Y', strtotime($order['order_date'])) ?></h3>
                        </div>
                        <div class="text-end">
                            <div style="font-size: 12px; font-weight: 800; color: var(--slate);">STATUS</div>
                            <span style="background: <?= $order['status'] == 'completed' ? '#00b894' : '#00cec9' ?>; color: white; padding: 5px 15px; border-radius: 20px; font-weight: 800; font-size: 11px;">
                                <?= strtoupper($order['status']) ?>
                            </span>
                        </div>
                    </div>

                    <div style="background: #f4f6fb; border-radius: 20px; padding: 25px; margin-bottom: 25px;">
                        <table class="table table-borderless m-0">
                            <thead>
                                <tr style="font-size: 11px; font-weight: 800; color: var(--slate); border-bottom: 1px solid rgba(0,0,0,0.05);">
                                    <th>ARTIFACT</th>
                                    <th>QTY</th>
                                    <th class="text-end">PRICE</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                <tr style="font-size: 14px; color: var(--obsidian); font-weight: 600;">
                                    <td><?= htmlspecialchars($item['name']) ?></td>
                                    <td>x<?= $item['quantity'] ?></td>
                                    <td class="text-end">$<?= number_format($item['price'], 2) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <div style="font-size: 14px; color: var(--slate);">
                            Sustainable Shipping <i class="fas fa-leaf text-success"></i>
                        </div>
                        <div style="font-size: 24px; font-weight: 800; color: var(--obsidian);">
                            $<?= number_format($order['total_price'], 2) ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="info-card-3d text-center" style="padding: 100px 20px;">
                    <i class="fas fa-history" style="font-size: 64px; color: var(--slate); opacity: 0.1; margin-bottom: 30px;"></i>
                    <h2 style="font-weight: 800; color: var(--slate);">No history found</h2>
                    <p style="margin-bottom: 40px;">You haven't acquired any artifacts yet.</p>
                    <a href="products.php" class="btn-3d" style="display: inline-flex;">EXPLORE SHOP</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php include './includes/footer.php'; ?>

</body>
</html>
