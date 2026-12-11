<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['user_id'];
$error = $_SESSION['change_password_error'] ?? "";
$message = $_SESSION['change_password_message'] ?? "";
unset($_SESSION['change_password_error'], $_SESSION['change_password_message']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current'];
    $new     = $_POST['new'];
    $confirm = $_POST['confirm'];

    $stmt = $pdo->prepare("SELECT password FROM users WHERE id=?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();

    if (!password_verify($current, $user['password'])) {
        $error = "<div class='alert alert-danger'>Current password is wrong.</div>";
    } elseif ($new != $confirm) {
        $error = "<div class='alert alert-danger'>New passwords do not match.</div>";
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $update = $pdo->prepare("UPDATE users SET password=? WHERE id=?");
        $update->execute([$hash, $id]);
        $message = "<div class='alert alert-success'>Password changed successfully!</div>";
    }

    if ($error !== "" || $message !== "") {
        if ($error !== "") {
            $_SESSION['change_password_error'] = $error;
        } else {
            $_SESSION['change_password_message'] = $message;
        }
        header("Location: change_password.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Change Password | TechHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../overclock(UI)/assets/css/theme.css" rel="stylesheet">
</head>
<body class="bg-light">
  <header class="bg-dark text-white p-3 mb-4 shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
      <a href="../public_catalog/index.php" class="text-white text-decoration-none fs-4 fw-bold">TechHub / Overclock</a>
      <div>
        <a href="dashboard.php" class="btn btn-outline-light btn-sm me-2">Dashboard</a>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
      </div>
    </div>
  </header>

  <div class="container pb-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card-oc p-4">
          <h3 class="mb-4 fw-bold">Change Password</h3>
          
          <?= $error ?>
          <?= $message ?>

          <form method="POST">
            <div class="mb-3">
              <label class="form-label">Current Password</label>
              <input type="password" name="current" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">New Password</label>
              <input type="password" name="new" class="form-control" required>
            </div>
            <div class="mb-4">
              <label class="form-label">Confirm New Password</label>
              <input type="password" name="confirm" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-warning w-100">Change Password</button>
            <a href="dashboard.php" class="btn btn-outline-secondary w-100 mt-2">Back to Dashboard</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</body>
</html>