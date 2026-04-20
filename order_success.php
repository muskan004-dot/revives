<?php
include 'check.php';

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
$user_id = $_SESSION['id'] ?? 0;

if (!$user_id) { header("Location: ./login/"); exit; }

$order = $query->executeQuery("SELECT * FROM orders WHERE id = $order_id AND user_id = $user_id")->fetch_assoc();

if (!$order) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Your order has been confirmed on Revive. Thank you for making a sustainable choice!">
    <link rel="icon" href="./favicon.ico">
    <title>Order Confirmed! | Revive</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./src/css/bootstrap.min.css">
    <link rel="stylesheet" href="./src/css/font-awesome.min.css">
    <link rel="stylesheet" href="./src/css/style.css">
</head>
<body>

    <?php include './includes/header.php'; ?>

    <div class="success-section" id="successSection">
        <!-- Confetti Canvas -->
        <canvas id="confettiCanvas" style="position: fixed; inset: 0; pointer-events: none; z-index: 9999;"></canvas>

        <div class="success-card-premium">
            <!-- Animated Check Icon -->
            <div class="success-icon-ring" id="successIcon">
                <i class="fas fa-check"></i>
            </div>

            <!-- Order Badge -->
            <div class="order-badge">
                <i class="fas fa-receipt" style="color: #00b894; margin-right: 8px;"></i>
                ORDER #<?= str_pad($order_id, 6, '0', STR_PAD_LEFT) ?>
            </div>

            <h2>Order Confirmed! 🎉</h2>

            <p class="sub-msg">
                Thank you for choosing sustainability. Your order is confirmed and our team is preparing it with care!
            </p>

            <!-- Eco Pill -->
            <div class="eco-pill">
                <i class="fas fa-leaf"></i>
                <span>You've saved approximately <strong>15kg of CO₂</strong> today! 🌱</span>
            </div>

            <!-- Order Details -->
            <div class="order-summary-mini">
                <div class="row-item">
                    <span style="color: #8892a4; font-size: 14px;">Amount Paid</span>
                    <span style="font-weight: 800; font-size: 18px; color: #00b894;">
                        $<?= number_format($order['total_price'], 2) ?>
                    </span>
                </div>
                <div class="row-item">
                    <span style="color: #8892a4; font-size: 14px;">Payment Status</span>
                    <span style="color: #51cf66; font-weight: 700; font-size: 14px;">
                        <i class="fas fa-check-circle mr-1"></i> CONFIRMED
                    </span>
                </div>
                <div class="row-item">
                    <span style="color: #8892a4; font-size: 14px;">Delivery</span>
                    <span style="font-weight: 700; font-size: 14px; color: #0f1117;">
                        <i class="fas fa-truck mr-1" style="color: #00b894;"></i> 3–5 Business Days
                    </span>
                </div>
                <div class="row-item">
                    <span style="color: #8892a4; font-size: 14px;">Order Date</span>
                    <span style="font-weight: 600; font-size: 14px; color: #0f1117;">
                        <?= date('M d, Y') ?>
                    </span>
                </div>
            </div>

            <!-- CTA Buttons -->
            <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;">
                <a href="index.php" class="primary-btn" id="continueShoppingBtn">
                    <i class="fas fa-store"></i> Continue Shopping
                </a>
                <a href="products.php" style="display: inline-flex; align-items: center; gap: 8px; padding: 14px 30px; border-radius: 999px; border: 2px solid #eef0f5; font-weight: 700; color: #0f1117; transition: all 0.3s;" id="browseMoreBtn">
                    <i class="fas fa-search" style="color: #00b894;"></i> Browse More
                </a>
            </div>

            <!-- Support Link -->
            <div style="margin-top: 24px;">
                <small style="color: #8892a4;">
                    Need help?
                    <a href="mailto:support@revive.market" style="color: #00b894; font-weight: 700;">Contact Support →</a>
                </small>
            </div>
        </div>
    </div>

    <?php include './includes/footer.php'; ?>

    <script src="./src/js/jquery-3.3.1.min.js"></script>
    <script src="./src/js/bootstrap.min.js"></script>

    <script>
        // ========= CONFETTI ANIMATION =========
        const canvas = document.getElementById('confettiCanvas');
        const ctx = canvas.getContext('2d');
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;

        const colors = ['#00b894', '#00cec9', '#6c5ce7', '#f9c74f', '#ff7675', '#55efc4'];
        const particles = [];

        for (let i = 0; i < 120; i++) {
            particles.push({
                x: Math.random() * canvas.width,
                y: Math.random() * canvas.height - canvas.height,
                r: Math.random() * 8 + 4,
                color: colors[Math.floor(Math.random() * colors.length)],
                tilt: Math.random() * 10 - 10,
                tiltAngleIncrement: Math.random() * 0.07 + 0.05,
                tiltAngle: 0,
                speed: Math.random() * 3 + 2,
                opacity: 1
            });
        }

        let animFrames = 0;

        function drawConfetti() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            particles.forEach(p => {
                ctx.save();
                ctx.beginPath();
                ctx.lineWidth = p.r / 2;
                ctx.strokeStyle = p.color;
                ctx.globalAlpha = p.opacity;
                ctx.moveTo(p.x + p.tilt + p.r / 4, p.y);
                ctx.lineTo(p.x + p.tilt, p.y + p.tilt + p.r / 4);
                ctx.stroke();
                ctx.restore();

                p.tiltAngle += p.tiltAngleIncrement;
                p.y += p.speed;
                p.tilt = Math.sin(p.tiltAngle) * 12;

                if (p.y > canvas.height) {
                    p.y = -10;
                    p.x = Math.random() * canvas.width;
                }
            });

            animFrames++;
            if (animFrames < 180) {
                requestAnimationFrame(drawConfetti);
            } else {
                // Fade out
                let alpha = 1;
                const fade = setInterval(() => {
                    ctx.globalAlpha = alpha;
                    alpha -= 0.05;
                    if (alpha <= 0) {
                        clearInterval(fade);
                        ctx.clearRect(0, 0, canvas.width, canvas.height);
                    }
                }, 50);
            }
        }

        // Launch confetti after card animation
        setTimeout(drawConfetti, 600);

        // Resize canvas
        window.addEventListener('resize', () => {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        });

        // Button hover effects
        document.getElementById('browseMoreBtn').addEventListener('mouseover', function() {
            this.style.background = '#f8f9fb';
        });
        document.getElementById('browseMoreBtn').addEventListener('mouseout', function() {
            this.style.background = '';
        });
    </script>
</body>
</html>
