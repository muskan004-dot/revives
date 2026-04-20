<?php include 'check.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Muskan Admin | Notifications</title>
    <?php include 'includes/css.php'; ?>
</head>
<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        <?php include 'includes/navbar.php'; ?>
        <?php include 'includes/aside.php'; active('notifications', 'notifications'); ?>

        <div class="content-wrapper">
            <?php pagePath('Notifications Center', [["title" => "Home", "url" => "./"], ["title" => "Notifications", "url" => "#"]]); ?>

            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header border-0">
                                    <h3 class="card-title">Recent Activity</h3>
                                </div>
                                <div class="card-body p-0">
                                    <ul class="products-list product-list-in-card pl-2 pr-2">
                                        <?php
                                        // Pull recent orders as notifications
                                        $recent_orders = $query->rawQuery("SELECT o.*, a.name FROM orders o JOIN accounts a ON o.user_id = a.id ORDER BY o.order_date DESC LIMIT 10");
                                        foreach($recent_orders as $o):
                                        ?>
                                        <li class="item">
                                            <div class="product-img">
                                                <i class="fas fa-shopping-cart text-success" style="font-size: 24px; padding: 10px;"></i>
                                            </div>
                                            <div class="product-info">
                                                <a href="order_details.php?id=<?= $o['id'] ?>" class="product-title">New Order Secured #<?= $o['id'] ?>
                                                    <span class="badge badge-warning float-right">$<?= number_format($o['total_price'], 2) ?></span></a>
                                                <span class="product-description">
                                                    <?= htmlspecialchars($o['name']) ?> placed a new sustainable order.
                                                </span>
                                            </div>
                                        </li>
                                        <?php endforeach; ?>

                                        <?php
                                        // Pull recent users
                                        $recent_users = $query->rawQuery("SELECT * FROM accounts ORDER BY registration_date DESC LIMIT 5");
                                        foreach($recent_users as $u):
                                        ?>
                                        <li class="item">
                                            <div class="product-img">
                                                <i class="fas fa-user-plus text-primary" style="font-size: 24px; padding: 10px;"></i>
                                            </div>
                                            <div class="product-info">
                                                <a href="users.php" class="product-title">New Member Joined: <?= htmlspecialchars($u['name']) ?>
                                                    <span class="badge badge-info float-right">Member</span></a>
                                                <span class="product-description">
                                                    Registered email: <?= htmlspecialchars($u['email']) ?>
                                                </span>
                                            </div>
                                        </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                                <div class="card-footer text-center">
                                    <a href="javascript:void(0)" class="uppercase">View All Notifications</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card card-primary card-outline">
                                <div class="card-body box-profile">
                                    <div class="text-center">
                                        <i class="fas fa-bell fa-4x text-muted mb-3"></i>
                                    </div>
                                    <h3 class="profile-username text-center">System Health</h3>
                                    <p class="text-muted text-center">All systems operational</p>
                                    <ul class="list-group list-group-unbordered mb-3">
                                        <li class="list-group-item">
                                            <b>Database</b> <a class="float-right text-success">Online</a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>API Gateway</b> <a class="float-right text-success">Active</a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Storage Proxy</b> <a class="float-right text-success">Active</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <?php include 'includes/footer.php'; ?>
    </div>
    <?php include 'includes/js.php'; ?>
</body>
</html>
