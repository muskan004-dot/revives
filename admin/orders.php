<?php include 'check.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <link rel="icon" href="../favicon.ico">
    <title>Revive Admin | Orders</title>
    <?php include 'includes/css.php'; ?>
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">

        <?php include 'includes/navbar.php'; ?>

        <?php
        include 'includes/aside.php';
        active('orders', 'orders');
        ?>

        <div class="content-wrapper">

            <?php
            $arr = array(
                ["title" => "Home", "url" => "./"],
                ["title" => "Orders", "url" => "#"],
            );
            pagePath('Orders', $arr);
            ?>

            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">All Customer Orders</h3>
                                </div>
                                <div class="card-body">
                                    <table id="ordersTable" class="table table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>Order ID</th>
                                                <th>Customer</th>
                                                <th>Total Price</th>
                                                <th>Status</th>
                                                <th>Order Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $sql = "SELECT o.*, a.name as customer_name 
                                                    FROM orders o 
                                                    JOIN accounts a ON o.user_id = a.id 
                                                    ORDER BY o.order_date DESC";
                                            $orders = $query->executeQuery($sql)->fetch_all(MYSQLI_ASSOC);

                                            foreach ($orders as $order) {
                                                $status_badge = 'secondary';
                                                if ($order['status'] == 'completed') $status_badge = 'success';
                                                if ($order['status'] == 'pending') $status_badge = 'warning';
                                                if ($order['status'] == 'cancelled') $status_badge = 'danger';
                                                
                                                echo '<tr>';
                                                echo '<td>#' . $order['id'] . '</td>';
                                                echo '<td>' . htmlspecialchars($order['customer_name']) . '</td>';
                                                echo '<td>$' . number_format($order['total_price'], 2) . '</td>';
                                                echo '<td><span class="badge badge-' . $status_badge . '">' . ucfirst($order['status']) . '</span></td>';
                                                echo '<td>' . $order['order_date'] . '</td>';
                                                echo '<td><a href="order_details.php?id=' . $order['id'] . '" class="btn btn-sm btn-primary">View Details</a></td>';
                                                echo '</tr>';
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <?php include 'includes/footer.php'; ?>
    </div>

    <!-- SCRIPTS -->
    <script src="../src/js/jquery.min.js"></script>
    <script src="../src/js/adminlte.js"></script>
    <script src="../src/js/bootstrap.bundle.min.js"></script>
    <script src="../src/js/jquery.dataTables.min.js"></script>
    <script src="../src/js/dataTables.bootstrap4.min.js"></script>

    <script>
        $(function () {
            $('#ordersTable').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
            });
        });
    </script>
</body>
</html>
