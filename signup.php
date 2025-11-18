<?php
require 'config.php';

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!$name || !$email || !$password || !$confirm) {
        $error = "All fields are required";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = "Email already exists";
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
                $stmt->execute([$name, $email, $hashed]);
                $success = "Account created! <a href='login.php'>Click here to log in</a>";
            }
        } catch (Exception $e) {
            $error = "Something went wrong. Try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>G-Haul - Create Your Account</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background-color: #f9f9fb; color: #333; line-height: 1.6; }
        a { text-decoration: none; color: inherit; }
        main { padding: 4rem 5%; max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; align-items: center; }
        .signup-container {
            background-color: white; padding: 3rem; border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08); width: 100%; max-width: 900px;
            display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; margin-top: 2rem;
        }
        @media (max-width: 768px) { .signup-container { grid-template-columns: 1fr; padding: 2rem; } }
        .form-section h2 { font-size: 1.8rem; margin-bottom: 0.5rem; color: #222; }
        .form-section p { color: #777; margin-bottom: 2rem; font-size: 0.95rem; }
        form label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #444; font-size: 0.9rem; }
        form input[type="text"], form input[type="email"], form input[type="password"] {
            width: 100%; padding: 0.85rem 1rem; margin-bottom: 1rem; border: 1px solid #ddd;
            border-radius: 6px; font-size: 1rem; transition: border-color 0.3s;
        }
        form input:focus { outline: none; border-color: #5e3bff; box-shadow: 0 0 0 3px rgba(94,59,255,0.15); }
        .checkbox-label { display: flex; align-items: center; font-size: 0.85rem; color: #666; margin-bottom: 1.5rem; }
        .checkbox-label input { margin-right: 0.5rem; }
        .checkbox-label a { color: #5e3bff; text-decoration: underline; }
        .signup-btn { background-color: #5e3bff; color: white; border: none; padding: 0.9rem 1.5rem; font-size: 1rem; font-weight: 600; border-radius: 6px; cursor: pointer; width: 100%; transition: background-color 0.3s; }
        .signup-btn:hover { background-color: #4a2dd1; }
        .login-link { text-align: center; margin-top: 1.5rem; font-size: 0.9rem; color: #777; }
        .login-link a { color: #5e3bff; font-weight: 600; }
        .image-section { display: flex; align-items: center; justify-content: center; }
        .image-section img { width: 100%; max-width: 400px; height: auto; border-radius: 12px; object-fit: cover; box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
        .error { background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: center; font-weight: 500; }
        .success { background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: center; font-weight: 500; }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<main>
    <div class="signup-container">
        <div class="form-section">
            <h2>Create Your G-Haul Account</h2>
            <p>Join the sustainable shopping revolution today!</p>

            <?php if ($error): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="success"><?= $success ?></div>
            <?php endif; ?>

            <form method="POST">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" placeholder="Jane Doe" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="jane.doe@example.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>

                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>

                <label class="checkbox-label">
                    <input type="checkbox" required>
                    I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.
                </label>

                <button type="submit" class="signup-btn">Create Account</button>
            </form>

            <p class="login-link">Already have an account? <a href="login.php">Log In</a></p>
        </div>

        <div class="image-section">
            <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Happy friends shopping">
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>
</body>
</html>