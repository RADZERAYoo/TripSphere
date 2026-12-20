
<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';

if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

$userId = $_SESSION['user_id'];

if (empty($_SESSION['journal_csrf'])) {
    $_SESSION['journal_csrf'] = bin2hex(random_bytes(32));
}

$entryId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$entryId) {
    header('Location: index.php');
    exit;
}

// Get the memory and make sure it belongs to this user.
$stmt = $pdo->prepare("
    SELECT *
    FROM journal_entries
    WHERE id = ? AND user_id = ?
    LIMIT 1
");
$stmt->execute([$entryId, $userId]);
$entry = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$entry) {
    header('Location: index.php');
    exit;
}

// Get this user's trips for the trip dropdown.
$tripStmt = $pdo->prepare("
    SELECT id, trip_name
    FROM trips
    WHERE user_id = ?
    ORDER BY created_at DESC
");
$tripStmt->execute([$userId]);
$trips = $tripStmt->fetchAll(PDO::FETCH_ASSOC);

$errors = [];

$title = $entry['title'];
$content = $entry['content'] ?? '';
$tripId = $entry['trip_id'] ?? '';
$visitedAt = $entry['visited_at'] ?? '';
$currentImage = $entry['image_path'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Verify CSRF token.
    if (
        empty($_POST['csrf_token']) ||
        !hash_equals($_SESSION['journal_csrf'], $_POST['csrf_token'])
    ) {
        $errors[] = 'Security verification failed. Please refresh and try again.';
    }

    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $tripId = $_POST['trip_id'] ?? '';
    $visitedAt = trim($_POST['visited_at'] ?? '');

    if ($title === '') {
        $errors[] = 'Please enter a memory title.';
    } elseif (mb_strlen($title) > 180) {
        $errors[] = 'The title cannot exceed 180 characters.';
    }

    // Validate the selected trip.
    if ($tripId !== '') {
        if (!ctype_digit((string)$tripId)) {
            $errors[] = 'Please select a valid trip.';
        } else {
            $tripCheck = $pdo->prepare("
                SELECT id FROM trips
                WHERE id = ? AND user_id = ?
                LIMIT 1
            ");
            $tripCheck->execute([(int)$tripId, $userId]);

            if (!$tripCheck->fetch()) {
                $errors[] = 'The selected trip is invalid.';
            }
        }
    } else {
        $tripId = null;
    }

    // Validate the date.
    if ($visitedAt !== '') {
        $date = DateTime::createFromFormat('Y-m-d', $visitedAt);

        if (!$date || $date->format('Y-m-d') !== $visitedAt) {
            $errors[] = 'Please enter a valid travel date.';
        }
    } else {
        $visitedAt = null;
    }

    $newImagePath = $currentImage;
    $uploadedFilePath = null;
    $removeImage = isset($_POST['remove_image']);

    // Handle a new photo upload.
    if (
        isset($_FILES['image']) &&
        $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
    ) {
        $file = $_FILES['image'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'There was a problem uploading your photo.';
        } elseif ($file['size'] > 5 * 1024 * 1024) {
            $errors[] = 'Your photo must be smaller than 5 MB.';
        } else {
            $imageInfo = @getimagesize($file['tmp_name']);

            $allowedTypes = [
                IMAGETYPE_JPEG => 'jpg',
                IMAGETYPE_PNG => 'png',
                IMAGETYPE_WEBP => 'webp'
            ];

            if (
                !$imageInfo ||
                !isset($allowedTypes[$imageInfo[2]])
            ) {
                $errors[] = 'Only JPG, PNG and WEBP images are allowed.';
            } else {
                $uploadDirectory = __DIR__ . '/uploads/';

                if (!is_dir($uploadDirectory)) {
                    $errors[] = 'The journal uploads folder does not exist.';
                } elseif (!is_writable($uploadDirectory)) {
                    $errors[] = 'The journal uploads folder is not writable.';
                } else {
                    $fileName = bin2hex(random_bytes(16))
                        . '.' . $allowedTypes[$imageInfo[2]];

                    $destination = $uploadDirectory . $fileName;

                    if (move_uploaded_file($file['tmp_name'], $destination)) {
                        $newImagePath = 'journal/uploads/' . $fileName;
                        $uploadedFilePath = $destination;
                        $removeImage = false;
                    } else {
                        $errors[] = 'Could not save the uploaded photo.';
                    }
                }
            }
        }
    }

    if ($removeImage && !$uploadedFilePath) {
        $newImagePath = null;
    }

    // Save changes.
    if (empty($errors)) {
        try {
            $updateStmt = $pdo->prepare("
                UPDATE journal_entries
                SET title = ?,
                    content = ?,
                    trip_id = ?,
                    visited_at = ?,
                    image_path = ?
                WHERE id = ? AND user_id = ?
            ");

            $updateStmt->execute([
                $title,
                $content,
                $tripId,
                $visitedAt,
                $newImagePath,
                $entryId,
                $userId
            ]);

            // Delete the old photo only after the database update succeeds.
            if (
                $currentImage &&
                $currentImage !== $newImagePath
            ) {
                $oldImageFile = __DIR__ . '/../' . $currentImage;

                if (is_file($oldImageFile)) {
                    unlink($oldImageFile);
                }
            }

            header('Location: details.php?id=' . $entryId . '&updated=1');
            exit;

        } catch (PDOException $exception) {
            // Remove the newly uploaded photo if saving failed.
            if ($uploadedFilePath && is_file($uploadedFilePath)) {
                unlink($uploadedFilePath);
            }

            $errors[] = 'Unable to update your memory. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Memory | TripSphere</title>

    <link rel="stylesheet" href="../assets/css/journal.css?v=5">
</head>

<body>

<a href="../index.php" class="journal-brand-logo">
    <span class="brand-icon">✦</span>
    <span>Trip<span class="brand-highlight">Sphere</span></span>
</a>

<div class="journal-create-page">

    <a href="details.php?id=<?php echo (int)$entryId; ?>"
       class="journal-back-link">
        ← Back to Memory
    </a>

    <div class="journal-create-heading">
        <span>YOUR TRAVEL STORY</span>
        <h1>Edit Your Memory</h1>
        <p>Update the details and keep your favourite moments alive.</p>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="journal-form-errors">
            <?php foreach ($errors as $error): ?>
                <p><?php echo e($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form class="journal-create-form"
          method="POST"
          enctype="multipart/form-data">

        <input type="hidden"
               name="csrf_token"
               value="<?php echo e($_SESSION['journal_csrf']); ?>">

        <div class="journal-form-group">
            <label for="title">Memory Title</label>
            <input
                type="text"
                id="title"
                name="title"
                maxlength="180"
                value="<?php echo e($title); ?>"
                required
            >
        </div>

        <div class="journal-form-grid">

            <div class="journal-form-group">
                <label for="trip_id">Link to a Trip</label>
                <select id="trip_id" name="trip_id">
                    <option value="">No linked trip</option>

                    <?php foreach ($trips as $trip): ?>
                        <option
                            value="<?php echo (int)$trip['id']; ?>"
                            <?php echo ((string)$tripId === (string)$trip['id']) ? 'selected' : ''; ?>
                        >
                            <?php echo e($trip['trip_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="journal-form-group">
                <label for="visited_at">Date of Memory</label>
                <input
                    type="date"
                    id="visited_at"
                    name="visited_at"
                    value="<?php echo e($visitedAt); ?>"
                >
            </div>

        </div>

        <div class="journal-form-group">
            <label for="content">Your Story</label>
            <textarea
                id="content"
                name="content"
                rows="10"
                placeholder="Write about your experience..."
            ><?php echo e($content); ?></textarea>
        </div>

        <div class="journal-form-group">
            <label>Your Photo</label>

            <?php if ($currentImage): ?>
                <div class="edit-memory-current-image">
                    <img
                        src="../<?php echo e($currentImage); ?>"
                        alt="Current memory photo"
                    >
                </div>

                <label class="journal-remove-image">
                    <input type="checkbox" name="remove_image" value="1">
                    Remove current photo
                </label>
            <?php endif; ?>

            <input
                type="file"
                name="image"
                accept="image/jpeg,image/png,image/webp"
            >

            <small>Upload a replacement photo if you want. Maximum size: 5 MB.</small>
        </div>

        <div class="journal-form-actions">
            <a href="details.php?id=<?php echo (int)$entryId; ?>">
                Cancel
            </a>

            <button type="submit">
                Save Changes →
            </button>
        </div>

    </form>

</div>

</body>
</html>
