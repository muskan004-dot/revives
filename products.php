<?php
session_start();
include 'config.php';
$query = new Database();

$cat_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$search = isset($_GET['q']) ? $_GET['q'] : '';
$min_price = isset($_GET['min']) ? (int)$_GET['min'] : 0;
$max_price = isset($_GET['max']) && $_GET['max'] != '' ? (int)$_GET['max'] : 1000000;

$categories = $query->select('categories');

$base_query = "SELECT p.*, c.category_name as cat_name FROM products p JOIN categories c ON p.category_id = c.id WHERE 1=1";
if ($cat_id > 0) $base_query .= " AND p.category_id = $cat_id";
if (!empty($search)) $base_query .= " AND p.name LIKE '%$search%'";
if ($min_price > 0) $base_query .= " AND p.price_current >= $min_price";
if ($max_price < 1000000) $base_query .= " AND p.price_current <= $max_price";

$products = $query->rawQuery($base_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Revive | Premium 3D Shop</title>
    <link rel="stylesheet" href="./src/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="./src/css/style.css">
</head>
<body>

    <?php include './includes/header.php'; ?>

    <div class="hero-3d" style="padding: 100px 0 60px;">
        <div class="container">
            <h1 class="hero-title-3d" style="font-size: 64px; margin-bottom: 20px;">Artifact Store</h1>
            <p style="font-size: 18px; color: var(--slate);">Curated sustainable collections in 3D Obsidian.</p>
        </div>
    </div>

    <section style="padding: 20px 0 100px;">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-lg-3">
                    <div class="sidebar-3d">
                        <div class="sidebar-title-3d">Collections</div>
                        <a href="products.php" class="sidebar-category-link <?= $cat_id == 0 ? 'active' : '' ?>">
                            <span>All Products</span>
                            <span><?= count($query->select('products', 'id')) ?></span>
                        </a>
                        <?php foreach ($categories as $cat): ?>
                        <a href="products.php?category=<?= $cat['id'] ?>" class="sidebar-category-link <?= $cat_id == $cat['id'] ? 'active' : '' ?>">
                            <span><?= $cat['category_name'] ?></span>
                            <span><?= count($query->select('products', 'id', 'WHERE category_id = '.$cat['id'])) ?></span>
                        </a>
                        <?php endforeach; ?>

                        <div class="sidebar-title-3d" style="margin-top: 40px;">Deep Filter</div>
                        <form action="products.php" method="GET">
                            <?php if ($cat_id > 0): ?><input type="hidden" name="category" value="<?= $cat_id ?>"><?php endif; ?>
                            <div style="display: flex; gap: 8px; margin-bottom: 15px;">
                                <input type="number" name="min" value="<?= $min_price ?>" placeholder="Min" style="width: 100%; padding: 12px; border-radius: 12px; border: 1px solid #ddd;">
                                <input type="number" name="max" value="<?= $max_price == 1000000 ? '' : $max_price ?>" placeholder="Max" style="width: 100%; padding: 12px; border-radius: 12px; border: 1px solid #ddd;">
                            </div>
                            <button type="submit" class="btn-3d w-100">Apply Filter</button>
                        </form>
                    </div>
                </div>

                <!-- Grid -->
                <div class="col-lg-9">
                    <div class="row">
                        <?php foreach ($products as $product):
                            $image = $query->getProductImages($product['id'])[0];
                            $discount = ($product['price_old'] > $product['price_current']) ? round((1 - $product['price_current'] / $product['price_old']) * 100) : 0;
                        ?>
                        <div class="col-md-4 col-sm-6">
                            <div class="product-card-3d" onclick="location.href='shop-details.php?product_id=<?= $product['id'] ?>'" style="cursor: pointer;">
                                <?php if ($discount > 0): ?><div class="card-badge-3d">-<?= $discount ?>%</div><?php endif; ?>
                                <div class="card-img-container">
                                    <img src="img.php?img=<?= $image ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                                </div>
                                <div class="card-content-3d">
                                    <div class="card-cat-3d"><?= $product['cat_name'] ?></div>
                                    <h4 class="card-title-3d"><?= htmlspecialchars($product['name']) ?></h4>
                                    <div class="card-price-row-3d">
                                        <div class="price-now-3d">$<?= number_format($product['price_current'], 2) ?></div>
                                        <button class="btn-3d" onclick="event.stopPropagation(); addToCart(<?= $product['id'] ?>)" style="width: 40px; height: 40px; padding: 0; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include './includes/footer.php'; ?>

    <script src="./src/js/jquery-3.3.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function addToCart(pid) {
            $.post('add_to_cart.php', { product_id: pid, quantity: 1 }, function(res) {
                Swal.fire({ icon: 'success', title: 'Added to Collection!', showConfirmButton: false, timer: 1500 });
            });
        }
    </script>
</body>
</html>
