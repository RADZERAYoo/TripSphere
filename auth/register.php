
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

require_once "../config/database.php";

if (isset($_SESSION['user_id'])) {
    header("Location: ../dashboard/index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST['full_name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($full_name === "" || $email === "" || $password === "" || $confirm_password === "") {
        $error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 8) {
        $error = "Password must contain at least 8 characters.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {

        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetch()) {
            $error = "This email is already registered.";
        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $insert = $pdo->prepare(
                "INSERT INTO users (full_name, email, password)
                 VALUES (?, ?, ?)"
            );

            $insert->execute([
                $full_name,
                $email,
                $hashed_password
            ]);

            session_regenerate_id(true);

            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['user_name'] = $full_name;
            $_SESSION['user_email'] = $email;

            header("Location: ../dashboard/index.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Account | TripSphere</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>

<body class="auth-body">

<div class="auth-container">

    <div class="auth-left">

        <a href="../index.php" class="logo">
            <span class="logo-icon">✦</span>
            Trip<span>Sphere</span>
        </a>

        <div class="auth-intro">
            <div class="eyebrow">JOIN THE ADVENTURE</div>

            <h1>Your next journey<br><span>starts here.</span></h1>

            <p>Create your account and start exploring extraordinary destinations around the world.</p>

            <div class="auth-benefits">
                <div>✦ Plan and organize your trips</div>
                <div>✦ Discover amazing destinations</div>
                <div>✦ Track your travel budget</div>
                <div>✦ Save your favourite memories</div>
            </div>
        </div>

        <p class="auth-footer-text">Explore beyond ordinary. © <?php echo date('Y'); ?> TripSphere.</p>

    </div>


    <div class="auth-right">

        <div class="auth-form-wrapper">

            <div class="mobile-logo">
                <a href="../index.php" class="logo">
                    <span class="logo-icon">✦</span>
                    Trip<span>Sphere</span>
                </a>
            </div>

            <div class="form-heading">
                <div class="eyebrow">CREATE YOUR ACCOUNT</div>
                <h2>Join TripSphere</h2>
                <p>Start planning your next adventure today.</p>
            </div>

            <?php if ($error !== ""): ?>
                <div class="auth-alert">
                    <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">

                <div class="form-group">
                    <label>Full name</label>
                    <input
                        type="text"
                        name="full_name"
                        placeholder="Enter your full name"
                        value="<?php echo htmlspecialchars($_POST['full_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Email address</label>
                    <input
                        type="email"
                        name="email"
                        placeholder="you@example.com"
                        value="<?php echo htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                        maxlength="150"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Minimum 8 characters"
                        minlength="8"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Confirm password</label>
                    <input
                        type="password"
                        name="confirm_password"
                        placeholder="Enter password again"
                        minlength="8"
                        required
                    >
                </div>

                <button type="submit" class="auth-submit">
                    Create Account <span>↗</span>
                </button>

            </form>

            <p class="auth-switch">
                Already have an account?
                <a href="login.php">Log in</a>
            </p>

        </div>

    </div>

</div>

</body>
</html>
