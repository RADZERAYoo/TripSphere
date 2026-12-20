
<?php
require_once "../includes/auth_check.php";
require_once "../config/database.php";

$userId = (int)$_SESSION['user_id'];

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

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
    'CHF' => 'CHF',
    'NZD' => 'NZ$'
];

$categories = [
    'Flight',
    'Hotel',
    'Food',
    'Transport',
    'Activities',
    'Shopping',
    'Other'
];

$error = "";
$success = "";

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Get selected trip
$tripId = filter_input(INPUT_GET, 'trip_id', FILTER_VALIDATE_INT);

if (!$tripId && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $tripId = filter_input(INPUT_POST, 'trip_id', FILTER_VALIDATE_INT);
}

// Check that this trip belongs to the logged-in user
$tripStmt = $pdo->prepare("
    SELECT *
    FROM trips
    WHERE id = ? AND user_id = ?
    LIMIT 1
");
$tripStmt->execute([$tripId, $userId]);
$trip = $tripStmt->fetch();

if (!$trip) {
    header("Location: index.php");
    exit;
}

$currency = $trip['currency'] ?: 'INR';
$symbol = $currencySymbols[$currency] ?? $currency . ' ';

// Add expense
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $error = "Invalid request. Please refresh the page and try again.";
    } else {

        $category = trim($_POST['category'] ?? '');
        $amount = trim($_POST['amount'] ?? '');
        $expenseDate = trim($_POST['expense_date'] ?? '');
        $notes = trim($_POST['notes'] ?? '');

        if (!in_array($category, $categories, true)) {
            $error = "Please select a valid expense category.";
        } elseif (!is_numeric($amount) || (float)$amount <= 0) {
            $error = "Please enter a valid amount greater than zero.";
        } elseif (
            !preg_match('/^\d{4}-\d{2}-\d{2}$/', $expenseDate) ||
            strtotime($expenseDate) === false
        ) {
            $error = "Please select a valid expense date.";
        } else {

            $insertStmt = $pdo->prepare("
                INSERT INTO expenses
                (trip_id, category, amount, currency, expense_date, notes)
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            $insertStmt->execute([
                $tripId,
                $category,
                (float)$amount,
                $currency,
                $expenseDate,
                $notes
            ]);

            header("Location: expenses.php?trip_id=" . $tripId . "&added=1");
            exit;
        }
    }
}

if (isset($_GET['added'])) {
    $success = "Your expense has been added successfully!";
}

if (isset($_GET['updated'])) {
    $success = "Your expense has been updated successfully!";
}

if (isset($_GET['deleted'])) {
    $success = "Your expense has been deleted successfully!";
}

