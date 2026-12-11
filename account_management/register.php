<?php
include 'config.php';
$error = $_SESSION['register_error'] ?? "";
$old = $_SESSION['register_old'] ?? [];
if (!is_array($old)) {
    $old = [];
}
unset($_SESSION['register_error'], $_SESSION['register_old']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'];
    $email    = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if (empty($fullname) || empty($email) || empty($username) || empty($password)) {
        $error = "Please fill in all fields.";
    } elseif ($password != $confirm) {
        $error = "Passwords do not match.";
    } else {
        $check = $pdo->prepare("SELECT * FROM users WHERE email=? OR username=?");
        $check->execute([$email, $username]);

        if ($check->rowCount() > 0) {
            $error = "Email or username already taken.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare("INSERT INTO users (fullname, email, username, password, role) VALUES (?,?,?,?, 'customer')");
            $insert->execute([$fullname, $email, $username, $hash]);
            header("Location: login.php");
            exit;
        }
    }

    if ($error !== "") {
        $_SESSION['register_error'] = $error;
        $_SESSION['register_old'] = [
            'fullname' => $fullname,
            'email' => $email,
            'username' => $username
        ];
        header("Location: register.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Account | TechHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../overclock(UI)/assets/css/theme.css" rel="stylesheet">
  <style>
    html,
    body {
      min-height: 100%;
    }

    body.register-auth {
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

    body.register-auth::before,
    body.register-auth::after {
      content: "";
      position: fixed;
      width: 350px;
      height: 350px;
      border-radius: 50%;
      filter: blur(100px);
      opacity: 0.20;
      pointer-events: none;
      z-index: -1;
      animation: registerGlow 6s ease-in-out infinite alternate;
    }

    body.register-auth::before {
      top: -120px;
      left: -100px;
      background: #00d9ff;
    }

    body.register-auth::after {
      right: -120px;
      bottom: -120px;
      background: #7555ff;
      animation-delay: 2s;
    }

    @keyframes registerGlow {
      from {
        transform: translate(0, 0);
        opacity: 0.12;
      }
      to {
        transform: translate(25px, 25px);
        opacity: 0.25;
      }
    }

    .register-brand-logo {
      display: block;
      width: 220px;
      max-width: 80%;
      height: auto;
      margin: 0 auto 24px;
    }

    .register-card {
      position: relative;
      z-index: 1;
      border: 1px solid rgba(255, 255, 255, 0.10) !important;
      border-radius: 22px !important;
      background: rgba(15, 23, 42, 0.88) !important;
      color: #f5f7ff !important;
      box-shadow: 0 25px 80px rgba(0, 0, 0, 0.45), 0 0 35px rgba(0, 195, 255, 0.07);
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
    }

    .register-admin-button {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 180px;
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

    .register-admin-button:hover {
      transform: translateY(-1px);
      border-color: transparent;
      background: linear-gradient(100deg, #00d5ff, #5485ff);
      color: #06111d;
    }
  </style>
</head>
<body class="register-auth">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <img
          class="register-brand-logo"
          src="../overclock(UI)/assets/brand_kit/overclock.solidtypeface-w.png"
          alt="Overclock">
        <div class="card-oc register-card p-5">
          <div class="text-center mb-4">
            <h2 class="fw-bold">Create Account</h2>
            <p class="text-muted">Join TechHub today</p>
          </div>

          <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
          <?php endif; ?>

          <form method="POST">
            <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input type="text" name="fullname" class="form-control" value="<?= htmlspecialchars($old['fullname'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email Address</label>
              <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Username</label>
              <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($old['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-4">
              <label class="form-label">Confirm Password</label>
              <input type="password" name="confirm" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2">Register</button>
          </form>

          <div class="text-center mt-4">
            <a href="login.php" class="text-decoration-none">Already have an account? Login</a>
          </div>
          <div class="text-center mt-3">
            <a href="admin-login.php" class="register-admin-button">
              <i class="bi bi-shield-lock me-1"></i> Go to Admin Portal
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="account.js"></script>
</body>
</html>