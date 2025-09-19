<?php
// Admin sidebar partial — includes main navbar for a consistent header/menu
?>
<?php // admin pages should not include the public site navbar; show admin menu only ?>
<div class="admin-wrap">
  <aside class="admin-sidebar">
    <div class="admin-brand">Baron Stitches</div>
    <?php $cur = basename($_SERVER['PHP_SELF']); ?>
    <button type="button" class="nav-toggle" aria-label="toggle admin navigation" aria-expanded="false">
      <span class="hamburger" aria-hidden="true"></span>
    </button>
    <ul class="nav-links">
      <li><a href="index.php" class="<?php echo $cur === 'index.php' ? 'active' : ''; ?>">Dashboard</a></li>
      <li><a href="upload.php" class="<?php echo $cur === 'upload.php' ? 'active' : ''; ?>">Upload Design</a></li>
      <li><a href="reservations.php" class="<?php echo $cur === 'reservations.php' ? 'active' : ''; ?>">Reservations</a></li>
      <li><a href="change_password.php" class="<?php echo $cur === 'change_password.php' ? 'active' : ''; ?>">Change Password</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </aside>
  <div class="admin-main">
    <!-- ensure main JS is available for hamburger and interactions -->
    <script src="../assets/js/main.js" defer></script>
