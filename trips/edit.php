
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

// Fetch the trip belonging to the logged-in user.
$stmt = $pdo->prepare("
    SELECT *
    FROM trips
    WHERE id = ? AND user_id = ?
    LIMIT 1
");

$stmt->execute([$tripId, $userId]);
$trip = $stmt->fetch();

if (!$trip) {
    http_response_code(404);
    die("Trip not found or access denied.");
}

// Fetch destinations for the dropdown.
$destinationStmt = $pdo->query("
    SELECT id, name, country
    FROM destinations
    ORDER BY name ASC
");

$destinations = $destinationStmt->fetchAll();

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $tripName = trim($_POST['trip_name'] ?? '');
    $destinationId = $_POST['destination_id'] ?? '';
    $startDate = $_POST['start_date'] ?? '';
    $endDate = $_POST['end_date'] ?? '';
    $budget = $_POST['budget'] ?? '';
    $currency = $_POST['currency'] ?? 'INR';
    $status = $_POST['status'] ?? 'planned';
    $notes = trim($_POST['notes'] ?? '');

    if ($tripName === '') {
        $errors[] = "Please enter a trip name.";
    }

    if ($startDate === '' || $endDate === '') {
        $errors[] = "Please select both travel dates.";
    } else {
        $start = DateTime::createFromFormat('Y-m-d', $startDate);
        $end = DateTime::createFromFormat('Y-m-d', $endDate);

        if (!$start || $start->format('Y-m-d') !== $startDate ||
            !$end || $end->format('Y-m-d') !== $endDate) {
            $errors[] = "Please enter valid travel dates.";
        } elseif ($end < $start) {
            $errors[] = "End date cannot be before start date.";
        }
    }

    if (!is_numeric($budget) || (float)$budget < 0) {
        $errors[] = "Please enter a valid budget.";
    }

      $allowedCurrencies = [
                     'INR', 'USD', 'EUR', 'GBP',
                     'JPY', 'CNY', 'AUD', 'CAD',
                     'SGD', 'AED', 'CHF', 'NZD'
                             ];
    $allowedStatuses = ['planned', 'ongoing', 'completed'];

    if (!in_array($currency, $allowedCurrencies, true)) {
        $errors[] = "Invalid currency selected.";
    }

    if (!in_array($status, $allowedStatuses, true)) {
        $errors[] = "Invalid trip status.";
    }

    if ($destinationId !== '') {
        if (filter_var($destinationId, FILTER_VALIDATE_INT) === false) {
            $errors[] = "Invalid destination selected.";
        } else {
            $checkDestination = $pdo->prepare(
                "SELECT id FROM destinations WHERE id = ?"
            );
            $checkDestination->execute([(int)$destinationId]);

            if (!$checkDestination->fetch()) {
                $errors[] = "Selected destination does not exist.";
            }
        }
    }

    if (empty($errors)) {

        $destinationId = ($destinationId === '')
            ? null
            : (int)$destinationId;

        $updateStmt = $pdo->prepare("
            UPDATE trips
            SET
                trip_name = ?,
                destination_id = ?,
                start_date = ?,
                end_date = ?,
                budget = ?,
                currency = ?,
                status = ?,
                notes = ?
            WHERE id = ? AND user_id = ?
        ");

        $updateStmt->execute([
            $tripName,
            $destinationId,
            $startDate,
            $endDate,
            (float)$budget,
            $currency,
            $status,
            $notes,
            $tripId,
            $userId
        ]);

        header("Location: details.php?id=" . $tripId);
        exit;
    }

    // Keep submitted values visible if validation fails.
    $trip['trip_name'] = $tripName;
    $trip['destination_id'] = $destinationId;
    $trip['start_date'] = $startDate;
    $trip['end_date'] = $endDate;
    $trip['budget'] = $budget;
    $trip['currency'] = $currency;
    $trip['status'] = $status;
    $trip['notes'] = $notes;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Trip | TripSphere</title>

    <link rel="stylesheet" href="../assets/css/trips.css?v=4">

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

            <span class="section-eyebrow">CUSTOMIZE YOUR JOURNEY</span>

            <h1>Edit Your <span>Trip.</span></h1>

            <p>Update your travel information and keep your plans organized.</p>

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

                <h2>01. Basic Information</h2>

                <div class="edit-form-group">

                    <label>Trip Name</label>

                    <input
                        type="text"
                        name="trip_name"
                        value="<?php echo e($trip['trip_name']); ?>"
                        required
                    >

                </div>


                <div class="edit-form-group">

                    <label>Destination</label>

                    <select name="destination_id">

                        <option value="">Choose a destination</option>

                        <?php foreach ($destinations as $destination): ?>

                            <option
                                value="<?php echo (int)$destination['id']; ?>"
                                <?php echo ((string)$trip['destination_id'] === (string)$destination['id']) ? 'selected' : ''; ?>
                            >
                                <?php echo e($destination['name'] . ', ' . $destination['country']); ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

            </div>


            <div class="edit-form-section">

                <h2>02. Travel Schedule</h2>

                <div class="edit-form-row">

                    <div class="edit-form-group">

                        <label>Start Date</label>

                        <input
                            type="date"
                            name="start_date"
                            value="<?php echo e($trip['start_date']); ?>"
                            required
                        >

                    </div>


                    <div class="edit-form-group">

                        <label>End Date</label>

                        <input
                            type="date"
                            name="end_date"
                            value="<?php echo e($trip['end_date']); ?>"
                            required
                        >

                    </div>

                </div>

            </div>


            <div class="edit-form-section">

                <h2>03. Budget & Status</h2>

                <div class="edit-form-row">

                    <div class="edit-form-group">

                        <label>Estimated Budget</label>

                        <input
                            type="number"
                            name="budget"
                            min="0"
                            step="0.01"
                            value="<?php echo e($trip['budget']); ?>"
                            required
                        >

                    </div>


                    <div class="edit-form-group">

                        <label>Currency</label>

                        <select name="currency">

                            <?php foreach (['INR', 'USD', 'EUR', 'GBP'] as $code): ?>

                                <option
                                    value="<?php echo $code; ?>"
                                    <?php echo $trip['currency'] === $code ? 'selected' : ''; ?>
                                >
                                    <?php echo $code; ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                </div>


                <div class="edit-form-group">

                    <label>Trip Status</label>

                    <select name="status">

                        <option value="planned" <?php echo $trip['status'] === 'planned' ? 'selected' : ''; ?>>
                            Planned
                        </option>

                        <option value="ongoing" <?php echo $trip['status'] === 'ongoing' ? 'selected' : ''; ?>>
                            Ongoing
                        </option>

                        <option value="completed" <?php echo $trip['status'] === 'completed' ? 'selected' : ''; ?>>
                            Completed
                        </option>

                    </select>

                </div>

            </div>


            <div class="edit-form-section">

                <h2>04. Additional Notes</h2>

                <div class="edit-form-group">

                    <label>Trip Notes</label>

                    <textarea
                        name="notes"
                        rows="5"
                        placeholder="Add travel plans, reminders, hotel information..."
                    ><?php echo e($trip['notes']); ?></textarea>

                </div>

            </div>


            <div class="edit-form-actions">

                <a href="details.php?id=<?php echo (int)$tripId; ?>" class="edit-cancel-btn">
                    Cancel
                </a>

                <button type="submit" class="edit-save-btn">
                    Save Changes →
                </button>

            </div>

        </form>

    </main>

</div>

</body>
</html>
