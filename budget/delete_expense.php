
<?php
require_once "../includes/auth_check.php";
require_once "../config/database.php";

$userId = (int)$_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$expenseId = filter_input(INPUT_POST, 'expense_id', FILTER_VALIDATE_INT);
$postedToken = $_POST['csrf_token'] ?? '';

if (!$expenseId || $expenseId <= 0) {
    die("Invalid expense ID.");
}

if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $postedToken)
) {
    die("Invalid security token. Please refresh and try again.");
}

// Confirm the expense belongs to the logged-in user's trip.
$checkStmt = $pdo->prepare("
    SELECT e.id, e.trip_id
    FROM expenses e
    INNER JOIN trips t ON e.trip_id = t.id
    WHERE e.id = ? AND t.user_id = ?
    LIMIT 1
");

$checkStmt->execute([$expenseId, $userId]);
$expense = $checkStmt->fetch();

if (!$expense) {
    http_response_code(404);
    die("Expense not found or access denied.");
}

$deleteStmt = $pdo->prepare("
    DELETE FROM expenses
    WHERE id = ?
");

$deleteStmt->execute([$expenseId]);

header("Location: expenses.php?trip_id=" . (int)$expense['trip_id'] . "&deleted=1");
exit;
?>
