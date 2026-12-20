
<?php
require_once "../includes/auth_check.php";
require_once "../config/database.php";

$userName = $_SESSION['user_name'] ?? 'Explorer';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Travel Map | TripSphere</title>

    <link rel="stylesheet" href="map.css?v=5">
    <script src="map.js?v=5"></script>

    <!-- Leaflet Map CSS -->
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    />

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    />
</head>

<body>

<div class="map-page">

    <!-- TOP NAVIGATION -->
    <header class="map-header">
        <a href="../index.php" class="brand-logo">
            <span class="brand-icon">✦</span>
            <span>Trip<span class="brand-highlight">Sphere</span></span>
        </a>

        <nav class="map-nav">
            <a href="../dashboard/index.php">Dashboard</a>
            <a href="../trips/index.php">My Trips</a>
            <a href="../explore/index.php">Explore</a>
            <a href="index.php" class="active">My Travel Map</a>
            <a href="../journal/index.php">Journal</a>
        </nav>

        <div class="map-user">
            <span class="user-dot"></span>
            <?php echo htmlspecialchars($userName); ?>
        </div>
    </header>

    <!-- PAGE INTRO -->
    <section class="map-intro">
        <div>
            <span class="eyebrow">YOUR WORLD. YOUR JOURNEY.</span>
            <h1>My Travel <span>Map</span></h1>
            <p>
                Explore the places you've visited and discover where
                your next adventure will take you.
            </p>
        </div>

        <div class="map-intro-icon">🌍</div>
    </section>

    <!-- MAP STATISTICS -->
    <section class="map-stats">
        <div class="stat-card">
            <span class="stat-icon">📍</span>
            <div>
                <span class="stat-label">TOTAL DESTINATIONS</span>
                <h2 id="totalDestinations">0</h2>
            </div>
        </div>

        <div class="stat-card">
            <span class="stat-icon">✈️</span>
            <div>
                <span class="stat-label">PLANNED TRIPS</span>
                <h2 id="plannedTrips">0</h2>
            </div>
        </div>

        <div class="stat-card">
            <span class="stat-icon">✓</span>
            <div>
                <span class="stat-label">COMPLETED TRIPS</span>
                <h2 id="completedTrips">0</h2>
            </div>
        </div>
    </section>

    <!-- MAIN MAP AREA -->
    <section class="map-workspace">

        <div class="map-panel">

            <div class="map-panel-header">
                <div>
                    <span class="eyebrow">GLOBAL EXPLORATION</span>
                    <h2>Explore Your World</h2>
                </div>

                <div class="map-legend">
                    <span><i class="legend-dot planned"></i> Planned</span>
                    <span><i class="legend-dot completed"></i> Visited</span>
                </div>
            </div>

            <div id="travelMap"></div>
            <div class="map-footer">
                <span>🌐 Powered by OpenStreetMap</span>
                <span>Drag · Zoom · Explore</span>
            </div>

        </div>

      <!-- DESTINATION SIDEBAR -->
<aside class="destination-panel">

    <div class="destination-panel-heading">
        <div>
            <span class="eyebrow">YOUR ADVENTURES</span>
            <h2>Destinations</h2>
        </div>

        <span class="destination-count" id="destinationCount">0</span>
    </div>

    <!-- SEARCH -->
    <div class="destination-search">
        <span>⌕</span>
        <input
            type="text"
            id="destinationSearch"
            placeholder="Search destinations..."
        />
    </div>

    <!-- FILTERS -->
    <div class="destination-filters">
        <button class="filter-btn active" data-filter="all">All</button>
        <button class="filter-btn" data-filter="planned">Planned</button>
        <button class="filter-btn" data-filter="ongoing">Ongoing</button>
        <button class="filter-btn" data-filter="completed">Visited</button>
    </div>

    <!-- DESTINATION LIST -->
    <div id="destinationList" class="destination-list">
        <div class="map-empty-state">
            <span>🧭</span>
            <h3>Your map is ready!</h3>
            <p>Your trip destinations will appear here once we connect your travel data.</p>
        </div>
    </div>

</aside>

    </section>

    <footer class="map-page-footer">
        <span>TRIPSPHERE © <?php echo date('Y'); ?></span>
        <span>MAKE EVERY JOURNEY COUNT ✦</span>
    </footer>

</div>

<!-- Leaflet Map JavaScript -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script src="map.js?v=2"></script>

</body>
</html>
