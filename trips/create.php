
<?php
require_once "../includes/auth_check.php";
require_once "../config/database.php";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$userId = $_SESSION['user_id'];
$error = "";

$destinationStmt = $pdo->query("
    SELECT id, name, country
    FROM destinations
    ORDER BY name ASC
");
$destinations = $destinationStmt->fetchAll();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $tripName = trim($_POST['trip_name'] ?? '');
    $destinationId = $_POST['destination_id'] ?? '';
    $startDate = $_POST['start_date'] ?? '';
    $endDate = $_POST['end_date'] ?? '';
    $budget = $_POST['budget'] ?? '0';
    $currency = $_POST['currency'] ?? 'INR';
    $notes = trim($_POST['notes'] ?? '');

    if ($tripName === "" || $startDate === "" || $endDate === "") {
        $error = "Please complete all required fields.";
    } elseif (
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate) ||
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate) ||
        !checkdate((int)substr($startDate, 5, 2), (int)substr($startDate, 8, 2), (int)substr($startDate, 0, 4)) ||
        !checkdate((int)substr($endDate, 5, 2), (int)substr($endDate, 8, 2), (int)substr($endDate, 0, 4))
    ) {
        $error = "Please enter valid travel dates.";
    } elseif ($endDate < $startDate) {
        $error = "End date cannot be before the start date.";
    } elseif (!is_numeric($budget) || (float)$budget < 0) {
        $error = "Please enter a valid budget.";
    } elseif (!in_array($currency, ['INR', 'USD', 'EUR', 'GBP'], true)) {
        $error = "Please select a valid currency.";
    } else {

        $destinationId = ($destinationId === '') ? null : (int)$destinationId;

        if ($destinationId !== null) {
            $checkDestination = $pdo->prepare("
                SELECT id FROM destinations WHERE id = ?
            ");
            $checkDestination->execute([$destinationId]);

            if (!$checkDestination->fetch()) {
                $error = "Please select a valid destination.";
            }
        }

        if ($error === "") {

            $insert = $pdo->prepare("
                INSERT INTO trips
                (
                    user_id,
                    destination_id,
                    trip_name,
                    start_date,
                    end_date,
                    budget,
                    currency,
                    status,
                    notes
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, 'planned', ?)
            ");

            $insert->execute([
                $userId,
                $destinationId,
                $tripName,
                $startDate,
                $endDate,
                $budget,
                $currency,
                $notes
            ]);

            header("Location: details.php?id=" . $pdo->lastInsertId());
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Trip | TripSphere</title>
    <link rel="stylesheet" href="../assets/css/trips.css?v=1">
</head>

<body>

<nav class="trips-nav">
    <a href="../dashboard/index.php" class="brand">Trip<span>Sphere</span></a>

    <div class="nav-links">
        <a href="../dashboard/index.php">Dashboard</a>
        <a href="../explore/index.php">Explore</a>
        <a href="index.php" class="active">My Trips</a>
        <a href="../favorites/index.php">Favorites</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</nav>

<main class="create-container">

    <a href="index.php" class="back-link">← Back to My Trips</a>

    <section class="create-heading">
        <span class="eyebrow">PLAN YOUR NEXT ADVENTURE</span>
        <h1>Create a <span>New Trip</span></h1>
        <p>Choose your destination, set your dates and start planning.</p>
    </section>

    <form method="POST" class="trip-form">

        <?php if ($error !== ""): ?>
            <div class="form-error"><?php echo e($error); ?></div>
        <?php endif; ?>

        <div class="form-section">
            <h2>01. Trip Information</h2>
            <p>Give your adventure a name.</p>

            <label>Trip Name *</label>
            <input
                type="text"
                name="trip_name"
                placeholder="Example: My Summer Escape"
                value="<?php echo e($_POST['trip_name'] ?? ''); ?>"
                maxlength="150"
                required
            >

            <label>Choose Destination</label>
            <select name="destination_id">
                <option value="">Choose a destination (optional)</option>

                <?php foreach ($destinations as $destination): ?>
                    <option
                        value="<?php echo (int)$destination['id']; ?>"
                        <?php echo (($_POST['destination_id'] ?? '') == $destination['id']) ? 'selected' : ''; ?>
                    >
                        <?php echo e($destination['name'] . ', ' . $destination['country']); ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div class="form-section">
            <h2>02. Travel Dates</h2>
            <p>When does your journey begin and end?</p>

            <div class="form-row">

                <div>
                    <label>Start Date *</label>
                    <input
                        type="date"
                        name="start_date"
                        value="<?php echo e($_POST['start_date'] ?? ''); ?>"
                        required
                    >
                </div>

                <div>
                    <label>End Date *</label>
                    <input
                        type="date"
                        name="end_date"
                        value="<?php echo e($_POST['end_date'] ?? ''); ?>"
                        required
                    >
                </div>

            </div>
        </div>

        <div class="form-section">
            <h2>03. Budget Planning</h2>
            <p>Set an estimated budget for your trip.</p>

            <div class="form-row">

                <div>
                    <label>Estimated Budget *</label>
                    <input
                        type="number"
                        name="budget"
                        min="0"
                        step="0.01"
                        value="<?php echo e($_POST['budget'] ?? '0'); ?>"
                        required
                    >
                </div>

                <div>
                    <label>Currency</label>
                    
                     <select name="currency" required>
                                  <option value="INR">INR — ₹ Indian Rupee</option>
                                 <option value="USD">USD — $ US Dollar</option>
                                <option value="EUR">EUR — € Euro</option>
                               <option value="GBP">GBP — £ British Pound</option>
                              <option value="JPY">JPY — ¥ Japanese Yen</option>
                             <option value="CNY">CNY — ¥ Chinese Yuan</option>
                            <option value="AUD">AUD — A$ Australian Dollar</option>
                            <option value="CAD">CAD — C$ Canadian Dollar</option>
                           <option value="SGD">SGD — S$ Singapore Dollar</option>
                            <option value="AED">AED — د.إ UAE Dirham</option>
                             <option value="CHF">CHF — Swiss Franc</option>
                              <option value="NZD">NZD — NZ$ New Zealand Dollar</option>
                     </select>

                </div>

            </div>
        </div>

        <div class="form-section">
            <h2>04. Additional Notes</h2>
            <p>Add anything you want to remember about this trip.</p>

            <label>Trip Notes</label>
            <textarea
                name="notes"
                rows="5"
                placeholder="Who are you travelling with? What do you want to experience?"
            ><?php echo e($_POST['notes'] ?? ''); ?></textarea>
        </div>

        <div class="form-actions">
            <a href="index.php" class="cancel-btn">Cancel</a>
            <button type="submit" class="primary-btn">Create My Trip ↗</button>
        </div>

    </form>

</main>

</body>
</html>
