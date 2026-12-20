
<?php

require_once "../includes/auth_check.php";
require_once "../config/database.php";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$userId = (int)$_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT
        t.*,
        d.name AS destination_name,
        d.country AS destination_country,
        d.image_url AS destination_image,
        COUNT(ii.id) AS activity_count
    FROM trips t
    LEFT JOIN destinations d ON t.destination_id = d.id
    LEFT JOIN itinerary_items ii ON ii.trip_id = t.id
    WHERE t.user_id = ?
    GROUP BY t.id
    ORDER BY t.created_at DESC
");

$stmt->execute([$userId]);
$trips = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Trips | TripSphere</title>

    <link rel="stylesheet" href="../assets/css/trips.css?v=3">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>

<body>

<div class="my-trips-page">

    <nav class="trip-details-nav">
        <a href="../dashboard/index.php" class="trip-brand">
            <span class="brand-icon">✦</span> TripSphere
        </a>

        <div class="trip-nav-links">
            <a href="../dashboard/index.php">Dashboard</a>
            <a href="index.php" class="active">My Trips</a>
            <a href="../explore/index.php">Explore</a>
            <a href="../auth/logout.php">Logout</a>
        </div>
    </nav>

    <main class="my-trips-container">

        <section class="my-trips-hero">
            <div>
                <span class="section-eyebrow">YOUR PERSONAL TRAVEL SPACE</span>
                <h1>My <span>Trips.</span></h1>
                <p>Every journey begins with a plan. Manage your adventures here.</p>
            </div>

            <a href="create.php" class="trip-add-btn">
                + Create New Trip
            </a>
        </section>

        <section class="my-trips-summary">

            <div class="my-trips-summary-card">
                <span>TOTAL TRIPS</span>
                <strong><?php echo count($trips); ?></strong>
            </div>

            <div class="my-trips-summary-card">
                <span>PLANNED TRIPS</span>
                <strong>
                    <?php
                    echo count(array_filter($trips, function($trip) {
                        return strtolower($trip['status']) === 'planned';
                    }));
                    ?>
                </strong>
            </div>

            <div class="my-trips-summary-card">
                <span>COMPLETED TRIPS</span>
                <strong>
                    <?php
                    echo count(array_filter($trips, function($trip) {
                        return strtolower($trip['status']) === 'completed';
                    }));
                    ?>
                </strong>
            </div>

        </section>

        <section class="my-trips-list-section">

            <div class="my-trips-heading">
                <div>
                    <span class="section-eyebrow">YOUR COLLECTION</span>
                    <h2>All Your Adventures</h2>
                </div>
            </div>

            <?php if (empty($trips)): ?>

                <div class="my-trips-empty">
                    <div class="empty-itinerary-icon">✈</div>
                    <h2>No trips planned yet</h2>
                    <p>Your next adventure is waiting. Create your first trip and start planning.</p>

                    <a href="create.php" class="trip-add-btn">
                        + Plan Your First Trip
                    </a>
                </div>

            <?php else: ?>

                <div class="my-trips-grid">

                    <?php foreach ($trips as $trip): ?>

                        <?php
                        $image = !empty($trip['destination_image'])
                            ? $trip['destination_image']
                            : 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=900';

                        $status = strtolower($trip['status'] ?? 'planned');
                        ?>

                        <article class="my-trip-card">

                            <div class="my-trip-image"
                                 style="background-image:url('<?php echo e($image); ?>');">

                                <span class="trip-status-badge status-<?php echo e($status); ?>">
                                    <?php echo e(ucfirst($status)); ?>
                                </span>

                            </div>

                            <div class="my-trip-card-content">

                                <span class="my-trip-location">
                                    ⌖ <?php echo e($trip['destination_name'] ?: 'Destination not selected'); ?>
                                    <?php if (!empty($trip['destination_country'])): ?>
                                        , <?php echo e($trip['destination_country']); ?>
                                    <?php endif; ?>
                                </span>

                                <h3><?php echo e($trip['trip_name']); ?></h3>

                                <div class="my-trip-meta">
                                    <span>◷ <?php echo date('d M Y', strtotime($trip['start_date'])); ?></span>
                                    <span>✦ <?php echo (int)$trip['activity_count']; ?> Activities</span>
                                </div>

                                <div class="my-trip-card-actions">

                                    <a href="details.php?id=<?php echo (int)$trip['id']; ?>"
                                       class="my-trip-view-btn">
                                        View Trip →
                                    </a>

                                    <a href="edit.php?id=<?php echo (int)$trip['id']; ?>"
                                       class="my-trip-edit-btn">
                                        Edit
                                    </a>

                                </div>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </section>

    </main>

</div>

</body>
</html>
