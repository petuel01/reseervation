<?php
require_once __DIR__ . '/../inc/auth.php';
require_admin();
require_once __DIR__ . '/../inc/db.php';
$pdo = getPDO();

// Filters
$where = [];
$params = [];
if (!empty($_GET['q'])) {
  $where[] = '(r.name LIKE :q OR r.email LIKE :q OR d.title LIKE :q)';
  $params[':q'] = '%' . $_GET['q'] . '%';
}
if (!empty($_GET['design'])) {
  $where[] = 'r.design_id = :design'; $params[':design'] = intval($_GET['design']);
}
if (!empty($_GET['from'])) {
  $where[] = 'r.created_at >= :from'; $params[':from'] = $_GET['from'] . ' 00:00:00';
}
if (!empty($_GET['to'])) {
  $where[] = 'r.created_at <= :to'; $params[':to'] = $_GET['to'] . ' 23:59:59';
}

// pagination
$perPage = 10;
$page = max(1, intval($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;

$sql = 'SELECT r.id, r.design_id, r.name, r.email, r.message, r.created_at, d.title FROM reservations r LEFT JOIN designs d ON d.id = r.design_id';
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
$countSql = 'SELECT COUNT(*) FROM reservations r LEFT JOIN designs d ON d.id = r.design_id' . ($where ? ' WHERE ' . implode(' AND ', $where) : '');
$total = $pdo->prepare($countSql);
$total->execute($params);
$totalRows = $total->fetchColumn();
$sql .= ' ORDER BY r.created_at DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $k=>$v) $stmt->bindValue($k, $v);
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// fetch designs for filter dropdown
$designs = $pdo->query('SELECT id,title FROM designs ORDER BY title')->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - Reservations</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '_sidebar.php'; ?>
  <h1>Reservations</h1>
  <form method="get" style="display:flex;gap:0.5rem;align-items:center;margin-bottom:1rem;flex-wrap:wrap">
    <input type="text" name="q" placeholder="Search name, email or design" value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>">
    <select name="design">
      <option value="">All designs</option>
      <?php foreach ($designs as $d): ?>
        <option value="<?php echo $d['id']; ?>" <?php echo (isset($_GET['design']) && $_GET['design']==$d['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($d['title']); ?></option>
      <?php endforeach; ?>
    </select>
    <label>From <input type="date" name="from" value="<?php echo htmlspecialchars($_GET['from'] ?? ''); ?>"></label>
    <label>To <input type="date" name="to" value="<?php echo htmlspecialchars($_GET['to'] ?? ''); ?>"></label>
    <button class="btn" type="submit">Filter</button>
  </form>

  <table class="admin-table">
    <thead><tr><th>ID</th><th>Design</th><th>Name</th><th>Contact</th><th>Message</th><th>Date</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?php echo $r['id']; ?></td>
          <td><?php echo htmlspecialchars($r['title'] ?? $r['design_id']); ?></td>
          <td><?php echo htmlspecialchars($r['name']); ?></td>
          <td><?php echo htmlspecialchars($r['email']); ?></td>
          <td><?php echo htmlspecialchars($r['message']); ?></td>
          <td><?php echo htmlspecialchars($r['created_at']); ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div style="margin-top:1rem">
    <?php $totalPages = ceil($totalRows / $perPage); ?>
    <?php if ($totalPages > 1): ?>
      <?php for ($p=1;$p<=$totalPages;$p++): ?>
        <a class="btn" href="?<?php
          $qs = $_GET; $qs['page'] = $p; echo http_build_query($qs);
        ?>" style="margin-right:0.25rem;<?php echo $p==$page ? 'background:#222;color:#fff' : ''?>"><?php echo $p; ?></a>
      <?php endfor; ?>
    <?php endif; ?>
  </div>

<?php echo '</div></div>'; ?>
</body>
</html>
