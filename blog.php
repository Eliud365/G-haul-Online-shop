<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - G-Haul | Sustainable Fashion Tips & Stories</title>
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

        .blog-categories {
            display: flex;
            gap: 1rem;
            margin-bottom: 3rem;
            flex-wrap: wrap;
            justify-content: center;
        }

        .category-btn {
            background: white;
            border: 2px solid #e2e8f0;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            color: #4a5568;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .category-btn:hover,
        .category-btn.active {
            background: #4a2dd1;
            color: white;
            border-color: #4a2dd1;
        }

        .featured-post {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3rem;
            border-radius: 20px;
            margin-bottom: 4rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .featured-content h2 {
            font-size: 2.2rem;
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .featured-content p {
            opacity: 0.9;
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .read-more {
            background: white;
            color: #4a2dd1;
            padding: 1rem 2rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
        }

        .featured-image {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            backdrop-filter: blur(10px);
        }

        .blog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }

        .blog-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .blog-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .card-image {
            height: 200px;
            background: #f7fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: #4a2dd1;
        }

        .card-content {
            padding: 1.5rem;
        }

        .card-meta {
            color: #718096;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .card-category {
            color: #4a2dd1;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .card-title {
            color: #2d3748;
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 1rem;
            line-height: 1.4;
        }

        .card-excerpt {
            color: #718096;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .card-link {
            color: #4a2dd1;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .newsletter-section {
            background: #f7fafc;
            padding: 4rem 2rem;
            border-radius: 20px;
            text-align: center;
            margin-top: 4rem;
        }

        .newsletter-section h2 {
            color: #2d3748;
            margin-bottom: 1rem;
            font-size: 2rem;
        }

        .newsletter-form {
            max-width: 400px;
            margin: 2rem auto 0;
            display: flex;
            gap: 1rem;
        }

        .newsletter-form input {
            flex: 1;
            padding: 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
        }

        .newsletter-form button {
            background: #4a2dd1;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .featured-post {
                grid-template-columns: 1fr;
                text-align: center;
            }
            
            .blog-grid {
                grid-template-columns: 1fr;
            }
            
            .newsletter-form {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

    <main>
        <!-- Page Header -->
        <div class="page-header">
            <h1>G-Haul Blog</h1>
            <p>Sustainable fashion tips, styling guides, and stories from our community</p>
        </div>

        <!-- Blog Categories -->
        <div class="blog-categories">
            <button class="category-btn active">All Posts</button>
            <button class="category-btn">Sustainable Fashion</button>
            <button class="category-btn">Style Guides</button>
            <button class="category-btn">Thrifting Tips</button>
            <button class="category-btn">Vendor Stories</button>
            <button class="category-btn">DIY & Upcycling</button>
        </div>

        <!-- Featured Post -->
        <section class="featured-post">
            <div class="featured-content">
                <div class="card-category">SUSTAINABLE FASHION</div>
                <h2>5 Ways to Build a Sustainable Wardrobe on a Budget</h2>
                <p>Discover how to create a stylish, eco-friendly wardrobe without breaking the bank. Learn practical tips for smart second-hand shopping and making your clothes last longer.</p>
                <a href="#" class="read-more">Read Full Article</a>
            </div>
            <div class="featured-image">
                🌱
            </div>
        </section>

        <!-- Blog Grid -->
        <div class="blog-grid">
            <!-- Post 1 -->
            <article class="blog-card">
                <div class="card-image">👗</div>
                <div class="card-content">
                    <div class="card-meta">
                        <span class="card-category">STYLE GUIDE</span> • March 10, 2024
                    </div>
                    <h3 class="card-title">How to Style Vintage Denim for Modern Looks</h3>
                    <p class="card-excerpt">Transform classic denim pieces into contemporary outfits that turn heads. From jackets to jeans, learn styling tricks that work.</p>
                    <a href="#" class="card-link">Read More <i class="fas fa-arrow-right"></i></a>
                </div>
            </article>

            <!-- Post 2 -->
            <article class="blog-card">
                <div class="card-image">🔍</div>
                <div class="card-content">
                    <div class="card-meta">
                        <span class="card-category">THRIFTING TIPS</span> • March 5, 2024
                    </div>
                    <h3 class="card-title">The Thrifter's Guide to Spotting Quality Vintage</h3>
                    <p class="card-excerpt">Learn how to identify well-made vintage pieces, check garment condition, and spot hidden gems in thrift stores.</p>
                    <a href="#" class="card-link">Read More <i class="fas fa-arrow-right"></i></a>
                </div>
            </article>

            <!-- Post 3 -->
            <article class="blog-card">
                <div class="card-image">🌟</div>
                <div class="card-content">
                    <div class="card-meta">
                        <span class="card-category">VENDOR SPOTLIGHT</span> • February 28, 2024
                    </div>
                    <h3 class="card-title">Meet Sarah: From Closet Cleanout to Full-Time Vendor</h3>
                    <p class="card-excerpt">How one seller turned her passion for sustainable fashion into a thriving business on G-Haul.</p>
                    <a href="#" class="card-link">Read More <i class="fas fa-arrow-right"></i></a>
                </div>
            </article>

            <!-- Post 4 -->
            <article class="blog-card">
                <div class="card-image">✂️</div>
                <div class="card-content">
                    <div class="card-meta">
                        <span class="card-category">DIY & UPCYCLING</span> • February 20, 2024
                    </div>
                    <h3 class="card-title">Transform Old Jeans into Trendy Denim Skirts</h3>
                    <p class="card-excerpt">Step-by-step tutorial to upcycle your old denim into fashionable new pieces. No sewing experience needed!</p>
                    <a href="#" class="card-link">Read More <i class="fas fa-arrow-right"></i></a>
                </div>
            </article>

            <!-- Post 5 -->
            <article class="blog-card">
                <div class="card-image">🌍</div>
                <div class="card-content">
                    <div class="card-meta">
                        <span class="card-category">SUSTAINABILITY</span> • February 15, 2024
                    </div>
                    <h3 class="card-title">The Real Environmental Impact of Your Clothing Choices</h3>
                    <p class="card-excerpt">Understanding how second-hand shopping reduces water usage, carbon emissions, and textile waste.</p>
                    <a href="#" class="card-link">Read More <i class="fas fa-arrow-right"></i></a>
                </div>
            </article>

            <!-- Post 6 -->
            <article class="blog-card">
                <div class="card-image">🛍️</div>
                <div class="card-content">
                    <div class="card-meta">
                        <span class="card-category">SHOPPING GUIDE</span> • February 10, 2024
                    </div>
                    <h3 class="card-title">Seasonal Thrifting: What to Look for Each Season</h3>
                    <p class="card-excerpt">Maximize your thrifting success by knowing which items to hunt for during different times of the year.</p>
                    <a href="#" class="card-link">Read More <i class="fas fa-arrow-right"></i></a>
                </div>
            </article>
        </div>

        <!-- Newsletter Section -->
        <section class="newsletter-section">
            <h2>Stay Updated with G-Haul</h2>
            <p style="color: #718096; max-width: 500px; margin: 0 auto;">
                Get the latest sustainable fashion tips, exclusive deals, and new blog posts delivered to your inbox.
            </p>
            <form class="newsletter-form">
                <input type="email" placeholder="Enter your email address" required>
                <button type="submit">Subscribe</button>
            </form>
        </section>
    </main>

    <script>
        // Blog category filtering
        document.addEventListener('DOMContentLoaded', function() {
            const categoryBtns = document.querySelectorAll('.category-btn');
            
            categoryBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    categoryBtns.forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    
                    // In a real implementation, this would filter the blog posts
                    // For now, it just updates the UI
                });
            });
        });
    </script>

<?php include 'footer.php'; ?>
</body>
</html>