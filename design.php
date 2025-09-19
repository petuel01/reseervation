<?php
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$design = null;
try {
  require_once __DIR__ . '/inc/db.php';
  $pdo = getPDO();
  $stmt = $pdo->prepare('SELECT * FROM designs WHERE id = :id LIMIT 1');
  $stmt->execute([':id'=>$id]);
  $design = $stmt->fetch();
  if ($design) {
    $imagePath = 'assets/images/' . $design['image'];
    $meta = [
      'title'=>$design['title'],
      'desc'=>$design['description'],
      'price'=>$design['price'],
      'sizes' => $design['size'] ? explode(',', $design['size']) : []
    ];
  } else {
    $imagePath = null;
    $meta = null;
  }
} catch (Exception $e) {
  // fallback: treat id as filename
  $imageFile = isset($_GET['id']) ? basename($_GET['id']) : null;
  $imagePath = $imageFile && file_exists(__DIR__ . '/assets/images/' . $imageFile) ? 'assets/images/' . $imageFile : null;
  $meta = $imageFile ? ['title'=>pathinfo($imageFile, PATHINFO_FILENAME),'desc'=>'Beautiful bespoke piece by Baron Stitches.','price'=>0,'sizes'=>[]] : null;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $meta ? htmlspecialchars($meta['title']) : 'Design'; ?> - Baron Stitches</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Montserrat:wght@600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <?php include 'partials/navbar.php'; ?>
  <main class="container">
    <?php if (!$imagePath): ?>
      <h1>Design not found</h1>
      <p><a href="gallery.php">Back to gallery</a></p>
    <?php else: ?>
      <div class="design-detail design-page">
        <div class="design-media">
          <img src="<?php echo htmlspecialchars($imagePath); ?>" alt="<?php echo htmlspecialchars($meta['title'] ?? pathinfo($imageFile, PATHINFO_FILENAME)); ?>" class="design-image">
        </div>
        <div class="design-info">
          <h1><?php echo htmlspecialchars($meta['title'] ?? pathinfo($imageFile, PATHINFO_FILENAME)); ?></h1>
          <p class="muted desc"><?php echo htmlspecialchars($meta['desc'] ?? 'Beautiful bespoke piece by Baron Stitches.'); ?></p>
          <div class="product-meta">
            <div class="price" style="font-size:1.25rem">$<?php echo number_format($meta['price'] ?? 0); ?></div>
            <div class="sizes">
              <?php foreach (($meta['sizes'] ?? []) as $s): ?>
                <span class="size-tag"><?php echo htmlspecialchars($s); ?></span>
              <?php endforeach; ?>
            </div>
          </div>

          <p class="notes">Choose your size and click reserve to submit a reservation request. Our team will follow up with details.</p>
          <?php if (!empty($design['id'])): ?>
            <a href="reserve.php?design=<?php echo (int)$design['id']; ?>" class="btn reserve-btn">Reserve this Design</a>
            <a href="contact.php?design=<?php echo (int)$design['id']; ?>" class="btn small" style="margin-left:0.5rem">Contact Designer</a>
          <?php else: ?>
            <a href="reserve.php?design=<?php echo urlencode($imageFile); ?>" class="btn reserve-btn">Reserve this Design</a>
            <a href="contact.php?design=<?php echo urlencode($imageFile); ?>" class="btn small" style="margin-left:0.5rem">Contact Designer</a>
          <?php endif; ?>

          <p style="margin-top:1rem;"><a href="gallery.php">← Back to gallery</a></p>
        </div>
      </div>
    <?php endif; ?>
  </main>

  <footer class="site-footer">
    <div class="container">
      <p>&copy; <?php echo date('Y'); ?> Baron Stitches.</p>
    </div>
  </footer>
  <script src="assets/js/main.js"></script>
</body>
</html>
