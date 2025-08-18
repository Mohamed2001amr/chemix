    </div> <!-- Close main-container -->
    
    <footer>
        <div class="footer-top-wave">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 150"><path fill="var(--primary-color)" fill-opacity="0.1" d="M0,64L48,80C96,96,192,128,288,128C384,128,480,96,576,85.3C672,75,768,85,864,96C960,107,1056,117,1152,112C1248,107,1344,85,1392,74.7L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>
        </div>
        
        <div class="footer-main">
            <div class="container">
                <div class="footer-content">
                    <div class="footer-logo-section">
                        <div class="footer-logo">
                            <img src="img/logo.png" alt="Chemix Logo" class="footer-logo-img">
                        </div>
                        <p class="footer-tagline">Your trusted source for high-quality chemical supplies and laboratory equipment.</p>
                        <div class="footer-newsletter">
                            <h4>Subscribe to Our Newsletter</h4>
                            <form action="subscribe.php" method="post" class="newsletter-form">
                                <div class="newsletter-input-group">
                                    <input type="email" name="email" placeholder="Your email address" required>
                                    <button type="submit"><i class="fas fa-paper-plane"></i></button>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <div class="footer-links-section">
                        <div class="footer-links">
                            <h3>Quick Links</h3>
                            <ul>
                                <li><a href="index.php"><i class="fas fa-chevron-right"></i> Home</a></li>
                                <li><a href="products.php"><i class="fas fa-chevron-right"></i> Products</a></li>
                                <li><a href="about.php"><i class="fas fa-chevron-right"></i> About Us</a></li>
                                <li><a href="contact.php"><i class="fas fa-chevron-right"></i> Contact Us</a></li>
                            </ul>
                        </div>
                    
                        <div class="footer-links">
                            <h3>Customer Area</h3>
                            <ul>
                                <?php if (is_logged_in()): ?>
                                <li><a href="orders.php"><i class="fas fa-chevron-right"></i> My Orders</a></li>
                                <li><a href="profile.php"><i class="fas fa-chevron-right"></i> My Profile</a></li>
                                <li><a href="wishlist.php"><i class="fas fa-chevron-right"></i> Wishlist</a></li>
                                <li><a href="logout.php"><i class="fas fa-chevron-right"></i> Logout</a></li>
                                <?php else: ?>
                                <li><a href="login.php"><i class="fas fa-chevron-right"></i> Login</a></li>
                                <li><a href="register.php"><i class="fas fa-chevron-right"></i> Register</a></li>
                                <li><a href="cart.php"><i class="fas fa-chevron-right"></i> Shopping Cart</a></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="footer-contact-section">
                        <div class="footer-contact">
                            <h3>Contact Information</h3>
                            <div class="contact-item">
                                <div class="icon-wrapper">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="contact-info">
                                    <span>123 Science Park Avenue,</span>
                                    <span>Boston, MA 02134, USA</span>
                                </div>
                            </div>
                            
                            <div class="contact-item">
                                <div class="icon-wrapper">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="contact-info">
                                    <span>+1 (555) 123-4567</span>
                                    <span>Mon-Fri: 8:00AM - 6:00PM</span>
                                </div>
                            </div>
                            
                            <div class="contact-item">
                                <div class="icon-wrapper">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="contact-info">
                                    <span>info@chemix.com</span>
                                    <span>support@chemix.com</span>
                                </div>
                            </div>
                        </div>
                    
                        <div class="footer-social">
                            <h3>Follow Us</h3>
                            <div class="social-icons">
                                <a href="#" class="social-icon" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" class="social-icon" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="social-icon" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                                <a href="#" class="social-icon" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#" class="social-icon" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="container">
                <div class="footer-bottom-content">
                    <p class="copyright">&copy; <?php echo date('Y'); ?> Chemix. All rights reserved.</p>
                    <div class="footer-secondary-links">
                        <a href="privacy.php">Privacy Policy</a>
                        <a href="terms.php">Terms of Service</a>
                        <a href="sitemap.php">Sitemap</a>
                    </div>
                    <div class="footer-payment-methods">
                        <span>Payment Methods:</span>
                        <i class="fab fa-cc-visa"></i>
                        <i class="fab fa-cc-mastercard"></i>
                        <i class="fab fa-cc-amex"></i>
                        <i class="fab fa-cc-paypal"></i>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    
    <style>
    /* Modern Footer Styles */
    footer {
        position: relative;
        margin-top: 60px;
        font-size: 15px;
    }
    
    .footer-top-wave {
        position: absolute;
        top: -100px;
        left: 0;
        width: 100%;
        overflow: hidden;
        line-height: 0;
        transform: rotate(180deg);
        z-index: -1;
    }
    
    .footer-main {
        background: linear-gradient(135deg, rgba(var(--primary-color-rgb), 0.03) 0%, rgba(var(--secondary-color-rgb), 0.03) 100%);
        padding: 70px 0 40px;
        border-top: 1px solid rgba(0, 0, 0, 0.05);
    }
    
    .footer-content {
        display: grid;
        grid-template-columns: 1.5fr 1fr 1.5fr;
        gap: 30px;
    }
    
    /* Footer Logo and Newsletter Section */
    .footer-logo {
        margin-bottom: 20px;
    }
    
    .footer-logo-img {
        max-width: 150px;
        height: auto;
    }
    
    .footer-tagline {
        color: #666;
        margin-bottom: 25px;
        line-height: 1.6;
    }
    
    .footer-newsletter h4 {
        font-size: 16px;
        color: #333;
        margin-bottom: 15px;
        font-weight: 600;
    }
    
    .newsletter-input-group {
        display: flex;
        max-width: 100%;
    }
    
    .newsletter-input-group input {
        flex: 1;
        padding: 10px 15px;
        border: 1px solid #e1e1e1;
        border-radius: 4px 0 0 4px;
        font-size: 14px;
        transition: all 0.3s;
    }
    
    .newsletter-input-group input:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(var(--primary-color-rgb), 0.1);
        outline: none;
    }
    
    .newsletter-input-group button {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        border: none;
        padding: 0 15px;
        border-radius: 0 4px 4px 0;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .newsletter-input-group button:hover {
        background: var(--primary-dark);
        box-shadow: 0 5px 15px rgba(var(--primary-color-rgb), 0.2);
    }
    
    /* Footer Links Section */
    .footer-links-section {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
    }
    
    .footer-links h3 {
        font-size: 18px;
        color: #333;
        margin-bottom: 20px;
        font-weight: 600;
        position: relative;
        padding-bottom: 10px;
    }
    
    .footer-links h3::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 40px;
        height: 3px;
        background: linear-gradient(to right, var(--primary-color), transparent);
    }
    
    .footer-links ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .footer-links ul li {
        margin-bottom: 12px;
    }
    
    .footer-links ul li a {
        color: #555;
        text-decoration: none;
        transition: all 0.3s;
        display: flex;
        align-items: center;
    }
    
    .footer-links ul li a i {
        font-size: 10px;
        margin-right: 8px;
        color: var(--primary-color);
        transition: transform 0.3s;
    }
    
    .footer-links ul li a:hover {
        color: var(--primary-color);
        transform: translateX(2px);
    }
    
    .footer-links ul li a:hover i {
        transform: translateX(2px);
    }
    
    /* Footer Contact Section */
    .footer-contact h3 {
        font-size: 18px;
        color: #333;
        margin-bottom: 20px;
        font-weight: 600;
        position: relative;
        padding-bottom: 10px;
    }
    
    .footer-contact h3::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 40px;
        height: 3px;
        background: linear-gradient(to right, var(--primary-color), transparent);
    }
    
    .contact-item {
        display: flex;
        margin-bottom: 20px;
        align-items: center;
    }
    
    .icon-wrapper {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        color: white;
        flex-shrink: 0;
    }
    
    .contact-info {
        display: flex;
        flex-direction: column;
    }
    
    .contact-info span {
        color: #555;
        line-height: 1.5;
    }
    
    .contact-info span:last-child {
        color: #777;
        font-size: 13px;
    }
    
    /* Footer Social Icons */
    .footer-social h3 {
        font-size: 18px;
        color: #333;
        margin-bottom: 20px;
        font-weight: 600;
        position: relative;
        padding-bottom: 10px;
    }
    
    .footer-social h3::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 40px;
        height: 3px;
        background: linear-gradient(to right, var(--primary-color), transparent);
    }
    
    .social-icons {
        display: flex;
        gap: 12px;
    }
    
    .social-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #f5f5f5;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.3s;
        color: #555;
    }
    
    .social-icon:hover {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        transform: translateY(-5px);
        box-shadow: 0 5px 10px rgba(var(--primary-color-rgb), 0.2);
    }
    
    /* Footer Bottom */
    .footer-bottom {
        background: #f9f9f9;
        padding: 20px 0;
        border-top: 1px solid #eee;
    }
    
    .footer-bottom-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .copyright {
        color: #666;
        margin: 0;
    }
    
    .footer-secondary-links {
        display: flex;
        gap: 20px;
    }
    
    .footer-secondary-links a {
        color: #666;
        text-decoration: none;
        font-size: 14px;
        transition: color 0.3s;
    }
    
    .footer-secondary-links a:hover {
        color: var(--primary-color);
    }
    
    .footer-payment-methods {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .footer-payment-methods span {
        font-size: 14px;
        color: #666;
    }
    
    .footer-payment-methods i {
        font-size: 20px;
        color: #666;
    }
    
    /* Responsive Styles */
    @media (max-width: 992px) {
        .footer-content {
            grid-template-columns: 1fr 1fr;
        }
        
        .footer-contact-section {
            grid-column: span 2;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
    }
    
    @media (max-width: 768px) {
        .footer-content {
            grid-template-columns: 1fr;
        }
        
        .footer-links-section {
            grid-template-columns: 1fr;
            gap: 15px;
        }
        
        .footer-contact-section {
            grid-column: span 1;
            grid-template-columns: 1fr;
        }
        
        .footer-bottom-content {
            flex-direction: column;
            text-align: center;
        }
        
        .footer-secondary-links, .footer-payment-methods {
            justify-content: center;
        }
    }
    </style>
    
    <!-- Add to Cart functionality -->
    <script>
    function addToCart(productId, productName, price, quantity) {
        // Create form data
        const formData = new FormData();
        formData.append('product_id', productId);
        formData.append('quantity', quantity);
        formData.append('action', 'add');
        
        // Send AJAX request
        fetch('cart_handler.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update cart count
                document.querySelector('.cart-count').textContent = data.total_items;
                
                // Create and show toast notification instead of alert
                showToast(`${productName} added to your cart!`, 'success');
            } else {
                showToast('Error: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('An error occurred. Please try again.', 'error');
        });
    }
    
    // Toast notification function
    function showToast(message, type = 'info') {
        // Check if toast container exists, if not create it
        let toastContainer = document.getElementById('toast-container');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.id = 'toast-container';
            document.body.appendChild(toastContainer);
            
            // Add style for toast container
            toastContainer.style.position = 'fixed';
            toastContainer.style.bottom = '20px';
            toastContainer.style.right = '20px';
            toastContainer.style.zIndex = '9999';
        }
        
        // Create toast element
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        
        // Set icon based on type
        let icon = 'info-circle';
        if (type === 'success') icon = 'check-circle';
        if (type === 'error') icon = 'exclamation-circle';
        
        // Set toast content
        toast.innerHTML = `
            <div class="toast-content">
                <i class="fas fa-${icon}"></i>
                <span>${message}</span>
            </div>
            <button class="toast-close"><i class="fas fa-times"></i></button>
        `;
        
        // Add toast styles
        toast.style.display = 'flex';
        toast.style.justifyContent = 'space-between';
        toast.style.alignItems = 'center';
        toast.style.background = '#fff';
        toast.style.borderRadius = '8px';
        toast.style.boxShadow = '0 5px 15px rgba(0, 0, 0, 0.1)';
        toast.style.margin = '10px 0';
        toast.style.padding = '15px 20px';
        toast.style.minWidth = '250px';
        toast.style.maxWidth = '350px';
        toast.style.animation = 'slideIn 0.3s ease forwards';
        
        // Set color based on type
        if (type === 'success') {
            toast.style.borderLeft = '4px solid var(--primary-color)';
            toast.querySelector('i').style.color = 'var(--primary-color)';
        } else if (type === 'error') {
            toast.style.borderLeft = '4px solid #d32f2f';
            toast.querySelector('i').style.color = '#d32f2f';
        } else {
            toast.style.borderLeft = '4px solid #3f51b5';
            toast.querySelector('i').style.color = '#3f51b5';
        }
        
        // Style for toast content
        const toastContent = toast.querySelector('.toast-content');
        toastContent.style.display = 'flex';
        toastContent.style.alignItems = 'center';
        
        // Style for icon
        const toastIcon = toast.querySelector('.toast-content i');
        toastIcon.style.marginRight = '10px';
        toastIcon.style.fontSize = '20px';
        
        // Style for close button
        const closeBtn = toast.querySelector('.toast-close');
        closeBtn.style.background = 'none';
        closeBtn.style.border = 'none';
        closeBtn.style.cursor = 'pointer';
        closeBtn.style.opacity = '0.5';
        
        // Add hover effect to close button
        closeBtn.addEventListener('mouseover', () => {
            closeBtn.style.opacity = '1';
        });
        
        closeBtn.addEventListener('mouseout', () => {
            closeBtn.style.opacity = '0.5';
        });
        
        // Add close button functionality
        closeBtn.addEventListener('click', () => {
            toast.style.animation = 'slideOut 0.3s ease forwards';
            setTimeout(() => {
                toastContainer.removeChild(toast);
            }, 300);
        });
        
        // Add toast to container
        toastContainer.appendChild(toast);
        
        // Auto remove toast after 5 seconds
        setTimeout(() => {
            if (toast.parentNode === toastContainer) {
                toast.style.animation = 'slideOut 0.3s ease forwards';
                setTimeout(() => {
                    if (toast.parentNode === toastContainer) {
                        toastContainer.removeChild(toast);
                    }
                }, 300);
            }
        }, 5000);
    }
    
    // Add slideIn and slideOut animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        @keyframes slideOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
    `;
    document.head.appendChild(style);
    </script>
</body>
</html> 