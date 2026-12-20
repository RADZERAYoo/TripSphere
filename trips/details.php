
<?php

require_once "../includes/auth_check.php";
require_once "../config/database.php";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$userId = (int)$_SESSION['user_id'];
$tripId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$tripId || $tripId <= 0) {
    die("Invalid trip ID.");
}

// Fetch this trip, making sure it belongs to the logged-in user.
$tripStmt = $pdo->prepare("
    SELECT
        t.*,
        d.name AS destination_name,
        d.country AS destination_country,
        d.image_url AS destination_image,
        d.category AS destination_category
    FROM trips t
    LEFT JOIN destinations d ON t.destination_id = d.id
    WHERE t.id = ? AND t.user_id = ?
    LIMIT 1
");

$tripStmt->execute([$tripId, $userId]);
$trip = $tripStmt->fetch();

if (!$trip) {
    http_response_code(404);
    die("Trip not found or you do not have permission to view it.");
}

// Fetch itinerary activities for this trip.
$activityStmt = $pdo->prepare("
    SELECT *
    FROM itinerary_items
    WHERE trip_id = ?
    ORDER BY day_number ASC, activity_time ASC, id ASC
");

$activityStmt->execute([$tripId]);
$activities = $activityStmt->fetchAll();

// Group activities by day.
$itinerary = [];

foreach ($activities as $activity) {
    $day = (int)$activity['day_number'];

    if (!isset($itinerary[$day])) {
        $itinerary[$day] = [];
    }

    $itinerary[$day][] = $activity;
}

$destinationName = $trip['destination_name'] ?: 'Destination not selected';
$destinationLocation = $trip['destination_country'] ?: 'Location not specified';

$image = !empty($trip['destination_image'])
    ? $trip['destination_image']
    : 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=1600';

$startDate = new DateTime($trip['start_date']);
$endDate = new DateTime($trip['end_date']);

$duration = $startDate->diff($endDate)->days + 1;

$status = strtolower($trip['status'] ?? 'planned');

$statusLabels = [
    'planned' => 'Planned',
    'ongoing' => 'Ongoing',
    'completed' => 'Completed'
];

$statusLabel = $statusLabels[$status] ?? ucfirst($status);

$currency = $trip['currency'] ?: 'INR';

$currencySymbols = [
    'INR' => '₹',
    'USD' => '$',
    'EUR' => '€',
    'GBP' => '£'
];

$currencySymbol = $currencySymbols[$currency] ?? $currency . ' ';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo e($trip['trip_name']); ?> | TripSphere</title>

    <link rel="stylesheet" href="../assets/css/trips.css?v=2">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>

<body>

<div class="trip-details-page">

    <nav class="trip-details-nav">
        <a href="../dashboard/index.php" class="trip-brand">
            <span class="brand-icon">✦</span>
            TripSphere
        </a>

        <div class="trip-nav-links">
            <a href="../dashboard/index.php">Dashboard</a>
            <a href="index.php" class="active">My Trips</a>
            <a href="../explore/index.php">Explore</a>
            <a href="../auth/logout.php">Logout</a>
        </div>
    </nav>


    <!-- DESTINATION HERO -->

    <section class="trip-details-hero"
        style="background-image:
        linear-gradient(90deg, rgba(5,10,25,.96), rgba(5,10,25,.55), rgba(5,10,25,.2)),
        url('<?php echo e($image); ?>');">

        <div class="trip-hero-content">

            <a href="index.php" class="back-to-trips">
                ← Back to My Trips
            </a>

            <span class="trip-hero-label">
                YOUR TRAVEL EXPERIENCE
            </span>

            <h1><?php echo e($trip['trip_name']); ?></h1>

            <p class="trip-destination-name">
                ⌖ <?php echo e($destinationName); ?>,
                <?php echo e($destinationLocation); ?>
            </p>

            <span class="trip-status-badge status-<?php echo e($status); ?>">
                <?php echo e($statusLabel); ?>
            </span>

        </div>

    </section>


    <main class="trip-details-container">

        <!-- ACTIONS -->

        
<div class="trip-action-buttons">

    <a href="edit.php?id=<?php echo (int)$trip['id']; ?>"
       class="trip-edit-btn">
        ✎ Edit Trip
    </a>

    <a href="add_activity.php?trip_id=<?php echo (int)$trip['id']; ?>"
       class="trip-add-btn">
        + Add Activity
    </a>

    <form
        method="POST"
        action="delete.php"
        onsubmit="return confirm('Are you sure you want to permanently delete this trip and its associated itinerary?');"
    >

        <input
            type="hidden"
            name="trip_id"
            value="<?php echo (int)$trip['id']; ?>"
        >

        <button type="submit" class="delete-activity-btn">
            Delete Trip
        </button>

    </form>

</div>


        <!-- QUICK STATS -->

        <section class="trip-stats-grid">

            <div class="trip-stat-card">
                <span class="trip-stat-icon">◷</span>
                <span class="trip-stat-label">TRAVEL DATES</span>

                <strong>
                    <?php echo $startDate->format('d M Y'); ?>
                </strong>

                <small>
                    to <?php echo $endDate->format('d M Y'); ?>
                </small>
            </div>


            <div class="trip-stat-card">
                <span class="trip-stat-icon">✈</span>
                <span class="trip-stat-label">TRIP DURATION</span>

                <strong>
                    <?php echo $duration; ?> Days
                </strong>

                <small>Including departure and return dates</small>
            </div>


            <div class="trip-stat-card">
                <span class="trip-stat-icon">₹</span>
                <span class="trip-stat-label">TOTAL BUDGET</span>

                <strong>
                    <?php echo e($currencySymbol); ?><?php echo number_format((float)$trip['budget'], 2); ?>
                </strong>

                <small>Your planned travel budget</small>
            </div>


            <div class="trip-stat-card">
                <span class="trip-stat-icon">✦</span>
                <span class="trip-stat-label">ITINERARY</span>

                <strong>
                    <?php echo count($activities); ?> Activities
                </strong>

                <small>Across <?php echo count($itinerary); ?> planned days</small>
            </div>

        </section>


        <!-- ITINERARY -->

        <section class="itinerary-section">

            <div class="itinerary-heading">
                <div>
                    <span class="section-eyebrow">PLAN YOUR ADVENTURE</span>
                    <h2>Trip Itinerary</h2>
                    <p>Everything you have planned for this journey.</p>
                </div>
            </div>


            <?php if (empty($itinerary)): ?>

                <div class="empty-itinerary">

                    <div class="empty-itinerary-icon">✈</div>

                    <h3>Your adventure is waiting to be planned</h3>

                    <p>
                        You haven't added any activities to this trip yet.
                        Start building your day-by-day travel itinerary.
                    </p>

                    <a href="add_activity.php?trip_id=<?php echo (int)$trip['id']; ?>"
                       class="trip-add-btn">
                        + Add Your First Activity
                    </a>

                </div>

            <?php else: ?>

                <div class="itinerary-timeline">

                    <?php foreach ($itinerary as $dayNumber => $dayActivities): ?>

                        <div class="itinerary-day">

                            <div class="day-marker">
                                <span>DAY</span>
                                <strong><?php echo (int)$dayNumber; ?></strong>
                            </div>

                            <div class="day-content">

                                <h3>Day <?php echo (int)$dayNumber; ?></h3>

                                <div class="day-activities">

                                    <?php foreach ($dayActivities as $activity): ?>

                                        
                                <article class="activity-card">

                                 <div class="activity-time">
                                    <?php
                                      echo !empty($activity['activity_time'])
                                      ? e(date('h:i A', strtotime($activity['activity_time'])))
                                      : 'Anytime';
                                         ?>
                                 </div>

                                   <div class="activity-info">
 
                                   <h4>
                                <?php echo e($activity['activity_title']); ?>
                                   </h4>

                                   <?php if (!empty($activity['location'])): ?>
                                 <p class="activity-location">
                             ⌖ <?php echo e($activity['location']); ?>
                                  </p>
                                       <?php endif; ?>
 
                                    <?php if (!empty($activity['notes'])): ?>
                                     <p class="activity-notes">
                                       <?php echo nl2br(e($activity['notes'])); ?>
                                  </p>
                                       <?php endif; ?>
              
                                 </div>

                                          <form
                                              method="POST"
                                              action="delete_activity.php"
                                              onsubmit="return confirm('Are you sure you want to delete this activity?');"
                                             >

                                                   <input
                                                     type="hidden"
                                                    name="activity_id"
                                                  value="<?php echo (int)$activity['id']; ?>"
                                                    >

                                                    <input
                                                       type="hidden"
                                                        name="trip_id"
                                                           value="<?php echo (int)$tripId; ?>"
                                               >

                                                   <button type="submit" class="delete-activity-btn">
                                                          Delete
                                                   </button>

                                               </form>

                                        </article>


                                    <?php endforeach; ?>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </section>


        <!-- TRIP NOTES -->

        <section class="trip-notes-section">

            <span class="section-eyebrow">TRAVEL MEMORIES & DETAILS</span>

            <h2>Trip Notes</h2>

            <div class="trip-notes-card">

                <?php if (!empty($trip['notes'])): ?>

                    <p><?php echo nl2br(e($trip['notes'])); ?></p>

                <?php else: ?>

                    <p class="no-trip-notes">
                        No additional notes have been added to this trip.
                    </p>

                <?php endif; ?>

            </div>

        </section>


        <footer class="trip-details-footer">
            <span>✦ TripSphere</span>
            <p>Your next adventure starts here.</p>
        </footer>

    </main>

</div>

</body>
</html>
