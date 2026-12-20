
<?php
require_once "../includes/auth_check.php";
require_once "../config/database.php";

$userName = $_SESSION['user_name'] ?? 'Explorer';
$userId = $_SESSION['user_id'];


// Get trip statistics
$stmt = $pdo->prepare("
    SELECT
        COUNT(*) AS total_trips,
        COALESCE(SUM(CASE WHEN status = 'planned' THEN 1 ELSE 0 END), 0) AS planned_trips,
        COALESCE(SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END), 0) AS completed_trips
    FROM trips
    WHERE user_id = ?
");

$stmt->execute([$userId]);
$stats = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$stats) {
    $stats = [
        'total_trips' => 0,
        'planned_trips' => 0,
        'completed_trips' => 0
    ];
}


// Get total expenses grouped by currency
$stmt = $pdo->prepare("
    SELECT
        e.currency,
        SUM(e.amount) AS total
    FROM expenses e
    INNER JOIN trips t ON e.trip_id = t.id
    WHERE t.user_id = ?
    GROUP BY e.currency
    ORDER BY e.currency
");

$stmt->execute([$userId]);
$expenseTotalsByCurrency = $stmt->fetchAll();

// Get total expenses
$stmt = $pdo->prepare("
    SELECT COALESCE(SUM(e.amount), 0)
    FROM expenses e
    INNER JOIN trips t ON e.trip_id = t.id
    WHERE t.user_id = ?
");
$stmt->execute([$userId]);
$totalExpenses = $stmt->fetchColumn();

// Get recent trips
$stmt = $pdo->prepare("
    SELECT
        t.id,
        t.trip_name,
        t.budget,
        t.currency,
        t.status,
        d.name AS destination_name,
        d.country,
        d.image_url
    FROM trips t
    LEFT JOIN destinations d ON t.destination_id = d.id
    WHERE t.user_id = ?
    ORDER BY t.id DESC
    LIMIT 5
");
$stmt->execute([$userId]);
$trips = $stmt->fetchAll();

// Get expense categories for chart
$stmt = $pdo->prepare("
    SELECT e.category, SUM(e.amount) AS total
    FROM expenses e
    INNER JOIN trips t ON e.trip_id = t.id
    WHERE t.user_id = ?
    GROUP BY e.category
    ORDER BY total DESC
");
$stmt->execute([$userId]);
$expenseData = $stmt->fetchAll();

// Get featured destinations
$stmt = $pdo->query("
    SELECT id, name, country, image_url, estimated_budget
    FROM destinations
    WHERE featured = 1
    ORDER BY id DESC
    LIMIT 3
");
$destinations = $stmt->fetchAll();


function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$currencySymbols = [
    'INR' => '₹',
    'USD' => '$',
    'EUR' => '€',
    'GBP' => '£',
    'JPY' => '¥',
    'CNY' => '¥',
    'AUD' => 'A$',
    'CAD' => 'C$',
    'SGD' => 'S$',
    'AED' => 'د.إ',
    'CHF' => 'CHF',
    'NZD' => 'NZ$'
];

function money($amount, $currency = 'INR') {
    global $currencySymbols;

    $symbol = $currencySymbols[$currency] ?? $currency;

    return e($symbol) . number_format((float)$amount, 2);
}


$tripLabels = ['Planned', 'Completed'];
$tripValues = [
    (int)$stats['planned_trips'],
    (int)$stats['completed_trips']
];

$expenseLabels = array_column($expenseData, 'category');
$expenseValues = array_map('floatval', array_column($expenseData, 'total'));

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | TripSphere</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/dashboard.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

<div class="dashboard-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <a href="../index.php" class="brand">
            <span class="brand-icon">✦</span>
            Trip<span>Sphere</span>
        </a>

        <div class="sidebar-label">MENU</div>

        <nav class="sidebar-nav">
            <a href="index.php" class="nav-item active">
                <span>⌂</span> Overview
            </a>

            <a href="../trips/index.php" class="nav-item">
                <span>✈</span> My Trips
            </a>

            <a href="../explore/index.php" class="nav-item">
                <span>◎</span> Explore
            </a>

            <a href="../budget/index.php" class="nav-item">
                <span>◈</span> Budget Tracker
            </a>

            <a href="../journal/index.php" class="nav-item">
                <span>▤</span> Travel Journal
            </a>

             <a href="../map/index.php" class="nav-item">
                   <span>🌐</span>
                        My Travel Map
             </a>

        </nav>

        <div class="sidebar-bottom">
            <div class="sidebar-profile">
                <div class="avatar">
                    <?php echo strtoupper(substr($userName, 0, 1)); ?>
                </div>

                <div class="profile-info">
                    <strong><?php echo e($userName); ?></strong>
                    <span>Explorer account</span>
                </div>
            </div>

            <a href="../auth/logout.php" class="logout-link">
                ↗ Logout
            </a>
        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="topbar">
            <div>
                <div class="breadcrumb">TRAVEL SPACE / OVERVIEW</div>
                <h2>Dashboard</h2>
            </div>

            <div class="topbar-right">
                <div class="online-indicator"></div>
                <span>You're ready to explore</span>
            </div>
        </header>


        <!-- WELCOME HERO -->
        <section class="welcome-banner">

            <div class="welcome-content">
                <div class="welcome-tag">✦ YOUR NEXT CHAPTER STARTS HERE</div>

                <h1>
                    Hey, <?php echo e($userName); ?>!
                    <br>
                    <span>Where to next?</span>
                </h1>

                <p>
                    Your adventures are waiting. Plan new journeys,
                    discover incredible destinations and make memories.
                </p>

                <a href="../explore/index.php" class="primary-button">
                    Explore destinations <span>↗</span>
                </a>
            </div>

            <div class="welcome-art">
               <div class="earth-glow"></div>
                 <div id="earth-scene"></div>

                 <div class="earth-label earth-label-one">
                  <span class="label-dot"></span>
               GLOBAL EXPLORATION
              </div>

                 <div class="earth-label earth-label-two">
                   <span>✦</span> DISCOVER THE UNKNOWN
              </div>

              <div class="earth-coordinate">
                      28° 36'  N<br>
                         77° 12'  E
              </div>
           </div>

        </section>


        <!-- STATISTICS -->
        <section class="stats-grid">

            <div class="stat-card">
    <div class="stat-top">
        <span>Planned Budgets</span>
        <div class="stat-icon orange">◈</div>
    </div>

    <div class="multi-currency-budget">
        <?php
        $budgetStmt = $pdo->prepare("
            SELECT currency, SUM(budget) AS total
            FROM trips
            WHERE user_id = ?
            GROUP BY currency
            ORDER BY currency
        ");

        $budgetStmt->execute([$userId]);
        $budgetTotals = $budgetStmt->fetchAll();
        ?>

        <?php if (count($budgetTotals) > 0): ?>

            <?php foreach ($budgetTotals as $budget): ?>
                <div class="currency-budget-row">
                    <strong>
                        <?php echo money($budget['total'], $budget['currency']); ?>
                    </strong>
                    <span><?php echo e($budget['currency']); ?></span>
                </div>
            <?php endforeach; ?>

        <?php else: ?>
            <strong>0.00</strong>
        <?php endif; ?>
    </div>

    <p>Separated by currency</p>
</div>

            <div class="stat-card">
                <div class="stat-top">
                    <span>Planned Trips</span>
                    <div class="stat-icon purple">◷</div>
                </div>
                <h2><?php echo (int)$stats['planned_trips']; ?></h2>
                <p>Adventures ahead</p>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span>Completed Trips</span>
                    <div class="stat-icon green">✓</div>
                </div>
                <h2><?php echo (int)$stats['completed_trips']; ?></h2>
                <p>Memories collected</p>
            </div>

            <div class="stat-card">
    <div class="stat-top">
        <span>Total Budget</span>
        <div class="stat-icon orange">◈</div>
    </div>

    <div class="multi-currency-budget">
        <?php
        $budgetStmt = $pdo->prepare("
            SELECT currency, SUM(budget) AS total
            FROM trips
            WHERE user_id = ?
            GROUP BY currency
            ORDER BY currency
        ");

        $budgetStmt->execute([$userId]);
        $budgetTotals = $budgetStmt->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <?php if (!empty($budgetTotals)): ?>

            <?php foreach ($budgetTotals as $budget): ?>
                <div class="currency-budget-row">
                    <strong>
                        <?php echo money($budget['total'], $budget['currency']); ?>
                    </strong>

                    <span>
                        <?php echo e($budget['currency']); ?>
                    </span>
                </div>
            <?php endforeach; ?>

        <?php else: ?>
            <strong>0.00</strong>
        <?php endif; ?>
    </div>

    <p>Separated by currency</p>
</div>

        </section>


        <!-- ANALYTICS -->
        <section class="analytics-grid">

            <div class="panel chart-panel">
                <div class="panel-heading">
                    <div>
                        <h3>Travel Overview</h3>
                        <p>Your planned vs completed adventures</p>
                    </div>
                    <span class="panel-symbol">◉</span>
                </div>

                <div class="chart-container">
                    <canvas id="tripChart"></canvas>
                </div>
            </div>


            <div class="panel chart-panel">
                <div class="panel-heading">
                    <div>
                        <h3>Expense Breakdown</h3>
                        <p>Your spending by category</p>
                    </div>
                    <span class="panel-symbol">◈</span>
                </div>

                <div class="chart-container">
                    <canvas id="expenseChart"></canvas>
                </div>

                <div class="expense-total">
    <span>Total recorded expenses</span>

    <div class="multi-currency-expenses">
        <?php if (count($expenseTotalsByCurrency) > 0): ?>

            <?php foreach ($expenseTotalsByCurrency as $expenseTotal): ?>
                <strong>
                    <?php
                    echo money(
                        $expenseTotal['total'],
                        $expenseTotal['currency']
                    );
                    ?>
                    <small><?php echo e($expenseTotal['currency']); ?></small>
                </strong>
            <?php endforeach; ?>

        <?php else: ?>
            <strong>0.00</strong>
        <?php endif; ?>
    </div>
</div>
            </div>

        </section>


        <!-- RECENT TRIPS -->
        <section class="panel trips-panel">

            <div class="panel-heading">
                <div>
                    <h3>Your Recent Trips</h3>
                    <p>Keep track of your travel plans</p>
                </div>

                <a href="../trips/index.php" class="view-link">
                    View all ↗
                </a>
            </div>

            <?php if (count($trips) > 0): ?>

                <div class="trip-list">

                    <?php foreach ($trips as $trip): ?>

                        <div class="trip-row">

                            <div class="trip-image">
                                <?php if (!empty($trip['image_url'])): ?>
                                    <img src="<?php echo e($trip['image_url']); ?>" alt="<?php echo e($trip['destination_name'] ?: $trip['trip_name']); ?>">
                                <?php else: ?>
                                    <span>🌍</span>
                                <?php endif; ?>
                            </div>

                            <div class="trip-details">
                                <strong><?php echo e($trip['trip_name']); ?></strong>
                                <span>
                                    <?php echo e($trip['destination_name'] ?: 'Destination not selected'); ?>
                                    <?php if (!empty($trip['country'])): ?>
                                        · <?php echo e($trip['country']); ?>
                                    <?php endif; ?>
                                </span>
                            </div>

                            <div class="trip-budget">
                                <?php echo money($trip['budget'], $trip['currency']); ?>
                            </div>

                            <span class="status-badge <?php echo e(strtolower($trip['status'])); ?>">
                                <?php echo e(ucfirst($trip['status'])); ?>
                            </span>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="empty-state">
                    <div class="empty-icon">✈</div>
                    <h3>Your next adventure starts here</h3>
                    <p>You haven't created any trips yet. Explore destinations and start planning!</p>
                    <a href="../explore/index.php" class="primary-button">
                        Discover destinations ↗
                    </a>
                </div>

            <?php endif; ?>

        </section>


        <!-- DESTINATIONS -->
        <section class="destination-section">

            <div class="panel-heading">
                <div>
                    <h3>Explore Somewhere New</h3>
                    <p>Handpicked places for your next adventure</p>
                </div>

                <a href="../explore/index.php" class="view-link">
                    Explore all ↗
                </a>
            </div>

            <div class="destination-grid">

                <?php foreach ($destinations as $destination): ?>

                    <div class="destination-card">

                        <?php if (!empty($destination['image_url'])): ?>
                            <img src="<?php echo e($destination['image_url']); ?>" alt="<?php echo e($destination['name']); ?>">
                        <?php else: ?>
                            <div class="destination-placeholder">🌍</div>
                        <?php endif; ?>

                        <div class="destination-overlay">
                            <span><?php echo e($destination['country']); ?></span>
                            <h3><?php echo e($destination['name']); ?></h3>
                            <p>Estimated budget: <?php echo money($destination['estimated_budget'], 'INR'); ?></p>
                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>


        <footer class="dashboard-footer">
            © <?php echo date('Y'); ?> TripSphere. Explore beyond ordinary.
        </footer>

    </main>

</div>


<script>
const tripLabels = <?php echo json_encode($tripLabels); ?>;
const tripValues = <?php echo json_encode($tripValues); ?>;

const expenseLabels = <?php echo json_encode($expenseLabels); ?>;
const expenseValues = <?php echo json_encode($expenseValues); ?>;

Chart.defaults.color = '#929bb5';
Chart.defaults.font.family = 'DM Sans';

new Chart(document.getElementById('tripChart'), {
    type: 'bar',
    data: {
        labels: tripLabels,
        datasets: [{
            label: 'Trips',
            data: tripValues,
            backgroundColor: ['#20d9ff', '#895bff'],
            borderRadius: 9,
            barThickness: 42
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            x: {
                grid: { display: false },
                border: { display: false }
            },
            y: {
                beginAtZero: true,
                ticks: { precision: 0 },
                grid: { color: 'rgba(255,255,255,0.06)' },
                border: { display: false }
            }
        }
    }
});

new Chart(document.getElementById('expenseChart'), {
    type: 'doughnut',
    data: {
        labels: expenseLabels.length ? expenseLabels : ['No expenses yet'],
        datasets: [{
            data: expenseValues.length ? expenseValues : [1],
            backgroundColor: expenseValues.length
                ? ['#20d9ff', '#895bff', '#42f5c5', '#ffb86b', '#ff6b9d', '#6b8cff']
                : ['#263149'],
            borderWidth: 0,
            hoverOffset: 7
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '72%',
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    usePointStyle: true,
                    padding: 18
                }
            }
        }
    }
});
</script>

<script type="module">
import * as THREE from 'https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.js';

const container = document.getElementById('earth-scene');

if (container) {
    const scene = new THREE.Scene();

    const camera = new THREE.PerspectiveCamera(
        38,
        container.clientWidth / container.clientHeight,
        0.1,
        100
    );

    camera.position.z = 5.2;

    const renderer = new THREE.WebGLRenderer({
        alpha: true,
        antialias: true
    });

    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.setSize(container.clientWidth, container.clientHeight);
    container.appendChild(renderer.domElement);

    // Main globe group
    const earthGroup = new THREE.Group();
    scene.add(earthGroup);

    // Earth surface
    const earthGeometry = new THREE.SphereGeometry(1.35, 64, 64);

    const earthMaterial = new THREE.MeshPhongMaterial({
        color: 0x123e65,
        emissive: 0x06304b,
        emissiveIntensity: 0.8,
        shininess: 80,
        transparent: true,
        opacity: 0.86
    });

    const earth = new THREE.Mesh(earthGeometry, earthMaterial);
    earthGroup.add(earth);

    // Holographic wireframe
    const wireGeometry = new THREE.SphereGeometry(1.365, 32, 24);

    const wireMaterial = new THREE.MeshBasicMaterial({
        color: 0x20d9ff,
        wireframe: true,
        transparent: true,
        opacity: 0.22
    });

    earthGroup.add(
        new THREE.Mesh(wireGeometry, wireMaterial)
    );

    // Atmospheric outer glow
    const glow = new THREE.Mesh(
        new THREE.SphereGeometry(1.43, 48, 48),
        new THREE.MeshBasicMaterial({
            color: 0x20aaff,
            transparent: true,
            opacity: 0.055,
            side: THREE.BackSide
        })
    );

    earthGroup.add(glow);

    // Latitude and longitude rings
    const ringMaterial = new THREE.MeshBasicMaterial({
        color: 0x20d9ff,
        transparent: true,
        opacity: 0.34
    });

    for (let i = 0; i < 5; i++) {
        const ring = new THREE.Mesh(
            new THREE.TorusGeometry(
                1.37,
                0.004,
                6,
                120
            ),
            ringMaterial
        );

        ring.rotation.x = Math.PI / 2 + (i * 0.16);
        ring.scale.y = 0.32 + i * 0.14;
        earthGroup.add(ring);
    }

    // Orbital rings outside Earth
    const orbitMaterial = new THREE.MeshBasicMaterial({
        color: 0x895bff,
        transparent: true,
        opacity: 0.7
    });

    const orbitOne = new THREE.Mesh(
        new THREE.TorusGeometry(1.8, 0.008, 8, 160),
        orbitMaterial
    );

    orbitOne.rotation.set(1.1, 0.35, 0.2);
    earthGroup.add(orbitOne);

    const orbitTwo = new THREE.Mesh(
        new THREE.TorusGeometry(1.95, 0.004, 8, 160),
        new THREE.MeshBasicMaterial({
            color: 0x20d9ff,
            transparent: true,
            opacity: 0.48
        })
    );

    orbitTwo.rotation.set(0.4, 1.1, 0.7);
    earthGroup.add(orbitTwo);

    // Floating destination markers
    function addMarker(latitude, longitude, color) {
        const lat = latitude * Math.PI / 180;
        const lon = longitude * Math.PI / 180;

        const radius = 1.38;

        const marker = new THREE.Mesh(
            new THREE.SphereGeometry(0.045, 16, 16),
            new THREE.MeshBasicMaterial({ color: color })
        );

        marker.position.set(
            -radius * Math.cos(lat) * Math.cos(lon),
            radius * Math.sin(lat),
            radius * Math.cos(lat) * Math.sin(lon)
        );

        earthGroup.add(marker);

        const halo = new THREE.Mesh(
            new THREE.SphereGeometry(0.085, 16, 16),
            new THREE.MeshBasicMaterial({
                color: color,
                transparent: true,
                opacity: 0.18
            })
        );

        halo.position.copy(marker.position);
        earthGroup.add(halo);
    }

    addMarker(28.6, 77.2, 0x42f5c5);
    addMarker(35.6, 139.7, 0x20d9ff);
    addMarker(-8.4, 115.2, 0x895bff);
    addMarker(46.5, 7.9, 0xffc875);

    // Star particles
    const starPositions = [];

    for (let i = 0; i < 450; i++) {
        starPositions.push(
            (Math.random() - 0.5) * 12,
            (Math.random() - 0.5) * 8,
            (Math.random() - 0.5) * 5 - 1
        );
    }

    const starGeometry = new THREE.BufferGeometry();

    starGeometry.setAttribute(
        'position',
        new THREE.Float32BufferAttribute(starPositions, 3)
    );

    const stars = new THREE.Points(
        starGeometry,
        new THREE.PointsMaterial({
            color: 0x8ddfff,
            size: 0.018,
            transparent: true,
            opacity: 0.75
        })
    );

    scene.add(stars);

    // Lighting
    scene.add(
        new THREE.AmbientLight(0x6daaff, 1.5)
    );

    const mainLight = new THREE.PointLight(0x20d9ff, 5);
    mainLight.position.set(3, 2, 4);
    scene.add(mainLight);

    const violetLight = new THREE.PointLight(0x895bff, 3);
    violetLight.position.set(-3, -2, 2);
    scene.add(violetLight);

    // Animation
    let animationFrame;

    function animate() {
        animationFrame = requestAnimationFrame(animate);

        earthGroup.rotation.y += 0.0025;
        earthGroup.rotation.x = Math.sin(Date.now() * 0.0002) * 0.06;

        orbitOne.rotation.z += 0.001;
        orbitTwo.rotation.z -= 0.0015;

        stars.rotation.y += 0.00015;

        renderer.render(scene, camera);
    }

    animate();

    // Responsive canvas
    const resizeObserver = new ResizeObserver(() => {
        const width = container.clientWidth;
        const height = container.clientHeight;

        if (!width || !height) return;

        camera.aspect = width / height;
        camera.updateProjectionMatrix();

        renderer.setSize(width, height);
    });

    resizeObserver.observe(container);
}
</script>

</body>
</html>
