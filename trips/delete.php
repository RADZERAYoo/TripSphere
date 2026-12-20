
<?php

require_once "../includes/auth_check.php";
require_once "../config/database.php";

$userId = (int)$_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$tripId = filter_input(INPUT_POST, 'trip_id', FILTER_VALIDATE_INT);

if (!$tripId || $tripId <= 0) {
    die("Invalid trip ID.");
}

// Delete only a trip belonging to the logged-in user.
$stmt = $pdo->prepare("
    DELETE FROM trips
    WHERE id = ? AND user_id = ?
");

$stmt->execute([$tripId, $userId]);

if ($stmt->rowCount() === 0) {
    http_response_code(404);
    die("Trip not found or access denied.");
}

// Dependent itinerary and expense records should be handled by
// the foreign-key ON DELETE CASCADE settings in the database.

header("Location: index.php");
exit;

?>
