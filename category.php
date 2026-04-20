<?php include 'check.php';

$category_id = isset($_GET['category']) ? $query->validate($_GET['category']) : 0;
if (!is_numeric($category_id) || !$category_id) {
    header("Location: ./");
    exit;
}

$cat_res = $query->select('categories', 'category_name', "where id = '$category_id'");
if (empty($cat_res)) {
    header("Location: ./");
    exit;
}
$name = $cat_res[0]['category_name'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="./favicon.ico">
    <title><?php echo $name; ?> | Revive</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./src/css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="./src/css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="./src/css/style.css" type="text/css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        .category-hero {
            background: linear-gradient(135deg, #00b894 0%, #00cec9 100%);
            padding: 80px 0;
            color: white;
            text-align: center;
            border-radius: 0 0 50px 50px;
            margin-bottom: 60px;
            box-shadow: 0 15px 30px rgba(0,184,148,0.15);
        }
        .category-hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 54px;
            font-weight: 700;
            margin: 0;
        }
        .product-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid #f0f0f0;
            margin-bottom: 30px;
        }
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }
        .card-img-wrapper {
            height: 280px;
            overflow: hidden;
            position: relative;
        }
        .card-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .product-card:hover .card-img-wrapper img {
            transform: scale(1.1);
        }
        .price-tag {
            color: #00b894;
            font-weight: 800;
            font-size: 20px;
        }
        .price-old {
            color: #b2b2b2;
            text-decoration: line-through;
            font-size: 14px;
            margin-right: 8px;
        }
    </style>
</head>

<body class="bg-light">

    <?php include './includes/header.php'; ?>

    <section class="category-hero">
        <div class="container">
            <small class="text-uppercase font-weight-bold" style="letter-spacing: 3px; opacity: 0.8;">Browsing Category</small>
            <h1><?php echo $name; ?></h1>
        </div>
    </section>

    <section class="pb-5">
        <div class="container">
            <div class="row">
                <?php
                $products = $query->select('products', '*', "WHERE category_id = '$category_id' ORDER BY added_to_site DESC");
                if (empty($products)): ?>
                    <div class="col-12 text-center py-5">
                        <div class="mb-4 text-muted"><i class="fas fa-box-open fa-4x"></i></div>
                        <h3>No products found in this category yet.</h3>
                        <a href="products.php" class="btn btn-primary mt-4 px-5 py-3 rounded-pill">Explore Others</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($products as $product):
                        $p_id = $product['id'];
                        $img_res = $query->select('product_images', 'image_url', "where product_id = '$p_id' LIMIT 1");
                        $image = !empty($img_res) ? $img_res[0]['image_url'] : 'default.jpg';
                    ?>
                    <div class="col-lg-3 col-md-6">
                        <div class="product-card shadow-sm">
                            <div class="card-img-wrapper cursor-pointer" onclick="openDetails(<?php echo $p_id; ?>)">
                                <img src="img.php?img=<?php echo $image; ?>" alt="">
                            </div>
                            <div class="p-4 text-center">
                                <h5 class="font-weight-bold text-dark mb-2"><?php echo $product['name']; ?></h5>
                                <div class="mb-3">
                                    <span class="price-old">$<?php echo number_format($product['price_old'], 2); ?></span>
                                    <span class="price-tag">$<?php echo number_format($product['price_current'], 2); ?></span>
                                </div>
                                <div class="btn-group w-100">
                                    <button class="btn btn-outline-primary rounded-pill mr-2" onclick="addToWishlist(<?php echo $p_id; ?>)"><i class="far fa-heart"></i></button>
                                    <button class="btn btn-primary rounded-pill flex-grow-1 font-weight-bold" onclick="addToCart(<?php echo $p_id; ?>)">ADD TO CART</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php include './includes/footer.php'; ?>

    <script src="./src/js/jquery-3.3.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function openDetails(id) { window.location.href = 'shop-details.php?product_id=' + id; }
        function addToCart(id) {
            $.get('add_to_cart.php?product_id=' + id, function() {
                Swal.fire({ icon: 'success', title: 'Added to Cart', showConfirmButton: false, timer: 1500 }).then(() => location.reload());
            });
        }
        function addToWishlist(id) {
            $.get('add_to_wishlist.php?product_id=' + id, function() {
                Swal.fire({ icon: 'success', title: 'Added to Wishlist', showConfirmButton: false, timer: 1500 });
            });
        }
    </script>
</body>
</html>