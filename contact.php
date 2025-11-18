<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - G-Haul | Get in Touch</title>
    <style>
        /* Same styling as FAQ but focused on contact form */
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

        .contact-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            margin-bottom: 4rem;
        }

        .contact-form {
            background: white;
            padding: 2.5rem;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #2d3748;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #4a2dd1;
        }

        .submit-btn {
            background: #4a2dd1;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s ease;
        }

        .submit-btn:hover {
            background: #3b1fbf;
        }

        .contact-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 2.5rem;
            border-radius: 16px;
            color: white;
        }

        .info-item {
            margin-bottom: 2rem;
        }

        .info-item i {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            display: block;
        }

        .info-item h3 {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }

        .response-time {
            background: rgba(255, 255, 255, 0.1);
            padding: 1.5rem;
            border-radius: 12px;
            margin-top: 2rem;
            text-align: center;
        }

        @media (max-width: 768px) {
            .contact-container {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
        }
    </style>
</head>
<body>

    <main>
        <div class="page-header">
            <h1>Contact Us</h1>
            <p>We're here to help! Get in touch with our support team.</p>
        </div>

        <div class="contact-container">
            <!-- Contact Form -->
            <div class="contact-form">
                <h2 style="margin-bottom: 2rem; color: #2d3748;">Send us a Message</h2>
                <form action="contact_process.php" method="POST">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <select id="subject" name="subject" required>
                            <option value="">Select an option</option>
                            <option value="general">General Inquiry</option>
                            <option value="support">Customer Support</option>
                            <option value="vendor">Vendor Application</option>
                            <option value="partnership">Partnership</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="5" required></textarea>
                    </div>
                    
                    <button type="submit" class="submit-btn">Send Message</button>
                </form>
            </div>

            <!-- Contact Information -->
            <div class="contact-info">
                <h2 style="margin-bottom: 2rem;">Get in Touch</h2>
                
                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <h3>Email Support</h3>
                    <p>support@ghaul.com<br>For general inquiries and customer support</p>
                </div>
                
                <div class="info-item">
                    <i class="fas fa-store"></i>
                    <h3>Vendor Support</h3>
                    <p>vendors@ghaul.com<br>For seller accounts and vendor questions</p>
                </div>
                
                <div class="info-item">
                    <i class="fas fa-phone"></i>
                    <h3>Phone Support</h3>
                    <p>+254-700-000000<br>Monday - Friday, 9AM - 6PM EAT</p>
                </div>
                
                <div class="response-time">
                    <h4>📅 Typical Response Time</h4>
                    <p>Email: Within 24 hours<br>Phone: Immediate during business hours</p>
                </div>
            </div>
        </div>
    </main>

<?php include 'footer.php'; ?>
</body>
</html>