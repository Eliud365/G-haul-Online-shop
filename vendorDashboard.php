<?php
// vendor-dashboard.php - Gikombba Vendor Dashboard (exact visual match to the screenshot)

?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gikombba - Vendor Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            max-width: 1400px;
            margin: 0 auto;
        }

        .page-header {
            text-align: center;
            margin-bottom: 3rem;
            padding: 2rem 0;
            background-color: #f5f3ff;
            border-radius: 16px;
        }

        .page-header h1 {
            font-size: 2.2rem;
            font-weight: 700;
            color: #4a2dd1;
            margin-bottom: 0.5rem;
        }

        .page-header p {
            color: #718096;
            font-size: 1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        /* Performance Snapshot */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin-bottom: 4rem;
        }

        .stat-card {
            background-color: #fff;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            text-align: center;
        }

        .stat-label {
            font-size: 0.85rem;
            color: #718096;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 0.3rem;
        }

        .stat-change {
            font-size: 0.8rem;
            font-weight: 500;
        }

        .positive {
            color: #10b981;
        }

        .neutral {
            color: #718096;
        }

        /* Chart Section */
        .chart-container {
            background-color: #fff;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 3rem;
        }

        .chart-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #4a5568;
            margin-bottom: 0.5rem;
        }

        .chart-subtitle {
            font-size: 0.85rem;
            color: #718096;
            margin-bottom: 1.5rem;
        }

        canvas {
            max-height: 300px;
            width: 100% !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                gap: 1rem;
            }
            .search-bar {
                order: 3;
                max-width: 100%;
                margin: 0;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

    <!-- Main Content -->
    <main>
        <!-- Page Header -->
        <div class="page-header">
            <h1>Vendor Dashboard</h1>
            <p>Welcome back! Here's an overview of your sales, listings, and recent orders.</p>
        </div>

        <!-- Performance Snapshot -->
        <h2 class="section-title">Your Performance Snapshot</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Sales</div>
                <div class="stat-value">$12,540.25</div>
                <div class="stat-change positive">↑ 12% from last month</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Orders</div>
                <div class="stat-value">345</div>
                <div class="stat-change neutral">12 new orders this week</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Average Rating</div>
                <div class="stat-value">4.7 / 5</div>
                <div class="stat-change neutral">Based on 87 reviews</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Active Listings</div>
                <div class="stat-value">87</div>
                <div class="stat-change positive">4 new items added today</div>
            </div>
        </div>

        <!-- Sales & Orders Overview -->
        <h2 class="section-title">Sales & Orders Overview</h2>
        <div class="chart-container">
            <div class="chart-title">Monthly Activity</div>
            <div class="chart-subtitle">Sales and order trends over the past 6 months.</div>
            <canvas id="salesChart"></canvas>
        </div>
    </main>

<?php include 'footer.php'; ?>

    <script>
        // Chart.js - Monthly Sales & Orders Bar Chart
        const ctx = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Sales & Orders',
                    data: [4800, 3200, 5100, 4900, 5800, 5400],
                    backgroundColor: '#8b5cf6',
                    borderColor: '#7c3aed',
                    borderWidth: 1,
                    borderRadius: 6,
                    barThickness: 30,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#1a202c',
                        titleColor: '#e2e8f0',
                        bodyColor: '#e2e8f0',
                        cornerRadius: 8,
                        displayColors: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 6000,
                        ticks: {
                            stepSize: 1500,
                            callback: function(value) {
                                return value === 0 ? '0' : value;
                            }
                        },
                        grid: {
                            color: '#e2e8f0',
                            drawBorder: false
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>

</body>
</html>