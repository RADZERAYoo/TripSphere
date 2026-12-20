
<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';

$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Verify CSRF token.
if (
    empty($_POST['csrf_token']) ||
    empty($_SESSION['journal_csrf']) ||
    !hash_equals($_SESSION['journal_csrf'], $_POST['csrf_token'])
) {
    header('Location: index.php?error=security');
    exit;
}

$entryId = filter_input(INPUT_POST, 'entry_id', FILTER_VALIDATE_INT);

if (!$entryId) {
    header('Location: index.php');
    exit;
}

// Fetch only a memory owned by this user.
$stmt = $pdo->prepare("
    SELECT id, image_path
    FROM journal_entries
    WHERE id = ? AND user_id = ?
    LIMIT 1
");

$stmt->execute([$entryId, $userId]);
$entry = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$entry) {
    header('Location: index.php?error=notfound');
    exit;
}

try {
    // Delete the database entry first.
    $deleteStmt = $pdo->prepare("
        DELETE FROM journal_entries
        WHERE id = ? AND user_id = ?
    ");

    $deleteStmt->execute([$entryId, $userId]);

    // Remove the associated uploaded image, if it is inside journal/uploads.
    $imagePath = $entry['image_path'] ?? '';

    if (
        $imagePath &&
        strpos($imagePath, 'journal/uploads/') === 0
    ) {
        $fileName = basename($imagePath);
        $imageFile = __DIR__ . '/uploads/' . $fileName;
        $uploadDirectory = realpath(__DIR__ . '/uploads');

        if (
            $uploadDirectory &&
            is_file($imageFile) &&
            realpath($imageFile) &&
            strpos(
                realpath($imageFile),
                $uploadDirectory . DIRECTORY_SEPARATOR
            ) === 0
        ) {
            unlink($imageFile);
        }
    }

    header('Location: index.php?deleted=1');
    exit;

} catch (PDOException $exception) {
    header('Location: details.php?id=' . $entryId . '&error=delete');
    exit;
}
