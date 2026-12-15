<?php
session_start();

$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['full_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="FoodShare connects food donors with people who need food in the Melaka community.">
    <title>FoodShare | Share Food, Spread Hope</title>
    <link rel="stylesheet" href="css/index.css">
</head>
<body>

<header class="navbar">
    <a href="index.php" class="brand">
        <span class="brand-icon">♧</span>
        <span>FoodShare</span>
    </a>

    <nav class="nav-links">
        <a href="#home">Home</a>
        <a href="#about">About Us</a>
        <a href="#how-it-works">How It Works</a>
    </nav>


    <?php if ($isLoggedIn): ?>
        <span class="login-link">
            Welcome, <?= htmlspecialchars($userName) ?>
        </span>
        <a href="modules/authentication/logout.php" class="btn btn-small">
            Logout
        </a>
    <?php else: ?>
        <a href="modules/authentication/login.php" class="login-link">Login</a>
        <a href="modules/authentication/register.php" class="btn btn-small">
            Get Started
        </a>
    <?php endif; ?>
</div>
    </div>
</header>

<main>

<section class="hero" id="home">
    <div class="hero-content">
        <span class="eyebrow">FOODSHARE COMMUNITY</span>

        <h1>Good Food.<br>
            <span>Better Future.</span>
        </h1>

        <p>
            Share surplus food, support your community and help
            reduce food waste. Every contribution can make a difference.
        </p>

        <div class="hero-actions">
            <a href="modules/authentication/register.php" class="btn">
                Start Sharing &rarr;
            </a>
            <a href="#about" class="btn btn-outline">
                Discover More
            </a>
        </div>

        <div class="hero-note">
            <span class="note-icon">♡</span>
            Building a community where everyone matters.
        </div>
    </div>

    <div class="hero-visual">
        <div class="hero-image">
            <div class="image-content">
                <span class="image-icon">🥗</span>
                <h3>Share More.<br>Waste Less.</h3>
                <p>Good food deserves a second chance.</p>
            </div>
        </div>

        <div class="floating-card">
            <span class="floating-icon">🌱</span>
            <div>
                <strong>Make an Impact</strong>
                <small>One donation at a time</small>
            </div>
        </div>
    </div>
</section>

<section class="intro-section" id="about">
    <div class="section-heading">
        <span class="eyebrow">ABOUT FOODSHARE</span>
        <h2>Making Food Sharing<br>Simple and Meaningful</h2>
        <p>
            FoodShare is a food surplus sharing system designed to
            connect food donors with individuals and communities
            who need food assistance.
        </p>
    </div>

    <div class="feature-grid">
        <article class="feature-card">
            <div class="feature-icon">🍱</div>
            <h3>Reduce Food Waste</h3>
            <p>Give surplus food a new purpose instead of letting good food go to waste.</p>
        </article>

        <article class="feature-card">
            <div class="feature-icon">🤝</div>
            <h3>Support Communities</h3>
            <p>Connect donors and recipients through a simple food-sharing platform.</p>
        </article>

        <article class="feature-card">
            <div class="feature-icon">🌍</div>
            <h3>Create Positive Impact</h3>
            <p>Encourage responsible food sharing and build a caring community.</p>
        </article>
    </div>
</section>

<section class="how-section" id="how-it-works">
    <div class="section-heading">
        <span class="eyebrow">HOW IT WORKS</span>
        <h2>Small Actions, Big Differences</h2>
        <p>Getting involved with FoodShare is simple.</p>
    </div>

    <div class="steps-grid">
        <article class="step-card">
            <span class="step-number">01</span>
            <div class="step-icon">📝</div>
            <h3>Create an Account</h3>
            <p>Register as a food donor or recipient to get started.</p>
        </article>

        <article class="step-card">
            <span class="step-number">02</span>
            <div class="step-icon">🥫</div>
            <h3>Share or Find Food</h3>
            <p>Donors list available food while recipients search for food donations.</p>
        </article>

        <article class="step-card">
            <span class="step-number">03</span>
            <div class="step-icon">💚</div>
            <h3>Make a Difference</h3>
            <p>Coordinate food requests and help food reach the community.</p>
        </article>
    </div>
</section>

<section class="cta-section">
    <div>
        <span class="eyebrow">BE PART OF THE CHANGE</span>
        <h2>Let's Make Every Meal Count.</h2>
        <p>Join FoodShare and become part of a community that cares.</p>
    </div>

    <a href="modules/authentication/register.php" class="btn btn-light">
        Join FoodShare &rarr;
    </a>
</section>

</main>

<footer class="footer">
    <a href="index.php" class="brand footer-brand">
        <span class="brand-icon">♧</span>
        <span>FoodShare</span>
    </a>

    <p>Food Surplus Sharing System</p>
    <p class="copyright">&copy; <?php echo date('Y'); ?> FoodShare. All rights reserved.</p>
</footer>

</body>
</html>
