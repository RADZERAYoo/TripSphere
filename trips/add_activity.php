
<?php

require_once "../includes/auth_check.php";
require_once "../config/database.php";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$userId = (int)$_SESSION['user_id'];

$tripId = filter_input(INPUT_GET, 'trip_id', FILTER_VALIDATE_INT);

if (!$tripId || $tripId <= 0) {
    die("Invalid trip ID.");
}

// Confirm that the trip belongs to the logged-in user.
$tripStmt = $pdo->prepare("
    SELECT id, trip_name, start_date, end_date
    FROM trips
    WHERE id = ? AND user_id = ?
    LIMIT 1
");

$tripStmt->execute([$tripId, $userId]);
$trip = $tripStmt->fetch();

if (!$trip) {
    http_response_code(404);
    die("Trip not found or access denied.");
}

// Calculate the maximum number of trip days.
$start = new DateTime($trip['start_date']);
$end = new DateTime($trip['end_date']);

$tripDuration = $start->diff($end)->days + 1;

$errors = [];

$activityTitle = "";
$dayNumber = "1";
$activityTime = "";
$location = "";
$notes = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $activityTitle = trim($_POST['activity_title'] ?? '');
    $dayNumber = $_POST['day_number'] ?? '1';
    $activityTime = trim($_POST['activity_time'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    if ($activityTitle === '') {
        $errors[] = "Please enter an activity name.";
    }

    if (filter_var($dayNumber, FILTER_VALIDATE_INT) === false ||
        (int)$dayNumber < 1 ||
        (int)$dayNumber > $tripDuration) {
        $errors[] = "Please select a valid trip day.";
    }

    if ($activityTime !== '') {
        $time = DateTime::createFromFormat('H:i', $activityTime);

        if (!$time || $time->format('H:i') !== $activityTime) {
            $errors[] = "Please enter a valid activity time.";
        }
    }

    if (empty($errors)) {

        $insertStmt = $pdo->prepare("
            INSERT INTO itinerary_items
            (
                trip_id,
                day_number,
                activity_title,
                location,
                activity_time,
                notes
            )
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $insertStmt->execute([
            $tripId,
            (int)$dayNumber,
            $activityTitle,
            $location,
            $activityTime !== '' ? $activityTime : null,
            $notes
        ]);

        header("Location: details.php?id=" . $tripId);
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Activity | TripSphere</title>

    <link rel="stylesheet" href="../assets/css/trips.css?v=5">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

</head>

<body>

<div class="edit-trip-page">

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


    <main class="edit-trip-container">

        <a href="details.php?id=<?php echo (int)$tripId; ?>" class="edit-back-link">
            ← Back to Trip Details
        </a>


        <div class="edit-trip-heading">

            <span class="section-eyebrow">BUILD YOUR ADVENTURE</span>

            <h1>Add an <span>Activity.</span></h1>

            <p>
                Organize your travel schedule and make every day memorable.
            </p>

        </div>


        <div class="activity-trip-info">

            <span>ADDING ACTIVITY TO</span>

            <h3><?php echo e($trip['trip_name']); ?></h3>

            <p>
                <?php echo $start->format('d M Y'); ?>
                — 
                <?php echo $end->format('d M Y'); ?>
            </p>

            <strong><?php echo $tripDuration; ?> Days Available</strong>

        </div>


        <?php if (!empty($errors)): ?>

            <div class="edit-error-box">

                <?php foreach ($errors as $error): ?>
                    <p>⚠ <?php echo e($error); ?></p>
                <?php endforeach; ?>

            </div>

        <?php endif; ?>


        <form method="POST" class="edit-trip-form">

            <div class="edit-form-section">

                <h2>01. Activity Details</h2>

                <div class="edit-form-group">

                    <label>Activity Name *</label>

                    <input
                        type="text"
                        name="activity_title"
                        placeholder="e.g. Visit the Eiffel Tower"
                        value="<?php echo e($activityTitle); ?>"
                        required
                    >

                </div>


                <div class="edit-form-row">

                    <div class="edit-form-group">

                        <label>Select Trip Day *</label>

                        <select name="day_number" required>

                            <?php for ($day = 1; $day <= $tripDuration; $day++): ?>

                                <option
                                    value="<?php echo $day; ?>"
                                    <?php echo (string)$dayNumber === (string)$day ? 'selected' : ''; ?>
                                >
                                    Day <?php echo $day; ?>
                                </option>

                            <?php endfor; ?>

                        </select>

                    </div>


                    <div class="edit-form-group">

                        <label>Activity Time</label>

                        <input
                            type="time"
                            name="activity_time"
                            value="<?php echo e($activityTime); ?>"
                        >

                    </div>

                </div>


                <div class="edit-form-group">

                    <label>Location</label>

                    <input
                        type="text"
                        name="location"
                        placeholder="e.g. Seminyak Beach, Bali"
                        value="<?php echo e($location); ?>"
                    >

                </div>

            </div>


            <div class="edit-form-section">

                <h2>02. Additional Information</h2>

                <div class="edit-form-group">

                    <label>Notes</label>

                    <textarea
                        name="notes"
                        rows="5"
                        placeholder="Add booking details, reminders, tickets or other information..."
                    ><?php echo e($notes); ?></textarea>

                </div>

            </div>


            <div class="edit-form-actions">

                <a
                    href="details.php?id=<?php echo (int)$tripId; ?>"
                    class="edit-cancel-btn"
                >
                    Cancel
                </a>

                <button type="submit" class="edit-save-btn">
                    Save Activity →
                </button>

            </div>

        </form>

    </main>

</div>

</body>
</html>
