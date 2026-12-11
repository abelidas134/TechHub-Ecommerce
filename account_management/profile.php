<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$message = $_SESSION['profile_message'] ?? "";
unset($_SESSION['profile_message']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'];
    $email    = $_POST['email'];

    $update = $pdo->prepare("UPDATE users SET fullname=?, email=? WHERE id=?");
    $update->execute([$fullname, $email, $id]);

    $_SESSION['fullname'] = $fullname;
    $_SESSION['profile_message'] = "<div class='alert alert-success'>Profile updated successfully!</div>";
    header("Location: profile.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Profile | TechHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../overclock(UI)/assets/css/theme.css" rel="stylesheet">
</head>
<body class="bg-light">
  <header class="bg-dark text-white p-3 mb-4 shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
      <a href="../public_catalog/index.php" class="text-white text-decoration-none fs-4 fw-bold">TechHub / Overclock</a>
      <div>
        <span class="me-3 text-light">Hello, <?= htmlspecialchars($_SESSION['fullname']) ?>!</span>
        <a href="dashboard.php" class="btn btn-outline-light btn-sm me-2">Dashboard</a>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
      </div>
    </div>
  </header>

  <div class="container pb-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card-oc p-4">
          <h3 class="mb-4 fw-bold">Edit Profile</h3>
          
          <?= $message ?>

          <form method="POST">
            <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input type="text" name="fullname" class="form-control" value="<?= htmlspecialchars($user['fullname']) ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>
            <div class="mb-4">
              <label class="form-label">Username (Cannot be changed)</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" disabled>
            </div>
            <button type="submit" class="btn btn-primary w-100">Update Profile</button>
            <a href="dashboard.php" class="btn btn-outline-secondary w-100 mt-2">Back to Dashboard</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</body>
</html>