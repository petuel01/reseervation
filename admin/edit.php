<?php
require_once __DIR__ . '/../inc/auth.php';
require_admin();
require_once __DIR__ . '/../inc/db.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$pdo = getPDO();
$msg = '';
$stmt = $pdo->prepare('SELECT * FROM designs WHERE id = ?');
$stmt->execute([$id]);
$design = $stmt->fetch();
if (!$design) {
    header('Location: index.php'); exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $sizes = isset($_POST['sizes']) ? implode(',', $_POST['sizes']) : '';
    $stmt = $pdo->prepare('UPDATE designs SET title=?, description=?, price=?, size=? WHERE id=?');
    $stmt->execute([$title,$desc,$price,$sizes,$id]);
    $msg = 'Updated.';
    $stmt = $pdo->prepare('SELECT * FROM designs WHERE id = ?');
    $stmt->execute([$id]);
    $design = $stmt->fetch();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - Edit Design</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '_sidebar.php'; ?>
  <h1>Edit Design</h1>
  <?php if ($msg): ?><div class="notice"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data" style="max-width:720px">
    <label>Title <input name="title" value="<?php echo htmlspecialchars($design['title']); ?>" required></label>
    <label>Description <textarea name="description"><?php echo htmlspecialchars($design['description']); ?></textarea></label>
    <label>Price <input name="price" type="number" step="0.01" value="<?php echo htmlspecialchars($design['price']); ?>"></label>
    <label>Sizes (choose multiple holding Ctrl) <select name="sizes[]" multiple>
      <?php foreach (['S','M','L','XL'] as $s): ?>
        <option value="<?php echo $s; ?>" <?php echo in_array($s, explode(',',$design['size'] ?? '')) ? 'selected' : ''; ?>><?php echo $s; ?></option>
      <?php endforeach; ?>
    </select></label>
    <p>Image: <?php echo htmlspecialchars($design['image']); ?></p>
    <button class="btn" type="submit">Save</button>
    <a href="delete.php?id=<?php echo $id; ?>" class="btn" style="background:#e05a5a;margin-left:0.5rem">Delete</a>
  </form>
<?php echo '</div></div>'; ?>
</body>
</html>
