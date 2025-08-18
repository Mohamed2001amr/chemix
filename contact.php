<?php
require_once 'includes/header.php';
?>

<!-- Custom CSS for Contact Page -->
<style>
    .contact-section {
        padding: 60px 0;
    }
    
    .contact-header {
        background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('img/lab-background.jpg') no-repeat center;
        background-size: cover;
        position: relative;
        padding: 100px 0;
        margin-bottom: 60px;
        color: #fff;
        text-align: center;
    }
    
    .contact-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.3);
        z-index: 1;
    }
    
    .contact-header-content {
        position: relative;
        z-index: 2;
    }
    
    .contact-header h1 {
        font-size: 48px;
        font-weight: 700;
        margin-bottom: 20px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .contact-header p {
        font-size: 18px;
        max-width: 700px;
        margin: 0 auto;
    }
    
    .contact-card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        padding: 30px;
        margin-bottom: 30px;
        transition: all 0.3s ease;
    }
    
    .contact-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }
    
    .section-title {
        text-align: center;
        margin-bottom: 50px;
    }
    
    .section-title h2 {
        font-size: 36px;
        color: var(--primary-color);
        margin-bottom: 15px;
    }
    
    .section-title p {
        max-width: 700px;
        margin: 0 auto;
        color: #666;
    }
    
    .contact-info h3 {
        margin-bottom: 25px;
        color: var(--primary-color);
        font-weight: 600;
        font-size: 24px;
        position: relative;
        padding-bottom: 12px;
    }
    
    .contact-info h3::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 3px;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    }
    
    .info-item {
        display: flex;
        margin-bottom: 25px;
        align-items: flex-start;
    }
    
    .info-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: #fff;
        font-size: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        box-shadow: 0 5px 15px rgba(var(--primary-color-rgb), 0.2);
        flex-shrink: 0;
    }
    
    .info-details h4 {
        font-size: 20px;
        margin-bottom: 8px;
        color: #333;
    }
    
    .info-details p {
        color: #666;
        margin: 0;
        line-height: 1.6;
    }
    
    .contact-form {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        padding: 30px;
        transition: all 0.3s ease;
        height: 100%;
    }
    
    .contact-form:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }
    
    .contact-form h3 {
        margin-bottom: 25px;
        color: var(--primary-color);
        font-weight: 600;
        font-size: 24px;
        position: relative;
        padding-bottom: 12px;
    }
    
    .contact-form h3::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 3px;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        font-weight: 500;
        margin-bottom: 8px;
        display: block;
        color: #444;
    }
    
    .form-control {
        height: auto;
        padding: 12px 15px;
        border: 1px solid #e1e1e1;
        border-radius: 5px;
        transition: all 0.3s ease;
        font-size: 15px;
    }
    
    .form-control:focus {
        box-shadow: 0 0 0 3px rgba(var(--primary-color-rgb), 0.1);
        border-color: var(--primary-color);
    }
    
    textarea.form-control {
        min-height: 150px;
        resize: vertical;
    }
    
    .submit-btn {
        padding: 12px 30px;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: #fff;
        border: none;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
        font-size: 16px;
        box-shadow: 0 5px 15px rgba(var(--primary-color-rgb), 0.2);
    }
    
    .submit-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(var(--primary-color-rgb), 0.3);
    }
    
    .map-container {
        height: 400px;
        margin-top: 60px;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }
    
    .map-container iframe {
        width: 100%;
        height: 100%;
        border: 0;
    }
    
    .social-links {
        margin-top: 25px;
        display: flex;
        gap: 12px;
    }
    
    .social-links a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #f5f5f5;
        color: var(--primary-color);
        font-size: 18px;
        transition: all 0.3s ease;
    }
    
    .social-links a:hover {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
    }
    
    .business-hours {
        margin-top: 35px;
        background: #f9f9f9;
        border-radius: 8px;
        padding: 20px;
    }
    
    .business-hours h4 {
        color: var(--primary-color);
        margin-bottom: 15px;
        font-size: 20px;
        position: relative;
        padding-bottom: 10px;
    }
    
    .business-hours h4::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 30px;
        height: 2px;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    }
    
    .hours-list {
        list-style: none;
        padding: 0;
    }
    
    .hours-list li {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px dashed #e1e1e1;
    }
    
    .hours-list li:last-child {
        border-bottom: none;
    }
    
    .hours-list .day {
        font-weight: 600;
        color: #444;
    }
    
    .alert-success {
        background-color: rgba(var(--primary-color-rgb), 0.1);
        color: var(--primary-color);
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        border-left: 4px solid var(--primary-color);
    }
    
    @media (max-width: 992px) {
        .contact-header {
            padding: 80px 0;
        }
        
        .contact-header h1 {
            font-size: 36px;
        }
    }
    
    @media (max-width: 768px) {
        .contact-header {
            padding: 60px 0;
        }
        
        .contact-header h1 {
            font-size: 32px;
        }
        
        .info-item {
            flex-direction: column;
        }
        
        .info-icon {
            margin-bottom: 15px;
        }
    }
