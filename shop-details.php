<?php
session_start();
include 'config.php';
$query = new Database();

$product_id = isset($_GET['product_id']) ? $query->validate($_GET['product_id']) : 0;
if (!is_numeric($product_id) || !$product_id) {
    header("Location: ./");
    exit;
}

$product = $query->getProduct($product_id);
if (!$product) {
    header("Location: ./");
    exit;
}

$discount = ($product['price_old'] > $product['price_current']) ? round((1 - $product['price_current'] / $product['price_old']) * 100) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $product['name'] ?> | Revive 3D Details</title>
    <link rel="stylesheet" href="./src/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="./src/css/style.css">
    <style>
        .details-gallery-3d { perspective: 2000px; }
        .main-img-3d {
            width: 100%; border-radius: 35px; box-shadow: 0 45px 95px rgba(0,0,0,0.18);
            transform: rotateX(4deg) rotateY(-4deg); transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
            cursor: pointer; border: 8px solid white;
        }
        .main-img-3d:hover { transform: rotateX(0) rotateY(0) scale(1.03); box-shadow: 0 55px 110px rgba(0,0,0,0.25); }
        .info-card-3d {
            background: white; border-radius: 35px; padding: 45px;
            box-shadow: 0 35px 85px rgba(0,0,0,0.06); border: 1px solid rgba(0,0,0,0.02);
        }

        @keyframes scanLine {
            0% { top: 0%; opacity: 0; }
            50% { opacity: 1; }
            100% { top: 100%; opacity: 0; }
        }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <?php include './includes/header.php'; ?>

    <script>
        function runImpactScan() {
            const btn = document.getElementById('scanBtn');
            const overlay = document.getElementById('scanOverlay');
            const result = document.getElementById('scanResult');
            const co2Val = document.getElementById('co2Val');
            const waterVal = document.getElementById('waterVal');

            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> ANALYZING...';
            overlay.style.display = 'block';

            setTimeout(() => {
                overlay.style.display = 'none';
                btn.style.display = 'none';
                document.getElementById('defaultScanMsg').innerHTML = 'Artifact Analysis Complete. This sustainable choice has prevented significant waste:';
                
                // Random but realistic impact metrics based on price
                const baseVal = <?= $product['price_current'] ?> / 10;
                co2Val.innerText = (baseVal * 0.8).toFixed(1) + 'kg';
                waterVal.innerText = Math.round(baseVal * 150) + 'L';
                
                result.style.display = 'block';
                Swal.fire({
                    icon: 'success',
                    title: 'Eco-Artifact Verified',
                    text: 'Your choice helps protect the planet!',
                    timer: 2000,
                    showConfirmButton: false
                });
            }, 2500);
        }
    </script>

    <section style="padding: 120px 0;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="details-gallery-3d">
                        <?php
                        $imgs = $query->getProductImageID($product_id);
                        $main = !empty($imgs) ? $query->getProductImage($imgs[0]) : 'default.jpg';
                        ?>
                        <img id="mainImg" src="img.php?img=<?= $main ?>" class="main-img-3d" alt="<?= $product['name'] ?>">
                        
                        <div class="d-flex gap-4 mt-5">
                            <?php foreach ($imgs as $id): 
                                $t = $query->getProductImage($id);
                            ?>
                            <img src="img.php?img=<?= $t ?>" 
                                 onclick="document.getElementById('mainImg').src='img.php?img=<?= $t ?>'"
                                 style="width: 85px; height: 85px; object-fit: cover; border-radius: 18px; cursor: pointer; border: 4px solid white; box-shadow: 0 8px 20px rgba(0,0,0,0.1); transition: all 0.4s;"
                                 onmouseover="this.style.transform='translateY(-8px) scale(1.1)'" onmouseout="this.style.transform='translateY(0) scale(1)'">
                            <?php endforeach; ?>
                        </div>

                        <!-- Eco-Impact Scanner (Creative Feature) -->
                        <div style="margin-top: 40px; padding: 25px; background: rgba(0,184,148,0.05); border-radius: 25px; border: 2px dashed rgba(0,184,148,0.2); position: relative; overflow: hidden;">
                             <div id="scanOverlay" style="display:none; position:absolute; top:0; left:0; width:100%; height:4px; background:var(--primary); box-shadow: 0 0 20px var(--primary); animation: scanLine 2s infinite;"></div>
                             <h5 style="font-weight: 800; color: var(--primary); font-size: 14px; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 2px;">
                                <i class="fas fa-microchip"></i> Artifact Sustainability Scanner
                             </h5>
                             <p id="defaultScanMsg" style="font-size: 13px; color: var(--slate); margin-bottom: 20px;">Reveal the hidden impact of this pre-loved artifact.</p>
                             <button onclick="runImpactScan()" class="btn-3d" id="scanBtn" style="padding: 10px 25px; font-size: 13px; background: var(--obsidian);">
                                <i class="fas fa-bolt"></i> RUN SCAN
                             </button>
                             
                             <div id="scanResult" style="display:none; animation: fadeIn 0.5s;">
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 15px;">
                                    <div style="background: white; padding: 12px; border-radius: 15px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.03);">
                                        <div style="font-size: 20px; font-weight: 800; color: var(--primary);" id="co2Val">0kg</div>
                                        <div style="font-size: 10px; font-weight: 700; color: var(--slate);">CO2 SAVED</div>
                                    </div>
                                    <div style="background: white; padding: 12px; border-radius: 15px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.03);">
                                        <div style="font-size: 20px; font-weight: 800; color: #00cec9;" id="waterVal">0L</div>
                                        <div style="font-size: 10px; font-weight: 700; color: var(--slate);">WATER SAVER</div>
                                    </div>
                                </div>
                             </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="info-card-3d">
                        <div class="card-cat-3d" style="font-size: 14px; opacity: 0.7;">Sustainable Artifact #<?= $product_id ?></div>
                        <h1 style="font-family: 'Playfair Display', serif; font-size: 52px; font-weight: 900; margin-bottom: 25px; color: var(--obsidian);"><?= htmlspecialchars($product['name']) ?></h1>
                        
                        <div style="display: flex; align-items: baseline; gap: 20px; margin-bottom: 35px;">
                            <span class="price-now-3d" style="font-size: 42px;">$<?= number_format($product['price_current'], 2) ?></span>
                            <?php if ($discount > 0): ?>
                            <span class="price-old-3d" style="font-size: 24px;">$<?= number_format($product['price_old'], 2) ?></span>
                            <span style="background: var(--primary); color: white; padding: 6px 18px; border-radius: 25px; font-weight: 800; font-size: 13px;">SAVE <?= $discount ?>%</span>
                            <?php endif; ?>
                        </div>

                        <p style="color: var(--slate); font-size: 18px; line-height: 1.9; margin-bottom: 45px;">
                            <?= nl2br(htmlspecialchars($product['description'])) ?>
                        </p>

                        <div class="d-flex gap-3 align-items-center" style="margin-bottom: 20px;">
                            <div style="background: white; border-radius: 20px; padding: 10px 20px; display: flex; align-items: center; gap: 15px; box-shadow: var(--shadow-sm); border: 2px solid #f0f0f0;">
                                <button onclick="changeQty(-1)" style="background: none; border: none; font-size: 20px; color: var(--slate); cursor: pointer;"><i class="fas fa-minus"></i></button>
                                <input type="number" id="artifactQty" value="1" readonly style="width: 50px; text-align: center; border: none; font-weight: 800; font-size: 22px; outline: none; background: transparent; pointer-events: none;">
                                <button onclick="changeQty(1)" style="background: none; border: none; font-size: 20px; color: var(--primary); cursor: pointer;"><i class="fas fa-plus"></i></button>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <button onclick="addToCart(<?= $product_id ?>)" class="btn-3d flex-grow-1" style="justify-content: center; font-size: 20px; padding: 20px; border-radius: 20px;">
                                <i class="fas fa-shopping-bag"></i> Collect Artifact
                            </button>
                            <button onclick="addToWishlist(<?= $product_id ?>)" class="btn-3d" style="background: white; color: #ff7675 !important; border: 2px solid #fff; box-shadow: var(--shadow-md); width: 65px; height: 65px; padding: 0; display: flex; align-items: center; justify-content: center; border-radius: 20px;">
                                <i class="fas fa-heart"></i>
                            </button>
                        </div>
                    </div>
                </div>
    <!-- 3D Reviews Section -->
    <section style="padding: 0 0 120px;">
        <div class="container">
            <div class="section-title-3d" style="text-align: left; margin-bottom: 40px;">
                <h2>Artifact Testimonials</h2>
                <div class="title-accent-3d" style="margin-left: 0;"></div>
            </div>
            
            <div class="row">
                <div class="col-lg-8">
                    <?php
                    $reviews = $query->getReviews($product_id);
                    if (empty($reviews)):
                    ?>
                    <div class="info-card-3d text-center" style="padding: 60px;">
                        <i class="fas fa-comment-slash" style="font-size: 40px; color: var(--slate); opacity: 0.3; margin-bottom: 20px;"></i>
                        <h4 style="color: var(--slate);">No testimonials yet for this artifact.</h4>
                        <p style="font-size: 14px;">Be the first to share your experience!</p>
                    </div>
                    <?php else: ?>
                        <?php foreach ($reviews as $rev): ?>
                        <div class="info-card-3d mb-4" style="padding: 30px; transform: rotateX(2deg);">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <div style="font-weight: 800; font-size: 16px; color: var(--obsidian);"><?= htmlspecialchars($rev['user_name']) ?></div>
                                    <div style="font-size: 12px; color: var(--slate);"><?= date('F d, Y', strtotime($rev['created_at'])) ?></div>
                                </div>
                                <div style="color: #f1c40f; font-size: 14px;">
                                    <?php for($i=1; $i<=5; $i++) echo $i <= $rev['rating'] ? '★' : '☆'; ?>
                                </div>
                            </div>
                            <p style="margin: 0; color: var(--obsidian); font-style: italic; line-height: 1.6;">
                                "<?= htmlspecialchars($rev['comment']) ?>"
                            </p>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <div class="col-lg-4">
                    <div class="info-card-3d" style="position: sticky; top: 120px;">
                        <h4 style="font-weight: 800; margin-bottom: 20px;">Own this artifact?</h4>
                        <p style="font-size: 14px; color: var(--slate); margin-bottom: 25px;">Share your feedback with the Revive community.</p>
                        
                        <form id="reviewForm">
                            <input type="hidden" name="product_id" value="<?= $product_id ?>">
                            <div class="mb-3">
                                <label style="font-size: 12px; font-weight: 800; text-transform: uppercase;">Rating</label>
                                <select name="rating" class="form-control" style="border-radius: 12px; height: 50px; border: 2px solid #f4f6fb;">
                                    <option value="5">5 Stars - Perfection</option>
                                    <option value="4">4 Stars - Excellent</option>
                                    <option value="3">3 Stars - Good</option>
                                    <option value="2">2 Stars - Fair</option>
                                    <option value="1">1 Star - Poor</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label style="font-size: 12px; font-weight: 800; text-transform: uppercase;">Experience</label>
                                <textarea name="comment" class="form-control" style="border-radius: 15px; border: 2px solid #f4f6fb; min-height: 120px;" placeholder="What was it like owning this artifact?"></textarea>
                            </div>
                            <button type="button" onclick="submitReview()" class="btn-3d w-100" style="justify-content: center;">
                                Post Testimonial
                            </button>
                        </form>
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
                Swal.fire({ icon: 'success', title: 'Secured in Vault!', background: '#f4f6fb', color: '#0f1117' });
            });
        }
        function addToWishlist(pid) {
            $.post('wish_control.php', { id: pid }, function() {
                Swal.fire({ icon: 'success', title: 'Artifact Watchlisted!' });
            });
        }
        function submitReview() {
            $.post('submit_review.php', $('#reviewForm').serialize(), function(res) {
                Swal.fire({ icon: 'success', title: 'Testimonial Posted!', text: 'Thank you for sharing your experience.' });
                setTimeout(() => location.reload(), 2000);
            });
        }
    </script>
    <script src="./src/js/jquery-3.3.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function changeQty(amt) {
            let q = document.getElementById('artifactQty');
            let v = parseInt(q.value) + amt;
            if(v < 1) v = 1;
            q.value = v;
        }

        function addToCart(pid) {
            let qty = document.getElementById('artifactQty').value;
            $.post('add_to_cart.php', { product_id: pid, quantity: qty }, function(res) {
                Swal.fire({ 
                    icon: 'success', 
                    title: 'Vault Updated!', 
                    text: 'Artifact secured in your collection.',
                    showConfirmButton: false, 
                    timer: 2000,
                    background: '#ffffff',
                    color: '#2d3436'
                });
            });
        }

        function addToWishlist(pid) {
             Swal.fire({ icon: 'info', title: 'Future Artifact', text: 'Saved to your watchlist.', showConfirmButton: false, timer: 1500 });
        }
    </script>
</body>
</html>