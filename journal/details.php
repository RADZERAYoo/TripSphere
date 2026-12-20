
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

$stmt = $pdo->prepare("
    SELECT
        j.*,
        t.trip_name,
        d.name AS destination_name,
        d.country
    FROM journal_entries j
    LEFT JOIN trips t
        ON j.trip_id = t.id
    LEFT JOIN destinations d
        ON t.destination_id = d.id
    WHERE j.id = ?
      AND j.user_id = ?
    LIMIT 1
");

$stmt->execute([$entryId, $userId]);
$entry = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$entry) {
    header('Location: index.php');
    exit;
}

$memoryDate = !empty($entry['visited_at'])
    ? date('F j, Y', strtotime($entry['visited_at']))
    : date('F j, Y', strtotime($entry['created_at']));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo e($entry['title']); ?> | TripSphere Journal</title>

    <link rel="stylesheet" href="../assets/css/journal.css?v=3">
</head>

<body>

<div class="journal-details-page">

    <a href="edit.php?id=<?php echo (int)$entry['id']; ?>"
      class="journal-back-link">
      ✎ Edit Memory
    </a>

    <article class="memory-details-card">

        <?php if (!empty($entry['image_path'])): ?>
            <div class="memory-details-image">
                <img
                    src="../<?php echo e($entry['image_path']); ?>"
                    alt="<?php echo e($entry['title']); ?>"
                >
            </div>
        <?php endif; ?>

        <div class="memory-details-content">

            <div class="memory-details-meta">
                <span>✦ TRAVEL MEMORY</span>
                <span><?php echo e($memoryDate); ?></span>
            </div>

            <h1><?php echo e($entry['title']); ?></h1>

            <?php if (!empty($entry['destination_name'])): ?>
                <p class="memory-details-location">
                    📍 <?php echo e($entry['destination_name']); ?>
                    <?php if (!empty($entry['country'])): ?>
                        , <?php echo e($entry['country']); ?>
                    <?php endif; ?>
                </p>
            <?php elseif (!empty($entry['trip_name'])): ?>
                <p class="memory-details-location">
                    ✈ <?php echo e($entry['trip_name']); ?>
                </p>
            <?php endif; ?>

            <div class="memory-details-divider"></div>

            <div class="memory-details-story">
                <?php if (!empty($entry['content'])): ?>
                    <?php echo nl2br(e($entry['content'])); ?>
                <?php else: ?>
                    <p>No story has been added to this memory yet.</p>
                <?php endif; ?>
            </div>

           
<div class="memory-details-footer">
    <span>TRIPSPHERE JOURNAL</span>
    <span>✦ Every journey has a story.</span>
</div>

<!-- Memory Management Buttons -->
<div class="memory-management-actions">

    <a href="edit.php?id=<?php echo (int)$entry['id']; ?>"
       class="memory-edit-button">
        ✎ Edit Memory
    </a>

    <button type="button"
            class="memory-delete-button"
            onclick="openDeleteModal()">
        <span>✕</span> Delete Memory
    </button>

</div>

<!-- Delete Confirmation Modal -->
<div class="memory-delete-modal" id="deleteMemoryModal">

    <div class="memory-delete-dialog">

        <div class="delete-warning-icon">!</div>

        <span class="delete-modal-label">TRIPSPHERE JOURNAL</span>

        <h2>Delete this memory?</h2>

        <p>
            Are you sure you want to permanently delete
            <strong><?php echo e($entry['title']); ?></strong>?
            This memory and its uploaded photo will be removed.
        </p>

        <div class="delete-modal-actions">

            <button type="button"
                    class="delete-cancel-button"
                    onclick="closeDeleteModal()">
                Keep Memory
            </button>

            <form action="delete.php" method="POST">

                <input type="hidden"
                       name="entry_id"
                       value="<?php echo (int)$entry['id']; ?>">

                <input type="hidden"
                       name="csrf_token"
                       value="<?php echo e($_SESSION['journal_csrf']); ?>">

                <button type="submit" class="delete-confirm-button">
                    Yes, Delete
                </button>

            </form>

        </div>
    </div>
</div>


        </div>

    </article>

</div>


     
<script>
function openDeleteModal() {
    document.getElementById('deleteMemoryModal').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeDeleteModal() {
    document.getElementById('deleteMemoryModal').classList.remove('active');
    document.body.style.overflow = '';
}

document.getElementById('deleteMemoryModal').addEventListener('click', function(event) {
    if (event.target === this) {
        closeDeleteModal();
    }
});

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeDeleteModal();
    }
});
</script>



</body>
</html>
