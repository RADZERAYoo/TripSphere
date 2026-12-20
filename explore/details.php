
<?php
require_once "../includes/auth_check.php";
require_once "../config/database.php";

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];
$userId = (int) $_SESSION['user_id'];

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Get destination using its URL slug
$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

$stmt = $pdo->prepare("
    SELECT id, name, country, category, slug,
           short_description, description,
           image_url, estimated_budget, featured
    FROM destinations
    WHERE slug = ?
    LIMIT 1
");

$stmt->execute([$slug]);
$destination = $stmt->fetch();

if (!$destination) {
    http_response_code(404);
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Destination Not Found | TripSphere</title>
        <link rel="stylesheet" href="../assets/css/details.css?v=1">
    </head>
    <body>
        <div class="not-found">
            <h1>Destination not found</h1>
            <p>This destination may have been removed or the link is incorrect.</p>
            <a href="index.php">Back to Explore</a>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Check whether this destination is already a favorite
$favoriteStmt = $pdo->prepare("
    SELECT id FROM favorites
    WHERE user_id = ? AND destination_id = ?
    LIMIT 1
");

$favoriteStmt->execute([$userId, $destination['id']]);
$isFavorite = (bool) $favoriteStmt->fetch();

$image = $destination['image_url'] ?: 
    'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=1600';

$mapQuery = urlencode($destination['name'] . ', ' . $destination['country']);
$mapUrl = "https://www.google.com/maps?q=" . $mapQuery . "&output=embed";

$description = !empty($destination['description'])
    ? $destination['description']
    : $destination['short_description'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo e($destination['name']); ?> | TripSphere</title>

    <link rel="stylesheet" href="../assets/css/details.css?v=1">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

<header class="details-header">

    <a href="../dashboard/index.php" class="brand">
        <span>✦</span> TripSphere.
    </a>

    <nav>
        <a href="../dashboard/index.php">Dashboard</a>
        <a href="index.php" class="active">Explore</a>
        <a href="../favorites/index.php">Favorites</a>
        <a href="../auth/logout.php" class="logout-link">Logout</a>
    </nav>

</header>


<main class="details-container">

    <!-- CINEMATIC DESTINATION COVER -->

    <section class="destination-hero"
        style="background-image:
        linear-gradient(90deg, rgba(5,10,24,.93), rgba(5,10,24,.35)),
        linear-gradient(0deg, rgba(5,10,24,.65), transparent),
        url('<?php echo e($image); ?>');">

        <div class="hero-content">

            <a href="index.php" class="back-link">
                ← Back to destinations
            </a>

            <span class="destination-category">
                <?php echo e($destination['category']); ?>
            </span>

            <h1><?php echo e($destination['name']); ?></h1>

            <p class="hero-location">
                ⌖ <?php echo e($destination['country']); ?>
            </p>

            <p class="hero-description">
                <?php echo e($destination['short_description']); ?>
            </p>

            <div class="hero-actions">

                <button
                    type="button"
                    id="favoriteButton"
                    class="favorite-action <?php echo $isFavorite ? 'is-favorite' : ''; ?>"
                    data-destination-id="<?php echo (int)$destination['id']; ?>"
                    aria-pressed="<?php echo $isFavorite ? 'true' : 'false'; ?>"
                >
                    <?php echo $isFavorite ? '♥ Saved to favorites' : '♡ Add to favorites'; ?>
                </button>

                <a href="#overview" class="overview-action">
                    Discover destination ↓
                </a>

            </div>

        </div>

        <div class="hero-glow"></div>

    </section>


    <!-- DESTINATION QUICK INFORMATION -->

    <section class="quick-info">

        <div class="info-card">
            <span class="info-icon">⌖</span>
            <div>
                <span>DESTINATION</span>
                <strong><?php echo e($destination['country']); ?></strong>
            </div>
        </div>

        <div class="info-card">
            <span class="info-icon">✧</span>
            <div>
                <span>EXPERIENCE</span>
                <strong><?php echo e($destination['category']); ?></strong>
            </div>
        </div>

        <div class="info-card">
            <span class="info-icon">₹</span>
           <div>
                 <span>ESTIMATED BUDGET</span>
                <strong>₹<?php echo number_format((float)$destination['estimated_budget']); ?></strong>
                 <small>For 1 person · 6 days</small>
           </div>
        </div>

    </section>


    <!-- OVERVIEW -->

    <section class="overview-section" id="overview">

        <div class="overview-content">

            <span class="eyebrow">DISCOVER THE WORLD</span>

            <h2>Experience <span><?php echo e($destination['name']); ?></span></h2>

            <p class="overview-description">
                <?php echo nl2br(e($description)); ?>
            </p>

        </div>

        <aside class="budget-panel">

            <span class="eyebrow">TRAVEL ESTIMATE</span>

            <h3>Your adventure starts here.</h3>

            <div class="budget-amount">
                ₹<?php echo number_format((float)$destination['estimated_budget']); ?>
            </div>

            <p>
                Estimated destination budget. Your actual expenses
                may vary depending on travel dates and preferences.
            </p>

            <a href="../favorites/index.php" class="budget-link">
                View your saved destinations ↗
            </a>

        </aside>

    </section>


    <!-- LOCATION MAP -->

    <section class="map-section">

        <div class="section-title">
            <span class="eyebrow">FIND YOUR WAY</span>
            <h2>Explore the location.</h2>
            <p>Discover where your next adventure awaits.</p>
        </div>

        <div class="map-wrapper">
            <iframe
                src="<?php echo e($mapUrl); ?>"
                title="Map showing <?php echo e($destination['name']); ?>"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen>
            </iframe>
        </div>

    </section>


    <section class="final-cta">

        <span class="eyebrow">YOUR NEXT ADVENTURE</span>

        <h2>The world is waiting.</h2>

        <p>Keep exploring and discover the places you've always dreamed of visiting.</p>

        <a href="index.php" class="explore-more">
            Explore more destinations ↗
        </a>

    </section>

</main>


<footer class="details-footer">
    © <?php echo date('Y'); ?> TripSphere. Explore beyond boundaries.
</footer>


<script>

const favoriteButton = document.getElementById("favoriteButton");
const csrfToken = <?php echo json_encode($csrfToken); ?>;

favoriteButton.addEventListener("click", async function () {

    if (favoriteButton.disabled) return;

    const destinationId = favoriteButton.dataset.destinationId;

    const formData = new FormData();
    formData.append("destination_id", destinationId);
    formData.append("csrf_token", csrfToken);

    favoriteButton.disabled = true;

    try {

        const response = await fetch("../api/toggle_favorite.php", {
            method: "POST",
            body: formData
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Unable to update favorites.");
        }

        if (result.favorited) {
            favoriteButton.textContent = "♥ Saved to favorites";
            favoriteButton.classList.add("is-favorite");
            favoriteButton.setAttribute("aria-pressed", "true");
        } else {
            favoriteButton.textContent = "♡ Add to favorites";
            favoriteButton.classList.remove("is-favorite");
            favoriteButton.setAttribute("aria-pressed", "false");
        }

    } catch (error) {
        alert(error.message);
    }

    favoriteButton.disabled = false;

});

</script>

</body>
</html>
