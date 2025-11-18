<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>G-Haul - Rediscover Style, Sustainably</title>
    
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<?php include 'header.php'; ?>

<!-- Mobile Menu - Fixed Links -->
<div id="mobile-menu" class="mobile-menu-container">
    <div class="mobile-menu-header">
        <h2>Menu</h2>
        <button type="button" id="mobile-menu-close" aria-label="Close navigation menu">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    <nav class="mobile-nav-links">
        <a href="index.php">Home</a>
        <a href="clothes.php">Clothes</a>
        <a href="shoes.php">Shoes</a>
        <a href="household.php">Household Items</a>
        <a href="browse.php">Browse All</a>
        <a href="vendorDashboard.php">Vendor Dashboard</a>
        
        <form action="search.php" method="GET" class="search-form-mobile" style="margin:1rem 0; padding:0 1rem;">
            <input type="search" name="query" id="search-mobile" placeholder="Search products..." 
                   style="width:100%; padding:0.8rem; border-radius:8px; border:1px solid #ddd; font-size:1rem;">
        </form>
    </nav>
</div>

<main>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container hero-grid">
            <div class="hero-content">
                <h1>Rediscover Style, Sustainably</h1>
                <p>
                    Explore G-Haul, your online marketplace for unique second-hand clothes, shoes, and household items. 
                    Affordable finds, planet-friendly choices.
                </p>
                <div class="hero-actions">
                    <a href="browse.php" class="btn btn-primary">
                       Browse All Products
                    </a>
                </div>
            </div>

            <div class="hero-image-container">
                <img src="images/hero.jpg" alt="Stylish second-hand fashion items" class="hero-image"
                     onerror="this.src='https://placehold.co/800x600/6366f1/ffffff?text=G-Haul+Hero'">
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories-section">
        <div class="container">
            <h2 class="section-title">Explore Our Categories</h2>
            
            <div class="categories-grid">
                <div class="category-card">
                    <div class="card-image-container">
                        <img src="https://placehold.co/400x300/A5B4FC/3730A3?text=Fashion+Finds" alt="Fashion Finds">
                    </div>
                    <h3>Fashion Finds</h3>
                    <p>Discover pre-loved clothing, from vintage jackets to modern dresses, all looking for a second life.</p>
                    <a href="clothes.php" class="card-link">
                        Shop Now <i class="fa-solid fa-arrow-right-long"></i>
                    </a>
                </div>

                <div class="category-card">
                    <div class="card-image-container">
                        <img src="https://placehold.co/400x300/D1D5DB/1F2937?text=Sole+Mates" alt="Sole Mates">
                    </div>
                    <h3>Sole Mates</h3>
                    <p>Step into our collection of shoes, where style meets sustainability. Sneakers, boots, and more.</p>
                    <a href="shoes.php" class="card-link">
                        Shop Now <i class="fa-solid fa-arrow-right-long"></i>
                    </a>
                </div>

                <div class="category-card">
                    <div class="card-image-container">
                        <img src="https://placehold.co/400x300/E5E7EB/4B5563?text=Home+Treasures" alt="Home Treasures">
                    </div>
                    <h3>Home Treasures</h3>
                    <p>Adorn your living space with unique household items, decor, and essentials.</p>
                    <a href="household.php" class="card-link">
                        Shop Now <i class="fa-solid fa-arrow-right-long"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="how-it-works" class="how-it-works-section">
        <div class="container">
            <h2 class="section-title">How G-Haul Works</h2>
            <div class="steps-grid">
                <div class="step">
                    <i class="fa-solid fa-magnifying-glass-plus"></i>
                    <h3>1. Browse & Discover</h3>
                    <p>Explore thousands of unique pre-loved items across various categories.</p>
                </div>
                <div class="step">
                    <i class="fa-solid fa-handshake"></i>
                    <h3>2. Connect with Vendors</h3>
                    <p>Shop directly from verified local and national thrift vendors.</p>
                </div>
                <div class="step">
                    <i class="fa-solid fa-lock"></i>
                    <h3>3. Secure Checkout</h3>
                    <p>Enjoy a seamless and secure purchasing process.</p>
                </div>
                <div class="step">
                    <i class="fa-solid fa-house-chimney"></i>
                    <h3>4. Delivered to Your Door</h3>
                    <p>Get your unique finds delivered conveniently.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Find Your Next Favorite Item?</h2>
                <p>Join our community of sustainable shoppers and unique vendors.</p>
                <a href="browse.php" class="btn btn-light">
                   Start Shopping Now
                </a>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const menuOpenBtn = document.getElementById('mobile-menu-open');
        const menuCloseBtn = document.getElementById('mobile-menu-close');
        const mobileMenu = document.getElementById('mobile-menu');

        if (menuOpenBtn && menuCloseBtn && mobileMenu) {
            menuOpenBtn.addEventListener('click', () => {
                mobileMenu.classList.add('is-open');
                document.body.style.overflow = 'hidden';
            });

            menuCloseBtn.addEventListener('click', () => {
                mobileMenu.classList.remove('is-open');
                document.body.style.overflow = 'auto';
            });

            // Close when clicking outside
            mobileMenu.addEventListener('click', (e) => {
                if (e.target === mobileMenu) {
                    mobileMenu.classList.remove('is-open');
                    document.body.style.overflow = 'auto';
                }
            });
        }
    });
</script>

<!-- Simple CSS for mobile menu if not in style.css -->
<style>
    .mobile-menu-container {
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.5);
        z-index: 9999;
        display: none;
        align-items: flex-start;
        justify-content: flex-end;
    }
    .mobile-menu-container.is-open { display: flex; }
    .mobile-nav-links { background: white; width: 80%; max-width: 320px; height: 100%; padding: 2rem; }
    .mobile-menu-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
    .mobile-nav-links a { display: block; padding: 1rem 0; font-size: 1.1rem; color: #333; text-decoration: none; border-bottom: 1px solid #eee; }
</style>
</body>
</html>