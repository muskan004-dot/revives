<?php
include 'check.php';
$cartItems = $query->getCartItems($_SESSION['id'] ?? 0);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Artifact Vault | Revive 3D</title>
    <link rel="stylesheet" href="./src/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="./src/css/style.css">
</head>
<body>

    <?php include './includes/header.php'; ?>

    <div class="hero-3d" style="padding: 100px 0 60px;">
        <div class="container text-center">
            <h1 class="hero-title-3d" style="font-size: 64px;">Artifact Vault</h1>
            <p style="color: var(--slate); font-size: 18px;">Review your secured selections before finalizing.</p>
        </div>
    </div>

    <section style="padding: 40px 0 120px;">
        <div class="container">
            <?php if (!empty($cartItems)): ?>
            <div class="row">
                <!-- Cart Items -->
                <div class="col-lg-8">
                    <?php 
                    $subtotal = 0;
                    foreach ($cartItems as $item): 
                        $subtotal += $item['total_price'];
                    ?>
                    <div class="info-card-3d mb-4 d-flex align-items-center gap-4" style="padding: 25px; transform: rotateX(1deg);">
                        <div style="width: 100px; height: 100px; flex-shrink: 0; border-radius: 15px; overflow: hidden; box-shadow: var(--shadow-sm);">
                            <img src="img.php?img=<?= $query->getProductImages($item['id'])[0]; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <div class="flex-grow-1">
                            <h4 style="font-weight: 800; margin-bottom: 5px;"><?= htmlspecialchars($item['name']) ?></h4>
                            <div class="price-now-3d" style="font-size: 18px;">$<?= number_format($item['price_current'], 2) ?></div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <input type="number" value="<?= $item['number_of_products'] ?>" min="1" 
                                   onchange="updateQty(<?= $item['id'] ?>, this.value)"
                                   style="width: 60px; padding: 8px; border-radius: 10px; border: 2px solid #f4f6fb; text-align: center; font-weight: 800;">
                            <button onclick="removeItem(<?= $item['id'] ?>)" class="btn-3d" style="background: #fff; color: #ff7675 !important; box-shadow: var(--shadow-sm); width: 45px; height: 45px; padding:0; display:flex; align-items:center; justify-content:center;">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Summary -->
                <div class="col-lg-4">
                    <div class="info-card-3d" style="position: sticky; top: 120px; padding: 40px;">
                        <h3 style="font-weight: 800; margin-bottom: 30px;">Vault Summary</h3>
                        <div class="d-flex justify-content-between mb-3" style="font-weight: 600; color: var(--slate);">
                            <span>Artifact Subtotal</span>
                            <span>$<?= number_format($subtotal, 2) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-4" style="font-weight: 600; color: var(--slate);">
                            <span>Shipping</span>
                            <span class="text-success">FREE (Sustainable)</span>
                        </div>
                        <hr style="opacity: 0.1; margin: 25px 0;">
                        <div class="d-flex justify-content-between mb-4" style="font-weight: 800; font-size: 24px; color: var(--obsidian);">
                            <span>Total</span>
                            <span>$<?= number_format($subtotal, 2) ?></span>
                        </div>
                        <button onclick="location.href='checkout.php'" class="btn-3d w-100" style="justify-content: center; padding: 18px; font-size: 18px;">
                            PROCEED TO CHECKOUT
                        </button>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="info-card-3d text-center" style="padding: 100px 20px;">
                <i class="fas fa-shopping-basket" style="font-size: 64px; color: var(--slate); opacity: 0.1; margin-bottom: 30px;"></i>
                <h2 style="font-weight: 800; color: var(--slate);">Your vault is empty</h2>
                <p style="margin-bottom: 40px;">Sustainable treasures are waiting for you.</p>
                <a href="products.php" class="btn-3d" style="display: inline-flex;">RETURN TO SHOP</a>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <?php include './includes/footer.php'; ?>

    <script src="./src/js/jquery-3.3.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function updateQty(id, val) {
            $.post('update-cart.php', { product_id: id, quantity: val }, () => location.reload());
        }
        function removeItem(id) {
            $.post('remove_cart.php', { product_id: id }, () => {
                Swal.fire({ icon: 'success', title: 'Artifact Removed', timer: 1500, showConfirmButton: false });
                setTimeout(() => location.reload(), 1500);
            });
        }
    </script>
</body>
</html>