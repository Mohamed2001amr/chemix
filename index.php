<?php
require_once 'includes/header.php';
?>

<!-- Add this to head in header.php or here if needed -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<style>
/* Homepage Specific Styles */
:root {
    --primary-color: #2575fc;
    --primary-dark: #1a56b7;
    --primary-light: #4896ff;
    --secondary-color: #6a11cb;
    --text-color: #333;
    --text-light: #666;
    --white: #fff;
    --light-bg: #f8f9fa;
    --border-color: #e9ecef;
    --success-color: #28a745;
    --danger-color: #dc3545;
    --warning-color: #ffc107;
    --border-radius-sm: 5px;
    --border-radius: 10px;
    --border-radius-lg: 15px;
    --box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    --transition: all 0.3s ease;
}

/* New 3D Showcase Hero Section */
.immersive-3d-section {
    position: relative;
    min-height: 700px;
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    overflow: hidden;
    color: var(--white);
    margin-top: -20px;
}

.immersive-3d-section:before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: url('img/particles-bg.png');
    opacity: 0.1;
    animation: particle-move 60s linear infinite;
}

@keyframes particle-move {
    0% { background-position: 0 0; }
    100% { background-position: 1000px 1000px; }
}

.glowing-particles {
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    pointer-events: none;
}

.particle {
    position: absolute;
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.5);
    box-shadow: 0 0 10px 5px rgba(37, 117, 252, 0.3);
    animation: float 8s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0) translateX(0); }
    25% { transform: translateY(-15px) translateX(15px); }
    50% { transform: translateY(0) translateX(30px); }
    75% { transform: translateY(15px) translateX(15px); }
}

.molecule-3d-container {
    position: relative;
    height: 600px;
    z-index: 10;
    perspective: 800px;
    display: flex;
    align-items: center;
    justify-content: center;
}

#homepage-model-viewer {
    width: 100%;
    height: 500px;
    background-color: transparent;
    border-radius: var(--border-radius-lg);
    overflow: hidden;
    transform-style: preserve-3d;
    transform: scale(1.3);
    transition: transform 0.5s ease;
}

.zoom-controls {
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
    z-index: 20;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.zoom-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(5px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: var(--transition);
}

.rotate-hint {
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(5px);
    padding: 10px 20px;
    border-radius: 30px;
    display: flex;
    align-items: center;
    gap: 10px;
    color: var(--white);
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.5; }
    100% { opacity: 1; }
}

.rotate-hint i {
    animation: rotate-icon 2s infinite;
}

@keyframes rotate-icon {
    0% { transform: rotate(0deg); }
    25% { transform: rotate(90deg); }
    50% { transform: rotate(180deg); }
    75% { transform: rotate(270deg); }
    100% { transform: rotate(360deg); }
}

.homepage-model-controls {
    position: absolute !important;
    bottom: 20px !important;
    left: 50% !important;
    transform: translateX(-50%) !important;
    display: flex !important;
    justify-content: center !important;
    flex-wrap: wrap !important;
    gap: 15px !important;
    background: rgba(0, 10, 30, 0.7) !important;
    backdrop-filter: blur(5px) !important;
    padding: 12px 25px !important;
    border-radius: 50px !important;
    z-index: 100 !important;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3) !important;
    border: 1px solid rgba(255, 255, 255, 0.1) !important;
    margin: 0 !important;
}

.homepage-model-controls button {
    background-color: rgba(255, 255, 255, 0.2) !important;
    color: white !important;
    border: none !important;
    padding: 10px 20px !important;
    border-radius: 30px !important;
    cursor: pointer !important;
    transition: all 0.3s ease !important;
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
    font-weight: 600 !important;
    font-size: 14px !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
}

.homepage-model-controls button:hover {
    background-color: rgba(255, 255, 255, 0.3) !important;
    transform: translateY(-3px) !important;
    box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2) !important;
}

.homepage-model-controls button i {
    font-size: 16px !important;
}

.molecules-carousel {
    position: absolute;
    bottom: 80px;
    left: 50%;
    transform: translateX(-50%);
    width: 80%;
    max-width: 800px;
    z-index: 30;
    background: rgba(0, 10, 30, 0.5);
    backdrop-filter: blur(10px);
    padding: 15px;
    border-radius: 15px;
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}

.molecule-thumbnail {
    padding: 10px;
    cursor: pointer;
    transition: var(--transition);
}

.molecule-thumbnail-inner {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(5px);
    border-radius: var(--border-radius);
    padding: 15px;
    text-align: center;
    height: 100px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    transition: var(--transition);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.molecule-thumbnail:hover .molecule-thumbnail-inner,
.molecule-thumbnail.active .molecule-thumbnail-inner {
    background: rgba(255, 255, 255, 0.3);
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.molecule-thumbnail h4 {
    font-size: 0.9rem;
    margin: 10px 0 0;
    color: var(--white);
    text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
}

.molecule-thumbnail-icon {
    font-size: 2rem;
    color: var(--white);
    opacity: 0.8;
}

/* Hero Section */
.hero-section {
    position: relative;
    height: 500px;
    color: var(--white);
    overflow: hidden;
    background: linear-gradient(to bottom, #1a2a6c, #b21f1f, #fdbb2d);
}

.hero-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    z-index: -1;
}

.hero-section:before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to right, rgba(26, 32, 44, 0.8), rgba(26, 32, 44, 0.4));
    z-index: 0;
}

.hero-content {
    position: relative;
    z-index: 1;
    max-width: 650px;
    padding: 120px 0;
}

.hero-title {
    font-size: 3.5rem;
    font-weight: 700;
    margin-bottom: 20px;
    animation: fadeInDown 1s;
}

.hero-subtitle {
    font-size: 1.2rem;
    margin-bottom: 30px;
    animation: fadeInUp 1s 0.3s;
    animation-fill-mode: both;
}

.hero-buttons {
    animation: fadeInUp 1s 0.6s;
    animation-fill-mode: both;
    display: flex;
    gap: 15px;
}

