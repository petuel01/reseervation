<?php
// reserve.php - reservation form and handler (PRG)
$design = isset($_GET['design']) ? basename($_GET['design']) : '';

function redirect_with(array $params = []){
    $qs = $params ? ('?' . http_build_query($params)) : '';
    header('Location: reserve.php' . $qs);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $messageText = trim($_POST['message'] ?? '');
    $designSel = trim($_POST['design'] ?? $design);

    if (!$name || !$contact || !$designSel){
        redirect_with(['error' => 'Please fill name, contact and select a design.', 'design' => $designSel]);
    }

    // basic sanitization
    $name = filter_var($name, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $contactSan = filter_var($contact, FILTER_SANITIZE_EMAIL);
    $contact = $contactSan ?: filter_var($contact, FILTER_SANITIZE_STRING);
    $messageText = filter_var($messageText, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

  try {
    require_once __DIR__ . '/inc/db.php';
    $pdo = getPDO();

    // Resolve design id: if numeric, verify it exists; otherwise try to find by image filename
    $designId = null;
    if (is_numeric($designSel)){
      $stmt = $pdo->prepare('SELECT id FROM designs WHERE id = :id LIMIT 1');
      $stmt->execute([':id' => (int)$designSel]);
      if ($row = $stmt->fetch()) {
        $designId = (int)$row['id'];
      }
    } else {
      $stmt = $pdo->prepare('SELECT id FROM designs WHERE image = :img LIMIT 1');
      $stmt->execute([':img' => $designSel]);
      if ($row = $stmt->fetch()) {
        $designId = (int)$row['id'];
      }
    }

    if (!$designId) {
      // Can't resolve to a design id — require a valid design selection
      redirect_with(['error' => 'Invalid design selected. Please use the Reserve button on the design page.']);
    }

    $ins = $pdo->prepare('INSERT INTO reservations (design_id, name, email, message) VALUES (:d, :n, :e, :m)');
    $ins->execute([':d' => $designId, ':n' => $name, ':e' => $contact, ':m' => $messageText]);

    redirect_with(['success' => 'Reservation sent successfully', 'design' => $designId]);
  } catch (Exception $e){
    // If DB is not available or insertion failed, reject so reservations remain tied to design ids
    redirect_with(['error' => 'Unable to save reservation at this time. Please try again later.']);
  }
}

// GET: show form
$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';
$design = isset($_GET['design']) ? basename($_GET['design']) : $design;

$designTitle = 'Selected Design';
if ($design){
    if (file_exists(__DIR__ . '/inc/db.php')){
        try { require_once __DIR__ . '/inc/db.php'; $pdo = getPDO();
            $stmt = $pdo->prepare('SELECT title FROM designs WHERE image = :img LIMIT 1');
            $stmt->execute([':img' => $design]);
            if ($row = $stmt->fetch()) $designTitle = $row['title'];
        } catch (Exception $e) { /* ignore */ }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reserve - Baron Stitches</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <?php include 'partials/navbar.php'; ?>
  <main class="container">
    <h1>Reserve Design</h1>

    <?php if ($success): ?>
      <div class="notice"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="notice" style="background:#ffecec;border-left-color:#e05a5a"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="reserve-card">
      <div class="reserve-media">
        <?php if ($design && file_exists(__DIR__ . '/assets/images/' . $design)): ?>
          <img src="assets/images/<?php echo htmlspecialchars($design); ?>" alt="<?php echo htmlspecialchars($designTitle); ?>">
        <?php else: ?>
          <div class="placeholder-image">No image</div>
        <?php endif; ?>
      </div>
      <div class="reserve-body">
        <h2><?php echo htmlspecialchars($designTitle); ?></h2>
        <form method="post" class="reserve-form card-form">
          <input type="hidden" name="design" value="<?php echo htmlspecialchars($design); ?>">

          <div class="form-field">
            <input id="name" name="name" type="text" required>
            <label for="name">Full name</label>
          </div>

          <div class="form-field">
            <input id="contact" name="contact" type="text" required>
            <label for="contact">Email or Phone</label>
          </div>

          <div class="form-field textarea">
            <textarea id="message" name="message" rows="4"></textarea>
            <label for="message">Message / Additional request</label>
          </div>

          <button class="btn reserve-btn ripple" type="submit">Send Reservation</button>
        </form>
      </div>
    </div>

  </main>

  <footer class="site-footer">
    <div class="container">
      <p>&copy; <?php echo date('Y'); ?> Baron Stitches.</p>
    </div>
  </footer>
  <script src="assets/js/main.js"></script>
</body>
</html>
