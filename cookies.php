<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookie Policy - G-Haul | How We Use Cookies</title>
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
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
            border-radius: 20px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .page-header h1 {
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 1rem;
            position: relative;
        }

        .page-header p {
            font-size: 1.1rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
            position: relative;
        }

        .cookie-emoji {
            font-size: 4rem;
            margin-bottom: 1rem;
            display: block;
        }

        .last-updated {
            text-align: center;
            color: #718096;
            margin-bottom: 3rem;
            font-style: italic;
        }

        .cookies-content {
            background: white;
            padding: 3rem;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            margin-bottom: 3rem;
        }

        .cookies-section {
            margin-bottom: 3rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .cookies-section:last-child {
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
            font-size: 1.2rem;
        }

        .cookies-section p {
            color: #4a5568;
            line-height: 1.7;
            margin-bottom: 1rem;
        }

        .cookies-section ul {
            color: #4a5568;
            line-height: 1.7;
            margin: 1rem 0;
            padding-left: 1.5rem;
        }

        .cookies-section li {
            margin-bottom: 0.5rem;
        }

        .cookie-types {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }

        .cookie-card {
            background: #f7fafc;
            padding: 1.5rem;
            border-radius: 12px;
            border-left: 4px solid;
        }

        .cookie-card.essential {
            border-left-color: #10b981;
        }

        .cookie-card.preference {
            border-left-color: #3b82f6;
        }

        .cookie-card.analytics {
            border-left-color: #8b5cf6;
        }

        .cookie-card.marketing {
            border-left-color: #f59e0b;
        }

        .cookie-card h4 {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
            color: #2d3748;
        }

        .cookie-controls {
            background: #f0f9ff;
            border-radius: 12px;
            padding: 2rem;
            margin: 2rem 0;
        }

        .control-option {
            display: flex;
            justify-content: between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .control-option:last-child {
            border-bottom: none;
        }

        .control-info {
            flex: 1;
        }

        .control-info h4 {
            color: #2d3748;
            margin-bottom: 0.25rem;
        }

        .control-info p {
            color: #718096;
            font-size: 0.9rem;
            margin: 0;
        }

        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked + .slider {
            background-color: #4a2dd1;
        }

        input:checked + .slider:before {
            transform: translateX(26px);
        }

        .browser-guide {
            background: #fff5f5;
            border-radius: 12px;
            padding: 2rem;
            margin: 2rem 0;
        }

        .browser-steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }

        .browser-step {
            text-align: center;
            padding: 1rem;
        }

        .browser-step i {
            font-size: 2rem;
            color: #4a2dd1;
            margin-bottom: 1rem;
            display: block;
        }

        .contact-box {
            background: linear-gradient(135deg, #a5b4fc 0%, #c4b5fd 100%);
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
            .cookies-content {
                padding: 2rem;
            }
            
            .page-header h1 {
                font-size: 2.2rem;
            }
            
            .cookie-types {
                grid-template-columns: 1fr;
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
            <div class="cookie-emoji">🍪</div>
            <h1>Cookie Policy</h1>
            <p>Learn how we use cookies to enhance your sustainable shopping experience</p>
        </div>

        <div class="last-updated">
            Last updated: March 2024
        </div>

        <div class="cookies-content">
            <!-- Introduction -->
            <section class="cookies-section">
                <h2 class="section-title">🍪 What Are Cookies?</h2>
                <p>Cookies are small text files that are stored on your device when you visit websites. Think of them as helpful little notes that remember your preferences and make your browsing experience smoother.</p>
                <p>At G-Haul, we use cookies to remember your sustainable fashion choices, keep you logged in, and help us understand how to improve our platform. No, they're not the chocolate chip kind - but they're just as helpful! 🍪</p>
            </section>

            <!-- Types of Cookies -->
            <section class="cookies-section">
                <h2 class="section-title">📊 Types of Cookies We Use</h2>
                <p>We use different types of cookies for various purposes. Here's what each type does:</p>
                
                <div class="cookie-types">
                    <div class="cookie-card essential">
                        <h4>🔐 Essential Cookies</h4>
                        <p><strong>Purpose:</strong> Necessary for basic website functionality</p>
                        <p><strong>Examples:</strong> Keeping you logged in, shopping cart memory, secure checkout</p>
                        <p><strong>Can you disable?</strong> No - these are required for the site to work properly</p>
                    </div>

                    <div class="cookie-card preference">
                        <h4>⭐ Preference Cookies</h4>
                        <p><strong>Purpose:</strong> Remember your settings and choices</p>
                        <p><strong>Examples:</strong> Language preference, currency selection, display settings</p>
                        <p><strong>Can you disable?</strong> Yes, but your preferences won't be saved</p>
                    </div>

                    <div class="cookie-card analytics">
                        <h4>📈 Analytics Cookies</h4>
                        <p><strong>Purpose:</strong> Help us understand how people use G-Haul</p>
                        <p><strong>Examples:</strong> Popular categories, feature usage, platform improvements</p>
                        <p><strong>Can you disable?</strong> Yes, through our cookie settings</p>
                    </div>

                    <div class="cookie-card marketing">
                        <h4>🎯 Marketing Cookies</h4>
                        <p><strong>Purpose:</strong> Show you relevant sustainable fashion content</p>
                        <p><strong>Examples:</strong> Personalized recommendations, relevant vendor suggestions</p>
                        <p><strong>Can you disable?</strong> Yes, through our cookie settings</p>
                    </div>
                </div>
            </section>

            <!-- Cookie Control -->
            <section class="cookies-section">
                <h2 class="section-title">🎛️ Cookie Controls</h2>
                <p>You're in control of your cookie preferences. Here's how you can manage them:</p>

                <div class="cookie-controls">
                    <div class="control-option">
                        <div class="control-info">
                            <h4>Essential Cookies</h4>
                            <p>Required for basic site functionality. Cannot be disabled.</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked disabled>
                            <span class="slider"></span>
                        </label>
                    </div>

                    <div class="control-option">
                        <div class="control-info">
                            <h4>Preference Cookies</h4>
                            <p>Remember your language, currency, and display settings</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="slider"></span>
                        </label>
                    </div>

                    <div class="control-option">
                        <div class="control-info">
                            <h4>Analytics Cookies</h4>
                            <p>Help us improve the platform by understanding usage patterns</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="slider"></span>
                        </label>
                    </div>

                    <div class="control-option">
                        <div class="control-info">
                            <h4>Marketing Cookies</h4>
                            <p>Show personalized sustainable fashion recommendations</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox">
                            <span class="slider"></span>
                        </label>
                    </div>
                </div>

                <p style="text-align: center; margin-top: 1rem;">
                    <button style="background: #4a2dd1; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer;">
                        Save Cookie Preferences
                    </button>
                </p>
            </section>

            <!-- Browser Controls -->
            <section class="cookies-section">
                <h2 class="section-title">🌐 Browser Cookie Settings</h2>
                <p>You can also manage cookies through your web browser settings. Here's how to do it in popular browsers:</p>

                <div class="browser-guide">
                    <h4 style="color: #c53030; margin-bottom: 1rem;">Quick Browser Guides:</h4>
                    <div class="browser-steps">
                        <div class="browser-step">
                            <i class="fab fa-chrome"></i>
                            <h5>Google Chrome</h5>
                            <p>Settings → Privacy and Security → Cookies</p>
                        </div>
                        <div class="browser-step">
                            <i class="fab fa-firefox"></i>
                            <h5>Firefox</h5>
                            <p>Options → Privacy & Security → Cookies</p>
                        </div>
                        <div class="browser-step">
                            <i class="fab fa-safari"></i>
                            <h5>Safari</h5>
                            <p>Preferences → Privacy → Cookies</p>
                        </div>
                        <div class="browser-step">
                            <i class="fab fa-edge"></i>
                            <h5>Microsoft Edge</h5>
                            <p>Settings → Cookies and Site Permissions</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Third-Party Cookies -->
            <section class="cookies-section">
                <h2 class="section-title">🤝 Third-Party Cookies</h2>
                <p>We work with trusted partners who may also set cookies:</p>
                <ul>
                    <li>💳 <strong>Payment Processors:</strong> For secure transaction processing</li>
                    <li>📊 <strong>Analytics Services:</strong> To understand how we can improve</li>
                    <li>📱 <strong>Social Media Platforms:</strong> For sharing sustainable finds</li>
                    <li>🚚 <strong>Delivery Partners:</strong> For order tracking and updates</li>
                </ul>
                <p>These partners are required to protect your information and comply with privacy regulations.</p>
            </section>

            <!-- Cookie Duration -->
            <section class="cookies-section">
                <h2 class="section-title">⏰ Cookie Duration</h2>
                <p>Cookies have different lifespans depending on their purpose:</p>
                <ul>
                    <li>🕐 <strong>Session Cookies:</strong> Expire when you close your browser</li>
                    <li>📅 <strong>Persistent Cookies:</strong> Remain for set periods (days, months, or years)</li>
                    <li>🔐 <strong>Authentication Cookies:</strong> Typically last for your browsing session</li>
                    <li>⭐ <strong>Preference Cookies:</strong> May last for several months</li>
                </ul>
            </section>
        </div>

        <!-- Contact Section -->
        <div class="contact-box">
            <h3>Questions About Cookies? 🍪</h3>
            <p>Our team is here to help you understand and manage your cookie preferences.</p>
            <p><strong>Email:</strong> privacy@ghaul.com</p>
            <p>We'll get back to you faster than you can eat a cookie! 😄</p>
        </div>

        <!-- Navigation Buttons -->
        <div class="nav-buttons">
            <a href="index.php" class="nav-btn btn-primary">Back to Sustainable Shopping</a>
            <a href="privacy.php" class="nav-btn btn-secondary">Privacy Policy</a>
            <a href="terms.php" class="nav-btn btn-secondary">Terms & Conditions</a>
        </div>
    </main>

    <script>
        // Simple cookie preference toggle (for demonstration)
        document.addEventListener('DOMContentLoaded', function() {
            const saveBtn = document.querySelector('button');
            const toggles = document.querySelectorAll('input[type="checkbox"]:not([disabled])');
            
            saveBtn.addEventListener('click', function() {
                const preferences = {
                    preferences: document.querySelectorAll('input[type="checkbox"]')[1].checked,
                    analytics: document.querySelectorAll('input[type="checkbox"]')[2].checked,
                    marketing: document.querySelectorAll('input[type="checkbox"]')[3].checked
                };
                
                // In a real implementation, this would save to cookies/localStorage
                alert('Cookie preferences saved! 🍪\n\nIn a real implementation, these preferences would be stored and respected.');
            });
        });
    </script>

<?php include 'footer.php'; ?>
</body>
</html>