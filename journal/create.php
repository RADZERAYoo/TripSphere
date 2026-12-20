
<?php
require_once "../includes/auth_check.php";
require_once "../config/database.php";

$userId = $_SESSION['user_id'];

if (empty($_SESSION['journal_csrf'])) {
    $_SESSION['journal_csrf'] = bin2hex(random_bytes(32));
}

$errors = [];
$title = '';
$content = '';
$tripId = '';
$visitedAt = '';

// Fetch this user's trips
$stmt = $pdo->prepare("
    SELECT
        t.id,
        t.trip_name,
        d.name AS destination_name,
        d.country
    FROM trips t
    LEFT JOIN destinations d ON t.destination_id = d.id
    WHERE t.user_id = ?
    ORDER BY t.id DESC
");
$stmt->execute([$userId]);
$userTrips = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $tripId = $_POST['trip_id'] ?? '';
    $visitedAt = $_POST['visited_at'] ?? '';

    // CSRF validation
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['journal_csrf'], $_POST['csrf_token'])
    ) {
        $errors[] = "Invalid form submission. Please refresh and try again.";
    }

    // Validate title
    if ($title === '') {
        $errors[] = "Please enter a memory title.";
    } elseif (mb_strlen($title) > 180) {
        $errors[] = "The title cannot exceed 180 characters.";
    }

    // Validate optional trip selection
    if ($tripId !== '') {
        if (filter_var($tripId, FILTER_VALIDATE_INT) === false) {
            $errors[] = "Please select a valid trip.";
        } else {
            $tripCheck = $pdo->prepare("
                SELECT id FROM trips
                WHERE id = ? AND user_id = ?
            ");
            $tripCheck->execute([$tripId, $userId]);

            if (!$tripCheck->fetchColumn()) {
                $errors[] = "The selected trip is invalid.";
            }
        }
    }

    // Validate optional date
    if ($visitedAt !== '') {
        $date = DateTime::createFromFormat('Y-m-d', $visitedAt);

        if (!$date || $date->format('Y-m-d') !== $visitedAt) {
            $errors[] = "Please select a valid travel date.";
        }
    }

    // Validate optional image
    $uploadedImagePath = null;

    if (
        isset($_FILES['image']) &&
        $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
    ) {
        $image = $_FILES['image'];

        if ($image['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "There was a problem uploading your photo.";
        } elseif ($image['size'] > 5 * 1024 * 1024) {
            $errors[] = "Your photo must be smaller than 5 MB.";
        } else {
            $imageInfo = @getimagesize($image['tmp_name']);

            if ($imageInfo === false) {
                $errors[] = "Please upload a valid image.";
            } else {
                $mime = $imageInfo['mime'];

                $allowedTypes = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp'
                ];

                if (!isset($allowedTypes[$mime])) {
                    $errors[] = "Only JPG, PNG and WEBP images are allowed.";
                }
            }
        }
    }

    // Save entry if validation passes
    if (empty($errors)) {

        $uploadDirectory = __DIR__ . '/uploads/';

        if (!is_dir($uploadDirectory)) {
            $errors[] = "The journal uploads folder does not exist.";
        } elseif (!is_writable($uploadDirectory)) {
            $errors[] = "The journal uploads folder is not writable.";
        }

        if (empty($errors)) {

            try {
                if (
                    isset($_FILES['image']) &&
                    $_FILES['image']['error'] === UPLOAD_ERR_OK
                ) {
                    $extension = $allowedTypes[$mime];
                    $fileName = bin2hex(random_bytes(16)) . '.' . $extension;

                    $destination = $uploadDirectory . $fileName;

                    if (!move_uploaded_file($image['tmp_name'], $destination)) {
                        throw new RuntimeException("Image upload failed.");
                    }

                    // Store path relative to the project root
                    $uploadedImagePath = 'journal/uploads/' . $fileName;
                }

                $stmt = $pdo->prepare("
                    INSERT INTO journal_entries
                    (user_id, trip_id, title, content, image_path, visited_at)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");

                $stmt->execute([
                    $userId,
                    $tripId !== '' ? $tripId : null,
                    $title,
                    $content !== '' ? $content : null,
                    $uploadedImagePath,
                    $visitedAt !== '' ? $visitedAt : null
                ]);

                header("Location: index.php?created=1");
                exit;

            } catch (Throwable $e) {

                // Remove uploaded file if database insertion fails
                if (
                    $uploadedImagePath &&
                    file_exists(__DIR__ . '/uploads/' . basename($uploadedImagePath))
                ) {
                    unlink(__DIR__ . '/uploads/' . basename($uploadedImagePath));
                }

                $errors[] = "Could not save your memory. Please try again.";
            }
        }
    }
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Memory | TripSphere</title>

    <link rel="stylesheet" href="../assets/css/journal.css?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

<div class="journal-container">

    <header class="journal-header">
        <a href="../dashboard/index.php" class="journal-logo">
            <span class="logo-icon">✦</span>
            TripSphere
        </a>

        <nav class="journal-nav">
            <a href="../dashboard/index.php">Dashboard</a>
            <a href="../explore/index.php">Explore</a>
            <a href="../trips/index.php">My Trips</a>
            <a href="index.php" class="active">Journal</a>
        </nav>

        <a href="index.php" class="header-add-btn">← My Journal</a>
    </header>

    <main class="create-memory-page">

        <div class="create-heading">
            <span class="section-eyebrow">PRESERVE YOUR ADVENTURES</span>
            <h1>Create a <span>New Memory.</span></h1>
            <p>Every destination leaves a story. Capture yours here.</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="journal-errors">
                <strong>Please check the following:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="memory-form">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo e($_SESSION['journal_csrf']); ?>"
            >

            <div class="form-section-title">
                <span>01</span>
                <div>
                    <h2>Memory Details</h2>
                    <p>Give your travel experience a title.</p>
                </div>
            </div>

            <div class="form-field">
                <label for="title">Memory Title *</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    maxlength="180"
                    placeholder="e.g. A Beautiful Evening in Goa"
                    value="<?php echo e($title); ?>"
                    required
                >
            </div>

            <div class="form-row">

                <div class="form-field">
                    <label for="trip_id">Link to a Trip</label>

                    <select name="trip_id" id="trip_id">
                        <option value="">No trip linked</option>

                        <?php foreach ($userTrips as $trip): ?>
                            <option
                                value="<?php echo (int)$trip['id']; ?>"
                                <?php echo ((string)$tripId === (string)$trip['id']) ? 'selected' : ''; ?>
                            >
                                <?php echo e($trip['trip_name']); ?>

                                <?php if (!empty($trip['destination_name'])): ?>
                                    — <?php echo e($trip['destination_name']); ?>
                                <?php endif; ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="form-field">
                    <label for="visited_at">Date of Travel</label>
                    <input
                        type="date"
                        id="visited_at"
                        name="visited_at"
                        value="<?php echo e($visitedAt); ?>"
                    >
                </div>

            </div>

            <div class="form-section-title second-section">
                <span>02</span>
                <div>
                    <h2>Your Story</h2>
                    <p>Write about the moments you want to remember.</p>
                </div>
            </div>

            <div class="form-field">
                <label for="content">Travel Story</label>
                <textarea
                    id="content"
                    name="content"
                    rows="8"
                    placeholder="Tell us about your experience, the places you visited, the people you met, and the moments that made this journey special..."
                ><?php echo e($content); ?></textarea>
            </div>

            <div class="form-section-title second-section">
                <span>03</span>
                <div>
                    <h2>Memory Photograph</h2>
                    <p>Upload a photo that brings your experience to life.</p>
                </div>
            </div>

            <div class="upload-area" id="uploadArea">

                <input
                    type="file"
                    name="image"
                    id="image"
                    accept="image/jpeg,image/png,image/webp"
                >

                <div id="uploadPlaceholder">
                    <div class="upload-icon">↥</div>
                    <h3>Drop your travel photo here</h3>
                    <p>or click to browse your files</p>
                    <span>JPG, PNG or WEBP · Maximum 5 MB</span>
                </div>

                <img id="imagePreview" src="" alt="Travel photo preview">

            </div>

            <div class="form-actions">
                <a href="index.php" class="cancel-btn">Cancel</a>

                <button type="submit" class="save-memory-btn">
                    Save My Memory <span>↗</span>
                </button>
            </div>

        </form>

    </main>

    <footer class="journal-footer">
        <p>© <?php echo date('Y'); ?> TripSphere · Every journey deserves to be remembered.</p>
    </footer>

</div>

<script>
const imageInput = document.getElementById('image');
const imagePreview = document.getElementById('imagePreview');
const uploadPlaceholder = document.getElementById('uploadPlaceholder');
const uploadArea = document.getElementById('uploadArea');

imageInput.addEventListener('change', function () {

    const file = this.files[0];

    if (!file) {
        imagePreview.style.display = 'none';
        uploadPlaceholder.style.display = 'block';
        return;
    }

    if (file.size > 5 * 1024 * 1024) {
        alert('Please choose an image smaller than 5 MB.');
        this.value = '';
        imagePreview.style.display = 'none';
        uploadPlaceholder.style.display = 'block';
        return;
    }

    if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
        alert('Please choose a JPG, PNG or WEBP image.');
        this.value = '';
        imagePreview.style.display = 'none';
        uploadPlaceholder.style.display = 'block';
        return;
    }

    imagePreview.src = URL.createObjectURL(file);
    imagePreview.style.display = 'block';
    uploadPlaceholder.style.display = 'none';
});
</script>

</body>
</html>
