<?php
// Run this once from the browser or CLI to create the DB and tables and seed sample data.
$host = '127.0.0.1';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8", $user, $pass, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS baron_stitches CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
    echo "Database created or exists.\n";

    $pdo->exec("USE baron_stitches;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS designs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        image VARCHAR(255),
        price DECIMAL(10,2) DEFAULT 0,
        size VARCHAR(50) DEFAULT '',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    echo "Table 'designs' ready.\n";

    $pdo->exec("CREATE TABLE IF NOT EXISTS reservations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        design_id INT NOT NULL,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) DEFAULT '',
        message TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (design_id) REFERENCES designs(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    echo "Table 'reservations' ready.\n";

    // admin users table
    $pdo->exec("CREATE TABLE IF NOT EXISTS admin_users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    echo "Table 'admin_users' ready.\n";

    $pdo->exec("CREATE TABLE IF NOT EXISTS contacts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        message TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    echo "Table 'contacts' ready.\n";

    // seed admin user if not exists
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM admin_users WHERE username = ?');
    $stmt->execute(['admin']);
    if ($stmt->fetchColumn() == 0) {
        $hash = password_hash('admin123', PASSWORD_DEFAULT);
        $pdo->prepare('INSERT INTO admin_users (username, password) VALUES (?,?)')->execute(['admin',$hash]);
        echo "Seeded admin user (username: admin, password: admin123). Please change after login.\n";
    } else {
        echo "Admin user already exists.\n";
    }

    // seed sample designs if empty
    $stmt = $pdo->query('SELECT COUNT(*) as c FROM designs');
    $count = $stmt->fetchColumn();
    if ($count == 0) {
        $ins = $pdo->prepare('INSERT INTO designs (title, description, image, price, size) VALUES (?, ?, ?, ?, ?)');
        $ins->execute(["Evening Gown","Elegant floor-length gown with hand-stitched beadwork.","sample1.jpg",1200.00,'S,M,L']);
        $ins->execute(["Summer Dress","Lightweight chiffon dress perfect for sunny soirées.","sample2.jpg",420.00,'S,M,L,XL']);
        $ins->execute(["Tailored Blazer","Classic tailored blazer with modern silhouette.","sample3.jpg",650.00,'M,L,XL']);
        $ins->execute(["City Coat","Structured wool coat for city nights.","sample1.jpg",880.00,'S,M,L,XL']);
        echo "Seeded sample designs.\n";
    } else {
        echo "Designs table already has data.\n";
    }

    echo "Setup complete.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
