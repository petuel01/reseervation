<?php
require_once __DIR__ . '/../inc/auth.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';
    if (do_login($user, $pass)) {
        header('Location: index.php'); exit;
    } else {
        $err = 'Invalid credentials';
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login - Baron Stitches</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    .login-card{max-width:420px;margin:6rem auto;padding:2rem;background:#fff;border-radius:10px;box-shadow:0 20px 40px rgba(0,0,0,0.08)}
    .login-card h2{margin-top:0}
  </style>
</head>
<body>
  <main class="container">
    <div class="login-card">
      <h2>Admin Login</h2>
      <?php if ($err): ?><div class="notice" style="background:#ffecec;border-left-color:#e05a5a"><?php echo htmlspecialchars($err); ?></div><?php endif; ?>
      <form method="post">
        <label>Username <input name="username" required></label>
        <label>Password <input name="password" type="password" required></label>
        <button class="btn" type="submit">Login</button>
      </form>
    </div>
  </main>
</body>
</html>
