<?php
include 'check.php';

$user_id = $_SESSION['id'] ?? 0;
if (!$user_id) { header("Location: ./login/"); exit; }

$user = $query->rawQuery("SELECT * FROM accounts WHERE id = $user_id")[0];
$cartItems = $query->getCartItems($user_id);

if (empty($cartItems)) { header("Location: ./shoping-cart.php"); exit; }

$total_price = 0;
foreach ($cartItems as $item) { $total_price += $item['total_price']; }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Checkout | Revive 3D</title>
    <link rel="stylesheet" href="./src/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="./src/css/style.css">
</head>
<body>

    <?php include './includes/header.php'; ?>

    <div class="hero-3d" style="padding: 100px 0 40px;">
        <div class="container text-center">
            <h1 class="hero-title-3d" style="font-size: 64px;">Secure Transaction</h1>
            <p style="color: var(--slate); font-size: 18px;">Finalize your acquisition of premium artifacts.</p>
        </div>
    </div>

    <section style="padding: 40px 0 120px;">
        <div class="container">
            <form action="place_order.php" method="POST">
                <div class="row">
                    <!-- Billing Details -->
                    <div class="col-lg-7">
                        <div class="info-card-3d mb-4" style="padding: 40px;">
                            <h3 style="font-weight: 800; margin-bottom: 30px;"><i class="fas fa-map-marker-alt text-primary"></i> Shipping Profile</h3>
                            <div class="mb-4">
                                <label style="font-size: 12px; font-weight: 800; text-transform: uppercase;">Full Name</label>
                                <input type="text" value="<?= htmlspecialchars($user['name']) ?>" class="form-control" style="border-radius: 12px; height: 50px; background: #f4f6fb;" readonly>
                            </div>
                            <div class="mb-4">
                                <label style="font-size: 12px; font-weight: 800; text-transform: uppercase;">Contact Vector</label>
                                <input type="text" value="<?= htmlspecialchars($user['email']) ?>" class="form-control" style="border-radius: 12px; height: 50px; background: #f4f6fb;" readonly>
                            </div>
                            <div class="mb-4">
                                <label style="font-size: 12px; font-weight: 800; text-transform: uppercase;">Physical Address</label>
                                <textarea class="form-control" style="border-radius: 15px; min-height: 100px; border: 2px solid #f4f6fb;" placeholder="Enter your delivery coordinates..."></textarea>
                            </div>
                        </div>

                        <div class="info-card-3d" style="padding: 40px;">
                            <h3 style="font-weight: 800; margin-bottom: 30px;"><i class="fas fa-credit-card text-success"></i> Payment Method</h3>
                            <div style="background: rgba(0, 184, 148, 0.05); border: 2px solid var(--primary); border-radius: 20px; padding: 20px; display: flex; align-items: center; gap: 15px;">
                                <div style="background: var(--primary); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div>
                                    <div style="font-weight: 800; color: var(--obsidian);">Pay on Delivery</div>
                                    <div style="font-size: 12px; color: var(--slate);">Verify artifact authenticity upon arrival.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Summary -->
                    <div class="col-lg-5">
                        <div class="info-card-3d" style="position: sticky; top: 120px; padding: 40px;">
                            <h3 style="font-weight: 800; margin-bottom: 30px;">Artifact Breakdown</h3>
                            <?php foreach ($cartItems as $item): ?>
                            <div class="d-flex justify-content-between mb-3" style="font-size: 14px; font-weight: 600;">
                                <span style="color: var(--slate);"><?= htmlspecialchars($item['name']) ?> (x<?= $item['number_of_products'] ?>)</span>
                                <span style="color: var(--obsidian);">$<?= number_format($item['total_price'], 2) ?></span>
                            </div>
                            <?php endforeach; ?>
                            
                            <hr style="opacity: 0.1; margin: 25px 0;">
                            
                            <div class="d-flex justify-content-between mb-2">
                                <span style="font-weight: 600; color: var(--slate);">Subtotal</span>
                                <span style="font-weight: 800; color: var(--obsidian);">$<?= number_format($total_price, 2) ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-4">
                                <span style="font-weight: 600; color: var(--slate);">Sustainability Opt-in</span>
                                <span style="font-weight: 800; color: var(--primary);">$0.00</span>
                            </div>

                            <div class="d-flex justify-content-between mb-4" style="font-size: 28px; font-weight: 900; color: var(--obsidian);">
                                <span>Total</span>
                                <span>$<?= number_format($total_price, 2) ?></span>
                            </div>

                            <button type="submit" name="place_order" class="btn-3d w-100" style="justify-content: center; padding: 20px; font-size: 20px; letter-spacing: 1px;">
                                CONFIRM ACQUISITION
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <?php include './includes/footer.php'; ?>

</body>
</html>