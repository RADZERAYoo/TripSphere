<?php
require_once "../includes/auth_check.php";
require_once "../config/database.php";

header("Content-Type: application/json; charset=UTF-8");

$userId = (int) $_SESSION['user_id'];

try {
    $stmt = $pdo->prepare("
        SELECT
            t.id AS trip_id,
            t.trip_name,
            t.status,
            d.id AS destination_id,
            d.name AS destination_name,
            d.country AS destination_country,
            d.image_url AS destination_image,
            d.category AS destination_category,
            d.latitude,
            d.longitude
        FROM trips t
        INNER JOIN destinations d ON t.destination_id = d.id
        WHERE t.user_id = ?
          AND d.latitude IS NOT NULL
          AND d.longitude IS NOT NULL
        ORDER BY t.created_at DESC
    ");

    $stmt->execute([$userId]);
    $trips = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "trips" => $trips
    ]);

} catch (PDOException $e) {
    http_response_code(500);

    // Temporary debugging: show the actual database error.
    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}
