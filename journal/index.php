
<?php
require_once "../includes/auth_check.php";
require_once "../config/database.php";

$userId = $_SESSION['user_id'];
$userName = $_SESSION['user_name'] ?? 'Explorer';

// Fetch journal statistics
$stmt = $pdo->prepare("
    SELECT
        COUNT(*) AS total_entries,
        COUNT(DISTINCT trip_id) AS linked_trips
    FROM journal_entries
    WHERE user_id = ?
");
$stmt->execute([$userId]);
$journalStats = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch total destinations remembered
$stmt = $pdo->prepare("
    SELECT COUNT(DISTINCT d.id)
    FROM journal_entries j
    LEFT JOIN trips t ON j.trip_id = t.id
    LEFT JOIN destinations d ON t.destination_id = d.id
    WHERE j.user_id = ?
");
$stmt->execute([$userId]);
$destinationsRemembered = (int) $stmt->fetchColumn();

// Fetch journal entries
$stmt = $pdo->prepare("
    SELECT
        j.id,
        J.trip_id,
        j.title,        
        j.content,
        j.image_path,
        j.visited_at,
        j.created_at,
        t.trip_name,
        d.name AS destination_name,
        d.country
    FROM journal_entries j
    LEFT JOIN trips t ON j.trip_id = t.id AND t.user_id = j.user_id
    LEFT JOIN destinations d ON t.destination_id = d.id
    WHERE j.user_id = ?
    ORDER BY COALESCE(j.visited_at, DATE(j.created_at)) DESC, j.id DESC
");
$stmt->execute([$userId]);
$entries = $stmt->fetchAll(PDO::FETCH_ASSOC);
// Fetch trips for the journal filter
$tripFilterStmt = $pdo->prepare("
    SELECT DISTINCT t.id, t.trip_name
    FROM trips t
    INNER JOIN journal_entries j ON j.trip_id = t.id
    WHERE t.user_id = ?
      AND j.user_id = ?
    ORDER BY t.trip_name ASC
");

$tripFilterStmt->execute([$userId, $userId]);
$journalTrips = $tripFilterStmt->fetchAll(PDO::FETCH_ASSOC);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Travel Journal | TripSphere</title>

    <link rel="stylesheet" href="../assets/css/journal.css?v=7">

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

        <a href="create.php" class="header-add-btn">
            + New Memory
        </a>
    </header>

    <main>

        <section class="journal-hero">
            <div class="hero-content">
                <span class="hero-eyebrow">YOUR PERSONAL TRAVEL ARCHIVE</span>

                <h1>
                    Every journey has a story.
                    <span>Keep yours alive.</span>
                </h1>

                <p>
                    Welcome back, <?php echo e($userName); ?>.
                    Revisit your adventures, capture unforgettable moments,
                    and keep your travel memories in one place.
                </p>

                <a href="create.php" class="hero-btn">
                    Create a Memory <span>↗</span>
                </a>
            </div>

            <div class="hero-decoration">
                <div class="orbit orbit-one"></div>
                <div class="orbit orbit-two"></div>
                <div class="hero-glow"></div>
                <div class="hero-symbol">✦</div>
                <span class="floating-word word-one">EXPLORE</span>
                <span class="floating-word word-two">REMEMBER</span>
                <span class="floating-word word-three">DISCOVER</span>
            </div>
        </section>

        <section class="journal-stats">

            <div class="journal-stat-card">
                <div class="stat-icon">▤</div>
                <div>
                    <span>Total Memories</span>
                    <h2><?php echo (int)($journalStats['total_entries'] ?? 0); ?></h2>
                </div>
            </div>

            <div class="journal-stat-card">
                <div class="stat-icon">⌖</div>
                <div>
                    <span>Destinations Remembered</span>
                    <h2><?php echo $destinationsRemembered; ?></h2>
                </div>
            </div>

            <div class="journal-stat-card">
                <div class="stat-icon">✈</div>
                <div>
                    <span>Linked Trips</span>
                    <h2><?php echo (int)($journalStats['linked_trips'] ?? 0); ?></h2>
                </div>
            </div>

        </section>

        <section class="memories-section">

            <div class="section-heading">
                <div>
                    <span class="section-eyebrow">YOUR COLLECTION</span>
                    <h2>Travel Memories</h2>
                    <p>Little moments. Lifetime memories.</p>
                </div>

                <a href="create.php" class="add-memory-link">
                    + Add Memory
                </a>
            </div>
         
             
<div class="journal-filter-panel">

    <div class="journal-search-box">
        <span class="search-icon">⌕</span>

        <input
            type="search"
            id="memorySearch"
            placeholder="Search memories, stories or destinations..."
            autocomplete="off"
        >

        <span class="search-shortcut">SEARCH</span>
    </div>

    <div class="journal-filter-bottom">

        <div class="filter-label">
            <span>✦</span> FILTER YOUR MEMORIES
        </div>

        <select id="tripFilter">
            <option value="all">All Trips</option>

            <?php foreach ($journalTrips as $trip): ?>
                <option value="<?php echo (int)$trip['id']; ?>">
                    <?php echo e($trip['trip_name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    
        <select id="journalSort">
    <option value="newest">Newest First</option>
    <option value="oldest">Oldest First</option>
    <option value="az">A–Z (Memory Title)</option>
    <option value="za">Z–A (Memory Title)</option>
</select>  

        <button type="button" id="clearJournalFilters">
            Clear Filters ↺
        </button>

    </div>

    <div class="journal-results-count" id="journalResultsCount">
        Showing <?php echo count($entries); ?>
        <?php echo count($entries) === 1 ? 'memory' : 'memories'; ?>
    </div>

</div>

<div class="journal-no-results" id="journalNoResults" hidden>
    <div class="empty-icon">⌕</div>
    <h3>No memories found</h3>
    <p>Try another search term or select a different trip.</p>
    <button type="button" id="clearJournalFiltersAlt">
        Clear Search & Filters
    </button>
</div>


            <?php if (count($entries) > 0): ?>

                <div class="journal-grid">

                    <?php foreach ($entries as $entry): ?>

                        
<article
    class="memory-card"
    data-trip="<?php echo (int)($entry['trip_id'] ?? 0); ?>"
    data-title="<?php echo e(strtolower($entry['title'] ?? '')); ?>"
    data-date="<?php
        $sortDate = $entry['visited_at'] ?: $entry['created_at'];
        echo e(date('Y-m-d', strtotime($sortDate)));
    ?>"
    data-search="<?php echo e(
        strtolower(
            ($entry['title'] ?? '') . ' ' .
            ($entry['content'] ?? '') . ' ' .
            ($entry['destination_name'] ?? '') . ' ' .
            ($entry['country'] ?? '') . ' ' .
            ($entry['trip_name'] ?? '')
        )
    ); ?>"
>


                            <div class="memory-image">

                                <?php if (!empty($entry['image_path'])): ?>

                                    <img
                                        src="<?php echo e('../' . ltrim($entry['image_path'], '/\\')); ?>"
                                        alt="<?php echo e($entry['title']); ?>"
                                        loading="lazy"
                                    >

                                <?php else: ?>

                                    <div class="memory-placeholder">
                                        <span>✦</span>
                                        <p>YOUR MEMORY</p>
                                    </div>

                                <?php endif; ?>

                                <span class="memory-date">
                                    <?php
                                    $date = $entry['visited_at'] ?: $entry['created_at'];
                                    echo date('d M Y', strtotime($date));
                                    ?>
                                </span>

                            </div>

                            <div class="memory-content">

                                <span class="memory-location">
                                    ⌖
                                    <?php
                                    echo !empty($entry['destination_name'])
                                        ? e($entry['destination_name'])
                                        : 'Travel Memory';
                                    ?>

                                    <?php if (!empty($entry['country'])): ?>
                                        · <?php echo e($entry['country']); ?>
                                    <?php endif; ?>
                                </span>

                                <h3><?php echo e($entry['title']); ?></h3>

                                <p>
                                    <?php
                                    $content = strip_tags($entry['content'] ?? '');
                                    echo e(mb_strimwidth($content, 0, 115, '...'));
                                    ?>
                                </p>

                                <a href="details.php?id=<?php echo (int)$entry['id']; ?>" class="view-memory">
                                    Read Memory <span>↗</span>
                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="empty-journal">
                    <div class="empty-icon">✧</div>
                    <h3>Your travel story starts here.</h3>
                    <p>
                        You haven't saved any memories yet.
                        Add your first travel experience and start building your collection.
                    </p>

                    <a href="create.php" class="hero-btn">
                        Add Your First Memory ↗
                    </a>
                </div>

            <?php endif; ?>

        </section>

    </main>

    <footer class="journal-footer">
        <p>© <?php echo date('Y'); ?> TripSphere · Every journey deserves to be remembered.</p>
    </footer>

</div>
    
    

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('memorySearch');
    const tripFilter = document.getElementById('tripFilter');
    const sortSelect = document.getElementById('journalSort');
    const clearButton = document.getElementById('clearJournalFilters');
    const clearAltButton = document.getElementById('clearJournalFiltersAlt');

    const cards = Array.from(document.querySelectorAll('.memory-card'));
    const noResults = document.getElementById('journalNoResults');
    const resultsCount = document.getElementById('journalResultsCount');
    const grid = document.querySelector('.journal-grid');

    function filterMemories() {

        const searchTerm = searchInput.value.trim().toLowerCase();
        const selectedTrip = tripFilter.value;
        const sortOption = sortSelect.value;

        let visibleCount = 0;

        // Sort memories
        const sortedCards = [...cards];

        sortedCards.sort(function (a, b) {

            const titleA = a.dataset.title || '';
            const titleB = b.dataset.title || '';

            const dateA = a.dataset.date || '';
            const dateB = b.dataset.date || '';

            switch (sortOption) {

                case 'oldest':
                    return dateA.localeCompare(dateB);

                case 'az':
                    return titleA.localeCompare(titleB);

                case 'za':
                    return titleB.localeCompare(titleA);

                default:
                    return dateB.localeCompare(dateA);
            }
        });

        // Display sorted cards and apply filters
        sortedCards.forEach(function (card) {

            grid.appendChild(card);

            const searchableText = card.dataset.search || '';
            const cardTrip = card.dataset.trip || '0';

            const matchesSearch = searchableText.includes(searchTerm);

            const matchesTrip =
                selectedTrip === 'all' || cardTrip === selectedTrip;

            const shouldShow = matchesSearch && matchesTrip;

            card.hidden = !shouldShow;

            if (shouldShow) {
                visibleCount++;
            }

        });

        // Update results
        grid.hidden = visibleCount === 0;

        noResults.hidden = visibleCount !== 0;

        resultsCount.textContent =
            'Showing ' + visibleCount +
            (visibleCount === 1 ? ' memory' : ' memories');

    }

    // Clear search and trip filters
    function clearFilters() {

        searchInput.value = '';
        tripFilter.value = 'all';

        filterMemories();

        searchInput.focus();
    }

    // Event listeners
    searchInput.addEventListener('input', filterMemories);

    tripFilter.addEventListener('change', filterMemories);

    sortSelect.addEventListener('change', filterMemories);

    clearButton.addEventListener('click', clearFilters);

    clearAltButton.addEventListener('click', clearFilters);

    // Initial display
    filterMemories();

});
</script>



</body>
</html>
