<?php
// Attempt to fetch designs from DB; fallback to sample array
$designs = [];
try {
  require_once __DIR__ . '/inc/db.php';
  $pdo = getPDO();
  $stmt = $pdo->query('SELECT id, title, description, image, price, size FROM designs ORDER BY created_at DESC');
  $rows = $stmt->fetchAll();
  foreach ($rows as $r) {
    $sizes = $r['size'] ? explode(',', $r['size']) : [];
    $designs[] = [
      'id' => $r['id'],
      'image' => $r['image'],
      'title' => $r['title'],
      'price' => $r['price'],
      'desc' => $r['description'],
      'sizes' => $sizes
    ];
  }
} catch (Exception $e) {
  // fallback sample data
  $designs = [
    ['id'=>1,'image'=>'sample1.jpg','title'=>'Evening Gown','price'=>1200,'desc'=>'Elegant floor-length gown with hand-stitched beadwork.','sizes'=>['S','M','L']],
    ['id'=>2,'image'=>'sample2.jpg','title'=>'Summer Dress','price'=>420,'desc'=>'Lightweight chiffon dress perfect for sunny soirées.','sizes'=>['S','M','L','XL']],
    ['id'=>3,'image'=>'sample3.jpg','title'=>'Tailored Blazer','price'=>650,'desc'=>'Classic tailored blazer with modern silhouette.','sizes'=>['M','L','XL']],
    ['id'=>4,'image'=>'sample1.jpg','title'=>'City Coat','price'=>880,'desc'=>'Structured wool coat for city nights.','sizes'=>['S','M','L','XL']],
  ];
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gallery - Baron Stitches</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Montserrat:wght@600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <?php include 'partials/navbar.php'; ?>
  <main class="container">
    <h1 class="section-title">Design Gallery</h1>
    <p class="section-sub muted">Explore our curated designs. Click a card to view details and reserve.</p>

    <section class="design-gallery">
      <div class="grid gallery-grid">
        <?php foreach ($designs as $d): ?>
          <article class="card product-card gallery-card fade-in-up">
            <a class="card-media" href="design.php?id=<?php echo urlencode($d['id']); ?>">
              <img src="assets/images/<?php echo htmlspecialchars($d['image']); ?>" alt="<?php echo htmlspecialchars($d['title']); ?>">
            </a>
            <div class="card-body">
              <h3 class="product-title" style="font-family: 'Montserrat', Poppins, sans-serif"><?php echo htmlspecialchars($d['title']); ?></h3>
              <p class="muted small-desc"><?php echo htmlspecialchars($d['desc']); ?></p>
              <div class="meta">
                <div class="sizes">
                  <?php foreach ($d['sizes'] as $s): ?>
                    <span class="size-tag"><?php echo htmlspecialchars($s); ?></span>
                  <?php endforeach; ?>
                </div>
                <div class="price">$<?php echo number_format($d['price']); ?></div>
              </div>
              <div class="card-actions">
                <a href="design.php?id=<?php echo urlencode($d['id']); ?>" class="btn small view-btn">View Details</a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

  </main>

  <footer class="site-footer">
    <div class="container">
      <p>&copy; <?php echo date('Y'); ?> Baron Stitches.</p>
    </div>
  </footer>
  <script src="assets/js/main.js"></script>
</body>
</html>
