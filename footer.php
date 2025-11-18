<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>G-Haul - Rediscover Style, Sustainably</title>
    
    <link rel="stylesheet" href="style.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        /* Footer Styles */
        .main-footer {
            background: linear-gradient(135deg, #b480e5ff 0%, #264490ff 100%);
            color: #fff;
            padding: 3rem 0 1rem;
            margin-top: 4rem;
        }

        .footer-top {
            display: grid;
            grid-template-columns: 2fr 3fr;
            gap: 3rem;
            align-items: start;
            margin-bottom: 2rem;
        }

        @media (max-width: 768px) {
            .footer-top {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
        }

        .footer-logo img {
            height: 40px;
            filter: brightness(0) invert(1);
        }

        .footer-logo p {
            color: #ccc;
            margin-top: 1rem;
            font-size: 0.95rem;
            line-height: 1.5;
        }

        .footer-links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 2rem;
        }

        .footer-links-column h4 {
            color: #fff;
            margin-bottom: 1rem;
            font-size: 1rem;
            font-weight: 600;
        }

        .footer-links-column ul {
            list-style: none;
        }

        .footer-links-column ul li {
            margin-bottom: 0.5rem;
        }

        .footer-links-column a {
            color: #ccc;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .footer-links-column a:hover {
            color: #fff;
        }

        .footer-bottom {
            border-top: 1px solid #c6a5a5ff;
            padding-top: 1.5rem;
            text-align: center;
            color: #999;
            font-size: 0.85rem;
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            background: #d2c0c0ff;
            border-radius: 50%;
            color: #fff;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: #5e3bff;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <!-- Your page content will go here -->

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="footer-top">
                <div class="footer-logo">
                    <img src="images/G-Haul Logo.png" alt="G-Haul Logo">
                    <p>Your trusted marketplace for unique second-hand finds. Rediscover style, sustainably.</p>
                    <div class="social-links">
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                
                <div class="footer-links">
                    <div class="footer-links-column">
                        <h4>Shop</h4>
                        <ul>
                            <li><a href="browse.php">All Products</a></li>
                            <li><a href="browse.php?category=clothes">Clothing</a></li>
                            <li><a href="browse.php?category=shoes">Shoes</a></li>
                            <li><a href="browse.php?category=household">Household</a></li>
                        </ul>
                    </div>
                    
                    <div class="footer-links-column">
                        <h4>Company</h4>
                        <ul>
                            <li><a href="about.php">About Us</a></li>
                            <li><a href="careers.php">Careers</a></li>
                            <li><a href="press.php">Press</a></li>
                            <li><a href="blog.php">Blog</a></li>
                        </ul>
                    </div>
                    
                    <div class="footer-links-column">
                        <h4>Support</h4>
                        <ul>
                            <li><a href="help.php">Help Center</a></li>
                            <li><a href="faq.php">FAQs</a></li>
                            <li><a href="contact.php">Contact Us</a></li>
                            <li><a href="returns.php">Returns</a></li>
                        </ul>
                    </div>
                    
                    <div class="footer-links-column">
                        <h4>Legal</h4>
                        <ul>
                            <li><a href="terms.php">Terms of Service</a></li>
                            <li><a href="privacy.php">Privacy Policy</a></li>
                            <li><a href="cookies.php">Cookie Policy</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2024 G-Haul. All rights reserved. | Rediscover Style, Sustainably</p>
            </div>
        </div>
    </footer>

</body>
</html>