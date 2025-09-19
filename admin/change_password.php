<?php
require_once __DIR__ . '/../inc/auth.php';
require_admin();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current'] ?? '';
    $new = $_POST['new'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    if ($new !== $confirm) {
        $msg = 'New passwords do not match.';
    } else {
        // verify current password
        if (do_login($_SESSION['admin_user'], $current)) {
            if (change_admin_password($_SESSION['admin_user'], $new)) {
                $msg = 'Password changed successfully.';
            } else {
                $msg = 'Failed to change password.';
            }
        } else {
            $msg = 'Current password is incorrect.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - Change Password</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '_sidebar.php'; ?>
  <h1>Change Password</h1>
  <?php if ($msg): ?><div class="notice"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
  <form method="post" style="max-width:480px">
    <label>Current password <input type="password" name="current" required></label>
    <label>New password <input type="password" name="new" required></label>
    <label>Confirm new <input type="password" name="confirm" required></label>
    <button class="btn" type="submit">Change Password</button>
  </form>
<?php echo '</div></div>'; ?>
</body>
</html>
