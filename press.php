<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Press - G-Haul | Media Resources & News</title>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            color: white;
        }

        .page-header h1 {
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 1rem;
        }

        .press-intro {
            text-align: center;
            margin-bottom: 4rem;
            padding: 2rem;
        }

        .press-intro h2 {
            color: #2d3748;
            margin-bottom: 1rem;
            font-size: 2rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }

        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            text-align: center;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: #4a2dd1;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #718096;
            font-weight: 600;
        }

        .press-section {
            margin-bottom: 4rem;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 2rem;
            text-align: center;
        }

        .press-releases {
            display: grid;
            gap: 1.5rem;
        }

        .release-card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border-left: 4px solid #4a2dd1;
        }

        .release-date {
            color: #718096;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .release-title {
            color: #2d3748;
            font-size: 1.3rem;
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .media-kit {
            background: #f7fafc;
            padding: 3rem;
            border-radius: 16px;
            margin: 3rem 0;
        }

        .download-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .download-item {
            text-align: center;
            padding: 1.5rem;
        }

        .download-item i {
            font-size: 2.5rem;
            color: #4a2dd1;
            margin-bottom: 1rem;
            display: block;
        }

        .download-btn {
            background: #4a2dd1;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            margin-top: 1rem;
            font-weight: 600;
        }

        .contact-box {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            padding: 3rem;
            border-radius: 16px;
            color: white;
            text-align: center;
            margin-top: 3rem;
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .media-kit {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>

    <main>
        <!-- Page Header -->
        <div class="page-header">
            <h1>Press & Media</h1>
            <p>News, resources, and information for journalists and media partners</p>
        </div>

        <!-- Introduction -->
        <section class="press-intro">
            <h2>About G-Haul</h2>
            <p style="max-width: 800px; margin: 0 auto; color: #718096; font-size: 1.1rem;">
                G-Haul is revolutionizing second-hand shopping in Africa, creating a sustainable marketplace 
                that connects conscious consumers with unique pre-loved items. Our mission is to make 
                sustainable fashion accessible, affordable, and stylish.
            </p>

            <!-- Company Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">75K+</div>
                    <div class="stat-label">Happy Customers</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">50K+</div>
                    <div class="stat-label">Items Saved</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">2.5K+</div>
                    <div class="stat-label">Vendors</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">120T</div>
                    <div class="stat-label">CO₂ Reduced</div>
                </div>
            </div>
        </section>

        <!-- Press Releases -->
        <section class="press-section">
            <h2 class="section-title">Latest Press Releases</h2>
            <div class="press-releases">
                <div class="release-card">
                    <div class="release-date">March 15, 2024</div>
                    <h3 class="release-title">G-Haul Raises $2M Seed Round to Expand Sustainable Fashion Marketplace Across East Africa</h3>
                    <p>Funding will accelerate growth and enhance technology platform for vendors and shoppers.</p>
                </div>

                <div class="release-card">
                    <div class="release-date">February 28, 2024</div>
                    <h3 class="release-title">G-Haul Partners with Local Thrift Stores to Digitize Second-Hand Fashion</h3>
                    <p>New initiative brings 500+ local vendors online, creating economic opportunities.</p>
                </div>

                <div class="release-card">
                    <div class="release-date">January 10, 2024</div>
                    <h3 class="release-title">G-Haul Launches Vendor Education Program to Support Sustainable Small Businesses</h3>
                    <p>Free workshops and resources for vendors to grow their online presence and sales.</p>
                </div>
            </div>
        </section>

        <!-- Media Kit -->
        <section class="press-section">
            <h2 class="section-title">Media Resources</h2>
            <div class="media-kit">
                <h3 style="text-align: center; margin-bottom: 2rem; color: #2d3748;">Download Media Kit</h3>
                
                <div class="download-grid">
                    <div class="download-item">
                        <i class="fas fa-images"></i>
                        <h4>Brand Assets</h4>
                        <p>Logos, brand guidelines, and images</p>
                        <a href="#" class="download-btn">Download</a>
                    </div>

                    <div class="download-item">
                        <i class="fas fa-camera"></i>
                        <h4>Press Photos</h4>
                        <p>High-resolution team and product photos</p>
                        <a href="#" class="download-btn">Download</a>
                    </div>

                    <div class="download-item">
                        <i class="fas fa-file-alt"></i>
                        <h4>Company Fact Sheet</h4>
                        <p>Key statistics and company information</p>
                        <a href="#" class="download-btn">Download</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- In the News -->
        <section class="press-section">
            <h2 class="section-title">G-Haul in the News</h2>
            <div class="press-releases">
                <div class="release-card">
                    <h3 class="release-title">"How G-Haul is Changing the Second-Hand Game in Africa"</h3>
                    <p><strong>TechCrunch Africa</strong> - February 2024</p>
                </div>

                <div class="release-card">
                    <h3 class="release-title">"Sustainable Fashion Finds Its Home in Nairobi's Thriving Tech Scene"</h3>
                    <p><strong>Business Daily</strong> - January 2024</p>
                </div>

                <div class="release-card">
                    <h3 class="release-title">"Meet the Startups Fighting Fast Fashion with Technology"</h3>
                    <p><strong>Forbes Africa</strong> - December 2023</p>
                </div>
            </div>
        </section>

        <!-- Press Contact -->
        <div class="contact-box">
            <h2 style="margin-bottom: 1rem;">Press Contact</h2>
            <p style="margin-bottom: 2rem; opacity: 0.9;">
                For media inquiries, interview requests, or additional information, please contact our press team.
            </p>
            <div style="display: flex; gap: 2rem; justify-content: center; flex-wrap: wrap;">
                <div>
                    <h4>📧 Email</h4>
                    <p>press@ghaul.com</p>
                </div>
                <div>
                    <h4>📞 Phone</h4>
                    <p>+254-700-PRESS</p>
                </div>
                <div>
                    <h4>📍 Location</h4>
                    <p>Nairobi, Kenya</p>
                </div>
            </div>
        </div>
    </main>

<?php include 'footer.php'; ?>
</body>
</html>