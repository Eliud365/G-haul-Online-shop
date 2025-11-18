<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy - G-Haul | Your Data Protection</title>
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

        .privacy-content {
            background: white;
            padding: 3rem;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            margin-bottom: 3rem;
        }

        .privacy-section {
            margin-bottom: 3rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .privacy-section:last-child {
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
            content: '🔒';
            font-size: 1.2rem;
        }

        .privacy-section p {
            color: #4a5568;
            line-height: 1.7;
            margin-bottom: 1rem;
        }

        .privacy-section ul {
            color: #4a5568;
            line-height: 1.7;
            margin: 1rem 0;
            padding-left: 1.5rem;
        }

        .privacy-section li {
            margin-bottom: 0.5rem;
        }

        .highlight-box {
            background: #f0f9ff;
            border-left: 4px solid #4a2dd1;
            padding: 1.5rem;
            border-radius: 8px;
            margin: 1.5rem 0;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.5rem 0;
            background: #f8fafc;
            border-radius: 8px;
            overflow: hidden;
        }

        .data-table th,
        .data-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        .data-table th {
            background: #4a2dd1;
            color: white;
            font-weight: 600;
        }

        .data-table tr:last-child td {
            border-bottom: none;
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

        .friendly-note {
            background: #f0fff4;
            border: 2px solid #9ae6b4;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            margin: 3rem 0;
        }

        @media (max-width: 768px) {
            .privacy-content {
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
            
            .data-table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>

    <main>
        <!-- Page Header -->
        <div class="page-header">
            <h1>Privacy Policy</h1>
            <p>We value your privacy and are committed to protecting your personal information</p>
        </div>

        <div class="last-updated">
            Last updated: March 2024
        </div>

        <div class="privacy-content">
            <!-- Introduction -->
            <section class="privacy-section">
                <h2 class="section-title">Introduction</h2>
                <p>At G-Haul, we believe that privacy is a fundamental right. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you use our sustainable marketplace platform.</p>
                <p>We're committed to being transparent about our data practices and giving you control over your personal information. No hacking, no shady business - just honest data protection.</p>
            </section>

            <!-- Information We Collect -->
            <section class="privacy-section">
                <h2 class="section-title">Information We Collect</h2>
                <p>We collect information that helps us provide you with the best possible sustainable shopping experience:</p>
                
                <div class="highlight-box">
                    <strong>Personal Information You Provide:</strong>
                    <ul>
                        <li>👤 <strong>Account Information:</strong> Name, email address, phone number, profile picture</li>
                        <li>🏠 <strong>Delivery Details:</strong> Shipping addresses and contact information</li>
                        <li>💳 <strong>Payment Information:</strong> Processed securely through our payment partners (we don't store full card details)</li>
                        <li>💬 <strong>Communications:</strong> Messages with vendors, reviews, and feedback</li>
                    </ul>
                </div>

                <div class="highlight-box">
                    <strong>Information Collected Automatically:</strong>
                    <ul>
                        <li>🌐 <strong>Usage Data:</strong> How you interact with our platform, pages visited, items viewed</li>
                        <li>📱 <strong>Device Information:</strong> Browser type, IP address, operating system</li>
                        <li>📍 <strong>Location Data:</strong> General location for local vendor recommendations (with your permission)</li>
                    </ul>
                </div>
            </section>

            <!-- How We Use Your Information -->
            <section class="privacy-section">
                <h2 class="section-title">How We Use Your Information</h2>
                <p>We use your information to make your sustainable shopping experience seamless and personalized:</p>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Purpose</th>
                            <th>Examples</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Service Delivery</strong></td>
                            <td>Process orders, handle deliveries, facilitate vendor communications</td>
                        </tr>
                        <tr>
                            <td><strong>Personalization</strong></td>
                            <td>Show relevant sustainable fashion recommendations based on your interests</td>
                        </tr>
                        <tr>
                            <td><strong>Communication</strong></td>
                            <td>Order updates, vendor messages, important service announcements</td>
                        </tr>
                        <tr>
                            <td><strong>Improvement</strong></td>
                            <td>Analyze usage patterns to enhance our platform and features</td>
                        </tr>
                        <tr>
                            <td><strong>Security</strong></td>
                            <td>Protect against fraud, unauthorized access, and platform abuse</td>
                        </tr>
                    </tbody>
                </table>
            </section>

            <!-- Cookies & Tracking -->
            <section class="privacy-section">
                <h2 class="section-title">Cookies & Tracking</h2>
                <p>We use cookies and similar technologies to remember you and your preferences:</p>
                
                <div class="highlight-box">
                    <strong>Types of Cookies We Use:</strong>
                    <ul>
                        <li>🔐 <strong>Essential Cookies:</strong> Required for basic functions like login and shopping cart</li>
                        <li>⭐ <strong>Preference Cookies:</strong> Remember your language, currency, and display settings</li>
                        <li>📊 <strong>Analytics Cookies:</strong> Help us understand how people use our platform</li>
                        <li>🎯 <strong>Marketing Cookies:</strong> Show you relevant sustainable fashion content</li>
                    </ul>
                </div>
                
                <p>You can control cookies through your browser settings. However, disabling essential cookies may affect your ability to use certain features.</p>
            </section>

            <!-- Data Sharing -->
            <section class="privacy-section">
                <h2 class="section-title">Information Sharing</h2>
                <p><strong>We do not sell your personal information to third parties.</strong> We only share data when necessary:</p>
                
                <ul>
                    <li>🚚 <strong>Delivery Partners:</strong> Shipping addresses for order fulfillment</li>
                    <li>💳 <strong>Payment Processors:</strong> Secure payment information for transaction processing</li>
                    <li>👥 <strong>Vendors:</strong> Necessary order details to complete your purchases</li>
                    <li>⚖️ <strong>Legal Requirements:</strong> When required by law or to protect our rights</li>
                </ul>
                
                <p>All third parties are carefully vetted and required to protect your information according to our standards.</p>
            </section>

            <!-- Data Security -->
            <section class="privacy-section">
                <h2 class="section-title">Data Security</h2>
                <p>We take the security of your information seriously and implement appropriate measures:</p>
                
                <ul>
                    <li>🔒 <strong>Encryption:</strong> Data transmitted between your device and our servers is encrypted</li>
                    <li>🛡️ <strong>Access Controls:</strong> Strict limitations on who can access user data</li>
                    <li>📝 <strong>Regular Audits:</strong> Continuous monitoring and security assessments</li>
                    <li>💾 <strong>Secure Storage:</strong> Protected servers with industry-standard security measures</li>
                </ul>
            </section>

            <!-- Your Rights -->
            <section class="privacy-section">
                <h2 class="section-title">Your Rights & Choices</h2>
                <p>You have control over your personal information:</p>
                
                <div class="highlight-box">
                    <strong>Your Privacy Rights:</strong>
                    <ul>
                        <li>👀 <strong>Access:</strong> Request a copy of the personal data we hold about you</li>
                        <li>✏️ <strong>Correction:</strong> Update or correct inaccurate information</li>
                        <li>🗑️ <strong>Deletion:</strong> Request deletion of your personal data</li>
                        <li>⏸️ <strong>Restriction:</strong> Limit how we use your information</li>
                        <li>📤 <strong>Portability:</strong> Receive your data in a machine-readable format</li>
                        <li>🚫 <strong>Objection:</strong> Object to certain types of processing</li>
                    </ul>
                </div>
                
                <p>You can exercise these rights by contacting us at <strong>privacy@ghaul.com</strong> or through your account settings.</p>
            </section>

            <!-- Data Retention -->
            <section class="privacy-section">
                <h2 class="section-title">Data Retention</h2>
                <p>We retain your personal information only for as long as necessary to:</p>
                <ul>
                    <li>Fulfill the purposes we collected it for</li>
                    <li>Meet legal and regulatory requirements</li>
                    <li>Resolve disputes and enforce our agreements</li>
                    <li>Maintain business continuity and records</li>
                </ul>
                <p>When we no longer need your information, we securely delete or anonymize it.</p>
            </section>

            <!-- Changes to Policy -->
            <section class="privacy-section">
                <h2 class="section-title">Changes to This Policy</h2>
                <p>We may update this Privacy Policy to reflect changes in our practices or legal requirements. We'll notify you of any material changes by:</p>
                <ul>
                    <li>📧 Sending an email notification</li>
                    <li>🔔 Displaying a prominent notice on our platform</li>
                    <li>📄 Updating the "Last Updated" date at the top of this policy</li>
                </ul>
                <p>We encourage you to review this policy periodically to stay informed about how we protect your information.</p>
            </section>
        </div>

        <!-- Friendly Note -->
        <div class="friendly-note">
            <h3 style="color: #22543d; margin-bottom: 1rem;">🌟 Thanks for Reading!</h3>
            <p style="color: #22543d; margin-bottom: 1rem;">
                You reaching this end means you care about your privacy - and so do we! Whether you read every word 
                or just skimmed through, we appreciate you taking the time to understand how we protect your information.
            </p>
            <p style="color: #22543d; font-style: italic;">
                We're committed to keeping your data safe while helping you discover amazing sustainable fashion finds.
            </p>
        </div>

        <!-- Contact Section -->
        <div class="contact-box">
            <h3>Questions About Your Privacy?</h3>
            <p>Our privacy team is here to help with any questions or concerns about your data.</p>
            <p><strong>Email:</strong> privacy@ghaul.com</p>
            <p><strong>Response Time:</strong> Within 48 hours</p>
        </div>

        <!-- Navigation Buttons -->
        <div class="nav-buttons">
            <a href="index.php" class="nav-btn btn-primary">Back to Sustainable Shopping</a>
            <a href="terms.php" class="nav-btn btn-secondary">Terms & Conditions</a>
            <a href="contact.php" class="nav-btn btn-secondary">Contact Support</a>
        </div>
    </main>

<?php include 'footer.php'; ?>
</body>
</html>