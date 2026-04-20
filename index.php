<?php include 'check.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Revive - The premium sustainable marketplace. Buy and sell second-hand electronics, fashion, gadgets and more.">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" href="./favicon.ico">
    <title>Revive | Premium Sustainable Marketplace</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./src/css/bootstrap.min.css">
    <link rel="stylesheet" href="./src/css/font-awesome.min.css">
    <link rel="stylesheet" href="./src/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>

<body>

    <?php include './includes/header.php'; ?>

    <!-- ==================== HERO SECTION ==================== -->
    <section class="hero-banner">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 animate-up">
                    <div class="hero__text">
                        <div class="eyebrow">🌿 Rethink. Reuse. Revive.</div>
                        <h1>
                            Trade Smart,<br>
                            <span class="highlight">Save the Planet.</span>
                        </h1>
                        <p>Join thousands of conscious shoppers buying and selling second-hand goods. Every trade makes a real difference for our planet.</p>
                        <div class="d-flex flex-wrap" style="gap: 14px; margin-bottom: 50px;">
                            <a href="products.php" class="primary-btn" id="heroExploreBtn">
                                <i class="fas fa-store"></i> Explore Shop
                            </a>
                            <a href="./signup/" class="primary-btn" id="heroSellBtn" style="background: linear-gradient(135deg,#2d3436,#1a1d27); box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
                                <i class="fas fa-plus-circle"></i> Start Selling
                            </a>
                        </div>
                        <div class="hero-stats">
                            <div class="hero-stat">
                                <span class="num">10k+</span>
                                <small>Happy Users</small>
                            </div>
                            <div class="hero-stat">
                                <span class="num">50k+</span>
                                <small>Items Listed</small>
                            </div>
                            <div class="hero-stat">
                                <span class="num">98%</span>
                                <small>Satisfaction</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block animate-up animate-delay-2">
                    <div class="hero-glass-card">
                        <div class="icon-orb">
                            <i class="fas fa-recycle"></i>
                        </div>
                        <h3 style="font-family: 'Playfair Display', serif; font-size: 26px; margin-bottom: 12px; color: #0f1117;">The Sustainable Choice</h3>
                        <p style="color: #8892a4; margin-bottom: 28px; font-size: 15px;">Every trade on Revive reduces e-waste and carbon footprint. Smart for you, better for the world.</p>
                        <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
                            <div style="background: rgba(0,184,148,0.08); border: 1px solid rgba(0,184,148,0.20); border-radius: 20px; padding: 16px 24px; text-align: center; flex: 1; min-width: 110px;">
                                <div style="font-size: 26px; font-weight: 800; color: #00b894; font-family: 'Playfair Display', serif;">15kg</div>
                                <div style="font-size: 12px; color: #8892a4; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">CO2 Saved/Order</div>
                            </div>
                            <div style="background: rgba(108,92,231,0.06); border: 1px solid rgba(108,92,231,0.15); border-radius: 20px; padding: 16px 24px; text-align: center; flex: 1; min-width: 110px;">
                                <div style="font-size: 26px; font-weight: 800; color: #6c5ce7; font-family: 'Playfair Display', serif;">70%</div>
                                <div style="font-size: 12px; color: #8892a4; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">Avg. Savings</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== WHY REVIVE ==================== -->
    <section style="padding: 80px 0; background: white;">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-6 text-center">
                    <div class="section-heading" style="margin-bottom: 0;">
                        <span class="pre-title">Why Revive?</span>
                        <h2>The smarter way to shop</h2>
                        <div class="underline-accent mx-auto"></div>
                    </div>
                </div>
            </div>
            <div class="row" style="row-gap: 28px;">
                <?php
                $features = [
                    ['icon' => 'fas fa-shield-alt',    'color' => '#00b894', 'title' => 'Verified Sellers',     'desc' => 'All sellers are verified for safety and quality. Shop with confidence every time.'],
                    ['icon' => 'fas fa-truck',          'color' => '#6c5ce7', 'title' => 'Free Shipping',        'desc' => 'Enjoy free shipping on every order. No hidden fees, ever.'],
                    ['icon' => 'fas fa-undo',           'color' => '#e17055', 'title' => 'Easy Returns',         'desc' => '30-day hassle-free return policy on all eligible items.'],
                    ['icon' => 'fas fa-leaf',           'color' => '#00cec9', 'title' => 'Eco Impact',           'desc' => 'Track your personal environmental impact with every purchase.'],
                ];
                foreach ($features as $f): ?>
                <div class="col-lg-3 col-md-6">
                    <div style="padding: 32px 28px; border-radius: 24px; background: white; border: 1.5px solid #eef0f5; text-align: center; height: 100%; transition: all 0.35s ease; box-shadow: 0 4px 20px rgba(0,0,0,0.04);" class="feature-box">
                        <div style="width: 64px; height: 64px; border-radius: 50%; background: <?php echo $f['color']; ?>18; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                            <i class="<?php echo $f['icon']; ?>" style="font-size: 26px; color: <?php echo $f['color']; ?>;"></i>
                        </div>
                        <h5 style="font-weight: 800; font-size: 18px; color: #0f1117; margin-bottom: 10px;"><?php echo $f['title']; ?></h5>
                        <p style="font-size: 14px; color: #8892a4; line-height: 1.7; margin: 0;"><?php echo $f['desc']; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ==================== PRODUCTS BY CATEGORY ==================== -->
    <section style="padding: 80px 0; background: #f4f6fb;">
        <div class="container">
            <?php
            $categories = $query->select('categories', '*', 'LIMIT 6');
            foreach ($categories as $category): ?>

            <div style="margin-bottom: 70px;">
                <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap" style="gap: 12px;">
                    <div>
                        <div class="section-heading" style="margin-bottom: 0;">
                            <span class="pre-title"><?php echo $category['category_name']; ?></span>
                            <h2><?php echo $category['category_name']; ?></h2>
                            <div class="underline-accent"></div>
                        </div>
                    </div>
                    <a href="category.php?category=<?php echo $category['id']; ?>" class="d-flex align-items-center" style="font-weight: 700; color: #00b894; font-size: 15px; gap: 6px; white-space: nowrap; border: 1.5px solid rgba(0,184,148,0.25); padding: 10px 22px; border-radius: 30px; transition: all 0.3s;">
                        View All <i class="fas fa-arrow-right" style="font-size: 13px;"></i>
                    </a>
                </div>

                <div class="row" style="row-gap: 24px;">
                    <?php
                    $products = $query->select('products', '*', 'WHERE category_id = ' . $category['id'] . ' LIMIT 4');
                    foreach ($products as $product):
                        $product_id = $product['id'];
                        $image_data = $query->select('product_images', 'image_url', "where product_id = '$product_id' LIMIT 1");
                        $image = !empty($image_data) ? $image_data[0]['image_url'] : 'default.jpg';
                        $discount = ($product['price_old'] > 0 && $product['price_old'] > $product['price_current'])
                            ? round((1 - $product['price_current'] / $product['price_old']) * 100) : 0;
                    ?>
                    <div class="col-lg-3 col-md-6">
                        <div class="product-card-premium" id="product-home-<?php echo $product_id; ?>">
                            <div class="card-image">
                                <?php if ($discount > 0): ?>
                                <div class="card-badge">-<?php echo $discount; ?>% OFF</div>
                                <?php endif; ?>
                                <img src="img.php?img=<?php echo $image; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" loading="lazy">
                                <div class="card-overlay">
                                    <button onclick="addToWishlist(<?php echo $product_id; ?>)" title="Wishlist"><i class="fas fa-heart"></i></button>
                                    <button onclick="openProductDetails(<?php echo $product_id; ?>)" title="Quick View"><i class="fas fa-eye"></i></button>
                                    <button onclick="addToCart(<?php echo $product_id; ?>)" title="Add to Cart"><i class="fas fa-cart-plus"></i></button>
                                </div>
                            </div>
                            <div class="card-body-p">
                                <div class="card-category"><?php echo $category['category_name']; ?></div>
                                <div class="card-name"><?php echo htmlspecialchars($product['name']); ?></div>
                                <div class="card-prices">
                                    <span class="price-now">$<?php echo number_format($product['price_current'], 2); ?></span>
                                    <?php if ($product['price_old'] > $product['price_current']): ?>
                                    <span class="price-was">$<?php echo number_format($product['price_old'], 2); ?></span>
                                    <?php if ($discount > 0): ?>
                                    <span class="price-save">Save <?php echo $discount; ?>%</span>
                                    <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                                <button class="btn-add-cart" onclick="addToCart(<?php echo $product_id; ?>)">
                                    <i class="fas fa-cart-plus mr-2"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php endforeach; ?>
        </div>
    </section>

    <!-- ==================== ECO BANNER ==================== -->
    <section style="padding: 80px 0; background: linear-gradient(135deg, #0f1117 0%, #1a1d27 100%); position: relative; overflow: hidden;">
        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%,-50%); width: 700px; height: 300px; background: radial-gradient(ellipse, rgba(0,184,148,0.12) 0%, transparent 70%); pointer-events: none;"></div>
        <div class="container" style="position: relative; z-index: 1;">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <span style="font-size: 12px; font-weight: 800; color: #00b894; letter-spacing: 3px; text-transform: uppercase; background: rgba(0,184,148,0.10); padding: 5px 14px; border-radius: 999px; border: 1px solid rgba(0,184,148,0.20); display: inline-block; margin-bottom: 20px;">
                        🌱 Eco Impact
                    </span>
                    <h2 style="font-family: 'Playfair Display', serif; font-size: 40px; font-weight: 800; color: white; margin-bottom: 18px; line-height: 1.2;">Together, we've already saved <span style="color: #00b894;">750,000 kg</span> of CO2</h2>
                    <p style="color: rgba(255,255,255,0.55); font-size: 17px; line-height: 1.8; margin-bottom: 32px; max-width: 520px;">
                        By choosing second-hand, you're not just saving money — you're actively reducing waste and fighting climate change. Every item bought on Revive makes a difference.
                    </p>
                    <a href="products.php" class="primary-btn" id="ecoShopBtn">
                        <i class="fas fa-leaf"></i> Shop & Make an Impact
                    </a>
                </div>
                <div class="col-lg-5 d-none d-lg-block">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <?php
                        $eco_stats = [
                            ['num' => '750k', 'unit' => 'kg CO2 Saved',       'color' => '#00b894'],
                            ['num' => '50k+', 'unit' => 'Items Revived',       'color' => '#00cec9'],
                            ['num' => '10k+', 'unit' => 'Happy Members',       'color' => '#6c5ce7'],
                            ['num' => '30+',  'unit' => 'Countries Reached',   'color' => '#f9c74f'],
                        ];
                        foreach ($eco_stats as $s): ?>
                        <div style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); border-radius: 20px; padding: 24px; text-align: center;">
                            <div style="font-family: 'Playfair Display', serif; font-size: 32px; font-weight: 800; color: <?php echo $s['color']; ?>; margin-bottom: 6px;"><?php echo $s['num']; ?></div>
                            <div style="font-size: 12px; color: rgba(255,255,255,0.45); font-weight: 600; text-transform: uppercase; letter-spacing: 1px;"><?php echo $s['unit']; ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== ALL CATEGORIES GRID ==================== -->
    <section style="padding: 80px 0; background: white;">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-7 text-center">
                    <div class="section-heading" style="margin-bottom: 0;">
                        <span class="pre-title">Browse by Category</span>
                        <h2>Everything You Need, Second-Hand</h2>
                        <div class="underline-accent mx-auto"></div>
                        <p style="margin-top: 14px;">From vinyl records to cameras, gaming consoles to vintage fashion — discover it all on Revive.</p>
                    </div>
                </div>
            </div>

            <?php
            $cat_icons = [
                1  => ['icon' => 'fas fa-mobile-alt',       'color' => '#6c5ce7', 'bg' => '#f0edff'],
                2  => ['icon' => 'fas fa-tablet-alt',        'color' => '#0984e3', 'bg' => '#e8f4fd'],
                3  => ['icon' => 'fas fa-laptop',            'color' => '#00b894', 'bg' => '#e0f7f2'],
                4  => ['icon' => 'fas fa-tv',                'color' => '#e17055', 'bg' => '#fff0ec'],
                5  => ['icon' => 'fas fa-headphones-alt',   'color' => '#fdcb6e', 'bg' => '#fff9e6'],
                6  => ['icon' => 'fas fa-compact-disc',     'color' => '#00cec9', 'bg' => '#e0fafa'],
                7  => ['icon' => 'fas fa-record-vinyl',     'color' => '#d63031', 'bg' => '#ffe8e8'],
                8  => ['icon' => 'fas fa-tshirt',           'color' => '#e84393', 'bg' => '#fde8f3'],
                9  => ['icon' => 'fas fa-book-open',        'color' => '#6c5ce7', 'bg' => '#f0edff'],
                10 => ['icon' => 'fas fa-star',             'color' => '#f9c74f', 'bg' => '#fff9e6'],
                11 => ['icon' => 'fas fa-gamepad',          'color' => '#00b894', 'bg' => '#e0f7f2'],
                12 => ['icon' => 'fas fa-camera-retro',    'color' => '#0984e3', 'bg' => '#e8f4fd'],
                13 => ['icon' => 'fas fa-futbol',           'color' => '#e17055', 'bg' => '#fff0ec'],
                14 => ['icon' => 'fas fa-home',             'color' => '#00cec9', 'bg' => '#e0fafa'],
                15 => ['icon' => 'fas fa-guitar',           'color' => '#d63031', 'bg' => '#ffe8e8'],
                16 => ['icon' => 'fas fa-puzzle-piece',    'color' => '#e84393', 'bg' => '#fde8f3'],
            ];
            $all_categories = $query->select('categories', '*');
            ?>

            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 16px;">
                <?php foreach ($all_categories as $cat):
                    $ic = $cat_icons[$cat['id']] ?? ['icon' => 'fas fa-tag', 'color' => '#00b894', 'bg' => '#e0f7f2'];
                    $count = count($query->select('products', 'id', 'WHERE category_id = '.$cat['id']));
                ?>
                <a href="category.php?category=<?= $cat['id'] ?>" style="
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                    gap: 12px;
                    padding: 28px 16px;
                    background: white;
                    border-radius: 20px;
                    border: 1.5px solid #eef0f5;
                    text-decoration: none;
                    transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
                    text-align: center;
                    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
                " class="cat-tile" id="cat-tile-<?= $cat['id'] ?>">
                    <div style="
                        width: 58px; height: 58px;
                        border-radius: 50%;
                        background: <?= $ic['bg'] ?>;
                        display: flex; align-items: center; justify-content: center;
                        font-size: 24px;
                        color: <?= $ic['color'] ?>;
                        transition: all 0.35s ease;
                    " class="cat-icon-wrap">
                        <i class="<?= $ic['icon'] ?>"></i>
                    </div>
                    <div>
                        <div style="font-weight: 700; font-size: 13px; color: #0f1117; line-height: 1.3; margin-bottom: 3px;"><?= htmlspecialchars($cat['category_name']) ?></div>
                        <div style="font-size: 11px; color: #8892a4; font-weight: 600;"><?= $count ?> items</div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>

            <div class="text-center mt-5">
                <a href="products.php" class="primary-btn" id="allProductsBtn" style="display: inline-flex;">
                    <i class="fas fa-store"></i> Browse All Products
                </a>
            </div>
        </div>
    </section>

    <style>
        .cat-tile:hover {
            transform: translateY(-8px) !important;
            box-shadow: 0 20px 50px rgba(0,0,0,0.10) !important;
            border-color: rgba(0,184,148,0.25) !important;
        }
        .cat-tile:hover .cat-icon-wrap {
            transform: scale(1.15) rotate(5deg);
        }
    </style>

    <?php include './includes/footer.php'; ?>

    <script src="./src/js/jquery-3.3.1.min.js"></script>
    <script src="./src/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        .feature-box:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.09) !important;
            border-color: rgba(0,184,148,0.25) !important;
        }
    </style>

    <script>
        function addToCart(productId) {
            $.get('add_to_cart.php?product_id=' + productId, function() {
                Swal.fire({
                    icon: 'success',
                    title: '🛒 Added to Cart!',
                    text: 'Great choice! Ready when you are.',
                    showConfirmButton: false,
                    timer: 1600,
                    toast: true,
                    position: 'top-end',
                    customClass: { popup: 'swal-toast-custom' }
                }).then(() => location.reload());
            });
        }

        function addToWishlist(productId) {
            $.get('add_to_wishlist.php?product_id=' + productId, function() {
                Swal.fire({
                    icon: 'success',
                    title: '❤️ Saved to Wishlist!',
                    showConfirmButton: false,
                    timer: 1400,
                    toast: true,
                    position: 'top-end'
                });
            });
        }

        function openProductDetails(productId) {
            window.location.href = 'shop-details.php?product_id=' + productId;
        }

        // Intersection Observer for scroll animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-up');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15 });

        document.querySelectorAll('.product-card-premium, .feature-box').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'all 0.6s ease';
            observer.observe(el);
        });

        document.querySelectorAll('.product-card-premium.animate-up, .feature-box.animate-up').forEach(el => {
            el.style.opacity = '1';
            el.style.transform = 'translateY(0)';
        });
    </script>

</body>
</html>