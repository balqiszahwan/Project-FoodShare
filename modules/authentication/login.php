<?php
session_start();
$errors = $_SESSION['auth_errors'] ?? [];
unset($_SESSION['auth_errors']);
$registered = isset($_GET['registered']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | FoodShare</title>
    <link rel="stylesheet" href="../../css/auth.css">
</head>
<body class="auth-page">
<div class="auth-shell">
    <header class="auth-hero">
        <a class="brand" href="../../index.php">
            <span class="brand-mark">♧</span>
            <span>
                <span class="brand-name">FoodShare</span>
                <span class="brand-subtitle">Food Surplus Sharing System</span>
            </span>
        </a>

        <div class="hero-copy">
            <span class="hero-pill">Good food. Greater impact.</span>
            <h1>A little surplus.<br>A lot of possibility.</h1>
            <p>Share what you can. Find what you need. Help good food reach your community.</p>
            <div class="hero-meta">Free food sharing &bull; Local pickup &bull; Stronger communities</div>
        </div>
    </header>

    <main class="auth-content">
        <p class="auth-eyebrow">Welcome to FoodShare</p>
        <h2>Welcome Back</h2>
        <p class="auth-intro">Sign in to continue making a difference in your community.</p>

        <?php if ($registered): ?>
            <div class="alert alert-success">Account created successfully. You can now log in.</div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <div><?= htmlspecialchars($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form class="auth-form" action="process_login.php" method="POST">
            <div class="form-field">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="name@example.com"
                       required autocomplete="email">
            </div>

            <div class="form-field">
                <label for="password">Password</label>
                <div class="password-wrap">
                    <input type="password" id="password" name="password" placeholder="Enter your password"
                           required autocomplete="current-password">
                    <button class="toggle-password" type="button" data-toggle="password" aria-label="Show password">◉</button>
                </div>
            </div>

            <div class="login-tools">
                <label class="remember-row">
                    <input type="checkbox" name="remember" value="1">
                    <span>Remember me</span>
                </label>
                <a class="text-link" href="#" onclick="alert('Please contact the FoodShare team to reset your password.'); return false;">Forgot Password?</a>
            </div>

            <button class="auth-button" type="submit">Login</button>
        </form>

        <p class="auth-switch">Don't have an account? <a href="register.php">Register Now</a></p>

        <div class="security-note">
            <span class="security-icon">✦</span>
            <div>
                <strong>One community, one secure login</strong>
                Your account helps us connect food donors and recipients while keeping your information protected.
            </div>
        </div>
    </main>
</div>
<script src="../../js/auth.js"></script>
</body>
</html>