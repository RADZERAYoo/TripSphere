
<?php
date_default_timezone_set('Asia/Kolkata');
require_once "../config/database.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } else {

        $stmt = $pdo->prepare("
            SELECT id, email
            FROM users
            WHERE email = ?
            LIMIT 1
        ");

        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Always show the same response to avoid revealing
        // whether an email address has an account.
        $message = "If an account exists with that email, a password reset link will be sent.";

        if ($user) {

            require_once "../vendor/autoload.php";

            $mailConfig = require "../config/mail.php";

            // Remove previous reset tokens for this user.
            $deleteStmt = $pdo->prepare("
                DELETE FROM password_resets
                WHERE user_id = ?
            ");
            $deleteStmt->execute([$user["id"]]);

            // Generate a secure random token.
            $token = bin2hex(random_bytes(32));
            $tokenHash = hash("sha256", $token);

            // Token expires in 30 minutes.
            $expiresAt = date("Y-m-d H:i:s", time() + 1800);

            $insertStmt = $pdo->prepare("
                INSERT INTO password_resets
                (user_id, token_hash, expires_at)
                VALUES (?, ?, ?)
            ");

            $insertStmt->execute([
                $user["id"],
                $tokenHash,
                $expiresAt
            ]);

            // Build reset link.
            $resetLink =
                "http://localhost/tripsphere/auth/reset_password.php?token="
                . urlencode($token);

            try {

                $mail = new PHPMailer\PHPMailer\PHPMailer(true);

                $mail->isSMTP();
                $mail->Host = $mailConfig["host"];
                $mail->SMTPAuth = true;
                $mail->Username = $mailConfig["username"];
                $mail->Password = $mailConfig["password"];
                $mail->SMTPSecure = $mailConfig["encryption"];
                $mail->Port = $mailConfig["port"];

                $mail->setFrom(
                    $mailConfig["username"],
                    "TripSphere"
                );

                $mail->addAddress($user["email"]);

                $mail->isHTML(true);
                $mail->Subject = "Reset Your TripSphere Password";

                $mail->Body = "
                    <div style='font-family:Arial,sans-serif;
                                max-width:600px;margin:auto;
                                padding:30px;background:#080D1B;
                                color:#ffffff;border-radius:15px;'>

                        <h2 style='color:#20D9FF;'>
                            TripSphere Password Reset
                        </h2>

                        <p>We received a request to reset your password.</p>

                        <p>Click below to create a new password:</p>

                        <a href='" . htmlspecialchars($resetLink, ENT_QUOTES, "UTF-8") . "'
                           style='display:inline-block;padding:14px 24px;
                                  background:#20D9FF;color:#080D1B;
                                  text-decoration:none;border-radius:8px;
                                  font-weight:bold;'>
                            Reset Password
                        </a>

                        <p style='margin-top:25px;color:#aab6cc;'>
                            This link expires in 30 minutes.
                        </p>

                        <p style='color:#aab6cc;'>
                            If you didn't request this, you can ignore this email.
                        </p>

                    </div>
                ";

                $mail->AltBody =
                    "Reset your TripSphere password using this link: "
                    . $resetLink
                    . "\nThis link expires in 30 minutes.";

                $mail->send();

            } catch (Exception $e) {

                // Do not expose SMTP errors or reset tokens to users.
                error_log("Password reset email failed: " . $e->getMessage());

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

    <title>Forgot Password | TripSphere</title>

    <link rel="stylesheet" href="../assets/css/auth.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="auth-body">

<div class="auth-container">

    <!-- LEFT PANEL -->
    <section class="auth-left">

        <a href="../index.php" class="auth-brand">
            <span class="brand-icon">✦</span>
            <span>Trip<span>Sphere</span></span>
        </a>

        <div class="auth-intro">

            <span class="auth-tag">ACCOUNT RECOVERY</span>

            <h1>
                Your next adventure
                <span>awaits.</span>
            </h1>

            <p>
                Forgot your password? No worries.
                We'll help you get back to planning your
                next unforgettable journey.
            </p>

            <div class="auth-benefits">

                <div>✦ Secure password recovery</div>

                <div>✦ Private and protected account</div>

                <div>✦ Back to exploring in minutes</div>

            </div>

        </div>

        <p class="auth-footer-text">
            © 2026 TripSphere. Explore beyond boundaries.
        </p>

    </section>


    <!-- RIGHT PANEL -->
    <section class="auth-right">

        <div class="auth-form-wrapper">

            <a href="../index.php" class="mobile-logo">
                ✦ Trip<span>Sphere</span>
            </a>

            <div class="form-heading">

                <span class="auth-tag">WELCOME BACK, EXPLORER</span>

                <h2>Forgot Password?</h2>

                <p>
                    Enter your registered email and we'll send
                    you a secure password reset link.
                </p>

            </div>


            <?php if ($message): ?>

                <div class="auth-alert">
                    <?php echo htmlspecialchars($message); ?>
                </div>

            <?php endif; ?>


            <form method="POST">

                <div class="form-group">

                    <label>Email Address</label>

                    <input
                        type="email"
                        name="email"
                        placeholder="you@example.com"
                        required
                    >

                </div>

                <button type="submit" class="auth-submit">
                    Send Reset Link <span>↗</span>
                </button>

            </form>


            <div class="auth-switch">
                Remembered your password?
                <a href="login.php">Back to Login</a>
            </div>

        </div>

    </section>

</div>

</body>
</html>

