<?php

require 'config.php'; // Make sure config.php exists with $pdo

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email && $password) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Invalid email or password";
        }
    } else {
        $error = "Please fill in all fields";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>G-Haul - Log In</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background-color: #f9f9fb; color: #333; line-height: 1.6; }
        a { text-decoration: none; color: inherit; }
        main { padding: 4rem 5%; max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; align-items: center; }
        .login-container {
            background-color: white; padding: 3rem; border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08); width: 100%; max-width: 900px;
            display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; margin-top: 2rem;
        }
        @media (max-width: 800px) { .login-container { grid-template-columns: 1fr; padding: 2rem; } }
        .form-section h2 { font-size: 1.8rem; margin-bottom: 0.5rem; color: #222; }
        .form-section p { color: #777; margin-bottom: 2rem; font-size: 0.95rem; }
        form label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #444; font-size: 0.9rem; }
        form input[type="email"], form input[type="password"] {
            width: 100%; padding: 0.85rem 1rem; margin-bottom: 1rem; border: 1px solid #ddd;
            border-radius: 6px; font-size: 1rem; transition: border-color 0.3s;
        }
        form input:focus { outline: none; border-color: #5e3bff; box-shadow: 0 0 0 3px rgba(94,59,255,0.15); }
        .remember-forgot { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; font-size: 0.85rem; }
        .remember-me { display: flex; align-items: center; color: #666; }
        .remember-me input { margin-right: 0.5rem; }
        .forgot-link { color: #5e3bff; font-weight: 500; }
        .forgot-link:hover { text-decoration: underline; }
        .login-btn-form { background-color: #5e3bff; color: white; border: none; padding: 0.9rem 1.5rem; font-size: 1rem; font-weight: 600; border-radius: 6px; cursor: pointer; width: 100%; transition: background-color 0.3s; }
        .login-btn-form:hover { background-color: #4a2dd1; }
        .signup-link { text-align: center; margin-top: 1.5rem; font-size: 0.9rem; color: #777; }
        .signup-link a { color: #5e3bff; font-weight: 600; }
        .image-section { display: flex; align-items: center; justify-content: center; }
        .image-section img { width: 100%; max-width: 400px; height: auto; border-radius: 12px; object-fit: cover; box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
        .error { background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: center; font-weight: 500; }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<main>
    <div class="login-container">
        <div class="form-section">
            <h2>Welcome Back to G-Haul</h2>
            <p>Log in to continue your sustainable shopping journey.</p>

            <?php if ($error): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="jane.doe@example.com" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>

                <div class="remember-forgot">
                    <label class="remember-me">
                        <input type="checkbox" name="remember"> Remember me
                    </label>
                    <a href="#" class="forgot-link">Forgot password?</a>
                </div>

                <button type="submit" class="login-btn-form">Log In</button>
            </form>

            <p class="signup-link">Don't have an account? <a href="signup.php">Sign Up</a></p>
        </div>

        <div class="image-section">
            <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Happy team collaborating">
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>
</body>
</html>