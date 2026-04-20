<footer class="footer">
    <div class="container">
        <div class="row">
            <!-- Brand Column -->
            <div class="col-lg-4 col-md-6 mb-5 mb-lg-0">
                <div class="footer-brand">
                    <div class="footer-logo-text">REVIVE</div>
                    <p style="color: rgba(255,255,255,0.50); font-size: 15px; line-height: 1.8; max-width: 280px; margin-bottom: 20px;">
                        The premium marketplace for sustainable living. Buy, sell, and revive pre-loved items from our curated community.
                    </p>
                    <ul style="padding:0; margin:0;">
                        <li style="display:flex; align-items:center; gap:10px; color:rgba(255,255,255,0.50); margin-bottom:10px; font-size:14px;">
                            <i class="fas fa-map-marker-alt" style="color:#00b894; width:16px;"></i>
                            Global Sustainable Marketplace
                        </li>
                        <li style="display:flex; align-items:center; gap:10px; color:rgba(255,255,255,0.50); margin-bottom:10px; font-size:14px;">
                            <i class="fas fa-phone" style="color:#00b894; width:16px;"></i>
                            +1 (437) 818-9942
                        </li>
                        <li style="display:flex; align-items:center; gap:10px; color:rgba(255,255,255,0.50); font-size:14px;">
                            <i class="fas fa-envelope" style="color:#00b894; width:16px;"></i>
                            support@revive.market
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 mb-5 mb-lg-0 offset-lg-1">
                <div class="footer__widget">
                    <h6>Quick Links</h6>
                    <ul>
                        <li><a href="./"><i class="fas fa-chevron-right" style="font-size:10px; margin-right:6px;"></i>Home</a></li>
                        <li><a href="./products.php"><i class="fas fa-chevron-right" style="font-size:10px; margin-right:6px;"></i>Shop All</a></li>
                        <li><a href="./heart.php"><i class="fas fa-chevron-right" style="font-size:10px; margin-right:6px;"></i>Wishlist</a></li>
                        <li><a href="./shoping-cart.php"><i class="fas fa-chevron-right" style="font-size:10px; margin-right:6px;"></i>Cart</a></li>
                    </ul>
                </div>
            </div>

            <!-- Info Links -->
            <div class="col-lg-2 col-md-6 mb-5 mb-lg-0">
                <div class="footer__widget">
                    <h6>Information</h6>
                    <ul>
                        <li><a href="#"><i class="fas fa-chevron-right" style="font-size:10px; margin-right:6px;"></i>About Us</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right" style="font-size:10px; margin-right:6px;"></i>Our Services</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right" style="font-size:10px; margin-right:6px;"></i>Privacy Policy</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right" style="font-size:10px; margin-right:6px;"></i>Contact Us</a></li>
                    </ul>
                </div>
            </div>

            <!-- Newsletter -->
            <div class="col-lg-3 col-md-6">
                <div class="footer__widget">
                    <h6>Stay in the Loop</h6>
                    <p style="color: rgba(255,255,255,0.50); font-size: 14px; line-height: 1.7; margin-bottom: 0;">
                        Get exclusive deals, eco-tips and new arrivals delivered to your inbox.
                    </p>
                    <form class="newsletter-form" onsubmit="return false;">
                        <input type="email" placeholder="Your email address">
                        <button type="submit">Subscribe</button>
                    </form>

                    <div class="footer__widget__social">
                        <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/" title="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.x.com/" title="Twitter/X"><i class="fab fa-twitter"></i></a>
                        <a href="#" title="Pinterest"><i class="fab fa-pinterest-p"></i></a>
                        <a href="#" title="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom bar -->
    <div class="footer__Copyright">
        <div class="container">
            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between">
                <p style="margin:0; font-size:14px; color:rgba(255,255,255,0.35);">
                    &copy; <?php echo date('Y'); ?> <strong style="color:rgba(255,255,255,0.60);">Revive Marketplace</strong>. All rights reserved.
                </p>
                <div class="d-flex align-items-center gap-2 mt-2 mt-md-0" style="gap: 8px !important;">
                    <span style="font-size:12px; color:rgba(255,255,255,0.30);">Secure Payments:</span>
                    <img src="https://img.icons8.com/color/36/000000/visa.png" height="22" alt="Visa">
                    <img src="https://img.icons8.com/color/36/000000/mastercard.png" height="22" alt="Mastercard">
                    <img src="https://img.icons8.com/color/36/000000/paypal.png" height="22" alt="PayPal">
                </div>
            </div>
        </div>
    </div>
</footer>

<script>
    // Global support for broken images
    document.addEventListener('error', function (event) {
        if (event.target.tagName === 'IMG') {
            const src = event.target.src;
            // Only handle product images
            if (src.includes('src/images/products/') || src.includes('img.php')) {
                // If it's already using img.php and still errored (rare), use a definitive data URI fallback
                if (src.includes('img.php?img=')) {
                    event.target.src = 'data:image/svg+xml;charset=UTF-8,%3Csvg xmlns="http://www.w3.org/2000/svg" width="400" height="400" viewBox="0 0 400 400"%3E%3Crect width="400" height="400" fill="%23f4f6fb"/%3E%3Ctext x="50%25" y="50%25" dominant-baseline="middle" text-anchor="middle" font-family="Outfit, sans-serif" font-size="20" fill="%238892a4"%3EREVIVE%3C/text%3E%3C/svg%3E';
                } else {
                    const filename = src.split('/').pop().split('?').shift();
                    event.target.src = 'img.php?img=' + filename;
                }
            }
        }
    }, true);
</script>