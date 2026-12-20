
<?php

require_once "../includes/auth_check.php";
require_once "../config/database.php";

$userId = (int)$_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$activityId = filter_input(INPUT_POST, 'activity_id', FILTER_VALIDATE_INT);
$tripId = filter_input(INPUT_POST, 'trip_id', FILTER_VALIDATE_INT);

if (!$activityId || !$tripId) {
    die("Invalid activity or trip ID.");
}

// Verify ownership through the parent trip.
$checkStmt = $pdo->prepare("
    SELECT ii.id
    FROM itinerary_items ii
    INNER JOIN trips t ON ii.trip_id = t.id
    WHERE ii.id = ? AND ii.trip_id = ? AND t.user_id = ?
    LIMIT 1
");

$checkStmt->execute([$activityId, $tripId, $userId]);

if (!$checkStmt->fetch()) {
    http_response_code(404);
    die("Activity not found or access denied.");
}

// Delete the selected activity.
$deleteStmt = $pdo->prepare("
    DELETE FROM itinerary_items
    WHERE id = ? AND trip_id = ?
");

$deleteStmt->execute([$activityId, $tripId]);

header("Location: details.php?id=" . $tripId);
exit;

?>
