<style>
    .main-footer {
        background-color: #2c3e50;
        color: #ecf0f1;
        padding: 50px 0 20px;
        margin-top: 50px;
        font-size: 14px;
    }
    .footer-logo {
        font-size: 20px;
        font-weight: 700;
        color: #fff;
        text-decoration: none;
        margin-bottom: 15px;
        display: block;
    }
    .footer-logo span { color: #5c7c8a; }
    .footer-links {
        list-style: none;
        padding: 0;
    }
    .footer-links li { margin-bottom: 10px; }
    .footer-links a {
        color: #bdc3c7;
        text-decoration: none;
        transition: 0.3s;
    }
    .footer-links a:hover { color: #5c7c8a; padding-left: 5px; }
    .social-icons a {
        color: #fff;
        font-size: 18px;
        margin-right: 15px;
        transition: 0.3s;
    }
    .social-icons a:hover { color: #5c7c8a; }
    .copyright {
        border-top: 1px solid #3e4f5f;
        padding-top: 20px;
        margin-top: 30px;
        color: #bdc3c7;
        font-size: 12px;
    }
</style>

<footer class="main-footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <a href="index.php" class="footer-logo">ELECTRO<span>STORE</span></a>
                <p>Your one-stop destination for the latest electronics, gadgets, and tech accessories. Quality and trust in every purchase.</p>
                <div class="social-icons">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                </div>
            </div>

            <div class="col-md-2 mb-4">
                <h6 class="text-uppercase fw-bold mb-3">Quick Links</h6>
                <ul class="footer-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="categories.php">Categories</a></li>
                    <li><a href="cart.php">Shopping Cart</a></li>
                </ul>
            </div>

            <div class="col-md-3 mb-4">
                <h6 class="text-uppercase fw-bold mb-3">Support</h6>
                <ul class="footer-links">
                    <li><a href="profile.php">My Account</a></li>
                    <li><a href="user_orders.php">Order History</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                </ul>
            </div>

            <div class="col-md-3 mb-4">
                <h6 class="text-uppercase fw-bold mb-3">Contact Us</h6>
                <p class="mb-2"><i class="bi bi-geo-alt me-2"></i> 123 Tech Street, Sana'a, Yemen</p>
                <p class="mb-2"><i class="bi bi-envelope me-2"></i> info@electrostore.com</p>
                <p><i class="bi bi-telephone me-2"></i> +967 7xx xxx xxx</p>
            </div>
        </div>

        <div class="row">
            <div class="col-12 text-center copyright">
                <p>&copy; <?= date('Y') ?> ElectroStore. All rights reserved. Designed with passion.</p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">