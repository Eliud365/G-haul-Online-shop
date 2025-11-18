<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms & Conditions - G-Haul | Rediscover Style, Sustainably</title>
    <style>
        main {
            padding: 2rem 5%;
            max-width: 1000px;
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

        .page-header p {
            font-size: 1.1rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }

        .last-updated {
            text-align: center;
            color: #718096;
            margin-bottom: 3rem;
            font-style: italic;
        }

        .terms-content {
            background: white;
            padding: 3rem;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            margin-bottom: 3rem;
        }

        .terms-section {
            margin-bottom: 3rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .terms-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .section-title {
            color: #2d3748;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .section-title::before {
            content: '•';
            color: #4a2dd1;
            font-size: 2rem;
        }

        .terms-section p {
            color: #4a5568;
            line-height: 1.7;
            margin-bottom: 1rem;
        }

        .terms-section ul {
            color: #4a5568;
            line-height: 1.7;
            margin: 1rem 0;
            padding-left: 1.5rem;
        }

        .terms-section li {
            margin-bottom: 0.5rem;
        }

        .highlight-box {
            background: #f7fafc;
            border-left: 4px solid #4a2dd1;
            padding: 1.5rem;
            border-radius: 8px;
            margin: 1.5rem 0;
        }

        .contact-box {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            padding: 3rem;
            border-radius: 16px;
            color: white;
            text-align: center;
            margin-top: 3rem;
        }

        .contact-box h3 {
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }

        .nav-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 3rem;
            flex-wrap: wrap;
        }

        .nav-btn {
            padding: 1rem 2rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: #4a2dd1;
            color: white;
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #2d3748;
        }

        .nav-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        @media (max-width: 768px) {
            .terms-content {
                padding: 2rem;
            }
            
            .page-header h1 {
                font-size: 2.2rem;
            }
            
            .nav-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .nav-btn {
                width: 100%;
                max-width: 300px;
                text-align: center;
            }
        }
    </style>
</head>
<body>

    <main>
        <!-- Page Header -->
        <div class="page-header">
            <h1>Terms & Conditions</h1>
            <p>Please read these terms carefully before using G-Haul's services</p>
        </div>

        <div class="last-updated">
            Last updated: March 2024
        </div>

        <div class="terms-content">
            <!-- Introduction -->
            <section class="terms-section">
                <h2 class="section-title">Introduction</h2>
                <p>Welcome to G-Haul ("we," "our," or "us"). These Terms and Conditions govern your use of the G-Haul platform, including our website, mobile applications, and services (collectively, the "Service").</p>
                <p>By accessing or using our Service, you agree to be bound by these Terms. If you disagree with any part of these Terms, you may not access our Service.</p>
            </section>

            <!-- Eligibility -->
            <section class="terms-section">
                <h2 class="section-title">Eligibility</h2>
                <p>To use G-Haul, you must:</p>
                <ul>
                    <li>Be at least 18 years of age, or</li>
                    <li>Be between 13-17 years old and use the platform under the supervision of a parent or legal guardian</li>
                    <li>Have the legal capacity to enter into binding contracts</li>
                    <li>Provide accurate and complete information during registration</li>
                </ul>
            </section>

            <!-- User Accounts -->
            <section class="terms-section">
                <h2 class="section-title">User Accounts</h2>
                <p>When you create an account with G-Haul, you agree to:</p>
                <ul>
                    <li>Provide accurate, current, and complete information</li>
                    <li>Maintain and promptly update your account information</li>
                    <li>Maintain the security of your password and accept all risks of unauthorized access</li>
                    <li>Notify us immediately of any unauthorized use of your account</li>
                    <li>Take responsibility for all activities that occur under your account</li>
                </ul>
            </section>

            <!-- Use of Service -->
            <section class="terms-section">
                <h2 class="section-title">Use of Service</h2>
                <p><strong>Permitted Uses:</strong> You may use our Service to browse products, create wishlists, place orders, communicate with vendors, and engage in sustainable shopping practices.</p>
                
                <div class="highlight-box">
                    <strong>Prohibited Activities:</strong> You agree not to:
                    <ul>
                        <li>Engage in fraudulent activities or misrepresentation</li>
                        <li>Use the platform for any illegal purpose</li>
                        <li>Harass, abuse, or harm another person</li>
                        <li>Attempt to gain unauthorized access to our systems</li>
                        <li>Interfere with or disrupt the integrity or performance of the Service</li>
                        <li>Circumvent any security measures or rate limits</li>
                        <li>List prohibited or dangerous items</li>
                    </ul>
                </div>
            </section>

            <!-- Vendor Terms -->
            <section class="terms-section">
                <h2 class="section-title">Vendor Terms</h2>
                <p>As a vendor on G-Haul, you agree to:</p>
                <ul>
                    <li>Accurately describe the condition of all items</li>
                    <li>Provide clear, honest photographs of products</li>
                    <li>Honor the prices and terms listed in your listings</li>
                    <li>Process orders and shipments in a timely manner</li>
                    <li>Maintain high standards of customer service</li>
                    <li>Comply with all applicable laws and regulations</li>
                </ul>
            </section>

            <!-- Payments & Orders -->
            <section class="terms-section">
                <h2 class="section-title">Payments & Orders</h2>
                <p>All transactions on G-Haul are processed through secure payment gateways. By placing an order, you:</p>
                <ul>
                    <li>Agree to pay the full amount including taxes and shipping</li>
                    <li>Authorize us to charge your payment method</li>
                    <li>Understand that all sales are final unless otherwise specified</li>
                    <li>Acknowledge that prices are subject to change without notice</li>
                </ul>
                
                <div class="highlight-box">
                    <strong>Order Cancellation:</strong> We reserve the right to cancel or refuse any order at our discretion, including in cases of pricing errors, suspicious activity, or item unavailability.
                </div>
            </section>

            <!-- Intellectual Property -->
            <section class="terms-section">
                <h2 class="section-title">Intellectual Property</h2>
                <p>The G-Haul platform and its original content, features, and functionality are owned by G-Haul and are protected by international copyright, trademark, and other intellectual property laws.</p>
                <p>You may not:</p>
                <ul>
                    <li>Copy, modify, or create derivative works of our Service</li>
                    <li>Use our trademarks, logos, or branding without permission</li>
                    <li>Reverse engineer or attempt to extract source code</li>
                    <li>Remove any copyright or proprietary notices</li>
                </ul>
            </section>

            <!-- Limitation of Liability -->
            <section class="terms-section">
                <h2 class="section-title">Limitation of Liability</h2>
                <p>To the maximum extent permitted by law, G-Haul shall not be liable for any indirect, incidental, special, consequential, or punitive damages, including:</p>
                <ul>
                    <li>Loss of profits, data, or use</li>
                    <li>Personal injury or property damage</li>
                    <li>Unauthorized access to or alteration of your transmissions</li>
                    <li>Statements or conduct of any third party on the Service</li>
                </ul>
                <p>Our total cumulative liability to you for all claims shall not exceed the amount you paid to G-Haul in the past 12 months.</p>
            </section>

            <!-- Termination -->
            <section class="terms-section">
                <h2 class="section-title">Termination</h2>
                <p>We may terminate or suspend your account immediately, without prior notice or liability, for any reason, including if you breach these Terms.</p>
                <p>Upon termination, your right to use the Service will immediately cease. All provisions of these Terms which by their nature should survive termination shall survive.</p>
            </section>

            <!-- Changes to Terms -->
            <section class="terms-section">
                <h2 class="section-title">Changes to Terms</h2>
                <p>We reserve the right, at our sole discretion, to modify or replace these Terms at any time. We will provide notice of material changes by:</p>
                <ul>
                    <li>Posting the new Terms on this page</li>
                    <li>Sending an email notification</li>
                    <li>Displaying a prominent notice within the Service</li>
                </ul>
                <p>By continuing to access or use our Service after those revisions become effective, you agree to be bound by the revised terms.</p>
            </section>

            <!-- Governing Law -->
            <section class="terms-section">
                <h2 class="section-title">Governing Law</h2>
                <p>These Terms shall be governed and construed in accordance with the laws of Kenya, without regard to its conflict of law provisions.</p>
                <p>Any disputes arising from these Terms or your use of the Service shall be subject to the exclusive jurisdiction of the courts located in Nairobi, Kenya.</p>
            </section>
        </div>

        <!-- Contact Section -->
        <div class="contact-box">
            <h3>Questions About Our Terms?</h3>
            <p>If you have any questions about these Terms and Conditions, please contact our legal team.</p>
            <p><strong>Email:</strong> legal@ghaul.com</p>
        </div>

        <!-- Navigation Buttons -->
        <div class="nav-buttons">
            <a href="index.php" class="nav-btn btn-primary">Back to Home</a>
            <a href="privacy.html" class="nav-btn btn-secondary">Privacy Policy</a>
            <a href="contact.php" class="nav-btn btn-secondary">Contact Support</a>
        </div>
    </main>

<?php include 'footer.php'; ?>
</body>
</html>