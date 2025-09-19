<?php
require_once __DIR__ . '/../inc/auth.php';
require_admin();
require_once __DIR__ . '/../inc/db.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id) {
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT image FROM designs WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row) {
        $img = $row['image'];
        // delete DB row
        $pdo->prepare('DELETE FROM designs WHERE id = ?')->execute([$id]);
        // remove image file
        $path = __DIR__ . '/../assets/images/' . $img;
        if (is_file($path)) @unlink($path);
    }
}
header('Location: index.php'); exit;