.btn {
    padding: 12px 28px;
    border-radius: var(--border-radius);
    font-weight: 600;
    transition: var(--transition);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.btn-primary {
    background: linear-gradient(45deg, var(--secondary-color), var(--primary-color));
    border: none;
    color: var(--white);
    box-shadow: 0 4px 15px rgba(37, 117, 252, 0.2);
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(37, 117, 252, 0.3);
}

.btn-outline {
    background: transparent;
    border: 2px solid var(--primary-color);
    color: var(--primary-color);
}

.btn-outline:hover {
    background: var(--primary-color);
    color: var(--white);
    transform: translateY(-3px);
}

.btn-light {
    background: var(--white);
    color: var(--primary-dark);
    border: none;
}

.btn-light:hover {
    background: rgba(255, 255, 255, 0.9);
    transform: translateY(-3px);
}

.btn-outline-light {
    background: transparent;
    border: 2px solid var(--white);
    color: var(--white);
}

.btn-outline-light:hover {
    background: rgba(255, 255, 255, 0.1);
    transform: translateY(-3px);
}

.btn-lg {
    padding: 14px 32px;
    font-size: 1rem;
}

/* Section Styling */
section {
    padding: 80px 0;
}

.section-header {
    margin-bottom: 50px;
}

.section-subtitle {
    display: block;
    color: var(--primary-color);
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 10px;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.section-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 15px;
    color: var(--text-color);
}

.section-title-divider {
    height: 3px;
    width: 60px;
    background: linear-gradient(to right, var(--secondary-color), var(--primary-color));
    margin: 0 auto 20px;
}

.section-description {
    font-size: 1.1rem;
    color: var(--text-light);
    max-width: 700px;
    margin: 0 auto;
}

/* Features Section */
.features-section {
    background-color: var(--white);
    padding: 90px 0;
    position: relative;
    overflow: hidden;
}

.features-section:before {
    content: '';
    position: absolute;
    height: 100%;
    width: 200%;
    background: var(--light-bg);
    top: 0;
    left: -50%;
    transform: rotate(-5deg);
    transform-origin: center;
    z-index: 0;
}

.features-section .container {
    position: relative;
    z-index: 1;
}

.feature-box {
    text-align: center;
    padding: 40px 20px;
    background-color: var(--white);
    border-radius: var(--border-radius);
    box-shadow: var(--box-shadow);
    transition: var(--transition);
    height: 100%;
    margin-bottom: 20px;
    border: 1px solid rgba(0, 0, 0, 0.03);
    position: relative;
    overflow: hidden;
}

.feature-box:before {
    content: '';
    position: absolute;
    width: 100%;
    height: 5px;
    background: linear-gradient(90deg, var(--secondary-color), var(--primary-color));
    bottom: 0;
    left: 0;
    transform: translateY(5px);
    transition: transform 0.3s ease;
}

.feature-box:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.1);
}

.feature-box:hover:before {
    transform: translateY(0);
}

.feature-icon {
    width: 80px;
    height: 80px;
    line-height: 80px;
    font-size: 2rem;
    background: linear-gradient(45deg, var(--secondary-color), var(--primary-color));
    color: var(--white);
    margin: 0 auto 25px;
    border-radius: 50%;
    box-shadow: 0 5px 15px rgba(106, 17, 203, 0.2);
    transition: var(--transition);
}

.feature-box:hover .feature-icon {
    transform: rotateY(360deg);
    transition: transform 0.8s ease;
}

.feature-box h3 {
    font-size: 1.5rem;
    margin-bottom: 15px;
    color: var(--text-color);
}

.feature-box p {
    color: var(--text-light);
    margin-bottom: 0;
}

/* 3D Model Showcase */
.model-showcase-section {
    background: linear-gradient(135deg, #f6f9fe 0%, #f1f5fd 100%);
    padding: 90px 0;
}

.homepage-model-container {
    height: 500px;
    background-color: rgba(255, 255, 255, 0.7);
    border-radius: var(--border-radius-lg);
    box-shadow: var(--box-shadow);
    overflow: hidden;
}

/* Featured Products */
.featured-products-section {
    padding: 90px 0;
}

.featured-products-slider .owl-nav {
    position: absolute;
    top: -70px;
    right: 0;
}

.featured-products-slider .owl-nav button {
    width: 40px;
    height: 40px;
    border-radius: 50% !important;
    background-color: var(--white) !important;
    color: var(--primary-color) !important;
    margin-left: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    transition: var(--transition);
}

.featured-products-slider .owl-nav button:hover {
    background-color: var(--primary-color) !important;
    color: var(--white) !important;
}

.product-card {
    background-color: var(--white);
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--box-shadow);
    transition: var(--transition);
    position: relative;
    margin: 15px 5px;
}

.product-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
}

.product-badges {
    position: absolute;
    top: 10px;
    left: 10px;
    z-index: 10;
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.badge {
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
}

.badge-sold-out {
    background-color: rgba(255, 0, 0, 0.1);
    color: #ff0000;
}

.badge-new {
    background-color: rgba(0, 128, 0, 0.1);
    color: #008000;
}

.badge-sale {
    background-color: rgba(255, 165, 0, 0.1);
    color: #ff8c00;
}

.product-img {
    position: relative;
    height: 240px;
    overflow: hidden;
}

.product-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s;
}

.product-card:hover .product-img img {
    transform: scale(1.05);
}

.product-actions {
    position: absolute;
    bottom: -50px;
    left: 0;
    right: 0;
    display: flex;
    justify-content: center;
    gap: 10px;
    padding: 10px;
    background-color: rgba(255, 255, 255, 0.9);
    transition: bottom 0.3s;
}

.product-card:hover .product-actions {
    bottom: 0;
}

.action-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: var(--white);
    color: var(--text-color);
    border: none;
    display: flex;
    justify-content: center;
    align-items: center;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    cursor: pointer;
    transition: var(--transition);
}

.action-btn:hover {
    background-color: var(--primary-color);
    color: var(--white);
    transform: translateY(-3px);
}

.product-info {
    padding: 20px;
}

.product-category {
    font-size: 0.8rem;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 10px;
}

