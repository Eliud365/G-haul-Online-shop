<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help Center - G-Haul | Get Support & Guidance</title>
    <style>
        main {
            padding: 2rem 5%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .page-header {
            text-align: center;
            margin-bottom: 4rem;
            padding: 3rem 0;
        }

        .page-header h1 {
            font-size: 2.8rem;
            font-weight: 800;
            color: #4a2dd1;
            margin-bottom: 1rem;
        }

        .search-section {
            background: white;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            margin-bottom: 3rem;
            text-align: center;
        }

        .search-box {
            position: relative;
            max-width: 600px;
            margin: 0 auto;
        }

        .search-box input {
            width: 100%;
            padding: 1rem 1rem 1rem 3rem;
            border: 2px solid #e2e8f0;
            border-radius: 50px;
            font-size: 1rem;
        }

        .search-box::before {
            content: "🔍";
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.2rem;
            color: #a0aec0;
        }

        .help-categories {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }

        .category-card {
            background: white;
            padding: 2.5rem;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-top: 4px solid #4a2dd1;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .category-icon {
            font-size: 3rem;
            margin-bottom: 1.5rem;
        }

        .category-card h3 {
            color: #2d3748;
            margin-bottom: 1rem;
            font-size: 1.4rem;
        }

        .category-card p {
            color: #718096;
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .category-link {
            color: #4a2dd1;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .quick-links {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 3rem;
            border-radius: 20px;
            color: white;
            margin-bottom: 4rem;
        }

        .quick-links h2 {
            text-align: center;
            margin-bottom: 2rem;
            font-size: 2rem;
        }

        .links-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .quick-link {
            background: rgba(255, 255, 255, 0.1);
            padding: 1.5rem;
            border-radius: 12px;
            text-align: center;
            backdrop-filter: blur(10px);
            transition: background-color 0.3s ease;
        }

        .quick-link:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .quick-link a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            display: block;
        }

        .emergency-support {
            background: #fff5f5;
            border: 2px solid #fed7d7;
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
            margin-bottom: 3rem;
        }

        .emergency-support h3 {
            color: #c53030;
            margin-bottom: 1rem;
        }

        .support-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .support-option {
            text-align: center;
            padding: 1.5rem;
        }

        .support-option i {
            font-size: 2.5rem;
            color: #4a2dd1;
            margin-bottom: 1rem;
            display: block;
        }

        @media (max-width: 768px) {
            .help-categories {
                grid-template-columns: 1fr;
            }
            
            .links-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <main>
        <!-- Page Header -->
        <div class="page-header">
            <h1>Help Center</h1>
            <p>Find answers, get support, and learn how to make the most of G-Haul</p>
        </div>

        <!-- Search Section -->
        <section class="search-section">
            <h2 style="margin-bottom: 1rem; color: #2d3748;">How can we help you today?</h2>
            <div class="search-box">
                <input type="text" placeholder="Search for help articles, returns, shipping, etc...">
            </div>
        </section>

        <!-- Help Categories -->
        <div class="help-categories">
            <div class="category-card">
                <div class="category-icon">🛍️</div>
                <h3>Shopping Help</h3>
                <p>Learn how to browse, purchase, and manage your orders on G-Haul. Find tips for successful shopping.</p>
                <a href="faq.php#shopping" class="category-link">
                    Browse Shopping Guides <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="category-card">
                <div class="category-icon">💰</div>
                <h3>Selling & Vendors</h3>
                <p>Resources for vendors and sellers. Learn how to list items, manage orders, and grow your business.</p>
                <a href="faq.php#selling" class="category-link">
                    Vendor Resources <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="category-card">
                <div class="category-icon">📦</div>
                <h3>Shipping & Returns</h3>
                <p>Information about delivery times, return policies, and how to handle shipping issues.</p>
                <a href="returns.php" class="category-link">
                    Return Policy <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="category-card">
                <div class="category-icon">🌱</div>
                <h3>Sustainability</h3>
                <p>Learn about our environmental impact, sustainable practices, and how you can contribute.</p>
                <a href="faq.php#sustainability" class="category-link">
                    Learn More <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="category-card">
                <div class="category-icon">🔒</div>
                <h3>Account & Security</h3>
                <p>Manage your account, update preferences, and learn about our security measures.</p>
                <a href="faq.php" class="category-link">
                    Account Help <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="category-card">
                <div class="category-icon">💬</div>
                <h3>Contact Support</h3>
                <p>Can't find what you're looking for? Get in touch with our support team directly.</p>
                <a href="contact.php" class="category-link">
                    Contact Us <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- Quick Links -->
        <section class="quick-links">
            <h2>Popular Help Topics</h2>
            <div class="links-grid">
                <div class="quick-link">
                    <a href="returns.php">How to Return an Item</a>
                </div>
                <div class="quick-link">
                    <a href="faq.php#shipping">Shipping Time & Costs</a>
                </div>
                <div class="quick-link">
                    <a href="faq.php#payments">Payment Methods</a>
                </div>
                <div class="quick-link">
                    <a href="vendorDashboard.php">Vendor Dashboard Guide</a>
                </div>
                <div class="quick-link">
                    <a href="faq.php#sizing">How to Check Sizes</a>
                </div>
                <div class="quick-link">
                    <a href="faq.php#quality">Item Quality Standards</a>
                </div>
            </div>
        </section>

        <!-- Emergency Support -->
        <div class="emergency-support">
            <h3>🚨 Need Immediate Help?</h3>
            <p>If you're experiencing urgent issues with your order or account, we're here to help quickly.</p>
            
            <div class="support-options">
                <div class="support-option">
                    <i class="fas fa-comments"></i>
                    <h4>Live Chat</h4>
                    <p>Fastest response time<br>Available now</p>
                </div>
                
                <div class="support-option">
                    <i class="fas fa-phone"></i>
                    <h4>Phone Support</h4>
                    <p>+254-700-000000<br>Mon-Fri, 9AM-6PM</p>
                </div>
                
                <div class="support-option">
                    <i class="fas fa-envelope"></i>
                    <h4>Email Support</h4>
                    <p>support@ghaul.com<br>24-hour response</p>
                </div>
            </div>
        </div>

        <!-- Additional Resources -->
        <section style="text-align: center; margin-top: 4rem;">
            <h2 style="margin-bottom: 1rem; color: #2d3748;">More Resources</h2>
            <p style="color: #718096; margin-bottom: 2rem;">Explore our other support channels and learning resources</p>
            
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="faq.php" style="background: #4a2dd1; color: white; padding: 1rem 2rem; border-radius: 8px; text-decoration: none;">FAQ</a>
                <a href="contact.php" style="background: #e2e8f0; color: #2d3748; padding: 1rem 2rem; border-radius: 8px; text-decoration: none;">Contact</a>
                <a href="returns.php" style="background: #e2e8f0; color: #2d3748; padding: 1rem 2rem; border-radius: 8px; text-decoration: none;">Returns</a>
                <a href="about.php" style="background: #e2e8f0; color: #2d3748; padding: 1rem 2rem; border-radius: 8px; text-decoration: none;">About Us</a>
            </div>
        </section>
    </main>

    <script>
        // Simple search functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('.search-box input');
            
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    const query = this.value.toLowerCase();
                    
                    // Redirect to FAQ with search highlighting (you can enhance this)
                    if (query) {
                        window.location.href = `faq.php?search=${encodeURIComponent(query)}`;
                    }
                }
            });
        });
    </script>

<?php include 'footer.php'; ?>
</body>
</html>