<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - G-Haul | Frequently Asked Questions</title>
    <style>
        /* Reset & Base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fc;
            color: #2d3748;
            line-height: 1.6;
        }

        main {
            padding: 2rem 5%;
            max-width: 1000px;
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

        .page-header p {
            font-size: 1.1rem;
            color: #718096;
            max-width: 600px;
            margin: 0 auto;
        }

        /* FAQ Sections */
        .faq-categories {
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

        .faq-section {
            margin-bottom: 3rem;
        }

        .section-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 2rem;
            text-align: center;
        }

        .faq-grid {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .faq-item {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .faq-question {
            padding: 1.5rem;
            font-size: 1.1rem;
            font-weight: 600;
            color: #2d3748;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background-color 0.3s ease;
        }

        .faq-question:hover {
            background-color: #f7fafc;
        }

        .faq-question::after {
            content: '+';
            font-size: 1.5rem;
            color: #7c3aed;
            transition: transform 0.3s ease;
        }

        .faq-item.active .faq-question::after {
            transform: rotate(45deg);
        }

        .faq-answer {
            padding: 0 1.5rem;
            max-height: 0;
            overflow: hidden;
            transition: all 0.3s ease;
            color: #718096;
            line-height: 1.7;
        }

        .faq-item.active .faq-answer {
            padding: 0 1.5rem 1.5rem;
            max-height: 500px;
        }

        /* Contact Section */
        .contact-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 3rem;
            border-radius: 20px;
            color: white;
            text-align: center;
            margin-top: 4rem;
        }

        .contact-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .contact-text {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .contact-methods {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .contact-method {
            background: rgba(255, 255, 255, 0.1);
            padding: 1.5rem;
            border-radius: 12px;
            backdrop-filter: blur(10px);
        }

        .contact-method i {
            font-size: 2rem;
            margin-bottom: 1rem;
            display: block;
        }

        .contact-method h4 {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }

        .contact-method p {
            opacity: 0.9;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 2.2rem;
            }
            
            .faq-question {
                padding: 1.25rem;
                font-size: 1rem;
            }
            
            .contact-section {
                padding: 2rem;
            }
            
            .contact-methods {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- Main Content -->
    <main>
        <!-- Page Header -->
        <div class="page-header">
            <h1>Frequently Asked Questions</h1>
            <p>Find answers to common questions about shopping, selling, and sustainability on G-Haul.</p>
        </div>

        <!-- FAQ Categories -->
        <div class="faq-categories">
            <button class="category-btn active" data-category="all">All Questions</button>
            <button class="category-btn" data-category="shopping">Shopping</button>
            <button class="category-btn" data-category="selling">Selling</button>
            <button class="category-btn" data-category="sustainability">Sustainability</button>
            <button class="category-btn" data-category="shipping">Shipping & Returns</button>
        </div>

        <!-- Shopping FAQs -->
        <section class="faq-section" data-category="shopping">
            <h2 class="section-title">🛍️ Shopping on G-Haul</h2>
            <div class="faq-grid">
                <div class="faq-item">
                    <div class="faq-question">Who can shop on G-Haul?</div>
                    <div class="faq-answer">
                        <p><strong>Everyone is welcome!</strong> G-Haul is for anyone who loves unique fashion, wants to save money, or cares about the environment. Whether you're a student on a budget, a vintage enthusiast, or someone just starting their sustainable journey - there's something for you.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">What can I expect to find on G-Haul?</div>
                    <div class="faq-answer">
                        <p>You'll discover a carefully curated selection of:</p>
                        <ul style="margin: 1rem 0; padding-left: 1.5rem;">
                            <li>👗 Pre-loved clothing (vintage, modern, designer)</li>
                            <li>👟 Gently used shoes and accessories</li>
                            <li>🏠 Unique household items and decor</li>
                            <li>💎 One-of-a-kind vintage pieces</li>
                            <li>🎯 Affordable everyday essentials</li>
                        </ul>
                        <p>All items are quality-checked and come from trusted vendors.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">How do I know the items are in good condition?</div>
                    <div class="faq-answer">
                        <p>We take quality seriously! Every item includes:</p>
                        <ul style="margin: 1rem 0; padding-left: 1.5rem;">
                            <li>📸 Multiple clear photos from different angles</li>
                            <li>📝 Detailed condition descriptions (any flaws are clearly noted)</li>
                            <li>📏 Accurate size measurements</li>
                            <li>⭐ Vendor ratings and reviews from other shoppers</li>
                        </ul>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">What benefits will I get from shopping here?</div>
                    <div class="faq-answer">
                        <p>When you shop with G-Haul, you gain:</p>
                        <ul style="margin: 1rem 0; padding-left: 1.5rem;">
                            <li>💰 <strong>Save 50-80%</strong> compared to retail prices</li>
                            <li>🌍 <strong>Reduce your environmental impact</strong> - each purchase saves items from landfills</li>
                            <li>🎨 <strong>Discover unique pieces</strong> you won't find in regular stores</li>
                            <li>🤝 <strong>Support local vendors and small businesses</strong></li>
                            <li>📚 <strong>Learn about sustainable fashion</strong> through our community</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Selling FAQs -->
        <section class="faq-section" data-category="selling">
            <h2 class="section-title">💰 Selling on G-Haul</h2>
            <div class="faq-grid">
                <div class="faq-item">
                    <div class="faq-question">Who can become a vendor on G-Haul?</div>
                    <div class="faq-answer">
                        <p>We welcome various types of sellers:</p>
                        <ul style="margin: 1rem 0; padding-left: 1.5rem;">
                            <li>🏪 <strong>Local thrift stores</strong> and small businesses</li>
                            <li>👩‍💼 <strong>Individual sellers</strong> clearing out their closets</li>
                            <li>🎨 <strong>Vintage collectors</strong> and fashion enthusiasts</li>
                            <li>🛍️ <strong>Sustainable fashion brands</strong></li>
                            <li>🌟 <strong>Anyone with quality pre-loved items</strong> to sell</li>
                        </ul>
                        <p>All vendors go through a simple verification process to ensure quality and trust.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">What are the benefits of selling on G-Haul?</div>
                    <div class="faq-answer">
                        <p>As a G-Haul vendor, you'll enjoy:</p>
                        <ul style="margin: 1rem 0; padding-left: 1.5rem;">
                            <li>👥 <strong>Access to thousands of conscious shoppers</strong></li>
                            <li>📈 <strong>Higher sales</strong> through our curated marketplace</li>
                            <li>🌱 <strong>Brand alignment</strong> with sustainability values</li>
                            <li>🛡️ <strong>Secure payments</strong> and seller protection</li>
                            <li>📊 <strong>Vendor dashboard</strong> with sales analytics</li>
                            <li>💬 <strong>Direct communication</strong> with your customers</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sustainability FAQs -->
        <section class="faq-section" data-category="sustainability">
            <h2 class="section-title">🌱 Sustainability & Impact</h2>
            <div class="faq-grid">
                <div class="faq-item">
                    <div class="faq-question">How does G-Haul help the environment?</div>
                    <div class="faq-answer">
                        <p>Every purchase on G-Haul contributes to:</p>
                        <ul style="margin: 1rem 0; padding-left: 1.5rem;">
                            <li>🔄 <strong>Circular fashion economy</strong> - extending clothing lifespan</li>
                            <li>🗑️ <strong>Reduced textile waste</strong> - saving items from landfills</li>
                            <li>💧 <strong>Water conservation</strong> - less demand for new clothing production</li>
                            <li>🌫️ <strong>Lower carbon emissions</strong> - reduced manufacturing and transportation</li>
                            <li>🌿 <strong>Sustainable consumption habits</strong> in our community</li>
                        </ul>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">Is G-Haul only for environmentally conscious people?</div>
                    <div class="faq-answer">
                        <p><strong>Not at all!</strong> While we're passionate about sustainability, G-Haul is for everyone who appreciates:</p>
                        <ul style="margin: 1rem 0; padding-left: 1.5rem;">
                            <li>💸 Great deals and affordable fashion</li>
                            <li>🎭 Unique, one-of-a-kind pieces</li>
                            <li>🛒 Convenient online shopping</li>
                            <li>🌟 Quality second-hand items</li>
                            <li>🤝 Supporting local businesses</li>
                        </ul>
                        <p>You don't need to be an environmental expert to enjoy the benefits of shopping sustainably!</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Shipping & Returns -->
        <section class="faq-section" data-category="shipping">
            <h2 class="section-title">🚚 Shipping & Returns</h2>
            <div class="faq-grid">
                <div class="faq-item">
                    <div class="faq-question">How do I contact G-Haul if I have issues?</div>
                    <div class="faq-answer">
                        <p>We're here to help! You can reach us through:</p>
                        <ul style="margin: 1rem 0; padding-left: 1.5rem;">
                            <li>📧 <strong>Email:</strong> support@ghaul.com (response within 24 hours)</li>
                            <li>💬 <strong>Live Chat:</strong> Available on our website during business hours</li>
                            <li>📱 <strong>Social Media:</strong> DM us on Instagram or Facebook</li>
                            <li>📞 <strong>Phone:</strong> +254-XXX-XXXX (Monday-Friday, 9AM-6PM)</li>
                            <li>🏪 <strong>Vendor Support:</strong> vendors@ghaul.com for seller-specific questions</li>
                        </ul>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">What if I'm not happy with my purchase?</div>
                    <div class="faq-answer">
                        <p>Your satisfaction is our priority! We offer:</p>
                        <ul style="margin: 1rem 0; padding-left: 1.5rem;">
                            <li>↩️ <strong>Easy returns</strong> within 14 days if item doesn't match description</li>
                            <li>🛡️ <strong>Buyer protection</strong> on all purchases</li>
                            <li>🌟 <strong>Quality guarantee</strong> - items must be as described</li>
                            <li>💬 <strong>Direct vendor communication</strong> to resolve issues quickly</li>
                            <li>👥 <strong>Mediation support</strong> from our team when needed</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section class="contact-section">
            <h2 class="contact-title">Still Have Questions?</h2>
            <p class="contact-text">We're here to help you! Get in touch with our friendly support team.</p>
            
            <div class="contact-methods">
                <div class="contact-method">
                    <i class="fas fa-envelope"></i>
                    <h4>Email Support</h4>
                    <p>support@ghaul.com<br>Response within 24 hours</p>
                </div>
                
                <div class="contact-method">
                    <i class="fas fa-comments"></i>
                    <h4>Live Chat</h4>
                    <p>Available Mon-Fri<br>9:00 AM - 6:00 PM EAT</p>
                </div>
                
                <div class="contact-method">
                    <i class="fas fa-phone"></i>
                    <h4>Phone Support</h4>
                    <p>+254-700-000000<br>Vendor inquiries welcome</p>
                </div>
            </div>
        </section>
    </main>

    <script>
        // FAQ Accordion Functionality
        document.addEventListener('DOMContentLoaded', function() {
            // FAQ accordion
            const faqItems = document.querySelectorAll('.faq-item');
            
            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question');
                
                question.addEventListener('click', () => {
                    // Close all other items
                    faqItems.forEach(otherItem => {
                        if (otherItem !== item) {
                            otherItem.classList.remove('active');
                        }
                    });
                    
                    // Toggle current item
                    item.classList.toggle('active');
                });
            });

            // Category filtering
            const categoryBtns = document.querySelectorAll('.category-btn');
            const faqSections = document.querySelectorAll('.faq-section');
            
            categoryBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const category = btn.getAttribute('data-category');
                    
                    // Update active button
                    categoryBtns.forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    
                    // Show/hide sections
                    faqSections.forEach(section => {
                        if (category === 'all' || section.getAttribute('data-category') === category) {
                            section.style.display = 'block';
                        } else {
                            section.style.display = 'none';
                        }
                    });
                });
            });
        });
    </script>

<?php include 'footer.php'; ?>
</body>
</html>