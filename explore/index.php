
<?php
require_once "../includes/auth_check.php";
require_once "../config/database.php";

// Create CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];

// Fetch this user's saved destinations
$favoriteStmt = $pdo->prepare("
    SELECT destination_id
    FROM favorites
    WHERE user_id = ?
");

$favoriteStmt->execute([$_SESSION['user_id']]);

$favoriteIds = array_map(
    'intval',
    $favoriteStmt->fetchAll(PDO::FETCH_COLUMN)
);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Fetch all destination categories
$categoryStmt = $pdo->query("
    SELECT DISTINCT category
    FROM destinations
    WHERE category IS NOT NULL AND category != ''
    ORDER BY category ASC
");

$categories = $categoryStmt->fetchAll(PDO::FETCH_COLUMN);

// Fetch destinations
$stmt = $pdo->query("
    SELECT
        id,
        name,
        country,
        slug,
        category,
        short_description,
        image_url,
        estimated_budget,
        featured
    FROM destinations
    ORDER BY featured DESC, name ASC
");

$destinations = $stmt->fetchAll();

$totalDestinations = count($destinations);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Explore Destinations | TripSphere</title>

    <link rel="stylesheet" href="../assets/css/explore.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

<header class="explore-header">

    <a href="../dashboard/index.php" class="brand">
        <span class="brand-icon">✦</span>
        TripSphere<span>.</span>
    </a>

  <nav>
    <a href="../dashboard/index.php">Dashboard</a>
    <a href="index.php" class="active">Explore</a>
    <a href="../trips/index.php">My Trips</a>
    <a href="../favorites/index.php">Favorites</a>
    <a href="../auth/logout.php" class="logout-link">Logout</a>
 </nav>

</header>


<main class="explore-container">

    <section class="explore-hero">

        <div class="hero-content">

            <span class="eyebrow">
                ✦ YOUR NEXT ADVENTURE STARTS HERE
            </span>

            <h1>
                Explore the <span>Extraordinary.</span>
            </h1>

            <p>
                Discover breathtaking destinations, find hidden gems,
                and turn your travel dreams into unforgettable journeys.
            </p>

            <div class="hero-stats">

                <div>
                    <h3><?php echo $totalDestinations; ?>+</h3>
                    <span>Destinations</span>
                </div>

                <div>
                    <h3>Worldwide</h3>
                    <span>Possibilities</span>
                </div>

                <div>
                    <h3>∞</h3>
                    <span>Experiences</span>
                </div>

            </div>

        </div>

        <div class="hero-visual">

            <div class="visual-orbit orbit-one"></div>
            <div class="visual-orbit orbit-two"></div>

            <div class="visual-glow"></div>

            <div class="visual-symbol">✦</div>

            <div class="visual-caption">
                <span class="live-dot"></span>
                EXPLORE MODE ACTIVE
            </div>

        </div>

    </section>


    <section class="discovery-section">

        <div class="section-heading">

            <div>
                <span class="eyebrow">DISCOVER YOUR WORLD</span>
                <h2>Find your next destination</h2>
                <p>Where would you like your next story to begin?</p>
            </div>

            <div class="destination-count">
                <span><?php echo $totalDestinations; ?></span>
                places to explore
            </div>

        </div>


        <div class="search-box">

            <span class="search-icon">⌕</span>

            <input
                type="text"
                id="destinationSearch"
                placeholder="Search destinations, countries or experiences..."
            >

            <span class="search-shortcut">SEARCH</span>

        </div>


        <div class="filter-list">

            <button class="filter-btn active" data-category="all">
                All Destinations
            </button>

            <?php foreach ($categories as $category): ?>

                <button
                    class="filter-btn"
                    data-category="<?php echo e(strtolower($category)); ?>"
                >
                    <?php echo e($category); ?>
                </button>

            <?php endforeach; ?>

        </div>


        <div class="destination-grid" id="destinationGrid">

            <?php foreach ($destinations as $destination): ?>

                <article
                    class="destination-card"
                    data-category="<?php echo e(strtolower($destination['category'])); ?>"
                    data-search="<?php echo e(strtolower(
                        $destination['name'] . ' ' .
                        $destination['country'] . ' ' .
                        $destination['category']
                    )); ?>"
                >

                    <div class="card-image">

                        <img
                            src="<?php echo e($destination['image_url'] ?: 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=900'); ?>"
                            alt="<?php echo e($destination['name']); ?>"
                            loading="lazy"
                        >

                        <?php if ($destination['featured']): ?>
                            <span class="featured-badge">
                                ✦ FEATURED
                            </span>
                        <?php endif; ?>

                        <span class="category-badge">
                            <?php echo e($destination['category']); ?>
                        </span>

                        <button
                            class="favorite-btn <?php echo in_array((int)$destination['id'], $favoriteIds, true) ? 'favorited' : ''; ?>"
                            type="button"
                            data-destination-id="<?php echo (int)$destination['id']; ?>"
                            aria-label="Toggle favorite"
                            aria-pressed="<?php echo in_array((int)$destination['id'], $favoriteIds, true) ? 'true' : 'false'; ?>"
                         >
                           <?php echo in_array((int)$destination['id'], $favoriteIds, true) ? '♥' : '♡'; ?>
                        </button>

                    </div>


                    <div class="card-content">

                        <div class="location">
                            <span>⌖</span>
                            <?php echo e($destination['country']); ?>
                        </div>

                        <h3><?php echo e($destination['name']); ?></h3>

                        <p>
                            <?php echo e($destination['short_description']); ?>
                        </p>

                        <div class="card-footer">

                            <div class="budget">
                                <span>ESTIMATED BUDGET</span>

                                <strong>
                                    ₹<?php echo number_format((float)$destination['estimated_budget']); ?>
                                </strong>
                            </div>

                            <a
                                 href="details.php?slug=<?php echo urlencode($destination['slug']); ?>"
                                   class="explore-btn"
                            >
                                   Explore <span>↗</span>
                            </a>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>


        <div class="empty-state" id="emptyState" hidden>
            <div>⌕</div>
            <h3>No destinations found</h3>
            <p>Try another search or select a different category.</p>
        </div>

    </section>

</main>


<footer class="explore-footer">
    <p>© <?php echo date('Y'); ?> TripSphere. Explore beyond boundaries.</p>
</footer>


<script>

const searchInput = document.getElementById("destinationSearch");
const filterButtons = document.querySelectorAll(".filter-btn");
const cards = document.querySelectorAll(".destination-card");
const emptyState = document.getElementById("emptyState");

let activeCategory = "all";

function filterDestinations() {

    const searchTerm = searchInput.value.toLowerCase().trim();
    let visibleCount = 0;

    cards.forEach(card => {

        const category = card.dataset.category;
        const searchableText = card.dataset.search;

        const matchesCategory =
            activeCategory === "all" ||
            category === activeCategory;

        const matchesSearch =
            searchableText.includes(searchTerm);

        if (matchesCategory && matchesSearch) {
            card.style.display = "";
            visibleCount++;
        } else {
            card.style.display = "none";
        }

    });

    emptyState.hidden = visibleCount !== 0;
}

searchInput.addEventListener("input", filterDestinations);

filterButtons.forEach(button => {

    button.addEventListener("click", () => {

        filterButtons.forEach(btn => btn.classList.remove("active"));

        button.classList.add("active");

        activeCategory = button.dataset.category;

        filterDestinations();

    });

});

const favoriteButtons = document.querySelectorAll(".favorite-btn");

const csrfToken = <?php echo json_encode($csrfToken); ?>;

favoriteButtons.forEach(button => {

    button.addEventListener("click", async () => {

        if (button.disabled) return;

        const destinationId = button.dataset.destinationId;

        button.disabled = true;

        const formData = new FormData();

        formData.append("destination_id", destinationId);
        formData.append("csrf_token", csrfToken);

        try {

            const response = await fetch("../api/toggle_favorite.php", {
                method: "POST",
                body: formData
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || "Something went wrong.");
            }

            if (result.favorited) {

                button.classList.add("favorited");
                button.innerHTML = "♥";
                button.setAttribute("aria-pressed", "true");

            } else {

                button.classList.remove("favorited");
                button.innerHTML = "♡";
                button.setAttribute("aria-pressed", "false");

            }

        } catch (error) {

            alert(error.message);

        } finally {

            button.disabled = false;

        }

    });

});

</script>

</body>
</html>
