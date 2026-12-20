
<?php
require_once "config/database.php";

// Fetch featured destinations from MySQL
$stmt = $pdo->prepare(
    "SELECT id, name, country, category, short_description,
            estimated_budget, image_url
     FROM destinations
     WHERE featured = 1
     ORDER BY id DESC
     LIMIT 6"
);

$stmt->execute();
$destinations = $stmt->fetchAll();

// Escape output before displaying it
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TripSphere | Explore Beyond Ordinary</title>

    <meta name="description" content="Discover extraordinary destinations, plan unforgettable trips and track your travel adventures with TripSphere.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<!-- NAVIGATION -->
<header class="navbar">
    <a href="index.php" class="logo">
        <span class="logo-icon">✦</span>
        Trip<span>Sphere</span>
    </a>

    <nav class="nav-links" id="navLinks">
        <a href="#home" class="active">Home</a>
        <a href="#destinations">Destinations</a>
        <a href="#features">Features</a>
        <a href="#about">About</a>
    </nav>

    <div class="nav-actions">
        <a href="auth/login.php" class="login-link">Login</a>
        <a href="auth/register.php" class="btn btn-small">Get Started <span>↗</span></a>
    </div>

    <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation">
        ☰
    </button>
</header>


<!-- HERO SECTION -->
<main>

<section class="hero" id="home">

    <div class="hero-content">

        <div class="eyebrow">
            <span class="live-dot"></span>
            YOUR NEXT ADVENTURE STARTS HERE
        </div>

        <h1>
            Explore beyond<br>
            <span>the ordinary.</span>
        </h1>

        <p class="hero-description">
            Discover incredible destinations, create unforgettable
            journeys and bring all your travel plans together in one place.
        </p>

        <div class="hero-buttons">
            <a href="#destinations" class="btn">
                Explore destinations <span>↗</span>
            </a>

            <a href="#features" class="secondary-btn">
                Discover TripSphere <span>→</span>
            </a>
        </div>

        <div class="hero-stats">
            <div>
                <h3>50<span>+</span></h3>
                <p>Destinations</p>
            </div>

            <div>
                <h3>100<span>%</span></h3>
                <p>Adventure</p>
            </div>

            <div>
                <h3>1<span>✦</span></h3>
                <p>Travel platform</p>
            </div>
        </div>

    </div>

    <div class="hero-visual">

        <div class="hero-image"></div>

        <div class="floating-card card-top">
            <span class="floating-icon">✈</span>
            <div>
                <strong>Adventure awaits</strong>
                <small>Your journey begins now</small>
            </div>
        </div>

        <div class="floating-card card-bottom">
            <div class="avatar-stack">
                <span>J</span>
                <span>M</span>
                <span>A</span>
            </div>
            <div>
                <strong>Explore together</strong>
                <small>Make every journey count</small>
            </div>
        </div>

        <div class="orbit orbit-one"></div>
        <div class="orbit orbit-two"></div>

        <div class="visual-label">
            <span class="live-dot"></span>
            THE WORLD IS YOURS
        </div>

    </div>

    <div class="hero-glow"></div>

</section>


<!-- SEARCH STRIP -->
<section class="search-section">
    <div class="search-box">

        <div class="search-heading">
            <span class="search-icon">⌕</span>
            <div>
                <strong>Find your next destination</strong>
                <small>Where would you like to go?</small>
            </div>
        </div>

        <div class="search-divider"></div>

        <input
            type="text"
            id="destinationSearch"
            placeholder="Search destinations or countries..."
            aria-label="Search destinations"
        >

        <a href="#destinations" class="btn search-button">
            Search <span>→</span>
        </a>

    </div>
</section>


