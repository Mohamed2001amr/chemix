# Chemix - Chemical Supply E-Commerce Website

This is a fully functional e-commerce website for a chemical supply company called Chemix. The website allows users to browse, search, and purchase chemical products online.

## Features

- **User Authentication System**
  - Secure login/registration with CSRF protection
  - Password hashing and verification
  - Remember me functionality
  - Rate limiting to prevent brute force attacks
  - User profiles and role-based access

- **Product Management**
  - Browse products by category
  - Filter products by price range
  - Sort products by name or price
  - View detailed product information
  - Interactive 3D models for chemical products

- **Shopping Cart and Checkout**
  - Add products to cart
  - Adjust quantities
  - Secure checkout process
  - Order history tracking

- **Content Pages**
  - About Us page
  - Contact form with validation
  - Responsive design

## Technology Stack

- **Backend:** PHP 7.4+
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript
- **3D Visualization:** Three.js
- **Icons:** Font Awesome
- **Security:** CSRF protection, prepared statements, rate limiting

## Installation Instructions

1. Clone this repository to your web server directory
2. Import the database schema from `database.sql`
3. Configure your database connection in `includes/db_connection.php`
4. Create the following directories with write permissions:
   - `uploads/products`
   - `uploads/models`
5. Access the website through your web browser

## Default Admin Account

- **Email:** admin@chemix.com
- **Password:** admin123

## Directory Structure

- `css/` - Stylesheet files
- `img/` - Static images
- `js/` - JavaScript files
- `includes/` - PHP includes and functions
- `uploads/` - User uploaded files
- `admin/` - Admin panel files

## Security Features

- CSRF tokens for all forms
- Prepared statements for database queries
- Password hashing using PHP's secure functions
- Rate limiting for login attempts
- Input sanitization

## 3D Model Viewer

The website includes an interactive 3D model viewer that allows customers to view chemical compounds and structures in three dimensions. The viewer supports:

- Rotating, zooming, and panning
- Wireframe toggle
- Auto-rotation
- Responsive design

## Contact

For questions or support, please contact:
- Email: info@chemix.com
- Phone: +1 (555) 123-4567 