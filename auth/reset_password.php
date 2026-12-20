
<?php
date_default_timezone_set('Asia/Kolkata');
require_once "../config/database.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$message = "";
$messageType = "error";
$token = trim($_GET['token'] ?? $_POST['token'] ?? '');

$validToken = false;
$reset = null;

// Validate token format
if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
    $message = "Invalid or missing reset link.";
} else {
    $tokenHash = hash('sha256', $token);

    $stmt = $pdo->prepare("
        SELECT id, user_id
        FROM password_resets
        WHERE token_hash = ?
        AND expires_at > NOW()
        LIMIT 1
    ");

    $stmt->execute([$tokenHash]);
    $reset = $stmt->fetch();

    if ($reset) {
        $validToken = true;
    } else {
        $message = "This password reset link is invalid or has expired. Please request a new one.";
    }
}

// Generate CSRF token
if (empty($_SESSION['reset_csrf'])) {
    $_SESSION['reset_csrf'] = bin2hex(random_bytes(32));
}

// Process password reset
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $validToken) {

    if (
        empty($_POST['csrf_token']) ||
        !hash_equals($_SESSION['reset_csrf'], $_POST['csrf_token'])
    ) {
        $message = "Invalid request. Please refresh the page and try again.";
    } else {

        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (strlen($password) < 8) {
            $message = "Your password must contain at least 8 characters.";
        } elseif ($password !== $confirmPassword) {
            $message = "Your passwords do not match.";
        } else {

            try {
                $pdo->beginTransaction();

                // Update password
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                $updateStmt = $pdo->prepare("
                    UPDATE users
                    SET password = ?
                    WHERE id = ?
                ");

                $updateStmt->execute([
                    $hashedPassword,
                    $reset['user_id']
                ]);

                // Delete all reset tokens for this user
                $deleteStmt = $pdo->prepare("
                    DELETE FROM password_resets
                    WHERE user_id = ?
                ");

                $deleteStmt->execute([$reset['user_id']]);

                $pdo->commit();

                unset($_SESSION['reset_csrf']);

                header("Location: login.php?reset=success");
                exit;

            } catch (Exception $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                error_log("Password reset error: " . $e->getMessage());

                $message = "Something went wrong. Please try again.";
            }
        }
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reset Password | TripSphere</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/auth.css">
</head>

<body class="auth-body">

<div class="auth-container">

    <!-- LEFT SIDE -->
    <div class="auth-left">

        <a href="../index.php" class="auth-brand">
            <span class="brand-icon">✦</span>
            <span>TripSphere</span>
        </a>

        <div class="auth-intro">

            <span class="auth-tag">ACCOUNT SECURITY</span>

            <h1>
                A fresh start.
                <span>A stronger journey.</span>
            </h1>

            <p>
                Your next adventure is waiting.
                Secure your account and continue exploring
                the world with TripSphere.
            </p>

            <div class="auth-benefits">
                <div>✦ Create a strong new password</div>
                <div>✦ Keep your travel memories secure</div>
                <div>✦ Continue planning your adventures</div>
            </div>

        </div>

        <div class="auth-left-footer">
            YOUR JOURNEY. YOUR WORLD. YOUR TRIPSPHERE.
        </div>

    </div>


    <!-- RIGHT SIDE -->
    <div class="auth-right">

        <div class="auth-form-wrapper">

            <a href="../index.php" class="mobile-logo">
                ✦ TripSphere
            </a>

            <div class="form-heading">

                <span class="auth-tag">ACCOUNT SECURITY</span>

                <h2>Reset Your Password</h2>

                <p>
                    Create a new password for your TripSphere account.
                </p>

            </div>


            <?php if (!empty($message)): ?>

                <div class="auth-alert">
                    <?php echo htmlspecialchars($message); ?>
                </div>

            <?php endif; ?>


            <?php if ($validToken): ?>

                <form method="POST">

                    <input
                        type="hidden"
                        name="token"
                        value="<?php echo htmlspecialchars($token); ?>"
                    >

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?php echo htmlspecialchars($_SESSION['reset_csrf']); ?>"
                    >

                    <div class="form-group">

                        <label>New Password</label>

                        <input
                            type="password"
                            name="password"
                            placeholder="Enter your new password"
                            minlength="8"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>Confirm New Password</label>

                        <input
                            type="password"
                            name="confirm_password"
                            placeholder="Confirm your new password"
                            minlength="8"
                            required
                        >

                    </div>


                    <button type="submit" class="auth-submit">
                        Update Password <span>↗</span>
                    </button>

                </form>

            <?php else: ?>

                <a href="forgot_password.php" class="auth-submit">
                    Request a New Reset Link <span>↗</span>
                </a>

            <?php endif; ?>


            <div class="auth-switch">
                <a href="login.php">← Back to Login</a>
            </div>

        </div>

    </div>

</div>

</body>
</html>

