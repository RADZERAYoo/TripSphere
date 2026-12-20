
<?php
require_once "../includes/auth_check.php";
require_once "../config/database.php";

$userId = (int)$_SESSION['user_id'];

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$expenseId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$expenseId || $expenseId <= 0) {
    die("Invalid expense ID.");
}

$stmt = $pdo->prepare("
    SELECT e.*, t.trip_name, t.currency AS trip_currency
    FROM expenses e
    INNER JOIN trips t ON e.trip_id = t.id
    WHERE e.id = ? AND t.user_id = ?
    LIMIT 1
");

$stmt->execute([$expenseId, $userId]);
$expense = $stmt->fetch();

if (!$expense) {
    http_response_code(404);
    die("Expense not found or access denied.");
}

$categories = [
    'Flight', 'Hotel', 'Food', 'Transport',
    'Activities', 'Shopping', 'Other'
];

$error = "";

$formCategory = $expense['category'];
$formAmount = $expense['amount'];
$formDate = $expense['expense_date'];
$formNotes = $expense['notes'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $postedToken = $_POST['csrf_token'] ?? '';

    if (!hash_equals($csrfToken, $postedToken)) {
        die("Invalid security token. Please refresh the page and try again.");
    }

    $formCategory = trim($_POST['category'] ?? '');
    $rawAmount = trim($_POST['amount'] ?? '');
    $formAmount = $rawAmount;
    $formDate = trim($_POST['expense_date'] ?? '');
    $formNotes = trim($_POST['notes'] ?? '');

    $amount = filter_var($rawAmount, FILTER_VALIDATE_FLOAT);

    $dateObject = DateTime::createFromFormat('Y-m-d', $formDate);
    $validDate = $dateObject && $dateObject->format('Y-m-d') === $formDate;

    if (!in_array($formCategory, $categories, true)) {
        $error = "Please select a valid expense category.";
    } elseif ($amount === false || $amount <= 0) {
        $error = "Please enter a valid amount greater than zero.";
    } elseif (!$validDate) {
        $error = "Please select a valid expense date.";
    } else {

        $updateStmt = $pdo->prepare("
            UPDATE expenses
            SET category = ?,
                amount = ?,
                currency = ?,
                expense_date = ?,
                notes = ?
            WHERE id = ?
        ");

        $updateStmt->execute([
            $formCategory,
            $amount,
            $expense['trip_currency'],
            $formDate,
            $formNotes,
            $expenseId
        ]);

        header("Location: expenses.php?trip_id=" . (int)$expense['trip_id'] . "&updated=1");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Expense | TripSphere</title>

    <link rel="stylesheet" href="../assets/css/budget.css?v=4">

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
            <a href="../trips/index.php">My Trips</a>
            <a href="index.php" class="active">Budget</a>
            <a href="../auth/logout.php">Logout</a>
        </div>
    </nav>

    <main class="expenses-container edit-expense-container">

        <div class="expense-page-heading">
            <span class="eyebrow">FINANCIAL MANAGEMENT</span>
            <h1>Edit <span>Expense</span></h1>
            <p>Make changes to your travel spending record.</p>
        </div>

        <section class="expense-form-card edit-expense-card">

            <div class="expense-card-heading">
                <div>
                    <span class="eyebrow">TRIP EXPENSE</span>
                    <h2><?php echo e($expense['trip_name']); ?></h2>
                    <p class="edit-expense-subtitle">
                        Update your transaction details below.
                    </p>
                </div>

                <span class="expense-form-icon">✎</span>
            </div>

            <div class="edit-expense-currency">
                <span>TRIP CURRENCY</span>
                <strong><?php echo e($expense['trip_currency']); ?></strong>
            </div>

            <?php if ($error): ?>
                <div class="expense-alert error">
                    <?php echo e($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="edit-expense-form">

                <input type="hidden" name="csrf_token"
                       value="<?php echo e($csrfToken); ?>">

                <div class="edit-expense-grid">

                    <div class="expense-form-group">
                        <label for="category">Expense Category</label>
                        <select id="category" name="category" required>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo e($category); ?>"
                                    <?php echo $formCategory === $category ? 'selected' : ''; ?>>
                                    <?php echo e($category); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="expense-form-group">
                        <label for="amount">
                            Amount (<?php echo e($expense['trip_currency']); ?>)
                        </label>
                        <input
                            id="amount"
                            type="number"
                            name="amount"
                            min="0.01"
                            step="0.01"
                            value="<?php echo e($formAmount); ?>"
                            placeholder="Enter amount"
                            required
                        >
                    </div>

                    <div class="expense-form-group edit-expense-full">
                        <label for="expense_date">Expense Date</label>
                        <input
                            id="expense_date"
                            type="date"
                            name="expense_date"
                            value="<?php echo e($formDate); ?>"
                            required
                        >
                    </div>

                    <div class="expense-form-group edit-expense-full">
                        <label for="notes">Notes</label>
                        <textarea
                            id="notes"
                            name="notes"
                            rows="5"
                            placeholder="Add details about this expense..."
                        ><?php echo e($formNotes); ?></textarea>
                    </div>

                </div>

                <div class="edit-expense-divider"></div>

                <div class="expense-form-actions edit-expense-actions">
                    <a href="expenses.php?trip_id=<?php echo (int)$expense['trip_id']; ?>"
                       class="cancel-expense-btn">
                        Cancel
                    </a>

                    <button type="submit" class="add-expense-btn">
                        Save Changes ↗
                    </button>
                </div>

            </form>

        </section>

    </main>

</div>

</body>
</html>
