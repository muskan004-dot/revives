<?php
$currentPage = basename($_SERVER['PHP_SELF']);
if (!isset($query)) {
    include_once __DIR__ . '/../config.php';
    $query = new Database();
}
$cartItems = $query->getCartItems($_SESSION['id'] ?? 0);
$total_price = array_reduce($cartItems, function ($total, $item) {
    return $total + ($item['total_price'] ?? 0);
}, 0);

function countTable($table)
{
    global $query;
    $userId = $_SESSION['id'] ?? 0;
    $result = $query->executeQuery("SELECT COUNT(*) AS total_elements FROM $table WHERE user_id = $userId");
    $row = $result->fetch_assoc();
    return $row['total_elements'] ?? 0;
}
?>

<!-- Mobile Menu Overlay -->
<div class="mobile-overlay" id="mobileOverlay" onclick="closeMobileMenu()"></div>
<div class="mobile-menu-drawer" id="mobileDrawer">
    <div class="mobile-drawer-header">
        <a href="./" class="mobile-logo">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
                <path d="M12 2L15 5C17.5 7.5 19 11 19 14.5C19 18.1 16.1 21 12.5 21H11.5C7.9 21 5 18.1 5 14.5C5 11 6.5 7.5 9 5L12 2Z" fill="#00b894"/>
                <path d="M12 21V11" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            <span>REVIVE</span>
        </a>
        <button class="mobile-close-btn" onclick="closeMobileMenu()">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <nav class="mobile-nav">
        <a href="./" class="<?php echo ($currentPage == 'index.php') ? 'active' : ''; ?>">
            <i class="fas fa-home"></i> Home
        </a>
        <a href="./products.php" class="<?php echo ($currentPage == 'products.php') ? 'active' : ''; ?>">
            <i class="fas fa-store"></i> Shop
        </a>
        <a href="./heart.php" class="<?php echo ($currentPage == 'heart.php') ? 'active' : ''; ?>">
            <i class="fas fa-heart"></i> Wishlist
            <span class="nav-count"><?php echo countTable('wishes'); ?></span>
        </a>
        <a href="./shoping-cart.php" class="<?php echo ($currentPage == 'shoping-cart.php') ? 'active' : ''; ?>">
            <i class="fas fa-shopping-bag"></i> Cart
            <span class="nav-count"><?php echo countTable('cart'); ?></span>
        </a>
        <div class="mobile-nav-divider"></div>
        <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin']): ?>
            <a href="#" onclick="logout(); return false;" class="text-danger">
                <i class="fas fa-sign-out-alt"></i> Sign Out
            </a>
        <?php else: ?>
            <a href="./login/">
                <i class="fas fa-user"></i> Login
            </a>
            <a href="./signup/" class="mobile-signup-btn">
                <i class="fas fa-user-plus"></i> Sign Up Free
            </a>
        <?php endif; ?>
    </nav>
</div>

<!-- Main Header -->
<header class="header" id="mainHeader">
    <div class="container-fluid px-lg-5">
        <div class="row align-items-center">
            <!-- Logo -->
            <div class="col-lg-3 col-6">
                <div class="header__logo">
                    <a href="./">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                            <path d="M12 2L15 5C17.5 7.5 19 11 19 14.5C19 18.1 16.1 21 12.5 21H11.5C7.9 21 5 18.1 5 14.5C5 11 6.5 7.5 9 5L12 2Z" fill="#00b894"/>
                            <path d="M12 21V11" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                        <span>REVIVE</span>
                    </a>
                </div>
            </div>

            <!-- Desktop Nav -->
            <div class="col-lg-6 d-none d-lg-block">
                <nav class="header__menu">
                    <ul class="d-flex justify-content-center" style="margin:0;">
                        <li class="<?php echo ($currentPage == 'index.php') ? 'active' : ''; ?>">
                            <a href="./">Home</a>
                        </li>
                        <li class="<?php echo ($currentPage == 'products.php') ? 'active' : ''; ?>">
                            <a href="./products.php">Shop</a>
                        </li>
                        <li class="<?php echo ($currentPage == 'orders.php') ? 'active' : ''; ?>">
                            <a href="./orders.php">Orders</a>
                        </li>
                        <li class="<?php echo ($currentPage == 'heart.php') ? 'active' : ''; ?>">
                            <a href="./heart.php">Wishlist</a>
                        </li>
                    </ul>
                </nav>
            </div>

            <!-- Right Actions -->
            <div class="col-lg-3 col-6">
                <div class="d-flex align-items-center justify-content-end" style="gap: 8px;">
                    <!-- Auth -->
                    <div class="header__auth d-none d-md-block">
                        <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin']): ?>
                            <a href="#" onclick="logout(); return false;">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        <?php else: ?>
                            <a href="./login/">
                                <i class="fas fa-user"></i> Login
                            </a>
                        <?php endif; ?>
                    </div>

                    <!-- Icons -->
                    <ul class="header__icons d-none d-md-flex">
                        <li>
                            <a href="./heart.php" title="Wishlist">
                                <i class="fas fa-heart"></i>
                                <span><?php echo countTable('wishes'); ?></span>
                            </a>
                        </li>
                        <li>
                            <a href="./shoping-cart.php" title="Shopping Cart">
                                <i class="fas fa-shopping-bag"></i>
                                <span><?php echo countTable('cart'); ?></span>
                            </a>
                        </li>
                    </ul>

                    <!-- Mobile Toggle -->
                    <button class="humberger__open d-lg-none" onclick="openMobileMenu()" id="menuToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Discovery Bar -->
