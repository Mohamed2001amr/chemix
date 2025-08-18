<?php
require_once 'includes/header.php';
?>

<!-- Custom CSS for About Page -->
<style>
    .about-section {
        padding: 60px 0;
    }
    
    .about-header {
        background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('img/lab-background.jpg') no-repeat center;
        background-size: cover;
        position: relative;
        padding: 100px 0;
        margin-bottom: 60px;
        color: #fff;
        text-align: center;
    }
    
    .about-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.3);
        z-index: 1;
    }
    
    .about-header-content {
        position: relative;
        z-index: 2;
    }
    
    .about-header h1 {
        font-size: 48px;
        font-weight: 700;
        margin-bottom: 20px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .about-header p {
        font-size: 18px;
        max-width: 700px;
        margin: 0 auto;
    }
    
    .about-container {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        margin-bottom: 40px;
    }
    
    .about-intro {
        padding: 40px;
    }
    
    .about-intro h2 {
        font-size: 32px;
        margin-bottom: 20px;
        color: var(--primary-color);
    }
    
    .about-intro p {
        font-size: 16px;
        line-height: 1.8;
        margin-bottom: 20px;
        color: #666;
    }
    
    .highlight-text {
        font-size: 18px;
        font-weight: 600;
        color: var(--secondary-color);
        margin: 30px 0;
        padding: 20px;
        border-left: 4px solid var(--primary-color);
        background: #f9f9f9;
    }
    
    .about-image {
        height: 100%;
        min-height: 300px;
        background-size: cover;
        background-position: center;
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
    
    /* Development Team Table Styles */
    .dev-team-section {
        padding: 60px 0;
        background: #f9f9f9;
    }
    
    .dev-team-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        margin-bottom: 40px;
    }
    
    .dev-team-table thead th {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: #fff;
        font-size: 18px;
        font-weight: 600;
        padding: 15px 20px;
        text-align: left;
        border: none;
    }
    
    .dev-team-table tbody tr {
        transition: all 0.3s ease;
    }
    
    .dev-team-table tbody tr:nth-child(odd) {
        background-color: rgba(0, 0, 0, 0.02);
    }
    
    .dev-team-table tbody tr:hover {
        background-color: rgba(var(--primary-color-rgb), 0.05);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }
    
    .dev-team-table td {
        padding: 15px 20px;
        border-bottom: 1px solid #eee;
        font-size: 16px;
        color: #555;
    }
    
    .dev-team-table tbody tr:last-child td {
        border-bottom: none;
    }
    
    .dev-team-table .team-id {
        font-family: monospace;
        font-weight: 600;
        color: var(--primary-color);
    }
    
    .dev-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
        color: #fff;
        background: var(--primary-color);
        margin-left: 10px;
        vertical-align: middle;
    }
    
    @media (max-width: 992px) {
        .about-header {
            padding: 80px 0;
        }
        
        .about-header h1 {
            font-size: 36px;
        }
        
        .about-intro {
            padding: 30px;
        }
        
        .about-intro h2 {
            font-size: 28px;
        }
    }
    
    @media (max-width: 768px) {
        .about-header {
            padding: 60px 0;
        }
        
        .about-header h1 {
            font-size: 32px;
        }
        
        .about-image {
            min-height: 250px;
        }
        
        .dev-team-table {
            display: block;
            overflow-x: auto;
        }
        
        .dev-team-table th,
        .dev-team-table td {
            padding: 12px 15px;
        }
    }
</style>

<!-- About Header -->
<div class="about-header">
    <div class="about-header-content">
        <div class="container">
            <h1>About ChemExcel</h1>
            <p>Your trusted partner for high-purity chemicals, laboratory supplies, and exceptional scientific solutions.</p>
        </div>
    </div>
</div>

<!-- About Intro Section -->
<section class="about-section">
    <div class="container">
        <div class="about-container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="about-intro">
                        <h2>Our Story</h2>
                        <p>Founded in 2005, ChemExcel emerged from a vision to provide researchers, laboratories, and industrial clients with chemicals and supplies of uncompromising quality. What began as a small operation has grown into a trusted name in the chemical supply industry.</p>
                        
                        <p>Our journey started when our founder, Dr. Richard Hoffman, a distinguished chemist with decades of experience, recognized the need for a reliable source of high-purity chemicals that consistently met the most demanding specifications. After years of witnessing quality inconsistencies in the market, he assembled a team of experts dedicated to setting a new standard of excellence.</p>
                        
                        <div class="highlight-text">
                            "Our mission is to advance scientific progress by providing researchers and industries with chemicals of exceptional purity, backed by rigorous quality control and delivered with outstanding service."
                        </div>
                        
                        <p>Today, we serve thousands of customers across educational institutions, pharmaceutical companies, research laboratories, and manufacturing facilities. Our commitment to quality, safety, and customer satisfaction remains unwavering as we continue to expand our product range and technical capabilities to meet the evolving needs of our clients.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-image" style="background-image: url('img/laboratory.jpg');"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Development Team Section -->
<section class="dev-team-section">
    <div class="container">
        <div class="section-title">
            <h2>Development Team</h2>
            <p>Meet the talented developers behind ChemExcel's web platform</p>
        </div>
        
        <table class="dev-team-table">
            <thead>
                <tr>
                    <th>Developer Name</th>
                    <th>University ID</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>MAHMOUD SHAHAT SABER</td>
                    <td class="team-id">20183929</td>
                </tr>
                <tr>
                    <td>KHALED AHMED NOUR ELDEN</td>
                    <td class="team-id">20183927</td>
                </tr>
                <tr>
                    <td>AHMED IBRAHIM BADR</td>
                    <td class="team-id">20203648</td>
                </tr>
                <tr>
                    <td>MOHAMED SALAH</td>
                    <td class="team-id">20206273</td>
                </tr>
                <tr>
                    <td>OMAR HASSAN MAHMOUD</td>
                    <td class="team-id">20182780</td>
                </tr>
                <tr>
                    <td>MOHAMED ABDELRAHEM</td>
                    <td class="team-id">20203364</td>
                </tr>
            </tbody>
        </table>
        
        <div class="text-center">
            <p>Our development team has worked diligently to create a user-friendly, efficient, and secure platform for all your chemical supply needs. With expertise in web development, database management, and user experience design, our team has crafted a solution that makes accessing high-quality chemicals simpler than ever.</p>
        </div>
    </div>
</section>

<!-- Company Values Section -->
<section class="about-section">
    <div class="container">
        <div class="section-title">
            <h2>Our Values</h2>
            <p>The principles that guide our work and relationships</p>
        </div>
        
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center p-4">
                        <i class="fas fa-award text-primary mb-3" style="font-size: 2.5rem;"></i>
                        <h4>Quality</h4>
                        <p>We are committed to excellence in every product we supply and every service we deliver.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center p-4">
                        <i class="fas fa-microscope text-primary mb-3" style="font-size: 2.5rem;"></i>
                        <h4>Innovation</h4>
                        <p>We continuously improve our products and services to meet evolving scientific needs.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center p-4">
                        <i class="fas fa-handshake text-primary mb-3" style="font-size: 2.5rem;"></i>
                        <h4>Integrity</h4>
                        <p>We conduct our business with honesty, transparency, and ethical practices.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?> 