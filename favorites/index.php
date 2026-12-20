
<?php
require_once "../includes/auth_check.php";
require_once "../config/database.php";

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];
$userId = $_SESSION['user_id'];

// Fetch this user's favorite destinations
$stmt = $pdo->prepare("
    SELECT
        d.id,
        d.name,
        d.country,
        d.category,
        d.slug,
        d.short_description,
        d.image_url,
        d.estimated_budget,
        f.id AS favorite_id
    FROM favorites f
    INNER JOIN destinations d
        ON f.destination_id = d.id
    WHERE f.user_id = ?
    ORDER BY f.id DESC
");

$stmt->execute([$userId]);
$favorites = $stmt->fetchAll();

$totalFavorites = count($favorites);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Favorites | TripSphere</title>

    <link rel="stylesheet" href="../assets/css/favorites.css?v=3">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

<header class="favorites-header">

    <a href="../dashboard/index.php" class="brand">
        <span>✦</span> TripSphere.
    </a>

    <nav>
        <a href="../dashboard/index.php">Dashboard</a>
        <a href="../explore/index.php">Explore</a>
        <a href="index.php" class="active">Favorites</a>
        <a href="../auth/logout.php" class="logout-link">Logout</a>
    </nav>

</header>


<main class="favorites-container">

    <section class="favorites-hero">

        <div class="hero-content">

            <span class="eyebrow">YOUR PERSONAL COLLECTION</span>

            <h1>
                Places you <span>love.</span>
            </h1>

            <p>
                Your dream destinations, all in one place.
                Save your inspiration and start planning your next adventure.
            </p>

            <div class="favorite-total">
                <div class="heart-icon">♥</div>

                <div>
                    <h2 id="favoriteCount">
                        <?php echo $totalFavorites; ?>
                    </h2>
                    <span>Saved destinations</span>
                </div>
            </div>

        </div>

        <div class="hero-decoration">
            <div class="orbit orbit-one"></div>
            <div class="orbit orbit-two"></div>
            <div class="hero-heart">♥</div>
        </div>

    </section>


    <section class="saved-section">

        <div class="section-heading">

            <div>
                <span class="eyebrow">YOUR WISHLIST</span>
                <h2>My saved destinations</h2>
                <p>All the places you've added to your collection.</p>
            </div>

            <a href="../explore/index.php" class="discover-btn">
                + Discover more
            </a>

        </div>


        <div class="favorites-grid" id="favoritesGrid">

            <?php foreach ($favorites as $destination): ?>

                <article
                    class="favorite-card"
                    data-destination-id="<?php echo (int)$destination['id']; ?>"
                >

                    <div class="card-image">

                        <img
                            src="<?php echo e($destination['image_url'] ?: 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=900'); ?>"
                            alt="<?php echo e($destination['name']); ?>"
                            loading="lazy"
                        >

                        <span class="category-badge">
                            <?php echo e($destination['category']); ?>
                        </span>

                        <button
                            type="button"
                            class="remove-btn"
                            title="Remove from favorites"
                            aria-label="Remove <?php echo e($destination['name']); ?> from favorites"
                            data-destination-id="<?php echo (int)$destination['id']; ?>"
                        >
                            ♥
                        </button>

                    </div>


                    <div class="card-content">

                        <div class="location">
                            ⌖ <?php echo e($destination['country']); ?>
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

                            <span class="saved-label">
                                ♥ SAVED
                            </span>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>


        <div
            class="empty-state"
            id="emptyState"
            <?php echo $totalFavorites > 0 ? 'hidden' : ''; ?>
        >

            <div class="empty-heart">♡</div>

            <h2>Your collection is waiting.</h2>

            <p>
                You haven't saved any destinations yet.
                Explore the world and save the places you love.
            </p>

            <a href="../explore/index.php" class="discover-btn">
                Explore destinations ↗
            </a>

        </div>

    </section>

</main>


<footer class="favorites-footer">
    © <?php echo date('Y'); ?> TripSphere. Your journey, your collection.
</footer>


<script>

const removeButtons = document.querySelectorAll(".remove-btn");
const favoritesGrid = document.getElementById("favoritesGrid");
const favoriteCount = document.getElementById("favoriteCount");
const emptyState = document.getElementById("emptyState");

const csrfToken = <?php echo json_encode($csrfToken); ?>;

removeButtons.forEach(button => {

    button.addEventListener("click", async () => {

        if (button.disabled) return;

        const destinationId = button.dataset.destinationId;
        const card = button.closest(".favorite-card");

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
                throw new Error(result.message || "Unable to remove favorite.");
            }

            if (result.favorited === false) {

                card.remove();

                const remaining = favoritesGrid.querySelectorAll(".favorite-card").length;

                favoriteCount.textContent = remaining;

                if (remaining === 0) {
                    emptyState.hidden = false;
                }

            } else {
                throw new Error("Unexpected response from server.");
            }

        } catch (error) {

            alert(error.message);
            button.disabled = false;

        }

    });

});

</script>

</body>
</html>