<!-- DESTINATIONS -->
<section class="destinations-section section" id="destinations">

    <div class="section-heading">
        <div>
            <div class="eyebrow">CURATED FOR EXPLORERS</div>
            <h2>Discover your next <span>escape.</span></h2>
            <p>From tropical coastlines to breathtaking mountain views.</p>
        </div>

        <a href="explore/index.php" class="view-all">
            View all destinations <span>↗</span>
        </a>
    </div>

    <div class="destination-grid" id="destinationGrid">

        <?php if (count($destinations) > 0): ?>

            <?php foreach ($destinations as $destination): ?>

                <?php
                    $image = !empty($destination['image_url'])
                        ? $destination['image_url']
                        : 'https://images.unsplash.com/photo-1530789253388-582c481c54b0?auto=format&fit=crop&w=900&q=85';
                ?>

                <article class="destination-card"
                    data-search="<?php echo e(strtolower($destination['name'] . ' ' . $destination['country'] . ' ' . $destination['category'])); ?>">

                    <div class="destination-image"
                         style="background-image: url('<?php echo e($image); ?>')">

                        <span class="category-tag">
                            <?php echo e($destination['category']); ?>
                        </span>

                        <button class="favorite-btn"
                                type="button"
                                aria-label="Add destination to favorites">
                            ♡
                        </button>

                    </div>

                    <div class="destination-info">

                        <div>
                            <h3><?php echo e($destination['name']); ?></h3>
                            <p class="country">⌖ <?php echo e($destination['country']); ?></p>
                        </div>

                        <p class="destination-description">
                            <?php echo e($destination['short_description']); ?>
                        </p>

                        <div class="destination-footer">
                            <div>
                                <small>Estimated budget</small>
                                <strong>
                                    <?php
                                    if ($destination['estimated_budget'] !== null) {
                                        echo '₹' . number_format((float)$destination['estimated_budget']);
                                    } else {
                                        echo 'Plan your trip';
                                    }
                                    ?>
                                </strong>
                            </div>

                            <a href="auth/register.php" class="card-arrow" aria-label="Explore destination">↗</a>
                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        <?php else: ?>

            <p class="empty-message">
                No featured destinations are available yet.
            </p>

        <?php endif; ?>

    </div>

    <p id="noResults" class="empty-message" hidden>
        No destinations found. Try another search.
    </p>

</section>


<!-- FEATURES -->
<section class="features-section section" id="features">

    <div class="features-heading">
        <div class="eyebrow">MORE THAN JUST TRAVEL</div>
        <h2>Your entire journey.<br><span>One destination.</span></h2>
        <p>Everything you need to plan, organize and remember your adventures.</p>
    </div>

    <div class="features-grid">

        <div class="feature-card">
            <div class="feature-icon">✈</div>
            <h3>Smart Trip Planning</h3>
            <p>Organize destinations, travel dates and daily activities in one place.</p>
            <span class="feature-number">01</span>
        </div>

        <div class="feature-card">
            <div class="feature-icon">⌖</div>
            <h3>Explore the World</h3>
            <p>Discover destinations and explore places with interactive maps.</p>
            <span class="feature-number">02</span>
        </div>

        <div class="feature-card">
            <div class="feature-icon">₹</div>
            <h3>Budget Tracking</h3>
            <p>Keep your travel expenses organized and stay within your budget.</p>
            <span class="feature-number">03</span>
        </div>

        <div class="feature-card">
            <div class="feature-icon">✎</div>
            <h3>Travel Journal</h3>
            <p>Save memories, stories and photos from your favourite journeys.</p>
            <span class="feature-number">04</span>
        </div>

    </div>

</section>


<!-- CALL TO ACTION -->
<section class="cta-section section" id="about">

    <div class="cta-content">
        <div class="eyebrow">YOUR STORY IS WAITING</div>
        <h2>Don't just dream it.<br><span>Go discover it.</span></h2>
        <p>Start planning your next unforgettable adventure with TripSphere.</p>
        <a href="auth/register.php" class="btn">Start your journey <span>↗</span></a>
    </div>

    <div class="cta-decoration">TS</div>

</section>

</main>


<!-- FOOTER -->
<footer class="footer">

    <a href="index.php" class="logo">
        <span class="logo-icon">✦</span>
        Trip<span>Sphere</span>
    </a>

    <p>Explore beyond ordinary. © <?php echo date('Y'); ?> TripSphere.</p>

    <a href="#home" class="back-top">Back to top ↑</a>

</footer>


<script src="assets/js/script.js"></script>

</body>
</html>