.product-name {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 10px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.product-name a {
    color: var(--text-color);
    text-decoration: none;
    transition: color 0.3s;
}

.product-name a:hover {
    color: var(--primary-color);
}

.product-price {
    display: flex;
    align-items: center;
    gap: 10px;
}

.old-price {
    text-decoration: line-through;
    color: #999;
    font-size: 0.9rem;
}

.current-price {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--primary-color);
}

/* Categories Section */
.categories-section {
    background-color: var(--light-bg);
    padding: 90px 0;
}

.categories-grid {
    margin-top: 20px;
}

.category-card {
    position: relative;
    border-radius: var(--border-radius);
    overflow: hidden;
    height: 350px;
    margin-bottom: 30px;
    box-shadow: var(--box-shadow);
    transition: var(--transition);
}

.category-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

.category-card-bg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    transition: transform 0.5s;
}

.category-card:hover .category-card-bg {
    transform: scale(1.1);
}

.category-card:before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.3) 60%, rgba(0,0,0,0.1) 100%);
    z-index: 1;
}

.category-card-content {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    padding: 30px;
    color: var(--white);
    z-index: 2;
}

.category-card-content h3 {
    font-size: 1.8rem;
    margin-bottom: 10px;
}

.category-card-content p {
    margin-bottom: 20px;
    opacity: 0.9;
}

/* إعادة تنسيق Counter Section ليكون أكثر جاذبية */
.counter-section {
    position: relative;
    padding: 60px 0;
    color: var(--white);
    background-attachment: fixed;
    background-size: cover;
    background-position: center;
    overflow: hidden;
}

.counter-section:before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(0, 0, 0, 0.85), rgba(0, 20, 50, 0.85));
    z-index: 1;
}

.counter-section .container {
    position: relative;
    z-index: 2;
}

.counter-section .row {
    margin: 0 -10px;
}

.counter-section .col-lg-2 {
    padding: 0 10px;
}

.counter-item {
    text-align: center;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 15px;
    backdrop-filter: blur(5px);
    padding: 20px 15px;
    margin: 8px 0;
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.counter-item:before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.1), transparent 70%);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.counter-item:hover {
    transform: translateY(-5px);
    background: rgba(255, 255, 255, 0.1);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
}

.counter-item:hover:before {
    opacity: 1;
}

.counter-icon {
    font-size: 1.8rem;
    margin-bottom: 12px;
    color: var(--primary-light);
    background: rgba(255, 255, 255, 0.1);
    width: 50px;
    height: 50px;
    line-height: 50px;
    border-radius: 50%;
    display: inline-block;
    transition: all 0.3s ease;
}

.counter-item:hover .counter-icon {
    transform: scale(1.1);
    background: rgba(255, 255, 255, 0.2);
    color: white;
}

.counter-number {
    font-size: 2.2rem;
    font-weight: 700;
    margin-bottom: 5px;
    background: linear-gradient(to right, #ffffff, #a8c3ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    position: relative;
    display: inline-block;
}

.counter-number:after {
    content: '+';
    font-size: 1.5rem;
    position: absolute;
    top: 0;
    right: -15px;
    background: linear-gradient(to right, #ffffff, #a8c3ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.counter-item h4 {
    font-size: 0.9rem;
    margin: 0;
    opacity: 0.9;
    color: rgba(255, 255, 255, 0.9);
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* إضافة تأثير الموجة المتحركة في الخلفية */
.wave-bg {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 60px;
    background: url('img/wave.png');
    background-size: 1000px 100px;
    z-index: 0;
    opacity: 0.2;
}

.wave-bg.wave-1 {
    animation: wave 30s linear infinite;
    z-index: 1;
    opacity: 0.2;
    animation-delay: 0s;
    bottom: 0;
}

.wave-bg.wave-2 {
    animation: wave2 15s linear infinite;
    z-index: 0;
    opacity: 0.1;
    animation-delay: -5s;
    bottom: 10px;
}

.wave-bg.wave-3 {
    animation: wave 30s linear infinite;
    z-index: 0;
    opacity: 0.1;
    animation-delay: -2s;
    bottom: 20px;
}

@keyframes wave {
    0% {
        background-position-x: 0;
    }
    100% {
        background-position-x: 1000px;
    }
}

@keyframes wave2 {
    0% {
        background-position-x: 0;
    }
    100% {
        background-position-x: -1000px;
    }
}

/* About Section */
.about-section {
    padding: 90px 0;
}

.about-image {
    position: relative;
    margin-bottom: 0px;
    margin-right: 50px;
    margin-top: 100px;
    width: 500px;

    height: 350px;
    border-radius: 85%;
    border: 1px solid var(--border-color);
    box-shadow: 0 10px 30px rgba(106, 17, 203, 0.3);
    background-color: var(--white);
    overflow: hidden;
    display: flex;
    justify-content: center;

    img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

}

.about-experience {
    position: absolute;
    right: -20px;
    bottom: -20px;
    width: 140px;
    height: 140px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    background: linear-gradient(45deg, var(--secondary-color), var(--primary-color));
    color: var(--white);
    border-radius: 50%;
    box-shadow: 0 10px 30px rgba(106, 17, 203, 0.3);
}

.experience-years {
    font-size: 3rem;
    font-weight: 700;
    line-height: 1;
}

.experience-text {
    font-size: 0.9rem;
    text-align: center;
}

.about-tabs {
    margin-bottom: 25px;
}

.nav-tabs {
    border-bottom: 2px solid var(--border-color);
    margin-bottom: 25px;
}

.nav-tabs .nav-item {
    margin-right: 30px;
}

.nav-tabs .nav-link {
    border: none;
    padding: 10px 0;
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--text-light);
    position: relative;
    background: transparent;
}

.nav-tabs .nav-link:after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 0;
    height: 2px;
    background: linear-gradient(to right, var(--secondary-color), var(--primary-color));
    transition: width 0.3s;
}

.nav-tabs .nav-link.active,
.nav-tabs .nav-link:hover {
    color: var(--primary-color);
    border: none;
    background: transparent;
}

.nav-tabs .nav-link.active:after,
.nav-tabs .nav-link:hover:after {
    width: 100%;
}

.tab-content h3 {
    font-size: 1.8rem;
    margin-bottom: 20px;
    color: var(--text-color);
}

.tab-content p {
    margin-bottom: 20px;
    color: var(--text-light);
}

.check-list {
    list-style: none;
    padding: 0;
    margin: 0 0 20px;
}

.check-list li {
    position: relative;
    padding-left: 30px;
    margin-bottom: 10px;
    color: var(--text-light);
}

.check-list li:before {
    content: '\f00c';
    font-family: 'Font Awesome 5 Free';
    font-weight: 900;
    position: absolute;
    left: 0;
    top: 0;
    color: var(--primary-color);
}

/* Testimonials Section */
.testimonials-section {
    padding: 90px 0;
    background-color: var(--light-bg);
}

.testimonial-item {
    background-color: var(--white);
    border-radius: var(--border-radius);
    overflow: hidden;
    padding: 30px;
    margin: 15px;
    box-shadow: var(--box-shadow);
    transition: var(--transition);
}

.testimonial-item:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
}

