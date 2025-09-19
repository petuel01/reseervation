<?php
require_once __DIR__ . '/../inc/auth.php';
require_admin();
require_once __DIR__ . '/../inc/db.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $sizes = isset($_POST['sizes']) ? implode(',', $_POST['sizes']) : '';

    if (!empty($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $name = time() . '_' . preg_replace('/[^a-z0-9._-]/i','_', $_FILES['image']['name']);
        $target = __DIR__ . '/../assets/images/' . $name;
        if (!is_dir(dirname($target))) mkdir(dirname($target), 0755, true);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);

        // insert into DB
        $pdo = getPDO();
        $stmt = $pdo->prepare('INSERT INTO designs (title, description, image, price, size) VALUES (:title,:desc,:image,:price,:size)');
        $stmt->execute([':title'=>$title,':desc'=>$desc,':image'=>$name,':price'=>$price,':size'=>$sizes]);
        $msg = 'Design uploaded successfully.';
    } else {
        // Only show this message if POST happened
        if ($_SERVER['REQUEST_METHOD'] === 'POST') $msg = 'Please select an image.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - Upload Design</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '_sidebar.php'; ?>
  <h1>Upload Design</h1>
  <?php if ($msg): ?><div class="notice"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data" style="max-width:720px">
    <label>Title <input name="title" required></label>
    <label>Description <textarea name="description"></textarea></label>
    <label>Price <input name="price" type="number" step="0.01"></label>
    <label>Sizes (choose multiple holding Ctrl) <select name="sizes[]" multiple>
      <option>S</option><option>M</option><option>L</option><option>XL</option>
    </select></label>
    <label>Image <input type="file" name="image" accept="image/*" required></label>
    <button class="btn" type="submit">Upload</button>
  </form>
<?php echo '</div></div>'; ?>
</body>
</html>
