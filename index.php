<?php
// Simple homepage for Baron Stitches
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Baron Stitches</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="site-header" id="top">
    <nav class="navbar">
      <div class="container nav-container">
        <a class="brand" href="index.php">Baron Stitches</a>
        <button class="nav-toggle" aria-label="toggle navigation">
          <span class="hamburger"></span>
        </button>
        <ul class="nav-links">
          <li><a href="#top">Home</a></li>
          <li><a href="gallery.php">Gallery</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
      </div>
    </nav>
    <section class="hero hero-bg">
      <div class="hero-overlay"></div>
      <div class="container hero-content fade-in">
        <h1>Baron Stitches – Where Style Meets Perfection</h1>
        <p class="lead">Custom couture, impeccable tailoring — reserve your signature piece today.</p>
        <a href="#featured" class="btn btn-large" id="browse-gallery">Browse Gallery</a>
      </div>
    </section>
  </header>

  <main>
    <section id="featured" class="featured container">
      <h2 class="section-title fade-in">Featured Designs</h2>
      <p class="section-sub lead fade-in">Handpicked pieces from Baron Stitches — crafted with precision.</p>
      <div class="cards featured-cards">
        <?php
        // Load designs from DB; if DB unavailable or empty show a fallback message
        try {
            require_once __DIR__ . '/inc/db.php';
            $pdo = getPDO();
            $stmt = $pdo->query('SELECT id, title, description, image, price FROM designs ORDER BY created_at DESC LIMIT 12');
            $designs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            $designs = [];
        }

        if (!$designs) {
            echo '<div class="notice">No designs available at the moment. Please check back later.</div>';
        } else {
            foreach ($designs as $d) {
                $img = htmlspecialchars('assets/images/' . ($d['image'] ?: 'placeholder.png'));
                $title = htmlspecialchars($d['title'] ?: 'Untitled');
                $desc = htmlspecialchars($d['description'] ?: 'Beautiful bespoke piece by Baron Stitches.');
                $price = isset($d['price']) ? '$' . number_format($d['price'], 2) : '';
                $id = (int)$d['id'];
                ?>
                <article class="card product-card fade-in-up">
                  <div class="card-media">
                    <img src="<?php echo $img; ?>" alt="<?php echo $title; ?>">
                  </div>
                  <div class="card-body">
                    <h3><?php echo $title; ?></h3>
                    <p class="muted"><?php echo $desc; ?></p>
                    <div class="card-footer">
                      <span class="price"><?php echo $price; ?></span>
                      <a href="design.php?id=<?php echo $id; ?>" class="btn small">View Details</a>
                    </div>
                  </div>
                </article>
                <?php
            }
        }
        ?>
      </div>
      <p class="center"><a href="gallery.php" class="link-more">See full gallery</a></p>
    </section>

    <section id="contact" class="contact container">
      <h2>Contact</h2>
      <p>For reservations or enquiries, please use the reservation form on a design page or email <a href="mailto:info@baronstitches.example">info@baronstitches.example</a>.</p>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container">
      <p>&copy; <?php echo date('Y'); ?> Baron Stitches. All rights reserved.</p>
    </div>
  </footer>

  <script src="assets/js/main.js"></script>
</body>
</html>
