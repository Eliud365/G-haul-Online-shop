<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Returns & Refunds - G-Haul | Easy Return Policy</title>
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
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border-radius: 20px;
            color: white;
        }

        .page-header h1 {
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 1rem;
        }

        .policy-grid {
            display: grid;
            gap: 2rem;
            margin-bottom: 4rem;
        }

        .policy-card {
            background: white;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border-left: 4px solid #4a2dd1;
        }

        .policy-card h3 {
            color: #2d3748;
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }

        .steps-container {
            background: white;
            padding: 2.5rem;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            margin-bottom: 3rem;
        }

        .step {
            display: flex;
            align-items: flex-start;
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .step:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .step-number {
            background: #4a2dd1;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin-right: 1.5rem;
            flex-shrink: 0;
        }

        .step-content h4 {
            color: #2d3748;
            margin-bottom: 0.5rem;
        }

        .warning-box {
            background: #fff5f5;
            border: 1px solid #fed7d7;
            border-radius: 12px;
            padding: 1.5rem;
            margin: 2rem 0;
        }

        .warning-box h4 {
            color: #c53030;
            margin-bottom: 0.5rem;
        }

        @media (max-width: 768px) {
            .step {
                flex-direction: column;
            }
            
            .step-number {
                margin-bottom: 1rem;
            }
        }
    </style>
</head>
<body>

    <main>
        <div class="page-header">
            <h1>Returns & Refunds</h1>
            <p>Hassle-free returns within 14 days. Your satisfaction is guaranteed.</p>
        </div>

        <!-- Return Policy -->
        <div class="policy-grid">
            <div class="policy-card">
                <h3>📦 Return Policy</h3>
                <p>We offer <strong>14-day returns</strong> from the date of delivery if the item doesn't match its description or has undisclosed flaws. All returns must be in the same condition as when you received them.</p>
            </div>

            <div class="policy-card">
                <h3>💵 Refund Process</h3>
                <p>Once we receive and inspect your return, we'll process your refund within <strong>3-5 business days</strong>. The refund will be issued to your original payment method.</p>
            </div>

            <div class="policy-card">
                <h3>🚫 Non-Returnable Items</h3>
                <p>For hygiene reasons, we cannot accept returns on: underwear, swimwear, cosmetics, or personalized items unless they arrive damaged or incorrect.</p>
            </div>
        </div>

        <!-- Return Steps -->
        <h2 style="text-align: center; margin-bottom: 2rem; color: #2d3748;">How to Return an Item</h2>
        <div class="steps-container">
            <div class="step">
                <div class="step-number">1</div>
                <div class="step-content">
                    <h4>Contact the Vendor</h4>
                    <p>Message the vendor directly through your order page to initiate the return process. Most issues can be resolved quickly with the vendor.</p>
                </div>
            </div>

            <div class="step">
                <div class="step-number">2</div>
                <div class="step-content">
                    <h4>Package Your Item</h4>
                    <p>Include all original tags, packaging, and accessories. Please include the original invoice or a copy of your order confirmation.</p>
                </div>
            </div>

            <div class="step">
                <div class="step-number">3</div>
                <div class="step-content">
                    <h4>Ship the Item</h4>
                    <p>Use the return shipping label provided by the vendor, or contact our support team for assistance with return shipping.</p>
                </div>
            </div>

            <div class="step">
                <div class="step-number">4</div>
                <div class="step-content">
                    <h4>Receive Your Refund</h4>
                    <p>Once the vendor receives and inspects your return, your refund will be processed automatically to your original payment method.</p>
                </div>
            </div>
        </div>

        <!-- Important Notes -->
        <div class="warning-box">
            <h4>⚠️ Important Notes</h4>
            <ul style="margin: 1rem 0; padding-left: 1.5rem;">
                <li>Return shipping costs are the responsibility of the buyer unless the item was incorrect or damaged</li>
                <li>Items must be returned in their original condition with all tags attached</li>
                <li>Please allow 1-2 weeks for the return process to be completed</li>
                <li>Contact support@ghaul.com if you need help with your return</li>
            </ul>
        </div>

        <!-- Quick Help -->
        <div style="text-align: center; margin-top: 3rem;">
            <h3>Need Help With a Return?</h3>
            <p>Contact our support team for assistance with returns, exchanges, or any issues with your order.</p>
            <a href="contact.php" style="display: inline-block; background: #4a2dd1; color: white; padding: 1rem 2rem; border-radius: 8px; margin-top: 1rem; text-decoration: none;">Contact Support</a>
        </div>
    </main>

<?php include 'footer.php'; ?>
</body>
</html>