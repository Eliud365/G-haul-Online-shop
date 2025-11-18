<?php 

require_once 'config.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root {
            --primary: #5e3bff;
            --primary-dark: #4a2dd1;
            --text: #1f2937;
            --light: #f8fafc;
        }
        body { font-family: 'Inter', sans-serif; margin:0; background:#f9f9fb; }
        .header {
            background: white;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .header-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 80px;
        }
        .logo {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--primary);
            text-decoration: none;
        }
        .logo span { color: #ec4899; }
        .nav-links {
8            display: flex;
            gap: 2.5rem;
            align-items: center;
        }
        .nav-links a {
            color: var(--text);
            font-weight: 600;
            text-decoration: none;
            font-size: 1rem;
            transition: color 0.3s;
            position: relative;
        }
        .nav-links a:hover {
            color: var(--primary);
        }
        .nav-links a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -6px;
            left: 50%;
            background: var(--primary);
            transition: all 0.3s;
            transform: translateX(-50%);
        }
        .nav-links a:hover::after { width: 100%; }

        /* Auth Buttons */
        .auth-buttons a {
            padding: 0.7rem 1.4rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .login-btn { color: var(--primary); border: 2px solid var(--primary); }
        .login-btn:hover { background: var(--primary); color: white; }
        .signup-btn { background: var(--primary); color: white; }
        .signup-btn:hover { background: var(--primary-dark); transform: translateY(-2px); }

        /* User Greeting */
        .user-greeting {
            display: flex;
            align-items: center;
            gap: 1rem;
            font-weight: 600;
            color: var(--text);
        }
        .user-greeting .name { color: var(--primary); }
        .logout-btn {
            background: #ef4444;
            color: white;
            padding: 0.6rem 1.2rem;
            border-radius: 50px;
            font-size: 0.9rem;
        }
        .logout-btn:hover { background: #dc2626; }

        /* Mobile Menu Button */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.8rem;
            color: var(--text);
            cursor: pointer;
        }

        @media (max-width: 992px) {
            .nav-links { display: none; }
            .mobile-menu-btn { display: block; }
        }
    </style>
</head>
<body>

<header class="header">
    <div class="header-container">
        <!-- Logo -->
        <a href="index.php" class="logo">G-<span>H</span>aul</a>

        <!-- Desktop Navigation -->
        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="browse.php">Browse All</a>
            <a href="clothes.php">Clothes</a>
            <a href="shoes.php">Shoes</a>
            <a href="household.php">Household</a>
        </nav>

        <!-- Right Side: Auth or User Info -->
        <div class="auth-buttons">
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="user-greeting">
                    <span>Hi, <span class="name"><?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?></span>!</span>
                    <a href="logout.php" class="logout-btn">
                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                    </a>
                </div>
            <?php else: ?>
                <a href="login.php" class="login-btn">Log In</a>
                <a href="signup.php" class="signup-btn">Sign Up</a>
            <?php endif; ?>
        </div>

        <!-- Mobile Menu Button -->
        <button class="mobile-menu-btn" id="mobile-menu-open">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>
</header>

<!-- Mobile Menu Overlay (same as your index.php) -->
<div id="mobile-menu" class="mobile-menu-container" style="display:none;">
    <div class="mobile-menu-header">
        <h2>Menu</h2>
        <button type="button" id="mobile-menu-close">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    <nav class="mobile-nav-links">
        <a href="index.php">Home</a>
        <a href="browse.php">Browse All</a>
        <a href="clothes.php">Clothes</a>
        <a href="shoes.php">Shoes</a>
        <a href="household.php">Household</a>
        <hr style="margin:1rem 0; border:none; border-top:1px solid #eee;">
        <?php if (isset($_SESSION['user_id'])): ?>
            <div style="padding:1rem; color:#333;">
                <strong>Hi, <?= htmlspecialchars($_SESSION['user_name']) ?>!</strong>
            </div>
            <a href="logout.php" style="color:#ef4444; font-weight:600;">Logout</a>
        <?php else: ?>
            <a href="login.php">Log In</a>
            <a href="signup.php" style="background:var(--primary); color:white; padding:0.8rem; border-radius:8px; display:inline-block; margin-top:0.5rem;">Sign Up</a>
        <?php endif; ?>
        <form action="search.php" method="GET" style="margin:1.5rem 0; padding:0 1rem;">
            <input type="search" name="query" placeholder="Search products..." 
                   style="width:100%; padding:0.9rem; border-radius:10px; border:1px solid #ddd; font-size:1rem;">
        </form>
    </nav>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const openBtn = document.getElementById('mobile-menu-open');
        const closeBtn = document.getElementById('mobile-menu-close');
        const mobileMenu = document.getElementById('mobile-menu');

        if (openBtn && closeBtn && mobileMenu) {
            openBtn.onclick = () => mobileMenu.style.display = 'flex';
            closeBtn.onclick = () => mobileMenu.style.display = 'none';
            mobileMenu.onclick = (e) => { if (e.target === mobileMenu) mobileMenu.style.display = 'none'; };
        }
    });
</script>

<style>
    .mobile-menu-container {
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.5);
        z-index: 9999;
        display: flex;
        align-items: flex-start;
        justify-content: flex-end;
    }
    .mobile-nav-links {
        background: white;
        width: 85%;
        max-width: 340px;
        height: 100%;
        padding: 2rem;
        overflow-y: auto;
    }
    .mobile-menu-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }
    .mobile-nav-links a {
        display: block;
        padding: 1rem 0;
        font-size: 1.1rem;
        color: #333;
        text-decoration: none;
        border-bottom: 1px solid #eee;
    }
</style>

<!-- Your page content starts below -->