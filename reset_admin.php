
<?php
require_once 'account_management/config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'];

    if (strlen($password) < 8) {
        $message = "Password must be at least 8 characters.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            "UPDATE users SET password = ? WHERE username = ? AND role = 'admin'"
        );

        $stmt->execute([$hash, 'mickey_abe']);

        $message = $stmt->rowCount() > 0
            ? "Admin password successfully updated!"
            : "No account updated. Check the admin username.";
    }
}
?>

<form method="POST">
    <h2>Reset Admin Password</h2>
    <input type="password" name="password"
           placeholder="Enter new password" required>
    <button type="submit">Update Password</button>
    <p><?= htmlspecialchars($message) ?></p>
</form>
