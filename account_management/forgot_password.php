<?php
include 'config.php';
$isAdmin = ($_GET['type'] ?? '') === 'admin';
$loginUrl = $isAdmin ? 'admin-login.php' : 'login.php';
$message = $_SESSION['forgot_password_message'] ?? '';
unset($_SESSION['forgot_password_message']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        $token = md5(rand());

        $update = $pdo->prepare("UPDATE users SET reset_token=? WHERE id=?");
        $update->execute([$token, $user['id']]);

        $message = "<div class='alert alert-success'>Reset link: <a href='reset_password.php?token=$token'>Click here to reset password</a></div>";
    } else {
        $message = "<div class='alert alert-danger'>Email not found.</div>";
    }

    $_SESSION['forgot_password_message'] = $message;
    header('Location: forgot_password.php' . ($isAdmin ? '?type=admin' : ''));
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Forgot Password | TechHub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../overclock(UI)/assets/css/theme.css" rel="stylesheet">

   
  <style>


html,
body {
    min-height: 100%;
}

body.oc-auth {
    min-height: 100vh !important;
    margin: 0;
    padding: 25px 16px;
    display: flex;
    align-items: center;
    justify-content: center;

    font-family: "Inter", "Segoe UI", Arial, sans-serif;
    color: #f5f7ff;

    background:
        radial-gradient(circle at 15% 15%, rgba(0, 210, 255, 0.13), transparent 32%),
        radial-gradient(circle at 85% 85%, rgba(119, 74, 255, 0.15), transparent 35%),
        linear-gradient(135deg, #080d19, #10182a 55%, #090d18) !important;

    background-color: #080d19 !important;
    overflow-x: hidden;
    position: relative;
    isolation: isolate;
}


body.oc-auth::before,
body.oc-auth::after {
    content: "";
    position: fixed;
    width: 350px;
    height: 350px;
    border-radius: 50%;
    filter: blur(100px);
    opacity: 0.20;
    pointer-events: none;
    z-index: -1;
    animation: forgotGlow 6s ease-in-out infinite alternate;
}

body.oc-auth::before {
    top: -120px;
    left: -100px;
    background: #00d9ff;
}

body.oc-auth::after {
    right: -120px;
    bottom: -120px;
    background: #7555ff;
    animation-delay: 2s;
}

@keyframes forgotGlow {
    from {
        transform: translate(0, 0);
        opacity: 0.12;
    }
    to {
        transform: translate(25px, 25px);
        opacity: 0.25;
    }
}


.forgot-password-content {
    position: relative;
    z-index: 2;
    display: flex;
    width: min(440px, 100%);
    flex-direction: column;
    align-items: center;
    gap: 24px;
}

.forgot-brand-logo {
    display: block;
    width: 220px;
    max-width: 80%;
    height: auto;
}

.oc-auth .forgot-password-card {
    position: relative;
    z-index: 2;

    width: min(440px, 100%);
    margin: auto;
    padding: 38px;

    border: 1px solid rgba(255, 255, 255, 0.10);
    border-radius: 22px;

    background: rgba(15, 23, 42, 0.88);

    box-shadow:
        0 25px 80px rgba(0, 0, 0, 0.45),
        0 0 35px rgba(0, 195, 255, 0.07);

    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);

    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.oc-auth .forgot-password-card:hover {
    transform: translateY(-4px);
    box-shadow:
        0 30px 90px rgba(0, 0, 0, 0.5),
        0 0 40px rgba(0, 195, 255, 0.13);
}


.oc-auth .forgot-password-card {
    opacity: 0;
}

.oc-auth.auth-ready .forgot-password-card {
    animation: forgotCardEnter 0.75s cubic-bezier(.2,.8,.2,1) forwards;
}

@keyframes forgotCardEnter {
    from {
        opacity: 0;
        transform: translateY(30px) scale(0.97);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}


.forgot-password-card h2 {
    color: #ffffff;
    font-size: 27px;
    font-weight: 700;
    letter-spacing: -0.5px;
}

.forgot-password-card p {
    color: #aab6ca;
    font-size: 14px;
    line-height: 1.6;
}


.forgot-password-card .form-group {
    margin-top: 28px;
    margin-bottom: 22px;
}

.forgot-password-card label {
    display: block;
    margin-bottom: 9px;
    color: #cbd5e1;
    font-size: 13px;
    font-weight: 600;
}


.forgot-password-card input[type="email"] {
    display: block;
    width: 100%;
    min-height: 49px;
    box-sizing: border-box;
    padding: 13px 15px;

    color: #ffffff !important;
    background: #0b1324 !important;

    border: 1px solid #263650;
    border-radius: 11px;
    outline: none;

    font-size: 14px;
    transition: all 0.25s ease;
}

.forgot-password-card input[type="email"]::placeholder {
    color: #718096;
}

.forgot-password-card input[type="email"]:focus {
    border-color: #00cfff;
    box-shadow: 0 0 0 3px rgba(0, 207, 255, 0.12);
}


.forgot-password-card button[type="submit"] {
    width: 100%;
    min-height: 49px;
    padding: 13px 18px;

    color: #06111d;
    background: linear-gradient(100deg, #00d5ff, #5485ff);

    border: none;
    border-radius: 11px;

    font-size: 14px;
    font-weight: 800;
    letter-spacing: 0.4px;

    cursor: pointer;
    transition: all 0.25s ease;
}

.forgot-password-card button[type="submit"]:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 195, 255, 0.25);
}

.forgot-password-card button[type="submit"]:disabled {
    opacity: 0.7;
    cursor: wait;
}


.forgot-password-card .back-login {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 160px;
    margin-top: 25px;
    padding: 10px 18px;

    border: 1px solid rgba(0, 213, 255, 0.55);
    border-radius: 11px;
    background: rgba(0, 213, 255, 0.08);
    color: #e4faff;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.25s ease;
}

.forgot-password-card .back-login:hover {
    transform: translateY(-1px);
    border-color: transparent;
    background: linear-gradient(100deg, #00d5ff, #5485ff);
    color: #06111d;
}


.forgot-password-card .alert {
    margin-top: 20px;
    border-radius: 10px;
    font-size: 13px;
    overflow-wrap: anywhere;
}


.forgot-password-card .auth-spinner {
    display: inline-block;
    width: 13px;
    height: 13px;
    margin-right: 8px;
    vertical-align: -2px;

    border: 2px solid rgba(6, 17, 29, 0.3);
    border-top-color: #06111d;
    border-radius: 50%;

    animation: authSpin 0.7s linear infinite;
}


@media (max-width: 600px) {
    body.oc-auth {
        padding: 20px 12px;
    }

    .oc-auth .forgot-password-card {
        padding: 28px 22px;
        border-radius: 18px;
    }

    .forgot-password-card h2 {
        font-size: 25px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .oc-auth::before,
    .oc-auth::after,
    .oc-auth .forgot-password-card {
        animation: none !important;
        opacity: 1;
    }
}
</style>
</head>

<body class="oc-auth">

    <div class="forgot-password-content">

        <img
            class="forgot-brand-logo"
            src="../overclock(UI)/assets/brand_kit/overclock.solidtypeface-w.png"
            alt="Overclock"
        >

        <div class="forgot-password-card">

            <div class="text-center mb-4">
                <h2>Forgot Password?</h2>
                <p>Enter your registered email address to reset your password.</p>
            </div>

            <?= $message ?>

            <form method="POST" data-loading-text="Sending Reset Link...">

                <div class="form-group">
                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email address"
                        required
                    >
                </div>

                <button type="submit">
                    Send Reset Link
                </button>

            </form>

            <div class="text-center">
                <a href="<?= $loginUrl ?>" class="back-login">
                    ← Back to Login
                </a>
            </div>

        </div>
    </div>

    <script src="forgot.js"></script>

</body>
</html>
