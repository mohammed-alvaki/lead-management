<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

$ttl = 1800;

if (!isset($_SESSION['ip'])) $_SESSION['ip'] = $_SERVER['REMOTE_ADDR'];
if (!isset($_SESSION['browser'])) $_SESSION['browser'] = $_SERVER['HTTP_USER_AGENT'];

if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > $ttl)) {
    session_unset();
    session_destroy();
    session_start();
}

if ($_SESSION['ip'] !== $_SERVER['REMOTE_ADDR'] || $_SESSION['browser'] !== $_SERVER['HTTP_USER_AGENT']) {
    session_unset();
    session_destroy();
    session_start();
}

session_regenerate_id(true);
$_SESSION['LAST_ACTIVITY'] = time();


// Remember me: create session if cookie exists
if (!isset($_SESSION['logged_in']) && isset($_COOKIE['remember_me'])) {
    require_once __DIR__ . '/../db.php';
    $token = $_COOKIE['remember_me'];

    // Admin table
    $stmt = $pdo->prepare("SELECT * FROM mohammed_admins WHERE remember_token=? LIMIT 1");
    $stmt->execute([$token]);
    $admin = $stmt->fetch();

    if ($admin) {
        $_SESSION['user_role'] = 'admin';
        $_SESSION['user_id'] = $admin['id'];
        $_SESSION['logged_in'] = true;
    } else {
        // Collaborator table
        $stmt = $pdo->prepare("SELECT * FROM mohammed_collaborators WHERE remember_token=? LIMIT 1");
        $stmt->execute([$token]);
        $collab = $stmt->fetch();

        if ($collab) {
            $_SESSION['user_role'] = 'collaborator';
            $_SESSION['user_id'] = $collab['id'];
            $_SESSION['logged_in'] = true;
        }
    }
}
