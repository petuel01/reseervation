<?php
// contact.php - Contact form and handler (PRG)
$success = '';
$error = '';

function redirect_with_contact(array $params = []){
    $qs = $params ? ('?' . http_build_query($params)) : '';
    header('Location: contact.php' . $qs);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!$name || !$email || !$message){
        redirect_with_contact(['error' => 'Please provide name, email and a message.']);
    }

    $name = filter_var($name, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    $message = filter_var($message, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    try {
        require_once __DIR__ . '/inc/db.php';
        $pdo = getPDO();

        $pdo->prepare('INSERT INTO contacts (name,email,message) VALUES (:n,:e,:m)')
            ->execute([':n'=>$name,':e'=>$email,':m'=>$message]);

        redirect_with_contact(['success' => 'Message sent. We will get back to you soon.']);
    } catch (Exception $e){
        $dataDir = __DIR__ . '/data';
        if (!is_dir($dataDir)) mkdir($dataDir, 0755, true);
        $entry = ['time'=>date('c'),'name'=>$name,'email'=>$email,'message'=>$message];
        file_put_contents($dataDir . '/contacts.json', json_encode($entry) . PHP_EOL, FILE_APPEND | LOCK_EX);
        redirect_with_contact(['success' => 'Message saved locally (DB unavailable)']);
    }
}

// accept optional design reference to prefill message
$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';
$designRef = $_GET['design'] ?? '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Contact - Baron Stitches</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <?php include 'partials/navbar.php'; ?>
  <main class="container">
    <h1>Contact Us</h1>
    <?php if ($success): ?>
      <div class="notice"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="notice" style="background:#ffecec;border-left-color:#e05a5a"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" class="card-form admin-main">
      <?php if ($designRef): ?>
        <input type="hidden" name="design" value="<?php echo htmlspecialchars($designRef); ?>">
        <p class="muted">This message references design: <strong><?php echo htmlspecialchars($designRef); ?></strong></p>
      <?php endif; ?>
      <div class="form-field">
        <input id="name" name="name" type="text" required>
        <label for="name">Full name</label>
      </div>
      <div class="form-field">
        <input id="email" name="email" type="email" required>
        <label for="email">Email</label>
      </div>
      <div class="form-field textarea">
        <textarea id="message" name="message" rows="6" required><?php echo $designRef ? "I'd like to discuss design: $designRef\n" : ''; ?></textarea>
        <label for="message">Message</label>
      </div>
      <button class="btn ripple" type="submit">Send Message</button>
    </form>

  </main>
  <footer class="site-footer"><div class="container"><p>&copy; <?php echo date('Y'); ?> Baron Stitches.</p></div></footer>
  <script src="assets/js/main.js"></script>
</body>
</html>
