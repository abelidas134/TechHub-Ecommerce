<?php
include 'config.php';

$token = $_GET['token'] ?? '';
$error = $_SESSION['reset_password_error'] ?? "";
$completedToken = $_SESSION['reset_password_completed_token'] ?? '';
$completed = $token !== '' && $completedToken !== '' && hash_equals((string) $completedToken, (string) $token);
$message = $completed
    ? "<div class='alert alert-success'>Password reset successful! <a href='login.php'>Login now</a></div>"
    : "";
unset($_SESSION['reset_password_error']);
$user = null;

if (!$completed) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE reset_token=?");
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    if (!$user) {
        http_response_code(410);
        exit("This password reset link is invalid or has expired. Request a new one.");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$completed) {
    $new     = $_POST['new'];
    $confirm = $_POST['confirm'];

    if ($new != $confirm) {
        $error = "<div class='alert alert-danger'>Passwords do not match.</div>";
        $_SESSION['reset_password_error'] = $error;
        header('Location: reset_password.php?token=' . rawurlencode($token));
        exit;
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $update = $pdo->prepare("UPDATE users SET password=?, reset_token=NULL WHERE id=?");
        $update->execute([$hash, $user['id']]);
        $_SESSION['reset_password_completed_token'] = $token;
        header('Location: reset_password.php?token=' . rawurlencode($token));
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password | TechHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../overclock(UI)/assets/css/theme.css" rel="stylesheet">
  <style>
    html,
    body {
      min-height: 100%;
    }

    body.reset-auth {
      min-height: 100vh;
      margin: 0;
      padding: 25px 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #f5f7ff;
      font-family: "Inter", "Segoe UI", Arial, sans-serif;
      background:
        radial-gradient(circle at 15% 15%, rgba(0, 210, 255, 0.13), transparent 32%),
        radial-gradient(circle at 85% 85%, rgba(119, 74, 255, 0.15), transparent 35%),
        linear-gradient(135deg, #080d19, #10182a 55%, #090d18) !important;
      background-color: #080d19 !important;
      overflow-x: hidden;
      position: relative;
      isolation: isolate;
    }

    body.reset-auth::before,
    body.reset-auth::after {
      content: "";
      position: fixed;
      width: 350px;
      height: 350px;
      border-radius: 50%;
      filter: blur(100px);
      opacity: 0.20;
      pointer-events: none;
      z-index: -1;
      animation: resetGlow 6s ease-in-out infinite alternate;
    }

    body.reset-auth::before {
      top: -120px;
      left: -100px;
      background: #00d9ff;
    }

    body.reset-auth::after {
      right: -120px;
      bottom: -120px;
      background: #7555ff;
      animation-delay: 2s;
    }

    @keyframes resetGlow {
      from {
        transform: translate(0, 0);
        opacity: 0.12;
      }
      to {
        transform: translate(25px, 25px);
        opacity: 0.25;
      }
    }

    .reset-brand-logo {
      display: block;
      width: 220px;
      max-width: 80%;
      height: auto;
      margin: 0 auto 24px;
    }

    .reset-back-link {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 180px;
      margin-top: 20px;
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

    .reset-back-link:hover {
      transform: translateY(-1px);
      border-color: transparent;
      background: linear-gradient(100deg, #00d5ff, #5485ff);
      color: #06111d;
    }
  </style>
</head>
<body class="reset-auth">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <img
          class="reset-brand-logo"
          src="../overclock(UI)/assets/brand_kit/overclock.solidtypeface-w.png"
          alt="Overclock">
        <div class="card-oc p-5">
          <div class="text-center mb-4">
            <h2 class="fw-bold">Reset Password</h2>
          </div>

          <?= $error ?>
          <?= $message ?>

          <?php if (!$message): ?>
          <form method="POST">
            <div class="mb-3">
              <label class="form-label">New Password</label>
              <input type="password" name="new" class="form-control" required>
            </div>
            <div class="mb-4">
              <label class="form-label">Confirm Password</label>
              <input type="password" name="confirm" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Reset Password</button>
          </form>
          <?php endif; ?>
          <div class="text-center">
            <a class="reset-back-link" href="forgot_password.php">
              ← Back to Forgot Password
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>