</style>

<!-- Contact Header -->
<div class="contact-header">
    <div class="contact-header-content">
        <div class="container">
            <h1>Contact Us</h1>
            <p>We'd love to hear from you! Reach out with questions, feedback, or inquiries about our high-quality chemical products and services.</p>
        </div>
    </div>
</div>

<!-- Contact Section -->
<section class="contact-section">
    <div class="container">
        <div class="section-title">
            <h2>Get In Touch</h2>
            <p>Our team is here to help you with any inquiries about our products, services, or technical support</p>
        </div>
        
        <div class="row">
            <div class="col-lg-5 mb-4 mb-lg-0">
                <div class="contact-card h-100">
                    <div class="contact-info">
                        <h3>Contact Information</h3>
                        
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="info-details">
                                <h4>Our Location</h4>
                                <p>123 Chemistry Boulevard, Science District</p>
                                <p>Los Angeles, CA 90001, USA</p>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="info-details">
                                <h4>Call Us</h4>
                                <p>+1 (800) 123-4567 (Customer Service)</p>
                                <p>+1 (213) 987-6543 (Technical Support)</p>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="info-details">
                                <h4>Email Us</h4>
                                <p>info@chemexcel.com</p>
                                <p>support@chemexcel.com</p>
                            </div>
                        </div>
                        
                        <div class="social-links">
                            <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                            <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                        </div>
                        
                        <div class="business-hours">
                            <h4>Business Hours</h4>
                            <ul class="hours-list">
                                <li><span class="day">Monday - Friday:</span> <span>8:00 AM - 6:00 PM</span></li>
                                <li><span class="day">Saturday:</span> <span>9:00 AM - 2:00 PM</span></li>
                                <li><span class="day">Sunday:</span> <span>Closed</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-7">
                <div class="contact-form">
                    <h3>Send Us a Message</h3>
                    <?php
                    // Check if form was submitted
                    if (isset($_POST['contact_submit'])) {
                        // In a real application, you would process the form data here
                        // For now, we'll just show a success message
                        echo '<div class="alert alert-success">Thank you for your message! Our team will get back to you shortly.</div>';
                    }
                    ?>
                    <form action="contact.php" method="post">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Your Name</label>
                                    <input type="text" name="name" id="name" class="form-control" placeholder="Enter your full name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email Address</label>
                                    <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email address" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">Phone Number (Optional)</label>
                                    <input type="tel" name="phone" id="phone" class="form-control" placeholder="Enter your phone number">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="subject">Subject</label>
                                    <input type="text" name="subject" id="subject" class="form-control" placeholder="What is your message about?" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Your Message</label>
                            <textarea name="message" id="message" class="form-control" placeholder="Type your message here..." required></textarea>
                        </div>
                        
                        <div class="text-right">
                            <button type="submit" name="contact_submit" class="submit-btn">
                                <i class="fas fa-paper-plane mr-2"></i> Send Message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="map-container">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d423286.27405770525!2d-118.69192047471653!3d34.02016130390376!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80c2c75ddc27da13%3A0xe22fdf6f254608f4!2sLos%20Angeles%2C%20CA%2C%20USA!5e0!3m2!1sen!2s!4v1623159377215!5m2!1sen!2s" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?> 