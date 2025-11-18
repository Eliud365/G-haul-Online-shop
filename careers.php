<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Careers at G-Haul - Join Our Team</title>
    <style>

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
        
        .job-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }
        
        .job-card {
            background: white;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        }
        
        .job-type {
            color: #7c3aed;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .apply-btn {
            background: #7c3aed;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            display: inline-block;
            margin-top: 1rem;
        }
    </style>
</head>
<body>
    <main>
        <div class="page-header">
            <h1>Careers at G-Haul</h1>
            <p>Join our mission to revolutionize sustainable fashion. Build your career while making a difference.</p>
        </div>

        <section class="mission-section">
            <h2 class="mission-title">Why Work With Us?</h2>
            <p class="mission-text">
                At G-Haul, we're not just building a company - we're building a movement. 
                Join our passionate team dedicated to creating a more sustainable future for fashion.
            </p>
        </section>

        <h2 class="section-title">Open Positions</h2>
        <div class="job-grid">
            <div class="job-card">
                <div class="job-type">Full-time • Nairobi</div>
                <h3>Senior Frontend Developer</h3>
                <p>Build beautiful, responsive interfaces for our sustainable marketplace.</p>
                <a href="#" class="apply-btn">Apply Now</a>
            </div>
            
            <div class="job-card">
                <div class="job-type">Full-time • Remote</div>
                <h3>Digital Marketing Specialist</h3>
                <p>Help spread the word about sustainable fashion and grow our community.</p>
                <a href="#" class="apply-btn">Apply Now</a>
            </div>
            
            <div class="job-card">
                <div class="job-type">Internship • Nairobi</div>
                <h3>Sustainability Intern</h3>
                <p>Learn about circular fashion and help measure our environmental impact.</p>
                <a href="#" class="apply-btn">Apply Now</a>
            </div>
        </div>

        <!-- Benefits section, culture, etc -->
    </main>
<?php include 'footer.php'; ?>
</body>
</html>