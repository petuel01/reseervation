<?php
// Admin auth helper (DB-backed with hashed passwords)
if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/db.php';

function is_admin(): bool {
    return !empty($_SESSION['admin_user']);
}

function require_admin(): void {
    if (!is_admin()) {
        header('Location: /reseervation/admin/login.php');
        exit;
    }
}

function do_login($username, $password): bool {
    try {
        $pdo = getPDO();
        $stmt = $pdo->prepare('SELECT * FROM admin_users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['password'])) {
            // regenerate session id
            session_regenerate_id(true);
            $_SESSION['admin_user'] = $user['username'];
            return true;
        }
    } catch (Exception $e) {
        // DB error - do not allow login
    }
    return false;
}

function do_logout(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'], $params['secure'], $params['httponly']
        );
    }
    session_destroy();
}

function change_admin_password($username, $newPassword): bool {
    try {
        $pdo = getPDO();
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('UPDATE admin_users SET password = ? WHERE username = ?');
        return $stmt->execute([$hash, $username]);
    } catch (Exception $e) {
        return false;
    }
}
