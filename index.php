<?php
session_start();
$__CURRENT_USER = isset($_SESSION['user']) ? $_SESSION['user'] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jessa & Joannah - Professional Makeup Artistry</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Global Styles */
        :root {
            --primary: #ffb7c5; /* Soft pink */
            --secondary: #d4a5c0; /* Muted lavender */
            --accent: #f8e1e7; /* Light pink */
            --dark: #8b5a7c; /* Deep mauve */
            --light: #fff9fb; /* Off-white with pink tint */
            --text: #5a4a4f; /* Soft brown for text */
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background-color: var(--light);
            color: var(--text);
            line-height: 1.6;
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        /* Header & Navigation */
        header {
            background-color: white;
            box-shadow: 0 2px 15px rgba(139, 90, 124, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
        }
        
        .logo {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark);
            font-family: 'Dancing Script', cursive;
        }
        
        .logo span {
            color: var(--primary);
        }
        
        nav ul {
            display: flex;
            list-style: none;
        }
        
        nav ul li {
            margin-left: 25px;
        }
        
        nav ul li a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 500;
            transition: color 0.3s;
            position: relative;
        }
        
        nav ul li a:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background-color: var(--primary);
            transition: width 0.3s;
        }
        
        nav ul li a:hover {
            color: var(--primary);
        }
        
        nav ul li a:hover:after {
            width: 100%;
        }
        
        .nav-icons {
            display: flex;
            align-items: center;
        }
        
        .nav-icons a {
            margin-left: 15px;
            color: var(--dark);
            font-size: 18px;
            position: relative;
            transition: color 0.3s;
        }
        
        .nav-icons a:hover {
            color: var(--primary);
        }
        
        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: var(--primary);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(255, 183, 197, 0.7), rgba(212, 165, 192, 0.7)), url('https://images.unsplash.com/photo-1596462502278-27bfdc403348?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1180&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 120px 0;
            text-align: center;
        }
        
        .hero h1 {
            font-size: 48px;
            margin-bottom: 20px;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.2);
            font-family: 'Dancing Script', cursive;
        }
        
        .hero p {
            font-size: 20px;
            max-width: 700px;
            margin: 0 auto 30px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
        }
        
        .btn {
            display: inline-block;
            background-color: var(--primary);
            color: white;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(255, 183, 197, 0.3);
        }
        
        .btn:hover {
            background-color: var(--secondary);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(255, 183, 197, 0.4);
        }
        
        /* Sections */
        section {
            padding: 80px 0;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .section-title h2 {
            font-size: 36px;
            color: var(--dark);
            margin-bottom: 15px;
            position: relative;
            display: inline-block;
            font-family: 'Dancing Script', cursive;
        }
        
        .section-title h2:after {
            content: '';
            position: absolute;
            width: 60%;
            height: 3px;
            background: linear-gradient(to right, transparent, var(--primary), transparent);
            bottom: -10px;
            left: 20%;
        }
        
        .section-title p {
            max-width: 700px;
            margin: 25px auto 0;
            color: var(--text);
        }
        
        /* Services */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .service-card {
            background-color: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(139, 90, 124, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid var(--accent);
        }
        
        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(139, 90, 124, 0.15);
        }
        
        .service-img {
            height: 200px;
            background-color: var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--dark);
            font-size: 40px;
            overflow: hidden;
        }
        
        .service-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .service-content {
            padding: 25px;
        }
        
        .service-content h3 {
            font-size: 22px;
            margin-bottom: 15px;
            color: var(--dark);
            font-family: 'Dancing Script', cursive;
        }
        
        .service-content ul {
            list-style: none;
            margin-bottom: 20px;
        }
        
        .service-content ul li {
            margin-bottom: 8px;
            position: relative;
            padding-left: 25px;
        }
        
        .service-content ul li:before {
            content: "♥";
            position: absolute;
            left: 0;
            color: var(--primary);
            font-weight: bold;
        }
        
        .service-price {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px dashed var(--accent);
        }
        
        .price {
            font-size: 24px;
            font-weight: 700;
            color: var(--dark);
        }
        
        /* Products */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }
        
        .product-card {
            background-color: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(139, 90, 124, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid var(--accent);
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 25px rgba(139, 90, 124, 0.15);
        }
        
        .product-img {
            height: 200px;
            background-color: var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--dark);
            font-size: 40px;
            overflow: hidden;
        }
        
        .product-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .product-content {
            padding: 20px;
        }
        
        .product-content h3 {
            font-size: 18px;
            margin-bottom: 10px;
            color: var(--dark);
        }
        
        .product-price {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
        }
        
        .original-price {
            text-decoration: line-through;
            color: #999;
            font-size: 14px;
        }
        
        .current-price {
            font-size: 20px;
            font-weight: 700;
            color: var(--dark);
        }
        
        .add-to-cart {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 20px;
            cursor: pointer;
            transition: background-color 0.3s;
            font-weight: 600;
        }
        
        .add-to-cart:hover {
            background-color: var(--secondary);
        }
        
        /* Artists */
        .artists-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .artist-card {
            background-color: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(139, 90, 124, 0.1);
            border: 1px solid var(--accent);
        }
        
        .artist-img {
            height: 300px;
            background-color: var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--dark);
            font-size: 60px;
            overflow: hidden;
        }
        
        .artist-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .artist-content {
            padding: 25px;
        }
        
        .artist-content h3 {
            font-size: 22px;
            margin-bottom: 5px;
            color: var(--dark);
            font-family: 'Dancing Script', cursive;
        }
        
        .artist-specialty {
            color: var(--primary);
            margin-bottom: 10px;
            font-weight: 500;
        }
        
        .rating {
            color: #ffc107;
            margin-bottom: 15px;
        }
        
        /* Gallery */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
        }
        
        .gallery-item {
            height: 250px;
            background-color: var(--accent);
            border-radius: 15px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--dark);
            font-size: 40px;
            transition: transform 0.3s;
        }
        
        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .gallery-item:hover {
            transform: scale(1.03);
        }
        
        /* Social Media */
        .social-media {
            text-align: center;
            margin: 40px 0;
        }
        
        .social-icons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }
        
        .social-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            color: white;
            border-radius: 50%;
            font-size: 20px;
            transition: transform 0.3s, box-shadow 0.3s;
            text-decoration: none;
        }
        
        .social-icon:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(255, 183, 197, 0.4);
        }
        
        /* Footer */
        footer {
            background: linear-gradient(to right, var(--dark), var(--secondary));
            color: white;
            padding: 60px 0 20px;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }
        
        .footer-column h3 {
            font-size: 18px;
            margin-bottom: 20px;
            color: var(--primary);
            font-family: 'Dancing Script', cursive;
        }
        
        .footer-column ul {
            list-style: none;
        }
        
        .footer-column ul li {
            margin-bottom: 10px;
        }
        
        .footer-column ul li a {
            color: #f0f0f0;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-column ul li a:hover {
            color: var(--primary);
        }
        
        .contact-info {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            color: #f0f0f0;
        }
        
        .contact-info i {
            margin-right: 10px;
            color: var(--primary);
        }
        
        .copyright {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: #e0e0e0;
            font-size: 14px;
        }
        
        /* Shopping Cart */
        .cart-modal {
            position: fixed;
            top: 0;
            right: -400px;
            width: 380px;
            height: 100vh;
            background-color: white;
            box-shadow: -5px 0 15px rgba(0,0,0,0.1);
            transition: right 0.3s;
            z-index: 1000;
            overflow-y: auto;
        }
        
        .cart-modal.active {
            right: 0;
        }
        
        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            border-bottom: 1px solid var(--accent);
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
        }
        
        .close-cart {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: white;
        }
        
        .cart-items {
            padding: 20px;
        }
        
        .cart-item {
            display: flex;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--accent);
        }
        
        .cart-item-img {
            width: 80px;
            height: 80px;
            background-color: var(--accent);
            margin-right: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--dark);
            border-radius: 10px;
            overflow: hidden;
        }
        
        .cart-item-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .cart-item-details {
            flex: 1;
        }
        
        .cart-item-details h4 {
            margin-bottom: 5px;
            color: var(--dark);
        }
        
        .cart-item-price {
            color: var(--secondary);
            font-weight: 600;
        }
        
        .cart-item-quantity {
            display: flex;
            align-items: center;
            margin-top: 10px;
        }
        
        .quantity-btn {
            width: 25px;
            height: 25px;
            background-color: var(--accent);
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
        
        .quantity-input {
            width: 40px;
            text-align: center;
            margin: 0 5px;
            border: 1px solid var(--accent);
            padding: 3px;
            border-radius: 5px;
        }
        
        .remove-item {
            background: none;
            border: none;
            color: #ff6b6b;
            cursor: pointer;
            margin-left: 10px;
        }
        
        .cart-total {
            padding: 20px;
            border-top: 1px solid var(--accent);
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        
        .total-row.final {
            font-weight: 700;
            font-size: 18px;
            border-top: 1px solid var(--accent);
            padding-top: 10px;
            margin-top: 10px;
            color: var(--dark);
        }
        
        .checkout-btn {
            width: 100%;
            margin-top: 20px;
        }
        
        /* Overlay */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            z-index: 999;
            display: none;
        }
        
        .overlay.active {
            display: block;
        }
        
        /* Login/Register Modal */
        .auth-modal {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: white;
            width: 400px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(139, 90, 124, 0.2);
            z-index: 1001;
            display: none;
            overflow: hidden;
            border: 1px solid var(--accent);
        }
        
        .auth-modal.active {
            display: block;
        }
        
        .auth-header {
            display: flex;
            border-bottom: 1px solid var(--accent);
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
        }
        
        .auth-tab {
            flex: 1;
            text-align: center;
            padding: 15px;
            cursor: pointer;
            background: none;
            border: none;
            font-size: 16px;
            font-weight: 600;
            color: white;
            transition: background-color 0.3s;
        }
        
        .auth-tab.active {
            background-color: rgba(255,255,255,0.2);
        }
        
        .auth-content {
            padding: 30px;
        }
        
        .auth-form {
            display: none;
        }
        
        .auth-form.active {
            display: block;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: var(--dark);
        }
        
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--accent);
            border-radius: 8px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            border-color: var(--primary);
            outline: none;
        }
        
        .close-auth {
            position: absolute;
            top: 15px;
            right: 15px;
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: white;
        }
        
        /* Profile Modal */
        .profile-modal {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: white;
            width: 500px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(139, 90, 124, 0.2);
            z-index: 1001;
            display: none;
            overflow: hidden;
            border: 1px solid var(--accent);
        }
        
        .profile-modal.active {
            display: block;
        }
        
        .profile-header {
            padding: 20px;
            border-bottom: 1px solid var(--accent);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
        }
        
        .profile-content {
            padding: 30px;
        }
        
        .profile-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .profile-info-item {
            margin-bottom: 15px;
        }
        
        .profile-info-item label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
            color: var(--secondary);
        }
        
        .profile-info-item span {
            display: block;
            padding: 8px;
            background-color: var(--light);
            border-radius: 8px;
            border: 1px solid var(--accent);
        }
        
        .logout-btn {
            background-color: #ff6b6b;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 20px;
            transition: background-color 0.3s;
        }
        
        .logout-btn:hover {
            background-color: #ff5252;
        }
        
        /* Booking Modal */
        .booking-modal {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: white;
            width: 500px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(139, 90, 124, 0.2);
            z-index: 1001;
            display: none;
            overflow: hidden;
            border: 1px solid var(--accent);
        }
        
        .booking-modal.active {
            display: block;
        }
        
        .booking-header {
            padding: 20px;
            border-bottom: 1px solid var(--accent);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
        }
        
        .booking-content {
            padding: 30px;
        }
        
        /* Artist Portfolio Modal */
        .portfolio-modal {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: white;
            width: 700px;
            max-height: 90vh;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(139, 90, 124, 0.2);
            z-index: 1001;
            display: none;
            overflow: hidden;
            border: 1px solid var(--accent);
            overflow-y: auto;
        }
        
        .portfolio-modal.active {
            display: block;
        }
        
        .portfolio-header {
            padding: 20px;
            border-bottom: 1px solid var(--accent);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
        }
        
        .portfolio-content {
            padding: 30px;
        }
        
        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        
        .portfolio-item {
            height: 180px;
            background-color: var(--accent);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--dark);
            font-size: 30px;
            overflow: hidden;
        }
        
        .portfolio-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .artist-details {
            margin: 20px 0;
        }
        
        .artist-details h3 {
            color: var(--dark);
            margin-bottom: 10px;
        }
        
        .artist-details p {
            margin-bottom: 10px;
            line-height: 1.6;
        }
        
        /* Checkout Page */
        .checkout-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .checkout-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }
        
        .checkout-section {
            background-color: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 20px rgba(139, 90, 124, 0.1);
            border: 1px solid var(--accent);
        }
        
        .checkout-section h2 {
            margin-bottom: 20px;
            color: var(--secondary);
        }
        
        .order-summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--accent);
        }
        
        .order-total {
            display: flex;
            justify-content: space-between;
            font-weight: 700;
            font-size: 18px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid var(--accent);
            color: var(--dark);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header-top {
                flex-direction: column;
                padding: 15px 0;
            }
            
            nav ul {
                margin-top: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            nav ul li {
                margin: 5px 10px;
            }
            
            .nav-icons {
                margin-top: 15px;
            }
            
            .hero h1 {
                font-size: 36px;
            }
            
            .cart-modal {
                width: 100%;
            }
            
            .auth-modal, .profile-modal, .booking-modal, .portfolio-modal {
                width: 90%;
            }
            
            .checkout-grid {
                grid-template-columns: 1fr;
            }
            
            .profile-info {
                grid-template-columns: 1fr;
            }
            
            .portfolio-modal {
                width: 95%;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="header-top">
                <div class="logo">Jessa & <span>Joannah</span></div>
                <nav>
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#shop">Shop</a></li>
                        <li><a href="#artists">Artists</a></li>
                        <li><a href="#gallery">Gallery</a></li>
                        <li><a href="#" id="book-consultation">Book Consultation</a></li>
                    </ul>
                </nav>
                <div class="nav-icons">
                    <a href="#" id="user-icon"><i class="fas fa-user"></i></a>
                    <a href="#" id="cart-icon">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count">0</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <h1>Enhance Your Natural Beauty</h1>
            <p>Professional makeup artistry by Jessa and Joannah. Bridal, special events, and editorial makeup services in Surigao del Norte.</p>
            <a href="#" class="btn" id="hero-book-btn">Book Consultation</a>
            <a href="#shop" class="btn" style="background-color: transparent; border: 2px solid white; margin-left: 10px;">Shop Products</a>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services">
        <div class="container">
            <div class="section-title">
                <h2>Our Featured Services</h2>
                <p>From weddings to special events, we create stunning looks that enhance your natural beauty</p>
            </div>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-img">
                        <!-- REPLACE WITH YOUR BRIDAL MAKEUP IMAGE -->
                        <img src="../images/bridalmakeup.jpg" alt="Bridal Makeup">
                    </div>
                    <div class="service-content">
                        <h3>Bridal Makeup</h3>
                        <ul>
                            <li>Personalized consultation and trial session</li>
                            <li>Premium, long-lasting makeup products</li>
                            <li>False lashes and contouring included</li>
                            <li>Touch-up kit provided</li>
                        </ul>
                        <div class="service-price">
                            <div class="price">P2,500</div>
                            <div class="duration">2-3 hours</div>
                        </div>
                        <a href="#" class="btn book-service-btn" style="width: 100%; text-align: center; margin-top: 15px;" data-service="Bridal Makeup">Book Now</a>
                    </div>
                </div>
                <div class="service-card">
                    <div class="service-img">
                        <!-- REPLACE WITH YOUR GRADUATION MAKEUP IMAGE -->
                        <img src="../images/graduation.jpg" alt="Graduation Makeup">
                    </div>
                    <div class="service-content">
                        <h3>Graduation Makeup</h3>
                        <ul>
                            <li>Natural, camera-ready finish</li>
                            <li>Professional makeup application</li>
                            <li>Perfect for photos and ceremonies</li>
                            <li>Quick and efficient service</li>
                        </ul>
                        <div class="service-price">
                            <div class="price">P500</div>
                            <div class="duration">1 hour</div>
                        </div>
                        <a href="#" class="btn book-service-btn" style="width: 100%; text-align: center; margin-top: 15px;" data-service="Graduation Makeup">Book Now</a>
                    </div>
                </div>
                <div class="service-card">
                    <div class="service-img">
                        <!-- REPLACE WITH YOUR DEBUT MAKEUP IMAGE -->
                        <img src="../images/debutmakeup.jpg" alt="Debut Makeup">
                    </div>
                    <div class="service-content">
                        <h3>Debut Makeup</h3>
                        <ul>
                            <li>Glamorous evening makeup look</li>
                            <li>Coordinated with your outfit colors</li>
                            <li>Long-lasting formula for all-night wear</li>
                            <li>Includes false lashes</li>
                        </ul>
                        <div class="service-price">
                            <div class="price">P1,000</div>
                            <div class="duration">1.5-2 hours</div>
                        </div>
                        <a href="#" class="btn book-service-btn" style="width: 100%; text-align: center; margin-top: 15px;" data-service="Debut Makeup">Book Now</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Shop Section -->
    <section id="shop" style="background-color: var(--accent);">
        <div class="container">
            <div class="section-title">
                <h2>Beauty Products</h2>
                <p>Premium makeup products curated by professional makeup artists</p>
            </div>
            <div class="products-grid">
                <div class="product-card">
                    <div class="product-img">
                        <!-- REPLACE WITH YOUR FOUNDATION IMAGE -->
                        <img src="../images/foundation.jpg" alt="Matte Foundation">
                    </div>
                    <div class="product-content">
                        <h3>Matte Foundation</h3>
                        <div class="product-price">
                            <div>
                                <span class="original-price">P250</span>
                                <div class="current-price">P190</div>
                            </div>
                            <button class="add-to-cart" data-id="1" data-name="Matte Foundation" data-price="190">Add to Cart</button>
                        </div>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-img">
                        <!-- REPLACE WITH YOUR LIPSTICK IMAGE -->
                        <img src="../images/lipstick.jpg" alt="Liquid Lipstick">
                    </div>
                    <div class="product-content">
                        <h3>Liquid Lipstick</h3>
                        <div class="product-price">
                            <div class="current-price">P150</div>
                            <button class="add-to-cart" data-id="2" data-name="Liquid Lipstick" data-price="150">Add to Cart</button>
                        </div>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-img">
                        <!-- REPLACE WITH YOUR EYESHADOW IMAGE -->
                        <img src="../images/eyeshadow.jpg" alt="Eyeshadow Palette">
                    </div>
                    <div class="product-content">
                        <h3>Eyeshadow Palette</h3>
                        <div class="product-price">
                            <div class="current-price">P400</div>
                            <button class="add-to-cart" data-id="3" data-name="Eyeshadow Palette" data-price="400">Add to Cart</button>
                        </div>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-img">
                        <!-- REPLACE WITH YOUR BLUSH IMAGE -->
                        <img src="../images/blush&highlighter.jpg" alt="Blush & Highlighter">
                    </div>
                    <div class="product-content">
                        <h3>Blush & Highlighter</h3>
                        <div class="product-price">
                            <div class="current-price">P350</div>
                            <button class="add-to-cart" data-id="4" data-name="Blush & Highlighter" data-price="350">Add to Cart</button>
                        </div>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-img">
                        <!-- REPLACE WITH YOUR BRUSHES IMAGE -->
                        <img src="../images/makeupbrushesset.jpg" alt="Makeup Brushes Set">
                    </div>
                    <div class="product-content">
                        <h3>Makeup Brushes Set</h3>
                        <div class="product-price">
                            <div class="current-price">P460</div>
                            <button class="add-to-cart" data-id="5" data-name="Makeup Brushes Set" data-price="460">Add to Cart</button>
                        </div>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-img">
                        <!-- REPLACE WITH YOUR SETTING SPRAY IMAGE -->
                        <img src="../images/settingspray.jpg" alt="Setting Spray">
                    </div>
                    <div class="product-content">
                        <h3>Setting Spray</h3>
                        <div class="product-price">
                            <div class="current-price">P180</div>
                            <button class="add-to-cart" data-id="6" data-name="Setting Spray" data-price="180">Add to Cart</button>
                        </div>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-img">
                        <!-- REPLACE WITH YOUR MASCARA IMAGE -->
                        <img src="../images/mascara.jpg" alt="Mascara">
                    </div>
                    <div class="product-content">
                        <h3>Mascara</h3>
                        <div class="product-price">
                            <div class="current-price">P170</div>
                            <button class="add-to-cart" data-id="7" data-name="Mascara" data-price="170">Add to Cart</button>
                        </div>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-img">
                        <!-- REPLACE WITH YOUR CONCEALER IMAGE -->
                        <img src="../images/concealer.jpg" alt="Concealer">
                    </div>
                    <div class="product-content">
                        <h3>Concealer</h3>
                        <div class="product-price">
                            <div class="current-price">P320</div>
                            <button class="add-to-cart" data-id="8" data-name="Concealer" data-price="320">Add to Cart</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Artists Section -->
    <section id="artists">
        <div class="container">
            <div class="section-title">
                <h2>Meet Our Artists</h2>
                <p>Talented and passionate makeup artists dedicated to bringing out your best</p>
            </div>
            <div class="artists-grid">
                <div class="artist-card">
                    <div class="artist-img">
                        <!-- REPLACE WITH JESSA'S PROFILE IMAGE -->
                        <img src="../images/jessa.jpg" alt="Jessa Erezo Calda">
                    </div>
                    <div class="artist-content">
                        <h3>Jessa Erezo Calda</h3>
                        <div class="artist-specialty">Bridal & Editorial Makeup</div>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <span>(127)</span>
                        </div>
                        <p>20-year-old professional makeup artist based in Cagdianao, Claver, Surigao del Norte. My goal is to make every client feel confident, beautiful, and ready for any occasion.</p>
                        <a href="#" class="btn view-portfolio-btn" style="margin-top: 15px;" data-artist="jessa">View Portfolio</a>
                    </div>
                </div>
                <div class="artist-card">
                    <div class="artist-img">
                        <!-- REPLACE WITH JOANNAH'S PROFILE IMAGE -->
                        <img src="../images/joanna.jpg" alt="Joannah Paula Villazon">
                    </div>
                    <div class="artist-content">
                        <h3>Joannah Paula Villazon</h3>
                        <div class="artist-specialty">Special Events & Debut Makeup</div>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <span>(98)</span>
                        </div>
                        <p>22-year-old professional makeup artist based in Magpayang, Mainit, Surigao del Norte. My passion is helping clients look and feel their best on every occasion.</p>
                        <a href="#" class="btn view-portfolio-btn" style="margin-top: 15px;" data-artist="joannah">View Portfolio</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" style="background-color: var(--accent);">
        <div class="container">
            <div class="section-title">
                <h2>Our Portfolio</h2>
                <p>Browse through our collection of beautiful transformations and makeup artistry</p>
            </div>
            <div class="gallery-grid">
                <div class="gallery-item">
                    <!-- REPLACE WITH YOUR GALLERY IMAGE 1 -->
                    <img src="../images/1.jpg" alt="Makeup Artistry">
                </div>
                <div class="gallery-item">
                    <!-- REPLACE WITH YOUR GALLERY IMAGE 2 -->
                    <img src="../images/2.jpg" alt="Makeup Artistry">
                </div>
                <div class="gallery-item">
                    <!-- REPLACE WITH YOUR GALLERY IMAGE 3 -->
                    <img src="../images/3.jpg" alt="Makeup Artistry">
                </div>
                <div class="gallery-item">
                    <!-- REPLACE WITH YOUR GALLERY IMAGE 4 -->
                    <img src="../images/4.jpg" alt="Makeup Artistry">
                </div>
                <div class="gallery-item">
                    <!-- REPLACE WITH YOUR GALLERY IMAGE 5 -->
                    <img src="../images/5.jpg" alt="Makeup Artistry">
                </div>
                <div class="gallery-item">
                    <!-- REPLACE WITH YOUR GALLERY IMAGE 6 -->
                    <img src="../images/6.jpg" alt="Makeup Artistry">
                </div>
            </div>
            
            <!-- Social Media Section -->
            <div class="social-media">
                <div class="section-title">
                    <h2>Follow Us</h2>
                    <p>Stay updated with our latest work and beauty tips</p>
                </div>
                <div class="social-icons">
                    <a href="https://www.facebook.com/jessa.calda.39" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/s_brycyt?igsh=d3dneGVlM3QzdXg=" class="social-icon"><i class="fab fa-instagram"></i></a>

                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>About Us</h3>
                    <p>Professional makeup artistry services by Jessa and Joannah, bringing beauty and confidence to every client.</p>
                    <div class="social-icons" style="justify-content: flex-start; margin-top: 15px;">
                        <a href="https://www.facebook.com/jessa.calda.39" class="social-icon" style="width: 40px; height: 40px; font-size: 16px;"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/s_brycyt?igsh=d3dneGVlM3QzdXg=" class="social-icon" style="width: 40px; height: 40px; font-size: 16px;"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#shop">Shop</a></li>
                        <li><a href="#artists">Our Artists</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Services</h3>
                    <ul>
                        <li><a href="#services">Bridal Makeup</a></li>
                        <li><a href="#services">Graduation Makeup</a></li>
                        <li><a href="#services">Debut Makeup</a></li>
                        <li><a href="#services">Event Makeup</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Contact</h3>
                    <div class="contact-info">
                        <i class="fas fa-phone"></i>
                        <span>0950 697 3276</span>
                    </div>
                    <div class="contact-info">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Cagdianao, Claver, Surigao del Norte</span>
                    </div>
                    <div class="contact-info">
                        <i class="fas fa-envelope"></i>
                        <span>jessa_joannah@gmail.com</span>
                    </div>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2025 Jessa & Joannah Makeup Artists. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Shopping Cart Modal -->
    <div class="cart-modal">
        <div class="cart-header">
            <h3>Your Cart</h3>
            <button class="close-cart"><i class="fas fa-times"></i></button>
        </div>
        <div class="cart-items">
            <!-- Cart items will be added here dynamically -->
        </div>
        <div class="cart-total">
            <div class="total-row">
                <span>Subtotal:</span>
                <span id="cart-subtotal">P0</span>
            </div>
            <div class="total-row">
                <span>Shipping:</span>
                <span id="cart-shipping">P0</span>
            </div>
            <div class="total-row final">
                <span>Total:</span>
                <span id="cart-total">P0</span>
            </div>
            <button class="btn checkout-btn" id="proceed-checkout">Proceed to Checkout</button>
        </div>
    </div>

    <!-- Overlay -->
    <div class="overlay"></div>

    <!-- Login/Register Modal -->
    <div class="auth-modal">
        <button class="close-auth"><i class="fas fa-times"></i></button>
        <div class="auth-header">
            <button class="auth-tab active" data-tab="login">Login</button>
            <button class="auth-tab" data-tab="register">Register</button>
        </div>
        <div class="auth-content">
            <form class="auth-form active" id="login-form">
                <div class="form-group">
                    <label for="login-email">Email</label>
                    <input type="email" id="login-email" required>
                </div>
                <div class="form-group">
                    <label for="login-password">Password</label>
                    <input type="password" id="login-password" required>
                </div>
                <button type="submit" class="btn" style="width: 100%;">Login</button>
            </form>
            <form class="auth-form" id="register-form">
                <div class="form-group">
                    <label for="register-name">Full Name</label>
                    <input type="text" id="register-name" required>
                </div>
                <div class="form-group">
                    <label for="register-email">Email</label>
                    <input type="email" id="register-email" required>
                </div>
                <div class="form-group">
                    <label for="register-phone">Phone Number</label>
                    <input type="tel" id="register-phone" required>
                </div>
                <div class="form-group">
                    <label for="register-password">Password</label>
                    <input type="password" id="register-password" required>
                </div>
                <div class="form-group">
                    <label for="register-confirm">Confirm Password</label>
                    <input type="password" id="register-confirm" required>
                </div>
                <button type="submit" class="btn" style="width: 100%;">Register</button>
            </form>
        </div>
    </div>

    <!-- Profile Modal -->
    <div class="profile-modal">
        <div class="profile-header">
            <h3>My Profile</h3>
            <button class="close-profile"><i class="fas fa-times"></i></button>
        </div>
        <div class="profile-content">
            <div class="profile-info">
                <div class="profile-info-item">
                    <label>Full Name</label>
                    <span id="profile-name">Not set</span>
                </div>
                <div class="profile-info-item">
                    <label>Email</label>
                    <span id="profile-email">Not set</span>
                </div>
                <div class="profile-info-item">
                    <label>Phone Number</label>
                    <span id="profile-phone">Not set</span>
                </div>
                <div class="profile-info-item">
                    <label>Member Since</label>
                    <span id="profile-joined">Not set</span>
                </div>
            </div>
            <button class="logout-btn" id="logout-btn">Logout</button>
        </div>
    </div>

    <!-- Booking Modal -->
<div class="booking-modal">
    <button class="close-booking"><i class="fas fa-times"></i></button>
    <div class="booking-header">
        <h3>Book a Consultation</h3>
    </div>
    <div class="booking-content">
        <form action="./save_booking.php" method="POST" id="booking-form">
            <div class="form-group">
                <label for="booking-service">Service</label>
                <select id="booking-service" name="service" required>
                    <option value="">Select a service</option>
                    <option value="Bridal Makeup">Bridal Makeup - P2,500</option>
                    <option value="Graduation Makeup">Graduation Makeup - P500</option>
                    <option value="Debut Makeup">Debut Makeup - P1,000</option>
                    <option value="Event Makeup">Event Makeup - P800</option>
                </select>
            </div>
            <div class="form-group">
                <label for="booking-date">Preferred Date</label>
                <input type="date" id="booking-date" name="date" required>
            </div>
            <div class="form-group">
                <label for="booking-time">Preferred Time</label>
                <select id="booking-time" name="time" required>
                    <option value="">Select a time</option>
                    <option value="09:00">9:00 AM</option>
                    <option value="10:00">10:00 AM</option>
                    <option value="11:00">11:00 AM</option>
                    <option value="13:00">1:00 PM</option>
                    <option value="14:00">2:00 PM</option>
                    <option value="15:00">3:00 PM</option>
                </select>
            </div>
            <div class="form-group">
                <label for="booking-location">Location</label>
                <input type="text" id="booking-location" name="location" placeholder="Enter your address" required>
            </div>
            <div class="form-group">
                <label for="booking-notes">Special Requests</label>
                <textarea id="booking-notes" name="notes" rows="3" placeholder="Any special requests or notes..."></textarea>
            </div>
            <button type="submit" class="btn" style="width: 100%;">Book Now</button>
        </form>
    </div>
</div>

    <!-- Artist Portfolio Modal -->
    <div class="portfolio-modal">
        <button class="close-portfolio"><i class="fas fa-times"></i></button>
        <div class="portfolio-header">
            <h3 id="portfolio-artist-name">Artist Portfolio</h3>
        </div>
        <div class="portfolio-content">
            <div class="artist-details" id="portfolio-details">
                <!-- Artist details will be populated here -->
            </div>
            <h3>Portfolio Gallery</h3>
            <div class="portfolio-grid" id="portfolio-gallery">
                <!-- Portfolio items will be populated here  -->
            </div>
        </div>
    </div>

    <script>
        // Embed current session user (from PHP) into JS
        window.__CURRENT_USER = <?php echo json_encode($__CURRENT_USER); ?>;
    </script>

    <script>
        // User management (server-backed)
        let currentUser = null;

        // On load, use embedded session user provided by PHP
        document.addEventListener('DOMContentLoaded', function() {
            try {
                currentUser = window.__CURRENT_USER || null;
            } catch (err) {
                console.error('Error reading embedded current user', err);
                currentUser = null;
            }
            updateUserIcon();
        });

        // Shopping Cart Functionality
        const cartIcon = document.getElementById('cart-icon');
        const cartModal = document.querySelector('.cart-modal');
        const closeCart = document.querySelector('.close-cart');
        const overlay = document.querySelector('.overlay');
        const addToCartButtons = document.querySelectorAll('.add-to-cart');
        const cartItemsContainer = document.querySelector('.cart-items');
        const cartCount = document.querySelector('.cart-count');
        const cartSubtotal = document.getElementById('cart-subtotal');
        const cartShipping = document.getElementById('cart-shipping');
        const cartTotal = document.getElementById('cart-total');
        const proceedCheckout = document.getElementById('proceed-checkout');
        
        // Auth Modal Elements
        const userIcon = document.getElementById('user-icon');
        const authModal = document.querySelector('.auth-modal');
        const closeAuth = document.querySelector('.close-auth');
        const authTabs = document.querySelectorAll('.auth-tab');
        const authForms = document.querySelectorAll('.auth-form');
        const loginForm = document.getElementById('login-form');
        const registerForm = document.getElementById('register-form');
        
        // Profile Modal Elements
        const profileModal = document.querySelector('.profile-modal');
        const closeProfile = document.querySelector('.close-profile');
        const logoutBtn = document.getElementById('logout-btn');
        
        // Booking Modal Elements
        const bookingModal = document.querySelector('.booking-modal');
        const closeBooking = document.querySelector('.close-booking');
        const bookingForm = document.getElementById('booking-form');
        const bookConsultationBtn = document.getElementById('book-consultation');
        const heroBookBtn = document.getElementById('hero-book-btn');
        const bookServiceBtns = document.querySelectorAll('.book-service-btn');
        
        // Portfolio Modal Elements
        const portfolioModal = document.querySelector('.portfolio-modal');
        const closePortfolio = document.querySelector('.close-portfolio');
        const viewPortfolioBtns = document.querySelectorAll('.view-portfolio-btn');
        const portfolioArtistName = document.getElementById('portfolio-artist-name');
        const portfolioDetails = document.getElementById('portfolio-details');
        const portfolioGallery = document.getElementById('portfolio-gallery');
        
        // Artist data
        const artists = {
            jessa: {
                name: "Jessa Erezo Calda",
                specialty: "Bridal & Editorial Makeup",
                location: "Cagdianao, Claver, Surigao del Norte",
                experience: "3 years",
                bio: "20-year-old professional makeup artist with a passion for enhancing natural beauty. Specializing in bridal and editorial makeup, Jessa has worked with numerous clients for their most special occasions. Her attention to detail and creative approach ensures every client feels confident and beautiful.",
                achievements: [
                    "Certified Professional Makeup Artist",
                    "Featured in Local Beauty Magazine",
                    "Top Rated Artist 2024"
                ],
                social: {
                    facebook: "jessamakeup",
                    instagram: "@jessamua",
                    tiktok: "@jessabeauty"
                }
            },
            joannah: {
                name: "Joannah Paula Villazon",
                specialty: "Special Events & Debut Makeup",
                location: "Magpayang, Mainit, Surigao del Norte",
                experience: "4 years",
                bio: "22-year-old professional makeup artist known for her creativity and elegance. Specializing in special events and debut makeup, Joannah brings a personalized touch to every client. Her passion is helping clients look and feel their best on every occasion.",
                achievements: [
                    "Advanced Makeup Artistry Certification",
                    "Debut Specialist of the Year 2023",
                    "Featured in Regional Beauty Expo"
                ],
                social: {
                    facebook: "joannahmakeup",
                    instagram: "@joannahmua",
                    tiktok: "@joannahbeauty"
                }
            }
        };
        
        let cart = [];
        
        // Check if user is logged in on page load
        document.addEventListener('DOMContentLoaded', function() {
            const savedUser = localStorage.getItem('currentUser');
            if (savedUser) {
                currentUser = JSON.parse(savedUser);
                updateUserIcon();
            }
        });
        
        // Open Cart
        cartIcon.addEventListener('click', (e) => {
            e.preventDefault();
            cartModal.classList.add('active');
            overlay.classList.add('active');
        });
        
        // Close Cart
        closeCart.addEventListener('click', () => {
            cartModal.classList.remove('active');
            overlay.classList.remove('active');
        });
        
        // Open Auth Modal
        userIcon.addEventListener('click', (e) => {
            e.preventDefault();
            if (currentUser) {
                // Show profile if user is logged in
                showProfile();
            } else {
                // Show login/register if not logged in
                authModal.classList.add('active');
                overlay.classList.add('active');
            }
        });
        
        // Close Auth Modal
        closeAuth.addEventListener('click', () => {
            authModal.classList.remove('active');
            overlay.classList.remove('active');
        });
        
        // Close Profile Modal
        closeProfile.addEventListener('click', () => {
            profileModal.classList.remove('active');
            overlay.classList.remove('active');
        });
        
        // Close Booking Modal
        closeBooking.addEventListener('click', () => {
            bookingModal.classList.remove('active');
            overlay.classList.remove('active');
        });
        
        // Close Portfolio Modal
        closePortfolio.addEventListener('click', () => {
            portfolioModal.classList.remove('active');
            overlay.classList.remove('active');
        });
        
        // Open Booking Modal from various buttons
        bookConsultationBtn.addEventListener('click', (e) => {
            e.preventDefault();
            if (!currentUser) {
                alert('Please login to book a consultation');
                authModal.classList.add('active');
                overlay.classList.add('active');
                return;
            }
            bookingModal.classList.add('active');
            overlay.classList.add('active');
        });
        
        heroBookBtn.addEventListener('click', (e) => {
            e.preventDefault();
            if (!currentUser) {
                alert('Please login to book a consultation');
                authModal.classList.add('active');
                overlay.classList.add('active');
                return;
            }
            bookingModal.classList.add('active');
            overlay.classList.add('active');
        });
        
        bookServiceBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                if (!currentUser) {
                    alert('Please login to book a service');
                    authModal.classList.add('active');
                    overlay.classList.add('active');
                    return;
                }
                const service = btn.getAttribute('data-service');
                document.getElementById('booking-service').value = service;
                bookingModal.classList.add('active');
                overlay.classList.add('active');
            });
        });
        
        // Open Portfolio Modal
        viewPortfolioBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const artistId = btn.getAttribute('data-artist');
                showPortfolio(artistId);
            });
        });
        
        // Switch between Login and Register tabs
        authTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const tabName = tab.getAttribute('data-tab');
                
                // Update active tab
                authTabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
                
                // Update active form
                authForms.forEach(form => {
                    form.classList.remove('active');
                    if (form.id === `${tabName}-form`) {
                        form.classList.add('active');
                    }
                });
            });
        });
        
        // Add to Cart
        addToCartButtons.forEach(button => {
            button.addEventListener('click', () => {
                const id = button.getAttribute('data-id');
                const name = button.getAttribute('data-name');
                const price = parseInt(button.getAttribute('data-price'));
                
                // Check if item already in cart
                const existingItem = cart.find(item => item.id === id);
                
                if (existingItem) {
                    existingItem.quantity += 1;
                } else {
                    cart.push({
                        id,
                        name,
                        price,
                        quantity: 1
                    });
                }
                
                updateCart();
                
                // Show cart
                cartModal.classList.add('active');
                overlay.classList.add('active');
            });
        });
        
        // Update Cart
        function updateCart() {
            // Update cart count
            const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
            cartCount.textContent = totalItems;
            
            // Update cart items
            cartItemsContainer.innerHTML = '';
            
            if (cart.length === 0) {
                cartItemsContainer.innerHTML = '<p>Your cart is empty</p>';
            } else {
                cart.forEach(item => {
                    const cartItem = document.createElement('div');
                    cartItem.classList.add('cart-item');
                    cartItem.innerHTML = `
                        <div class="cart-item-img">
                            <i class="fas fa-cube"></i>
                        </div>
                        <div class="cart-item-details">
                            <h4>${item.name}</h4>
                            <div class="cart-item-price">P${item.price}</div>
                            <div class="cart-item-quantity">
                                <button class="quantity-btn decrease" data-id="${item.id}">-</button>
                                <input type="text" class="quantity-input" value="${item.quantity}" readonly>
                                <button class="quantity-btn increase" data-id="${item.id}">+</button>
                                <button class="remove-item" data-id="${item.id}"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                    `;
                    cartItemsContainer.appendChild(cartItem);
                });
            }
            
            // Update cart totals
            const subtotal = cart.reduce((total, item) => total + (item.price * item.quantity), 0);
            const shipping = subtotal > 0 ? 50 : 0;
            const total = subtotal + shipping;
            
            cartSubtotal.textContent = `P${subtotal}`;
            cartShipping.textContent = `P${shipping}`;
            cartTotal.textContent = `P${total}`;
            
            // Add event listeners to quantity buttons
            document.querySelectorAll('.decrease').forEach(button => {
                button.addEventListener('click', () => {
                    const id = button.getAttribute('data-id');
                    const item = cart.find(item => item.id === id);
                    
                    if (item.quantity > 1) {
                        item.quantity -= 1;
                    } else {
                        cart = cart.filter(item => item.id !== id);
                    }
                    
                    updateCart();
                });
            });
            
            document.querySelectorAll('.increase').forEach(button => {
                button.addEventListener('click', () => {
                    const id = button.getAttribute('data-id');
                    const item = cart.find(item => item.id === id);
                    
                    item.quantity += 1;
                    updateCart();
                });
            });
            
            document.querySelectorAll('.remove-item').forEach(button => {
                button.addEventListener('click', () => {
                    const id = button.getAttribute('data-id');
                    cart = cart.filter(item => item.id !== id);
                    updateCart();
                });
            });
        }
        
        // Proceed to Checkout
        proceedCheckout.addEventListener('click', () => {
            if (cart.length === 0) {
                alert('Your cart is empty. Please add items to proceed.');
                return;
            }
            
            // Create checkout page
            document.body.innerHTML = `
                <header>
                    <div class="container">
                        <div class="header-top">
                            <div class="logo">Jessa & <span>Joannah</span></div>
                            <div class="nav-icons">
                                <a href="index.php"><i class="fas fa-home"></i> Back to Home</a>
                            </div>
                        </div>
                    </div>
                </header>
                
                <div class="checkout-container">
                    <h1 style="text-align: center; margin-bottom: 40px; color: var(--secondary);">Checkout</h1>
                    
                    <div class="checkout-grid">
                        <div class="checkout-section">
                            <h2>Shipping Information</h2>
                            <form id="checkout-form">
                                <div class="form-group">
                                    <label for="full-name">Full Name</label>
                                    <input type="text" id="full-name" required>
                                </div>
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" id="email" required>
                                </div>
                                <div class="form-group">
                                    <label for="phone">Phone Number</label>
                                    <input type="tel" id="phone" required>
                                </div>
                                <div class="form-group">
                                    <label for="address">Address</label>
                                    <input type="text" id="address" required>
                                </div>
                                <div class="form-group">
                                    <label for="city">City</label>
                                    <input type="text" id="city" required>
                                </div>
                                <div class="form-group">
                                    <label for="province">Province</label>
                                    <input type="text" id="province" required>
                                </div>
                                <div class="form-group">
                                    <label for="zip">ZIP Code</label>
                                    <input type="text" id="zip" required>
                                </div>
                                <div class="form-group">
                                    <label for="notes">Special Instructions (Optional)</label>
                                    <textarea id="notes" rows="3" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;"></textarea>
                                </div>
                            </form>
                        </div>
                        
                        <div class="checkout-section">
                            <h2>Order Summary</h2>
                            <div id="checkout-items">
                                ${cart.map(item => `
                                    <div class="order-summary-item">
                                        <div>${item.name} x ${item.quantity}</div>
                                        <div>P${item.price * item.quantity}</div>
                                    </div>
                                `).join('')}
                            </div>
                            <div class="order-total">
                                <div>Total:</div>
                                <div>P${cart.reduce((total, item) => total + (item.price * item.quantity), 0) + 50}</div>
                            </div>
                            
                            <div style="margin-top: 30px;">
                                <h3>Payment Method</h3>
                                <div class="form-group">
                                    <select style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                                        <option>Cash on Delivery</option>
                                        <option>GCash</option>
                                        <option>Bank Transfer</option>
                                    </select>
                                </div>
                            </div>
                            
                            <button class="btn" style="width: 100%; margin-top: 20px;" id="place-order">Place Order</button>
                        </div>
                    </div>
                </div>
            `;
            
            // Add event listener for place order button
            document.getElementById('place-order').addEventListener('click', () => {
                const form = document.getElementById('checkout-form');
                if (!form.checkValidity()) {
                    alert('Please fill in all required fields.');
                    return;
                }

                const payload = {
                    items: cart.map(i => ({ id: i.id, name: i.name, quantity: i.quantity, price: i.price })),
                    total: cart.reduce((t, i) => t + i.price * i.quantity, 0) + 50,
                    payment_method: document.querySelector('.checkout-section select') ? document.querySelector('.checkout-section select').value : 'Cash on Delivery',
                    address: document.getElementById('address').value,
                    city: document.getElementById('city').value,
                    province: document.getElementById('province').value,
                    zip: document.getElementById('zip').value,
                    full_name: document.getElementById('full-name').value,
                    email: document.getElementById('email').value,
                    phone: document.getElementById('phone').value
                };

                fetch('place_order.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        alert('Order placed! Order ID: ' + data.order_id);
                        cart = [];
                        updateCart();
                        document.body.innerHTML = `<div style="padding:40px;text-align:center;"><h2>Order Confirmed</h2><p>Your order ID: ${data.order_id}</p><a href="index.php">Back to shop</a></div>`;
                    } else {
                        alert('Failed to place order: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('Network error placing order');
                });
            });
        });
        
        // Login Form Submission (server)
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('login-email').value;
            const password = document.getElementById('login-password').value;

            try {
                const res = await fetch('login.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email, password })
                });
                const data = await res.json();
                if (data.success) {
                    currentUser = data.user;
                    updateUserIcon();
                    alert('Login successful!');
                    authModal.classList.remove('active');
                    overlay.classList.remove('active');
                } else {
                    alert(data.message || 'Invalid email or password!');
                }
            } catch (err) {
                console.error(err);
                alert('Network error during login');
            }
        });

        // Register Form Submission (server)
        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const name = document.getElementById('register-name').value;
            const email = document.getElementById('register-email').value;
            const phone = document.getElementById('register-phone').value;
            const password = document.getElementById('register-password').value;
            const confirm = document.getElementById('register-confirm').value;

            if (password !== confirm) {
                alert('Passwords do not match!');
                return;
            }

            try {
                const res = await fetch('register.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ name, email, phone, password })
                });
                const data = await res.json();
                if (data.success) {
                    currentUser = data.user;
                    updateUserIcon();
                    alert('Registration successful!');
                    authModal.classList.remove('active');
                    overlay.classList.remove('active');
                } else {
                    alert(data.message || 'Registration failed');
                }
            } catch (err) {
                console.error(err);
                alert('Network error during registration');
            }
        });

        // Booking Form Submission (send to server)
        bookingForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!currentUser) {
                alert('Please login to book a service');
                authModal.classList.add('active');
                overlay.classList.add('active');
                return;
            }

            const formData = new FormData(bookingForm);

            try {
                const res = await fetch('save_booking.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await res.json();
                if (data.success) {
                    alert('Thank you for booking! Reference: ' + data.booking_id);
                    bookingModal.classList.remove('active');
                    overlay.classList.remove('active');
                    bookingForm.reset();
                } else {
                    alert('Failed to save booking: ' + (data.message || ''));
                }
            } catch (err) {
                console.error(err);
                alert('Network error saving booking');
            }
        });

        // Logout Function (server)
        logoutBtn.addEventListener('click', async () => {
            try {
                await fetch('logout.php', { method: 'POST' });
            } catch (err) {
                console.error('Logout request failed', err);
            }
            currentUser = null;
            updateUserIcon();
            profileModal.classList.remove('active');
            overlay.classList.remove('active');
            alert('You have been logged out.');
        });

        // Update User Icon
        function updateUserIcon() {
            if (currentUser) {
                userIcon.innerHTML = '<i class="fas fa-user-check"></i>';
                userIcon.title = 'My Profile';
            } else {
                userIcon.innerHTML = '<i class="fas fa-user"></i>';
                userIcon.title = 'Login/Register';
            }
        }

        // Show Profile
        function showProfile() {
            if (!currentUser) return;
            document.getElementById('profile-name').textContent = currentUser.name;
            document.getElementById('profile-email').textContent = currentUser.email;
            document.getElementById('profile-phone').textContent = currentUser.phone || 'Not set';
            document.getElementById('profile-joined').textContent = currentUser.joined || 'Not set';
            profileModal.classList.add('active');
            overlay.classList.add('active');
        }
        
        // Show Portfolio
        function showPortfolio(artistId) {
            const artist = artists[artistId];
            if (!artist) return;
            
            portfolioArtistName.textContent = `${artist.name} - Portfolio`;
            
            // Populate artist details
            portfolioDetails.innerHTML = `
                <h3>About ${artist.name.split(' ')[0]}</h3>
                <p><strong>Specialty:</strong> ${artist.specialty}</p>
                <p><strong>Location:</strong> ${artist.location}</p>
                <p><strong>Experience:</strong> ${artist.experience}</p>
                <p>${artist.bio}</p>
                <h4>Achievements</h4>
                <ul>
                    ${artist.achievements.map(achievement => `<li>${achievement}</li>`).join('')}
                </ul>
                <h4>Connect with ${artist.name.split(' ')[0]}</h4>
                <div class="social-icons" style="justify-content: flex-start;">
                    <a href="https://www.facebook.com/jessa.calda.39" class="social-icon" style="width: 40px; height: 40px; font-size: 16px;"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/s_brycyt?igsh=d3dneGVlM3QzdXg=" class="social-icon" style="width: 40px; height: 40px; font-size: 16px;"><i class="fab fa-instagram"></i></a>
                </div>
            `;
            
            // Populate portfolio gallery (in a real app, these would be actual images)
            portfolioGallery.innerHTML = '';
            for (let i = 0; i < 6; i++) {
                const portfolioItem = document.createElement('div');
                portfolioItem.classList.add('portfolio-item');
                // portfolioItem.innerHTML = `<i class="fas fa-image"></i>`;
                portfolioGallery.appendChild(portfolioItem);
            }
            
            portfolioModal.classList.add('active');
            overlay.classList.add('active');
        }
        
        // Initialize cart
        updateCart();
    </script>
</body>
</html>