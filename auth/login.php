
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

    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($email === "" || $password === "") {
        $error = "Please enter your email and password.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {

        $stmt = $pdo->prepare(
            "SELECT id, full_name, email, password
             FROM users
             WHERE email = ?
             LIMIT 1"
        );

        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_email'] = $user['email'];

            header("Location: ../dashboard/index.php");
            exit;

        } else {
            $error = "Incorrect email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | TripSphere</title>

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

            <div class="eyebrow">WELCOME BACK, EXPLORER</div>

            <h1>Your next adventure<br><span>is waiting.</span></h1>

            <p>Sign in and continue planning your journeys, discovering destinations and collecting unforgettable memories.</p>

            <div class="auth-benefits">
                <div>✦ Continue your travel plans</div>
                <div>✦ Explore your saved destinations</div>
                <div>✦ Manage your travel expenses</div>
                <div>✦ Keep your memories together</div>
            </div>

        </div>

        <p class="auth-footer-text">
            Explore beyond ordinary. © <?php echo date('Y'); ?> TripSphere.
        </p>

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

                <div class="eyebrow">WELCOME BACK</div>

                <h2>Log in to TripSphere</h2>

                <p>Enter your account details to continue.</p>

            </div>


            <?php if ($error !== ""): ?>

                <div class="auth-alert">
                    <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                </div>

            <?php endif; ?>


            <form method="POST" action="">

                <div class="form-group">

                    <label>Email address</label>

                    <input
                        type="email"
                        name="email"
                        placeholder="you@example.com"
                        value="<?php echo htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>Password</label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >

                </div>

             <div class="forgot-password">
                   <a href="forgot_password.php">Forgot Password?</a>
             </div>

                <button type="submit" class="auth-submit">
                    Log In <span>↗</span>
                </button>

            </form>


            <p class="auth-switch">
                Don't have an account?
                <a href="register.php">Create account</a>
            </p>

        </div>

    </div>

</div>

</body>
</html>