// Fetch expenses for this trip
$expenseStmt = $pdo->prepare("
    SELECT *
    FROM expenses
    WHERE trip_id = ?
    ORDER BY expense_date DESC, id DESC
");
$expenseStmt->execute([$tripId]);
$expenses = $expenseStmt->fetchAll();

// Calculate total spent
$totalSpent = 0;

foreach ($expenses as $expense) {
    $totalSpent += (float)$expense['amount'];
}

$totalBudget = (float)$trip['budget'];
$remaining = $totalBudget - $totalSpent;

$percentage = $totalBudget > 0
    ? ($totalSpent / $totalBudget) * 100
    : 0;

$barWidth = min(100, max(0, $percentage));
$isOverBudget = $totalBudget > 0 && $totalSpent > $totalBudget;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Expenses | TripSphere</title>

    <link rel="stylesheet" href="../assets/css/budget.css?v=2">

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

    <main class="expenses-container">

        <a href="index.php" class="back-link">← Back to Budget Tracker</a>

        <section class="expenses-hero">
            <span class="eyebrow">EXPENSE MANAGEMENT</span>

            <h1><?php echo e($trip['trip_name']); ?></h1>

            <p>
                Record and monitor every expense for this journey.
            </p>

            <div class="expense-currency">
                <span><?php echo e($currency); ?></span>
                <strong><?php echo e($symbol); ?></strong>
                <small>TRIP CURRENCY</small>
            </div>
        </section>

        <?php if ($error): ?>
            <div class="expense-alert error-alert">
                <?php echo e($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="expense-alert success-alert">
                <?php echo e($success); ?>
            </div>
        <?php endif; ?>

        <section class="expense-summary-grid">

            <div class="expense-summary-card">
                <span>Total Trip Budget</span>
                <strong><?php echo e($symbol) . number_format($totalBudget, 2); ?></strong>
            </div>

            <div class="expense-summary-card">
                <span>Total Spent</span>
                <strong class="spent-text">
                    <?php echo e($symbol) . number_format($totalSpent, 2); ?>
                </strong>
            </div>

            <div class="expense-summary-card">
                <span><?php echo $isOverBudget ? 'Over Budget' : 'Remaining Balance'; ?></span>
                <strong class="<?php echo $isOverBudget ? 'over-text' : 'remaining-text'; ?>">
                    <?php echo e($symbol) . number_format(abs($remaining), 2); ?>
                </strong>
            </div>

        </section>

        <section class="expense-progress-card">
            <div class="progress-heading">
                <span>Overall Budget Usage</span>
                <strong><?php echo number_format($percentage, 1); ?>%</strong>
            </div>

            <div class="progress-track">
                <div
                    class="progress-fill <?php echo $isOverBudget ? 'over-budget' : ''; ?>"
                    style="width: <?php echo $barWidth; ?>%">
                </div>
            </div>

            <small>
                <?php echo count($expenses); ?> expense entries recorded
            </small>
        </section>

        <section class="expense-workspace">

            <div class="expense-form-card">

                <span class="eyebrow">NEW TRANSACTION</span>
                <h2>Add an Expense</h2>

                <form method="POST" action="expenses.php?trip_id=<?php echo (int)$tripId; ?>">

                    <input type="hidden" name="trip_id" value="<?php echo (int)$tripId; ?>">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?php echo e($_SESSION['csrf_token']); ?>"
                    >

                    <div class="form-group">
                        <label>Expense Category</label>

                        <select name="category" required>
                            <option value="">Select category</option>

                            <?php foreach ($categories as $categoryOption): ?>
                                <option
                                    value="<?php echo e($categoryOption); ?>"
                                    <?php echo (($_POST['category'] ?? '') === $categoryOption) ? 'selected' : ''; ?>
                                >
                                    <?php echo e($categoryOption); ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="form-group">
                        <label>Amount (<?php echo e($currency); ?>)</label>

                        <input
                            type="number"
                            name="amount"
                            min="0.01"
                            step="0.01"
                            placeholder="Enter expense amount"
                            value="<?php echo e($_POST['amount'] ?? ''); ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Expense Date</label>

                        <input
                            type="date"
                            name="expense_date"
                            value="<?php echo e($_POST['expense_date'] ?? date('Y-m-d')); ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Notes (Optional)</label>

                        <textarea
                            name="notes"
                            rows="4"
                            placeholder="Add details about this expense..."
                        ><?php echo e($_POST['notes'] ?? ''); ?></textarea>
                    </div>

                    <button type="submit" class="add-expense-btn">
                        + Save Expense
                    </button>

                </form>

            </div>

            <div class="expense-list-card">

                <div class="expense-list-heading">
                    <div>
                        <span class="eyebrow">TRANSACTION HISTORY</span>
                        <h2>Your Expenses</h2>
                    </div>

                    <span class="expense-count">
                        <?php echo count($expenses); ?> RECORDS
                    </span>
                </div>

                <?php if (empty($expenses)): ?>

                    <div class="expense-empty">
                        <div>◎</div>
                        <h3>No expenses recorded</h3>
                        <p>Add your first expense using the form.</p>
                    </div>

                <?php else: ?>

                    <div class="expense-table-wrap">

                        <table class="expense-table">

                            <thead>
                                <tr>
                                    <th>Category</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach ($expenses as $expense): ?>

                                    <tr>
                                        <td>
                                            <strong><?php echo e($expense['category']); ?></strong>

                                            <?php if (!empty($expense['notes'])): ?>
                                                <small><?php echo e($expense['notes']); ?></small>
                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <?php echo date('d M Y', strtotime($expense['expense_date'])); ?>
                                        </td>

                                        <td class="expense-amount">
                                            <?php echo e($symbol) . number_format((float)$expense['amount'], 2); ?>
                                        </td>

                                        <td>
    <div class="expense-actions">

        <a
            class="expense-edit-link"
            href="edit_expense.php?id=<?php echo (int)$expense['id']; ?>"
        >
            Edit
        </a>

        <form
            method="POST"
            action="delete_expense.php"
            onsubmit="return confirm('Are you sure you want to delete this expense?');"
        >
            <input
                type="hidden"
                name="expense_id"
                value="<?php echo (int)$expense['id']; ?>"
            >

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo e($_SESSION['csrf_token']); ?>"
            >

            <button type="submit" class="expense-delete-btn">
                Delete
            </button>
        </form>

    </div>
</td>
                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                <?php endif; ?>

            </div>

        </section>

    </main>

    <footer class="budget-footer">
        TRIPSPHERE © <?php echo date('Y'); ?> — EXPLORE WITHOUT LIMITS.
    </footer>

</div>

</body>
</html>
