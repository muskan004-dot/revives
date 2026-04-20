<?php include 'check.php';
$wishItems = $query->getWishes($_SESSION['id'] ?? 0);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Your saved wishlist items on Revive — sustainable treasures waiting for you.">
    <link rel="icon" href="./favicon.ico">
    <title>My Wishlist | Revive</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./src/css/bootstrap.min.css">
    <link rel="stylesheet" href="./src/css/font-awesome.min.css">
    <link rel="stylesheet" href="./src/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>

<body>

    <?php include './includes/header.php'; ?>

    <!-- Page Hero -->
    <div class="page-hero">
        <div class="container">
            <div class="eyebrow"><i class="fas fa-heart mr-2"></i>Saved Items</div>
            <h1>My Wishlist</h1>
            <p>Your curated collection of sustainable favourites</p>
        </div>
    </div>

    <section style="padding: 60px 0 80px;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">

                    <?php if (!empty($wishItems)): ?>

                    <!-- Wishlist Count Bar -->
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 28px; flex-wrap: wrap; gap: 12px;">
                        <div style="font-weight: 700; color: #0f1117; font-size: 17px;">
                            <span style="color: #00b894; font-size: 22px;"><?= count($wishItems) ?></span> saved items
                        </div>
                        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                            <a href="products.php" style="display: inline-flex; align-items: center; gap: 7px; font-size: 14px; font-weight: 700; color: #8892a4; border: 1.5px solid #eef0f5; padding: 9px 18px; border-radius: 30px; transition: all 0.3s;" onmouseover="this.style.color='#00b894'; this.style.borderColor='#00b894';" onmouseout="this.style.color='#8892a4'; this.style.borderColor='#eef0f5';">
                                <i class="fas fa-plus"></i> Add More Items
                            </a>
                        </div>
                    </div>

                    <div class="wishlist-wrapper">
                        <table class="table m-0">
                            <thead>
                                <tr>
                                    <th>Product Details</th>
                                    <th>Price</th>
                                    <th>Savings</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($wishItems as $item): ?>
                                <tr id="wish-row-<?= $item['product_id'] ?>">
                                    <td>
                                        <div class="product-meta">
                                            <img
                                                src="img.php?img=<?php echo $query->getProductImages($item['product_id'])[0]; ?>"
                                                alt="<?= htmlspecialchars($item['name']) ?>"
                                                onclick="location.href='shop-details.php?product_id=<?= $item['product_id'] ?>'"
                                                style="cursor: pointer;"
                                            >
                                            <div>
                                                <a href="shop-details.php?product_id=<?= $item['product_id'] ?>">
                                                    <div class="product-name"><?= htmlspecialchars($item['name']) ?></div>
                                                </a>
                                                <div style="margin-top: 4px;">
                                                    <span class="badge-eco">
                                                        <i class="fas fa-check-circle"></i> Ready for checkout
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <span class="price-old">$<?= number_format($item['price_old'], 2) ?></span>
                                        </div>
                                        <span class="price-current" style="font-size: 20px;">$<?= number_format($item['price_current'], 2) ?></span>
                                    </td>
                                    <td>
                                        <?php $savings = $item['price_old'] - $item['price_current']; ?>
                                        <?php if ($savings > 0): ?>
                                        <div style="font-weight: 800; color: #51cf66; font-size: 16px;">
                                            $<?= number_format($savings, 2) ?>
                                        </div>
                                        <div style="font-size: 12px; color: #8892a4; font-weight: 600;">
                                            <?= round(($savings / $item['price_old']) * 100) ?>% off
                                        </div>
                                        <?php else: ?>
                                        <span style="color: #8892a4; font-size: 14px;">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-right">
                                        <div style="display: flex; align-items: center; justify-content: flex-end; gap: 8px;">
                                            <button onclick="addToCart(<?= $item['product_id'] ?>)" class="btn-icon btn-cart" title="Move to Cart">
                                                <i class="fas fa-cart-plus"></i>
                                            </button>
                                            <a href="shop-details.php?product_id=<?= $item['product_id'] ?>" class="btn-icon" style="color: #8892a4;" title="View Product">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button onclick="removeItem(<?= $item['product_id'] ?>)" class="btn-icon btn-remove" title="Remove from Wishlist">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Savings Summary -->
                    <?php
                    $totalSavings = array_sum(array_map(fn($i) => max(0, $i['price_old'] - $i['price_current']), $wishItems));
                    $totalCurrent = array_sum(array_column($wishItems, 'price_current'));
                    ?>
                    <?php if ($totalSavings > 0): ?>
                    <div style="margin-top: 24px; background: linear-gradient(135deg, rgba(0,184,148,0.06), rgba(0,206,201,0.06)); border: 1px solid rgba(0,184,148,0.20); border-radius: 20px; padding: 20px 28px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 44px; height: 44px; border-radius: 50%; background: rgba(0,184,148,0.12); display: flex; align-items: center; justify-content: center; color: #00b894; font-size: 20px;">
                                <i class="fas fa-piggy-bank"></i>
                            </div>
                            <div>
                                <div style="font-weight: 800; font-size: 16px; color: #0f1117;">Wishlist Total: $<?= number_format($totalCurrent, 2) ?></div>
                                <div style="font-size: 13px; color: #51cf66; font-weight: 700;">You're saving $<?= number_format($totalSavings, 2) ?> on these items!</div>
                            </div>
                        </div>
                        <a href="products.php" class="primary-btn" id="shopMoreWishBtn" style="display: inline-flex;">
                            <i class="fas fa-store"></i> Shop More
                        </a>
                    </div>
                    <?php endif; ?>

                    <?php else: ?>

                    <!-- Empty Wishlist -->
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-heart-broken"></i>
                        </div>
                        <h3>Your wishlist is empty</h3>
                        <p>Explore our sustainable collections and save the items you love for later!</p>
                        <a href="products.php" class="primary-btn" id="exploreWishlistBtn" style="display: inline-flex;">
                            <i class="fas fa-globe"></i> Start Exploring
                        </a>
                    </div>

                    <?php endif; ?>

                </div>
            </div>
        </div>
    </section>

    <?php include './includes/footer.php'; ?>

    <script src="./src/js/jquery-3.3.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function addToCart(id) {
            $.get('add_to_cart.php?product_id=' + id, function() {
                Swal.fire({
                    icon: 'success',
                    title: '🛒 Moved to Cart!',
                    text: 'Ready to checkout whenever you are.',
                    showConfirmButton: false,
                    timer: 1600,
                    toast: true,
                    position: 'top-end'
                });
            });
        }

        function removeItem(id) {
            Swal.fire({
                title: 'Remove from Wishlist?',
                text: "Don't let this unique find get away!",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ff6b6b',
                cancelButtonColor: '#636e72',
                confirmButtonText: '<i class="fas fa-trash-alt mr-1"></i> Yes, Remove',
                cancelButtonText: 'Keep it'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.get('remove_heart.php?remove_item=' + id, function() {
                        // Animate row out
                        const row = document.getElementById('wish-row-' + id);
                        if (row) {
                            row.style.transition = 'all 0.4s ease';
                            row.style.opacity = '0';
                            row.style.transform = 'translateX(30px)';
                            setTimeout(() => location.reload(), 400);
                        } else {
                            location.reload();
                        }
                    });
                }
            });
        }
    </script>
</body>
</html>