<?php include 'check.php'; 

$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$order_sql = "SELECT o.*, a.name as customer_name, a.email, a.number 
              FROM orders o 
              JOIN accounts a ON o.user_id = a.id 
              WHERE o.id = $order_id";
$order = $query->executeQuery($order_sql)->fetch_assoc();

if (!$order) {
    header("Location: orders.php");
    exit;
}

if (isset($_POST['update_status'])) {
    $new_status = $_POST['status'];
    $query->update('orders', ['status' => $new_status], "WHERE id = $order_id");
    header("Location: order_details.php?id=$order_id&msg=updated");
    exit;
}

$items_sql = "SELECT oi.*, p.name as product_name 
              FROM order_items oi 
              JOIN products p ON oi.product_id = p.id 
              WHERE oi.order_id = $order_id";
$items = $query->executeQuery($items_sql)->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Details | Revive Admin</title>
    <?php include 'includes/css.php'; ?>
</head>
<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        <?php include 'includes/navbar.php'; ?>
        <?php include 'includes/aside.php'; active('orders', 'orders'); ?>

        <div class="content-wrapper">
            <?php
            $arr = array(
                ["title" => "Orders", "url" => "orders.php"],
                ["title" => "Details", "url" => "#"],
            );
            pagePath("Order Details #$order_id", $arr);
            ?>

            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header bg-primary">
                                    <h3 class="card-title">Purchased Items</h3>
                                </div>
                                <div class="card-body">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th>Quantity</th>
                                                <th>Price</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($items as $item): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($item['product_name']) ?></td>
                                                <td><?= $item['quantity'] ?></td>
                                                <td>$<?= number_format($item['price'], 2) ?></td>
                                                <td>$<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th colspan="3" class="text-right">Grand Total:</th>
                                                <th>$<?= number_format($order['total_price'], 2) ?></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header bg-success">
                                    <h3 class="card-title">Customer Info</h3>
                                </div>
                                <div class="card-body">
                                    <p><strong>Name:</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
                                    <p><strong>Email:</strong> <?= htmlspecialchars($order['email']) ?></p>
                                    <p><strong>Phone:</strong> <?= htmlspecialchars($order['number']) ?></p>
                                    <hr>
                                    <form method="POST">
                                        <div class="form-group">
                                            <label>Order Status</label>
                                            <select name="status" class="form-control">
                                                <option value="pending" <?= $order['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                                <option value="shipped" <?= $order['status'] == 'shipped' ? 'selected' : '' ?>>Shipped</option>
                                                <option value="completed" <?= $order['status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                                                <option value="cancelled" <?= $order['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                            </select>
                                        </div>
                                        <button type="submit" name="update_status" class="btn btn-block btn-success">Update Status</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <?php include 'includes/footer.php'; ?>
    </div>
    <script src="../src/js/jquery.min.js"></script>
    <script src="../src/js/adminlte.js"></script>
    <script src="../src/js/bootstrap.bundle.min.js"></script>
</body>
</html>