.testimonial-quote {
    font-size: 2rem;
    color: var(--primary-light);
    margin-bottom: 15px;
    opacity: 0.5;
}

.testimonial-content p {
    font-style: italic;
    margin-bottom: 20px;
    color: var(--text-light);
}

.testimonial-rating {
    color: var(--warning-color);
    margin-bottom: 20px;
}

.testimonial-author {
    display: flex;
    align-items: center;
}

.testimonial-author-img {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    overflow: hidden;
    margin-right: 15px;
}

.testimonial-author-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.testimonial-author-info h4 {
    font-size: 1.1rem;
    margin: 0 0 5px;
    color: var(--text-color);
}

.testimonial-author-info p {
    font-size: 0.9rem;
    margin: 0;
    color: var(--text-light);
}

/* CTA Section */
.cta-section {
    background: linear-gradient(45deg, var(--secondary-color), var(--primary-color));
    color: var(--white);
    padding: 70px 0;
}

.cta-content h2 {
    font-size: 2rem;
    margin-bottom: 10px;
}

.cta-content p {
    font-size: 1.1rem;
    opacity: 0.9;
    margin: 0;
}

.cta-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 20px;
}

/* Newsletter Section */
.newsletter-section {
    padding: 60px 0;
}

.newsletter-inner {
    background-color: var(--white);
    border-radius: var(--border-radius);
    padding: 40px;
    box-shadow: var(--box-shadow);
}

.newsletter-content h3 {
    font-size: 1.8rem;
    margin-bottom: 10px;
    color: var(--text-color);
}

.newsletter-content p {
    color: var(--text-light);
    margin: 0;
}

.newsletter-form .form-group {
    position: relative;
    margin: 0;
}

.newsletter-form input {
    height: 56px;
    border-radius: 28px;
    padding-left: 20px;
    padding-right: 150px;
    border: 1px solid var(--border-color);
    box-shadow: none;
    transition: var(--transition);
}

.newsletter-form input:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 0.2rem rgba(37, 117, 252, 0.25);
}

.newsletter-form button {
    position: absolute;
    right: 5px;
    top: 5px;
    height: 46px;
    border-radius: 23px;
    padding: 0 25px;
}

/* Responsive Adjustments */
@media (max-width: 1199.98px) {
    .hero-title {
        font-size: 3rem;
    }
    
    .section-title {
        font-size: 2.2rem;
    }
    
    .counter-number {
        font-size: 2.5rem;
    }
}

@media (max-width: 991.98px) {
    .hero-section {
        height: 500px;
    }
    
    .hero-content {
        padding: 120px 0;
    }
    
    .hero-title {
        font-size: 2.5rem;
    }
    
    .section {
        padding: 70px 0;
    }
    
    .about-experience {
        width: 120px;
        height: 120px;
    }
    
    .experience-years {
        font-size: 2.5rem;
    }
    
    .cta-buttons {
        margin-top: 20px;
    }
}

@media (max-width: 767.98px) {
    .hero-section {
        height: 450px;
    }
    
    .hero-content {
        padding: 100px 0;
        text-align: center;
        margin: 0 auto;
    }
    
    .hero-title {
        font-size: 2.2rem;
    }
    
    .hero-subtitle {
        font-size: 1rem;
    }
    
    .hero-buttons {
        justify-content: center;
    }
    
    .section {
        padding: 60px 0;
    }
    
    .section-title {
        font-size: 2rem;
    }
    
    .feature-box {
        margin-bottom: 30px;
    }
    
    .newsletter-form button {
        position: static;
        width: 100%;
        margin-top: 15px;
        border-radius: 28px;
        height: 56px;
    }
    
    .newsletter-form input {
        padding-right: 20px;
    }
}

@media (max-width: 575.98px) {
    .hero-title {
        font-size: 1.8rem;
    }
    
    .section-title {
        font-size: 1.8rem;
    }
    
    .btn-lg {
        padding: 12px 25px;
        font-size: 0.9rem;
    }
    
    .counter-number {
        font-size: 2rem;
    }
    
    .about-experience {
        width: 100px;
        height: 100px;
        right: -10px;
        bottom: -10px;
    }
    
    .experience-years {
        font-size: 2rem;
    }
    
    .experience-text {
        font-size: 0.8rem;
    }
    
    .nav-tabs .nav-item {
        margin-right: 15px;
    }
    
    .nav-tabs .nav-link {
        font-size: 1rem;
    }
}

/* تحسين محتوى قسم معلومات الجزيئات */
.molecule-info-overlay {
    position: absolute;
    left: 30px;
    top: 50%;
    transform: translateY(-50%);
    max-width: 350px;
    padding: 35px;
    background: linear-gradient(135deg, rgba(0, 20, 50, 0.85), rgba(10, 40, 80, 0.75));
    backdrop-filter: blur(10px);
    border-radius: 20px;
    z-index: 20;
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3), 0 0 25px rgba(37, 117, 252, 0.2);
    overflow: hidden;
    transition: all 0.5s ease;
}

