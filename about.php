<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About G-Haul - Rediscover Style, Sustainably</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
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

        a {
            text-decoration: none;
            color: inherit;
        }

        /* Main Content */
        main {
            padding: 2rem 5%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .page-header {
            text-align: center;
            margin-bottom: 4rem;
            padding: 4rem 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.1);
        }

        .page-header h1 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1rem;
            position: relative;
        }

        .page-header p {
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto;
            opacity: 0.9;
            position: relative;
        }

        /* Mission Section */
        .mission-section {
            background: white;
            padding: 4rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            margin-bottom: 4rem;
            text-align: center;
        }

        .mission-title {
            font-size: 2rem;
            font-weight: 700;
            color: #4a2dd1;
            margin-bottom: 2rem;
        }

        .mission-text {
            font-size: 1.1rem;
            color: #4a5568;
            line-height: 1.8;
            max-width: 800px;
            margin: 0 auto 3rem;
        }

        /* Values Grid */
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }

        .value-card {
            background: white;
            padding: 2.5rem;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .value-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .value-icon {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            color: #7c3aed;
        }

        .value-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 1rem;
        }

        .value-description {
            color: #718096;
            line-height: 1.6;
        }

        /* Story Section */
        .story-section {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            padding: 4rem;
            border-radius: 20px;
            color: white;
            margin-bottom: 4rem;
            position: relative;
            overflow: hidden;
        }

        .story-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.1);
        }

        .story-content {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }

        .story-title {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 2rem;
        }

        .story-text {
            font-size: 1.1rem;
            line-height: 1.8;
            opacity: 0.95;
            margin-bottom: 2rem;
        }

        /* Team Section */
        .team-section {
            margin-bottom: 4rem;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            text-align: center;
            color: #2d3748;
            margin-bottom: 3rem;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .team-card {
            background: white;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            text-align: center;
        }

        .team-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0 auto 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            font-weight: 600;
        }

        .team-name {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }

        .team-role {
            color: #7c3aed;
            font-weight: 500;
            margin-bottom: 1rem;
        }

        .team-bio {
            color: #718096;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        /* Impact Stats */
        .impact-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }

        .impact-card {
            background: white;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            text-align: center;
        }

        .impact-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #7c3aed;
            margin-bottom: 0.5rem;
        }

        .impact-label {
            color: #718096;
            font-weight: 500;
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            padding: 4rem;
            border-radius: 20px;
            text-align: center;
            color: white;
        }

        .cta-title {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .cta-text {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .cta-button {
            display: inline-block;
            background: white;
            color: #4a2dd1;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 2.2rem;
            }
            
            .mission-section,
            .story-section,
            .cta-section {
                padding: 2rem;
            }
            
            .values-grid,
            .team-grid,
            .impact-stats {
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
            <h1>About G-Haul</h1>
            <p>Rediscover Style, Sustainably. We're revolutionizing second-hand shopping for a better planet.</p>
        </div>

        <!-- Mission Section -->
        <section class="mission-section">
            <h2 class="mission-title">Our Mission</h2>
            <p class="mission-text">
                At G-Haul, we believe that sustainable fashion shouldn't mean compromising on style. 
                We're building a community where pre-loved items find new homes, reducing waste while 
                helping you discover unique pieces that tell a story.
            </p>
        </section>

        <!-- Values Grid -->
        <div class="values-grid">
            <div class="value-card">
                <div class="value-icon">🌍</div>
                <h3 class="value-title">Planet First</h3>
                <p class="value-description">
                    Every purchase on G-Haul helps reduce textile waste and carbon footprint. 
                    We're committed to building a circular economy for fashion.
                </p>
            </div>
            
            <div class="value-card">
                <div class="value-icon">💎</div>
                <h3 class="value-title">Quality Curated</h3>
                <p class="value-description">
                    We carefully verify all items to ensure you receive quality products. 
                    From vintage gems to modern classics, every piece tells a story.
                </p>
            </div>
            
            <div class="value-card">
                <div class="value-icon">🤝</div>
                <h3 class="value-title">Community Driven</h3>
                <p class="value-description">
                    Connecting local vendors with conscious shoppers. We empower small businesses 
                    while providing you with unique, affordable fashion.
                </p>
            </div>
        </div>

        <!-- Story Section -->
        <section class="story-section">
            <div class="story-content">
                <h2 class="story-title">Our Story</h2>
                <p class="story-text">
                    Founded in 2023, G-Haul started as a small campus initiative to reduce fashion waste 
                    among students. What began as a simple clothing swap quickly grew into a thriving 
                    marketplace connecting vintage lovers, thrift stores, and sustainable fashion enthusiasts.
                </p>
                <p class="story-text">
                    Today, we're proud to support hundreds of local vendors and help thousands of customers 
                    discover that sustainable shopping can be stylish, affordable, and rewarding.
                </p>
            </div>
        </section>

        <!-- Impact Stats -->
        <h2 class="section-title">Our Impact</h2>
        <div class="impact-stats">
            <div class="impact-card">
                <div class="impact-number">50K+</div>
                <div class="impact-label">Items Saved</div>
            </div>
            <div class="impact-card">
                <div class="impact-number">2.5K+</div>
                <div class="impact-label">Vendors Supported</div>
            </div>
            <div class="impact-card">
                <div class="impact-number">75K+</div>
                <div class="impact-label">Happy Customers</div>
            </div>
            <div class="impact-card">
                <div class="impact-number">120T</div>
                <div class="impact-label">CO₂ Reduced</div>
            </div>
        </div>

        <!-- Team Section -->
        <h2 class="section-title">Meet Our Team</h2>
        <div class="team-grid">
            <div class="team-card">
                <div class="team-avatar">BM</div>
                <h3 class="team-name">Bill Maina</h3>
                <div class="team-role">Founder & CEO</div>
                <p class="team-bio">Sustainability advocate with a vision for circular fashion economy.</p>
            </div>
            <div class="team-card">
                <div class="team-avatar">AI</div>
                <h3 class="team-name">Alma Itsura</h3>
                <div class="team-role">Head of Operations</div>
                <p class="team-bio">Ensuring smooth operations and vendor relationships.</p>
            </div>
            <div class="team-card">
                <div class="team-avatar">DM</div>
                <h3 class="team-name">Daniel Mamboleo</h3>
                <div class="team-role">Creative Director</div>
                <p class="team-bio">Curating the best sustainable fashion finds for our community.</p>
            </div>
            <div class="team-card">
                <div class="team-avatar">GM</div>
                <h3 class="team-name">Gloria Muluka</h3>
                <div class="team-role">Marketing Lead</div>
                <p class="team-bio">Spreading the word about G-Haul and our mission.</p>
            </div>
            <div class="team-card">
                <div class="team-avatar">CA</div>
                <h3 class="team-name">Carl Atogo</h3>
                <div class="team-role">Customer Success Manager</div>
                <p class="team-bio">Dedicated to ensuring our customers have the best experience.</p>
            </div>
            <div class="team-card">
                <div class="team-avatar">CC</div>
                <h3 class="team-name">Chrispin Cyrialis</h3>
                <div class="team-role">Tech Lead</div>
                <p class="team-bio">Dedicated to building a seamless and secure platform for our users.</p>
            </div>
            <div class="team-card">
                <div class="team-avatar">OV</div>
                <h3 class="team-name">Onyango Venesa</h3>
                <div class="team-role">Finance Manager</div>
                <p class="team-bio">Managing our financial health and sustainability initiatives.</p>
            </div>
            <div class="team-card">
                <div class="team-avatar">EN</div>
                <h3 class="team-name">Eliud Njuguna</h3>
                <div class="team-role">Product Manager</div>
                <p class="team-bio">Overseeing product development to meet user needs.</p>
            </div>
        </div>

        <!-- CTA Section -->
        <section class="cta-section">
            <h2 class="cta-title">Join Our Sustainable Revolution</h2>
            <p class="cta-text">Start your journey towards conscious shopping today.</p>
            <a href="browse.php" class="cta-button">Start Shopping Now</a>
        </section>
    </main>

<?php include 'footer.php'; ?>
</body>
</html>