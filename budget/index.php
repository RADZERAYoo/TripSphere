
<?php
require_once "../includes/auth_check.php";
require_once "../config/database.php";

$userId = (int) $_SESSION['user_id'];

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$stmt = $pdo->prepare("
    SELECT
        t.*,
        COALESCE(exp.total_spent, 0) AS total_spent,
        COALESCE(exp.expense_count, 0) AS expense_count
    FROM trips t
    LEFT JOIN (
        SELECT
            trip_id,
            SUM(amount) AS total_spent,
            COUNT(*) AS expense_count
        FROM expenses
        GROUP BY trip_id
    ) exp ON exp.trip_id = t.id
    WHERE t.user_id = ?
    ORDER BY t.created_at DESC
");

$stmt->execute([$userId]);
$trips = $stmt->fetchAll();

$totalTrips = count($trips);
$totalEntries = 0;
$overBudget = 0;

foreach ($trips as $trip) {
    $totalEntries += (int)$trip['expense_count'];

    if ((float)$trip['budget'] > 0 &&
        (float)$trip['total_spent'] > (float)$trip['budget']) {
        $overBudget++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Budget Tracker | TripSphere</title>

    <link rel="stylesheet" href="../assets/css/budget.css?v=1">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>

<body>

<div class="budget-page">

    <nav class="budget-nav">
        <a href="../dashboard/index.php" class="brand">
            <span class="brand-icon">✦</span>
            TripSphere
        </a>

        <div class="nav-links">
            <a href="../dashboard/index.php">Dashboard</a>
            <a href="../explore/index.php">Explore</a>
            <a href="../trips/index.php">My Trips</a>
            <a href="index.php" class="active">Budget</a>
            <a href="../auth/logout.php">Logout</a>
        </div>
    </nav>

    <main class="budget-container">

        <section class="budget-hero">
            <div class="hero-content">
                <span class="eyebrow">YOUR TRAVEL FINANCES</span>

                <h1>Travel smarter.<br>
                    <span>Spend better.</span>
                </h1>

                <p>
                    Keep every travel expense under control.
                    Monitor your spending and make every journey count.
                </p>

                <a href="../trips/index.php" class="hero-btn">
                    View My Trips <span>↗</span>
                </a>
            </div>

            <div class="hero-visual currency-visual">

    <div class="orbit orbit-one"></div>
    <div class="orbit orbit-two"></div>

    <div class="currency-orb orb-rupee">
        <span>₹</span>
        <small>INR</small>
    </div>

    <div class="currency-orb orb-dollar">
        <span>$</span>
        <small>USD</small>
    </div>

    <div class="currency-orb orb-euro">
        <span>€</span>
        <small>EUR</small>
    </div>

    <div class="floating-label label-two">TRAVEL BUDGET</div>

</div>
        </section>

        <section class="overview-section">

            <div class="section-heading">
                <div>
                    <span class="eyebrow">FINANCIAL OVERVIEW</span>
                    <h2>Your Budget Overview</h2>
                </div>
                <span class="live-label">● LIVE TRACKING</span>
            </div>

            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon">✈</div>
                    <span>Trips Tracked</span>
                    <strong><?php echo $totalTrips; ?></strong>
                    <small>Your saved trips</small>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">↗</div>
                    <span>Expense Entries</span>
                    <strong><?php echo $totalEntries; ?></strong>
                    <small>Expenses recorded</small>
                </div>

                <div class="stat-card warning-card">
                    <div class="stat-icon">!</div>
                    <span>Over Budget</span>
                    <strong><?php echo $overBudget; ?></strong>
                    <small>Trips exceeding budget</small>
                </div>

            </div>
        </section>

        <section class="trip-budgets-section">

            <div class="section-heading">
                <div>
                    <span class="eyebrow">TRACK EACH JOURNEY</span>
                    <h2>Your Trip Budgets</h2>
                </div>
                <a href="../trips/create.php" class="outline-btn">
                    + Create Trip
                </a>
            </div>

            <?php if (empty($trips)): ?>

                <div class="empty-state">
                    <div class="empty-icon">✈</div>
                    <h3>No trips available yet</h3>
                    <p>Create your first trip to start tracking your travel budget.</p>
                    <a href="../trips/create.php" class="hero-btn">
                        Create Your First Trip
                    </a>
                </div>

            <?php else: ?>

                <div class="trip-budget-grid">

                    <?php foreach ($trips as $trip): ?>

                        <?php
                        $budget = (float)$trip['budget'];
                        $spent = (float)$trip['total_spent'];
                        $remaining = $budget - $spent;

                        $percentage = $budget > 0
                            ? ($spent / $budget) * 100
                            : 0;

                        $barWidth = min(100, max(0, $percentage));

                        $currency = $trip['currency'] ?: 'INR';

                       $currencySymbols = [
                                       'INR' => '₹',
                                         'USD' => '$',
                                          'EUR' => '€',
                                           'GBP' => '£',
                                            'JPY' => '¥',
                                           'CNY' => '¥',
                                          'AUD' => 'A$',
                                         'CAD' => 'C$',
                                       'SGD' => 'S$',
                                      'AED' => 'د.إ',
                                     'NZD' => 'NZ$'
                                              ];

                        $symbol = $currencySymbols[$currency] ?? $currency . ' ';

                        $isOverBudget = $budget > 0 && $spent > $budget;
                        ?>

                        <article class="trip-budget-card">

                            <div class="trip-card-top">
                                <div>
                                    <span class="trip-label">TRAVEL BUDGET</span>
                                    <h3><?php echo e($trip['trip_name']); ?></h3>

                                    <p>
                                        <?php echo e($trip['destination_name'] ?? 'Personal trip'); ?>
                                    </p>
                                </div>

                                <span class="trip-status">
                                    <?php echo e(ucfirst($trip['status'])); ?>
                                </span>
                            </div>

                            <div class="budget-numbers">
                                <div>
                                    <span>Total Budget</span>
                                    <strong>
                                        <?php echo $symbol . number_format($budget, 2); ?>
                                    </strong>
                                </div>

                                <div>
                                    <span>Spent</span>
                                    <strong class="spent-number">
                                        <?php echo $symbol . number_format($spent, 2); ?>
                                    </strong>
                                </div>
                            </div>

                            <div class="progress-heading">
                                <span>Budget Usage</span>
                                <strong>
                                    <?php echo number_format($percentage, 1); ?>%
                                </strong>
                            </div>

                            <div class="progress-track">
                                <div
                                    class="progress-fill <?php echo $isOverBudget ? 'over-budget' : ''; ?>"
                                    style="width: <?php echo $barWidth; ?>%">
                                </div>
                            </div>

                            <div class="remaining-row">
                                <span>
                                    <?php echo $isOverBudget ? 'Amount Over Budget' : 'Remaining Balance'; ?>
                                </span>

                                <strong class="<?php echo $isOverBudget ? 'danger-text' : 'remaining-number'; ?>">
                                    <?php
                                    echo $symbol . number_format(
                                        abs($remaining),
                                        2
                                    );
                                    ?>
                                </strong>
                            </div>

                            <div class="trip-card-footer">
                                <span>
                                    <?php echo (int)$trip['expense_count']; ?> expenses recorded
                                </span>

                                <a href="expenses.php?trip_id=<?php echo (int)$trip['id']; ?>">
                                    Manage Expenses ↗
                                </a>
                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </section>

    </main>

    <footer class="budget-footer">
        TRIPSPHERE © <?php echo date('Y'); ?> — EXPLORE WITHOUT LIMITS.
    </footer>

</div>

</body>
</html>
