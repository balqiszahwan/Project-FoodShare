<?php
session_start();

$errors = $_SESSION['auth_errors'] ?? [];
$old = $_SESSION['auth_old'] ?? [];
unset($_SESSION['auth_errors'], $_SESSION['auth_old']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | FoodShare</title>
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
        <p class="auth-eyebrow">Join the FoodShare community</p>
        <h2>Welcome to FoodShare.</h2>
        <p class="auth-intro">Create your account. Make a difference, one meal at a time.</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <div><?= htmlspecialchars($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form class="auth-form" action="process_register.php" method="POST">
            <div class="form-field">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your full name"
                       value="<?= htmlspecialchars($old['name'] ?? '') ?>" required autocomplete="name">
            </div>

            <div class="form-field">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="name@example.com"
                       value="<?= htmlspecialchars($old['email'] ?? '') ?>" required autocomplete="email">
            </div>

            <div class="form-field">
                <label for="phone_number">Phone Number</label>
                <input type="tel" id="phone_number" name="phone_number" placeholder="+60 12-345 6789"
                       value="<?= htmlspecialchars($old['phone_number'] ?? '') ?>" autocomplete="tel">
            </div>

            <div class="form-grid">
                <div class="form-field">
                    <label for="password">Password</label>
                    <div class="password-wrap">
                        <input type="password" id="password" name="password" placeholder="Create password"
                               required minlength="8" autocomplete="new-password">
                        <button class="toggle-password" type="button" data-toggle="password" aria-label="Show password">◉</button>
                    </div>
                </div>
                <div class="form-field">
                    <label for="confirm_password">Confirm Password</label>
                    <div class="password-wrap">
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm password"
                               required minlength="8" autocomplete="new-password">
                        <button class="toggle-password" type="button" data-toggle="confirm_password" aria-label="Show confirm password">◉</button>
                    </div>
                </div>
            </div>
            <p class="field-help">Use at least 8 characters, including a number.</p>

            <div class="form-field">
                <span class="field-label">I want to join as</span>
                <div class="role-options">
                    <label class="role-option">
                        <input type="radio" name="role" value="donor" required
                            <?= (($old['role'] ?? '') === 'donor') ? 'checked' : '' ?>>
                        <span>Food Donor</span>
                    </label>
                    <label class="role-option">
                        <input type="radio" name="role" value="recipient" required
                            <?= (($old['role'] ?? '') === 'recipient') ? 'checked' : '' ?>>
                        <span>Food Recipient</span>
                    </label>
                </div>
            </div>

            <label class="check-row">
                <input type="checkbox" name="terms" value="1" required>
                <span>I agree to the FoodShare terms and conditions and understand that my information will be used to manage my account.</span>
            </label>

            <button class="auth-button" type="submit">Create Account</button>
        </form>

        <p class="auth-switch">Already have an account? <a href="login.php">Login here</a></p>
    </main>
</div>
<script src="../../js/auth.js"></script>
</body>
</html>