<div class="discovery-bar">
    <div class="container-fluid px-lg-5">
        <div class="row align-items-center">
            <div class="col-lg-3 col-md-4 mb-2 mb-md-0">
                <div class="category-dropdown dropdown">
                    <button class="btn dropdown-toggle" type="button" id="catBtn" data-toggle="dropdown">
                        <i class="fas fa-th-large mr-2"></i>Categories
                    </button>
                    <div class="dropdown-menu shadow-lg border-0 w-100" aria-labelledby="catBtn">
                        <?php
                        $categories = $query->select('categories', '*');
                        foreach ($categories as $category): ?>
                            <a class="dropdown-item" href="category.php?category=<?php echo $category['id']; ?>">
                                <i class="fas fa-tag mr-2 text-muted" style="font-size:12px;"></i>
                                <?php echo $category['category_name']; ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-9 col-md-8">
                <form action="products.php" method="GET" class="search-form">
                    <input type="text" name="q" placeholder="Search electronics, fashion, books and more..." value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
                    <button type="submit"><i class="fas fa-search mr-1"></i> Search</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Menu Styles -->
<style>
.mobile-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.55);
    z-index: 1099;
    backdrop-filter: blur(4px);
}
.mobile-overlay.open { display: block; animation: fadeIn 0.3s ease; }

.mobile-menu-drawer {
    position: fixed;
    top: 0; right: -320px;
    width: 300px; height: 100%;
    background: white;
    z-index: 1100;
    box-shadow: -10px 0 40px rgba(0,0,0,0.20);
    transition: right 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    overflow-y: auto;
    display: flex;
    flex-direction: column;
}
.mobile-menu-drawer.open { right: 0; }

.mobile-drawer-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 22px 24px;
    border-bottom: 1px solid #eef0f5;
}

.mobile-logo {
    display: flex; align-items: center; gap: 8px;
    font-family: 'Playfair Display', serif;
    font-size: 22px; font-weight: 800;
    background: linear-gradient(135deg, #0f1117, #00b894);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    background-clip: text;
    text-decoration: none;
}

.mobile-close-btn {
    width: 36px; height: 36px;
    border-radius: 50%; border: 1.5px solid #eef0f5;
    background: #f8f9fb; color: #636e72;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; font-size: 16px; transition: all 0.2s;
}
.mobile-close-btn:hover { background: #ff6b6b; color: white; border-color: #ff6b6b; }

.mobile-nav { padding: 16px; display: flex; flex-direction: column; gap: 4px; }

.mobile-nav a {
    display: flex; align-items: center; gap: 12px;
    padding: 13px 16px;
    border-radius: 12px;
    font-weight: 600; font-size: 15px;
    color: #2d3436;
    text-decoration: none;
    transition: all 0.2s;
}
.mobile-nav a:hover, .mobile-nav a.active {
    background: rgba(0,184,148,0.08);
    color: #00b894;
}
.mobile-nav a i { width: 20px; text-align: center; }

.nav-count {
    margin-left: auto;
    background: #00b894; color: white;
    font-size: 11px; font-weight: 800;
    min-width: 20px; height: 20px;
    border-radius: 999px;
    display: flex; align-items: center; justify-content: center;
    padding: 0 5px;
}

.mobile-nav-divider {
    height: 1px; background: #eef0f5; margin: 8px 0;
}

.mobile-signup-btn {
    background: linear-gradient(135deg, #00b894, #009974) !important;
    color: white !important;
    border-radius: 12px !important;
    justify-content: center !important;
}

@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<script>
function openMobileMenu() {
    document.getElementById('mobileDrawer').classList.add('open');
    document.getElementById('mobileOverlay').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeMobileMenu() {
    document.getElementById('mobileDrawer').classList.remove('open');
    document.getElementById('mobileOverlay').classList.remove('open');
    document.body.style.overflow = '';
}

// Sticky header scroll effect
window.addEventListener('scroll', function() {
    const h = document.getElementById('mainHeader');
    if (h) h.classList.toggle('scrolled', window.scrollY > 50);
});

// Category dropdown
window.addEventListener('DOMContentLoaded', () => {
    if (window.jQuery) {
        $('#catBtn').on('click', function(e) {
            e.preventDefault();
            $(this).next('.dropdown-menu').toggleClass('show');
        });
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.category-dropdown').length) {
                $('.dropdown-menu').removeClass('show');
            }
        });
    }
});

function logout() {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Sign Out?',
            text: "See you back soon at Revive!",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#00b894',
            cancelButtonColor: '#636e72',
            confirmButtonText: 'Yes, Sign Out',
            borderRadius: '20px'
        }).then((result) => {
            if (result.isConfirmed) window.location.href = './logout/';
        });
    } else {
        if (confirm('Are you sure you want to log out?')) window.location.href = './logout/';
    }
}
</script>