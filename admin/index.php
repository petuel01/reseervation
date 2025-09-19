<?php
require_once __DIR__ . '/../inc/auth.php';
require_admin();
require_once __DIR__ . '/../inc/db.php';

// simple stats
$pdo = getPDO();
$dcount = $pdo->query('SELECT COUNT(*) FROM designs')->fetchColumn();
$rcount = $pdo->query('SELECT COUNT(*) FROM reservations')->fetchColumn();
$designs = $pdo->query('SELECT d.*, (SELECT COUNT(*) FROM reservations r WHERE r.design_id = d.id) AS reservations_count FROM designs d ORDER BY d.created_at DESC')->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - Baron Stitches</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '_sidebar.php'; ?>
  <h1>Dashboard</h1>
  <div class="admin-stats">
    <div class="stat">Designs: <strong><?php echo $dcount; ?></strong></div>
    <div class="stat">Reservations: <strong><?php echo $rcount; ?></strong></div>
  </div>
  <h2 style="margin-top:1.25rem">Manage Designs</h2>
  <div class="featured-cards admin-cards" style="margin-top:0.8rem">
    <?php foreach ($designs as $d): ?>
      <div class="product-card">
        <div class="card-media">
          <img src="<?php echo '../assets/images/' . htmlspecialchars($d['image'] ?? 'sample1.jpg'); ?>" alt="<?php echo htmlspecialchars($d['title']); ?>">
        </div>
        <div class="card-body">
          <h3 class="product-title"><?php echo htmlspecialchars($d['title']); ?></h3>
          <p class="small-desc muted"><?php echo htmlspecialchars(substr($d['description'] ?? '',0,120)); ?><?php echo strlen($d['description'] ?? '')>120 ? '...' : ''; ?></p>
          <div class="meta">
            <div class="sizes">
              <?php foreach (explode(',', $d['size'] ?? '') as $s): ?>
                <?php if (trim($s)): ?>
                  <span class="size-tag"><?php echo htmlspecialchars($s); ?></span>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
            <div class="price">₦<?php echo number_format($d['price'] ?? 0,2); ?></div>
          </div>
          <div class="card-footer">
            <div class="muted">Reservations: <strong><?php echo intval($d['reservations_count']); ?></strong></div>
            <div>
              <a class="btn small" href="edit.php?id=<?php echo $d['id']; ?>">Edit</a>
              <a class="btn small" href="delete.php?id=<?php echo $d['id']; ?>" style="background:#e05a5a">Delete</a>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php
// close main wrapper
echo '</div></div>';
?>
</body>
</html>