.molecule-info-overlay:before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(37, 117, 252, 0.1), transparent 70%);
    z-index: -1;
    animation: pulse-glow 8s infinite alternate;
}

@keyframes pulse-glow {
    0% { opacity: 0.5; transform: scale(0.9); }
    100% { opacity: 1; transform: scale(1.1); }
}

.molecule-info-overlay h2 {
    font-size: 2.2rem;
    margin-bottom: 15px;
    color: var(--white);
    font-weight: 700;
    background: linear-gradient(45deg, #ffffff, #88b8ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-shadow: 0 2px 10px rgba(255, 255, 255, 0.1);
}

.molecule-info-overlay p {
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 25px;
    line-height: 1.7;
    font-size: 1.05rem;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
}

.molecule-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 25px;
}

.molecule-badge {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 0.85rem;
    background: rgba(255, 255, 255, 0.15);
    color: var(--white);
    backdrop-filter: blur(5px);
    border: 1px solid rgba(255, 255, 255, 0.05);
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.molecule-badge:hover {
    background: rgba(255, 255, 255, 0.25);
    transform: translateY(-3px);
    box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
}

.molecule-btn {
    display: inline-block;
    padding: 12px 28px;
    background: linear-gradient(45deg, var(--secondary-color), var(--primary-color));
    color: var(--white);
    border-radius: 30px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    font-size: 1rem;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    box-shadow: 0 5px 15px rgba(37, 117, 252, 0.4);
    position: relative;
    overflow: hidden;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

.molecule-btn i {
    font-size: 1.2rem;
    transition: transform 0.3s ease;
}

.molecule-btn:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(37, 117, 252, 0.5);
}

.molecule-btn:hover i {
    transform: translateX(5px);
}

.molecule-btn:after {
    content: '';
    position: absolute;
    width: 30px;
    height: 200px;
    background: rgba(255, 255, 255, 0.3);
    transform: rotate(35deg);
    top: -50px;
    left: -100px;
    transition: all 0.6s ease;
}

.molecule-btn:hover:after {
    left: 120%;
}

.molecule-info-specs {
    margin-bottom: 25px;
    background: rgba(0, 0, 0, 0.2);
    border-radius: 10px;
    padding: 15px;
    backdrop-filter: blur(5px);
}

.molecule-spec-item {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.molecule-spec-item:last-child {
    border-bottom: none;
}

.molecule-spec-label {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.9rem;
}

.molecule-spec-value {
    color: #ffffff;
    font-weight: 600;
    font-size: 0.9rem;
}

/* Animation to make the box float slightly */
.wow.fadeInLeft.animated {
    animation: float-animation 6s ease-in-out infinite !important;
}

@keyframes float-animation {
    0% { transform: translateY(-50%) translateX(0); }
    50% { transform: translateY(-50%) translateX(10px); }
    100% { transform: translateY(-50%) translateX(0); }
}
</style>

<!-- 3D Model Showcase Hero Section - New and Improved -->
<section class="immersive-3d-section">
    <div class="glowing-particles">
        <?php for ($i = 0; $i < 20; $i++): ?>
        <div class="particle" style="
            top: <?php echo rand(5, 95); ?>%;
            left: <?php echo rand(5, 95); ?>%;
            width: <?php echo rand(3, 8); ?>px;
            height: <?php echo rand(3, 8); ?>px;
            animation-duration: <?php echo rand(6, 15); ?>s;
            animation-delay: <?php echo rand(0, 5); ?>s;
        "></div>
        <?php endfor; ?>
    </div>
    
    <div class="container">
    <div class="molecule-info-overlay wow fadeInLeft animated">
        <h2>Explore 3D Molecules</h2>
        <p>Interact with our chemical compounds in an immersive 3D experience. Rotate, zoom, and examine molecular structures in detail.</p>
        
        <div class="molecule-info-specs">
            <div class="molecule-spec-item">
                <span class="molecule-spec-label">Chemical Formula</span>
                <span class="molecule-spec-value">C<sub>8</sub>H<sub>10</sub>N<sub>4</sub>O<sub>2</sub></span>
            </div>
            <div class="molecule-spec-item">
                <span class="molecule-spec-label">Molecular Weight</span>
                <span class="molecule-spec-value">194.19 g/mol</span>
            </div>
            <div class="molecule-spec-item">
                <span class="molecule-spec-label">Product Purity</span>
                <span class="molecule-spec-value">99.9%</span>
            </div>
        </div>
        
        <div class="molecule-badges">
            <span class="molecule-badge">Interactive</span>
            <span class="molecule-badge">High Precision</span>
            <span class="molecule-badge">Educational</span>
        </div>
        
        <a href="products.php" class="molecule-btn">
            Browse Products
            <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</div>

        
        <div class="molecule-3d-container">
            <div id="homepage-model-viewer">
                <!-- Fallback content for no JavaScript -->
                <noscript>
                    <div class="fallback-content">
                        <div class="fallback-images">
                            <img src="img/lab-image.png" alt="Laboratory image" class="active-fallback-img">
                        </div>
                        <p class="fallback-message">Interactive 3D models showcase our molecular structures. Enable JavaScript to interact with models.</p>
                    </div>
                </noscript>
            </div>
            
            <div class="zoom-controls">
                <button class="zoom-btn" id="zoom-in">
                    <i class="fas fa-search-plus"></i>
                </button>
                <button class="zoom-btn" id="zoom-out">
                    <i class="fas fa-search-minus"></i>
                </button>
                <button class="zoom-btn" id="reset-view">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
            
            <div class="rotate-hint">
                <i class="fas fa-sync-alt"></i>
                <span>Click and drag to rotate</span>
            </div>
        </div>
        
        <div class="molecules-carousel owl-carousel">
            <div class="molecule-thumbnail active" data-molecule="molecule1">
                <div class="molecule-thumbnail-inner">
                    <div class="molecule-thumbnail-icon">
                        <i class="fas fa-atom"></i>
                    </div>
                    <h4>Caffeine</h4>
                </div>
            </div>
            <div class="molecule-thumbnail" data-molecule="molecule2">
                <div class="molecule-thumbnail-inner">
                    <div class="molecule-thumbnail-icon">
                        <i class="fas fa-vial"></i>
                    </div>
                    <h4>Aspirin</h4>
                </div>
            </div>
            <div class="molecule-thumbnail" data-molecule="molecule3">
                <div class="molecule-thumbnail-inner">
                    <div class="molecule-thumbnail-icon">
                        <i class="fas fa-prescription-bottle"></i>
                    </div>
                    <h4>Paracetamol</h4>
                </div>
            </div>
            <div class="molecule-thumbnail" data-molecule="molecule4">
                <div class="molecule-thumbnail-inner">
                    <div class="molecule-thumbnail-icon">
                        <i class="fas fa-pills"></i>
                    </div>
                    <h4>Ibuprofen</h4>
                </div>
            </div>
            <div class="molecule-thumbnail" data-molecule="molecule5">
                <div class="molecule-thumbnail-inner">
                    <div class="molecule-thumbnail-icon">
                        <i class="fas fa-capsules"></i>
                    </div>
                    <h4>Glucose</h4>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Feature Highlights - Enhanced -->
<section class="features-section">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-subtitle">Why Choose Us</span>
            <h2 class="section-title">Our Key Features</h2>
            <div class="section-title-divider"></div>
            <p class="section-description">Discover the unique advantages that set our chemical products apart from the competition</p>
        </div>
        
        <div class="row features-row">
            <div class="col-lg-3 col-md-6">
                <div class="feature-box wow fadeInUp" data-wow-delay="0.1s">
                    <div class="feature-icon">
                        <i class="fas fa-flask"></i>
                    </div>
                    <h3>High Purity</h3>
                    <p>All our chemical products meet the highest industry purity standards with 99.9% purity guaranteed</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="feature-box wow fadeInUp" data-wow-delay="0.2s">
                    <div class="feature-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h3>Fast Delivery</h3>
                    <p>Quick and secure shipping for all your chemical supply needs with temperature-controlled transport</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="feature-box wow fadeInUp" data-wow-delay="0.3s">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Safety First</h3>
                    <p>Rigorous safety protocols in handling and packaging all products with comprehensive MSDS</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="feature-box wow fadeInUp" data-wow-delay="0.4s">
                    <div class="feature-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h3>Certified Quality</h3>
                    <p>All products undergo rigorous testing and certification process with ISO 9001 standards</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Hero Section with Parallax Effect -->
<div class="hero-section">
    <div class="hero-background" data-parallax="scroll" data-image-src="img/hero-bg.jpg"></div>
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Premium Chemical Products</h1>
            <p class="hero-subtitle">Your trusted source for high-quality chemical compounds, laboratory equipment, and industrial supplies.</p>
            <div class="hero-buttons">
                <a href="products.php" class="btn btn-primary btn-lg">Explore Products</a>
                <a href="about.php" class="btn btn-outline btn-lg">Learn More</a>
            </div>
        </div>
    </div>
</div>

<!-- Featured Products Carousel -->
<section class="featured-products-section">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-subtitle">Our Best Selection</span>
            <h2 class="section-title">Featured Products</h2>
            <div class="section-title-divider"></div>
        </div>
        
        <div class="featured-products-slider owl-carousel">
            <?php
            // Get featured products (limit to 8 for carousel)
            $featured_products = get_all_products(8);
            
            foreach($featured_products as $product):
                // Get product image path with fallbacks
                $image_path = get_product_image_path($product['image_url']);
                $in_stock = $product['stock_quantity'] > 0;
            ?>
            <div class="product-card">
                <div class="product-badges">
                    <?php if (!$in_stock): ?>
                    <span class="badge badge-sold-out">Out of Stock</span>
                    <?php endif; ?>
                    <?php if (isset($product['is_new']) && $product['is_new']): ?>
                    <span class="badge badge-new">New</span>
                    <?php endif; ?>
                    <?php if (isset($product['discount']) && $product['discount'] > 0): ?>
                    <span class="badge badge-sale">-<?php echo $product['discount']; ?>%</span>
                    <?php endif; ?>
                </div>
                
                <div class="product-img">
                    <a href="product.php?id=<?php echo $product['id']; ?>">
                        <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" loading="lazy">
                    </a>
                    <div class="product-actions">
                        <button class="action-btn quick-view" data-product-id="<?php echo $product['id']; ?>" title="Quick View">
                            <i class="fas fa-eye"></i>
                        </button>
                        <?php if ($in_stock): ?>
                        <button class="action-btn add-to-cart" onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', <?php echo $product['price']; ?>, 1)" title="Add to Cart">
                            <i class="fas fa-cart-plus"></i>
                        </button>
                        <?php endif; ?>
                        <button class="action-btn add-to-wishlist" data-product-id="<?php echo $product['id']; ?>" title="Add to Wishlist">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                </div>
                
                <div class="product-info">
                    <div class="product-category"><?php echo htmlspecialchars($product['category']); ?></div>
                    <h3 class="product-name">
                        <a href="product.php?id=<?php echo $product['id']; ?>">
                            <?php echo htmlspecialchars($product['name']); ?>
                        </a>
                    </h3>
                    <div class="product-price">
                        <?php if (isset($product['old_price']) && $product['old_price'] > $product['price']): ?>
                        <span class="old-price">$<?php echo number_format($product['old_price'], 2); ?></span>
                        <?php endif; ?>
                        <span class="current-price">$<?php echo number_format($product['price'], 2); ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="products.php" class="btn btn-primary">View All Products</a>
        </div>
    </div>
</section>

<!-- Categories Section with Card Hover Effects -->
<section class="categories-section">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-subtitle">Browse By</span>
            <h2 class="section-title">Product Categories</h2>
            <div class="section-title-divider"></div>
        </div>
        
        <div class="row categories-grid">
            <?php
            $categories = get_all_categories();
            foreach($categories as $category):
            ?>
            <div class="col-lg-4 col-md-6">
                <div class="category-card wow fadeInUp">
                    <div class="category-card-bg" style="background-image: url('img/products/3606000569232_GAL_3_EN.png');"></div>
                    <div class="category-card-content">
                        <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                        <p><?php echo htmlspecialchars($category['description']); ?></p>
                        <a href="products.php?category=<?php echo urlencode($category['name']); ?>" class="btn btn-outline">Browse Products</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Statistics Counter Section - Modern Design -->
<section class="counter-section" data-parallax="scroll" data-image-src="img/stats-bg.jpg">
    <!-- Wave Effect Elements -->
    <div class="wave-bg wave-1"></div>
    <div class="wave-bg wave-2"></div>
    <div class="wave-bg wave-3"></div>
    
    <div class="container">
        <div class="row">
            <div class="col-lg-2 col-md-4 col-6">
                <div class="counter-item wow fadeInUp" data-wow-delay="0.1s">
                    <div class="counter-icon">
                        <i class="fas fa-flask"></i>
                    </div>
                    <div class="counter-number" data-count="3782">3782</div>
                    <h4>Chemicals</h4>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-6">
                <div class="counter-item wow fadeInUp" data-wow-delay="0.2s">
                    <div class="counter-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="counter-number" data-count="9547">9547</div>
                    <h4>Clients</h4>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-6">
                <div class="counter-item wow fadeInUp" data-wow-delay="0.3s">
                    <div class="counter-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <div class="counter-number" data-count="21463">21463</div>
                    <h4>Deliveries</h4>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-6">
                <div class="counter-item wow fadeInUp" data-wow-delay="0.4s">
                    <div class="counter-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <div class="counter-number" data-count="36">16</div>
                    <h4>Years</h4>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-6">
                <div class="counter-item wow fadeInUp" data-wow-delay="0.5s">
                    <div class="counter-icon">
                        <i class="fas fa-microscope"></i>
                    </div>
                    <div class="counter-number" data-count="127">127</div>
                    <h4>Labs</h4>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-6">
                <div class="counter-item wow fadeInUp" data-wow-delay="0.6s">
                    <div class="counter-icon">
                        <i class="fas fa-globe"></i>
                    </div>
                    <div class="counter-number" data-count="42">42</div>
                    <h4>Countries</h4>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section with Animated Tabs -->
<section class="about-section">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-subtitle">Our Story</span>
            <h2 class="section-title">Why Choose Chemix?</h2>
            <div class="section-title-divider"></div>
        </div>
        
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="about-image wow fadeInLeft">
                    <img src="img/lab-image.png" alt="Chemical Lab" class="img-fluid rounded shadow" width="50px" height="90px">
                    <div class="about-experience">
                        <span class="experience-years">25</span>
                        <span class="experience-text">Years of Excellence</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-content wow fadeInRight">
                    <div class="about-tabs">
                        <ul class="nav nav-tabs" id="aboutTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="quality-tab" data-toggle="tab" href="#quality" role="tab">Quality</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="support-tab" data-toggle="tab" href="#support" role="tab">Support</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="innovation-tab" data-toggle="tab" href="#innovation" role="tab">Innovation</a>
                            </li>
                        </ul>
                        
                        <div class="tab-content" id="aboutTabContent">
                            <div class="tab-pane fade show active" id="quality" role="tabpanel">
                                <h3>Industry Leading Quality</h3>
                                <p>At Chemix, we are committed to providing the highest quality chemical products for research, education, and industrial applications. Our strict quality control ensures that every product meets or exceeds industry standards.</p>
                                <ul class="check-list">
                                    <li>ISO 9001 certified processes</li>
                                    <li>Rigorous quality control testing</li>
                                    <li>Batch-to-batch consistency</li>
                                    <li>Industry leading purity standards</li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="support" role="tabpanel">
                                <h3>Expert Support</h3>
                                <p>Our team of chemical experts is always available to provide guidance and support for your specific needs. Whether you're looking for technical specifications or application advice, we're here to help.</p>
                                <ul class="check-list">
                                    <li>Dedicated customer support team</li>
                                    <li>Technical consultations available</li>
                                    <li>Application-specific guidance</li>
                                    <li>24/7 emergency support</li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="innovation" role="tabpanel">
                                <h3>Continuous Innovation</h3>
                                <p>We constantly invest in research and development to bring you the latest chemical innovations and solutions. Our state-of-the-art laboratories work tirelessly to improve existing products and develop new ones.</p>
                                <ul class="check-list">
                                    <li>Advanced R&D facilities</li>
                                    <li>Partnerships with leading universities</li>
                                    <li>Custom solution development</li>
                                    <li>Sustainable production initiatives</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <a href="about.php" class="btn btn-primary mt-4">Learn More About Us</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials-section">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-subtitle">Client Feedback</span>
            <h2 class="section-title">What Our Customers Say</h2>
            <div class="section-title-divider"></div>
        </div>
        
        <div class="testimonials-slider owl-carousel">
            <div class="testimonial-item">
                <div class="testimonial-content">
                    <div class="testimonial-quote">
                        <i class="fas fa-quote-left"></i>
                    </div>
                    <p>Chemix products have consistently met our laboratory's high standards. Their attention to detail and quality control is exceptional.</p>
                    <div class="testimonial-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <div class="testimonial-author">
                    <div class="testimonial-author-img">
                        <img src="img/testimonials/testimonial-1.jpg" alt="Dr. Robert Chen">
                    </div>
                    <div class="testimonial-author-info">
                        <h4>Dr. Robert Chen</h4>
                        <p>Research Scientist, Stanford University</p>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-item">
                <div class="testimonial-content">
                    <div class="testimonial-quote">
                        <i class="fas fa-quote-left"></i>
                    </div>
                    <p>The technical support team at Chemix is incredible. They've helped us optimize our processes and select the right products for our specific applications.</p>
                    <div class="testimonial-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <div class="testimonial-author">
                    <div class="testimonial-author-img">
                        <img src="img/testimonials/testimonial-2.jpg" alt="Sarah Johnson">
                    </div>
                    <div class="testimonial-author-info">
                        <h4>Sarah Johnson</h4>
                        <p>Lab Director, BioTech Industries</p>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-item">
                <div class="testimonial-content">
                    <div class="testimonial-quote">
                        <i class="fas fa-quote-left"></i>
                    </div>
                    <p>Fast delivery, excellent packaging, and superior quality products. Chemix has been our trusted supplier for over a decade now.</p>
                    <div class="testimonial-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                </div>
                <div class="testimonial-author">
                    <div class="testimonial-author-img">
                        <img src="img/testimonials/testimonial-3.jpg" alt="Michael Peterson">
                    </div>
                    <div class="testimonial-author-info">
                        <h4>Michael Peterson</h4>
                        <p>Purchasing Manager, PharmaCorp</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="cta-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="cta-content">
                    <h2>Ready to elevate your research with premium chemicals?</h2>
                    <p>Browse our catalog of high-quality products or contact our experts for personalized assistance.</p>
                </div>
            </div>
            <div class="col-lg-4 text-lg-right">
                <div class="cta-buttons">
                    <a href="products.php" class="btn btn-light btn-lg">Shop Now</a>
                    <a href="contact.php" class="btn btn-outline-light btn-lg">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="newsletter-section">
    <div class="container">
        <div class="newsletter-inner">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="newsletter-content">
                        <h3>Subscribe to Our Newsletter</h3>
                        <p>Stay updated with our latest products, promotions, and chemical industry news.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <form class="newsletter-form" action="subscribe.php" method="post">
                        <div class="form-group">
                            <input type="email" name="email" placeholder="Your Email Address" required class="form-control">
                            <button type="submit" class="btn btn-primary">Subscribe</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- WOW.js for animations and OwlCarousel for sliders -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.parallax-scroll/1.0.0/jquery.parallax-scroll.min.js"></script>

<!-- Homepage Scripts -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize WOW.js for animations
    new WOW().init();
    
    // Initialize Featured Products Carousel
    $('.featured-products-slider').owlCarousel({
        loop: true,
        margin: 20,
        nav: true,
        dots: false,
        autoplay: true,
        autoplayTimeout: 5000,
        autoplayHoverPause: true,
        navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>'],
        responsive: {
            0: { items: 1 },
            576: { items: 2 },
            768: { items: 3 },
            992: { items: 4 }
        }
    });
    
    // Initialize Testimonials Carousel
    $('.testimonials-slider').owlCarousel({
        loop: true,
        margin: 30,
        nav: false,
        dots: true,
        autoplay: true,
        autoplayTimeout: 6000,
        responsive: {
            0: { items: 1 },
            768: { items: 2 },
            992: { items: 3 }
        }
    });
    
    // Animate Counter Numbers
    const counterNumberElements = document.querySelectorAll('.counter-number');
    
    const animateCounters = () => {
        counterNumberElements.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-count'));
            const duration = 2000; // 2 seconds
            const step = target / (duration / 50); // Update every 50ms
            
            let current = 0;
            const timer = setInterval(() => {
                current += step;
                counter.textContent = Math.round(current);
                
                if (current >= target) {
                    counter.textContent = target;
                    clearInterval(timer);
                }
            }, 50);
        });
    };
    
    // Start counter animation when the section is in view
    const counterSection = document.querySelector('.counter-section');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounters();
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    
    if (counterSection) {
        observer.observe(counterSection);
    }
    
    // Load homepage model viewer
    if (typeof initHomepageModelViewer === 'function') {
        initHomepageModelViewer();
    }
    
    // Enhanced 3D Model Viewer with zoom controls
    let currentScale = 1.3; // Initial scale
    const modelViewer = document.getElementById('homepage-model-viewer');
    const zoomIn = document.getElementById('zoom-in');
    const zoomOut = document.getElementById('zoom-out');
    const resetView = document.getElementById('reset-view');
    
    if (modelViewer && zoomIn && zoomOut && resetView) {
        zoomIn.addEventListener('click', function() {
            currentScale += 0.1;
            if (currentScale > 2) currentScale = 2;
            modelViewer.style.transform = `scale(${currentScale})`;
        });
        
        zoomOut.addEventListener('click', function() {
            currentScale -= 0.1;
            if (currentScale < 0.8) currentScale = 0.8;
            modelViewer.style.transform = `scale(${currentScale})`;
        });
        
        resetView.addEventListener('click', function() {
            currentScale = 1.3;
            modelViewer.style.transform = `scale(${currentScale})`;
            
            // If model viewer has a reset function, call it here
            if (typeof resetModelViewer === 'function') {
                resetModelViewer();
            }
        });
    }
    
    // Molecule thumbnail carousel
    $('.molecules-carousel').owlCarousel({
        loop: false,
        margin: 10,
        nav: false,
        dots: false,
        center: false,
        responsive: {
            0: { items: 2 },
            576: { items: 3 },
            768: { items: 4 },
            992: { items: 5 }
        }
    });
    
    // Handle thumbnail clicks
    const moleculeThumbnails = document.querySelectorAll('.molecule-thumbnail');
    if (moleculeThumbnails.length) {
        moleculeThumbnails.forEach(thumbnail => {
            thumbnail.addEventListener('click', function() {
                // Remove active class from all thumbnails
                moleculeThumbnails.forEach(thumb => thumb.classList.remove('active'));
                
                // Add active class to clicked thumbnail
                this.classList.add('active');
                
                // Get molecule ID
                const moleculeId = this.getAttribute('data-molecule');
                
                // If we have a function to change the model, call it here
                if (typeof changeMoleculeModel === 'function') {
                    changeMoleculeModel(moleculeId);
                }
            });
        });
    }
    
    // Hide the rotation hint after 5 seconds
    setTimeout(() => {
        const rotateHint = document.querySelector('.rotate-hint');
        if (rotateHint) {
            rotateHint.style.opacity = '0';
            setTimeout(() => {
                rotateHint.style.display = 'none';
            }, 1000);
        }
    }, 5000);
});
</script>

<!-- Include the homepage model viewer script -->
<script src="js/homepage-model-viewer.js"></script>

<?php
require_once 'includes/footer.php';
?> 