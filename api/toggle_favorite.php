
<?php

header("Content-Type: application/json");

require_once "../includes/auth_check.php";
require_once "../config/database.php";

$userId = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Invalid request method."
    ]);
    exit;
}

$destinationId = filter_input(
    INPUT_POST,
    "destination_id",
    FILTER_VALIDATE_INT
);

$csrfToken = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $csrfToken)
) {
    http_response_code(403);
    echo json_encode([
        "success" => false,
        "message" => "Security validation failed."
    ]);
    exit;
}

if (!$destinationId || $destinationId < 1) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Invalid destination."
    ]);
    exit;
}

// Check that the destination exists
$checkDestination = $pdo->prepare(
    "SELECT id FROM destinations WHERE id = ?"
);

$checkDestination->execute([$destinationId]);

if (!$checkDestination->fetch()) {
    http_response_code(404);
    echo json_encode([
        "success" => false,
        "message" => "Destination not found."
    ]);
    exit;
}

// Check whether the destination is already saved
$checkFavorite = $pdo->prepare("
    SELECT id
    FROM favorites
    WHERE user_id = ? AND destination_id = ?
");

$checkFavorite->execute([$userId, $destinationId]);

$favorite = $checkFavorite->fetch();

if ($favorite) {

    // Remove favorite
    $delete = $pdo->prepare("
        DELETE FROM favorites
        WHERE user_id = ? AND destination_id = ?
    ");

    $delete->execute([$userId, $destinationId]);

    echo json_encode([
        "success" => true,
        "favorited" => false,
        "message" => "Removed from favorites."
    ]);

} else {

    // Add favorite
    $insert = $pdo->prepare("
        INSERT INTO favorites (user_id, destination_id)
        VALUES (?, ?)
    ");

    $insert->execute([$userId, $destinationId]);

    echo json_encode([
        "success" => true,
        "favorited" => true,
        "message" => "Added to favorites."
    ]);
}

exit;
?>
