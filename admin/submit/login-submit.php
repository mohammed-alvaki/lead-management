<?php
require_once '../session-init.php';
require_once '../../db.php';
require '../../csrf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token($_POST['secure_token'])) {
        die("Invalid request!");
    }

    $name     = trim($_POST['name']);
    $password = $_POST['password'];

    $name = strip_tags($name);
    $name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');

    if (empty($name) || empty($password)) {
        $_SESSION['empty'] = true;
        header('Location: ../login.php');
        exit;
    }

    try {
        // Admin login
        $stmt = $pdo->prepare("SELECT * FROM mohammed_admins WHERE name = ?");
        $stmt->execute([$name]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['user_role'] = 'admin';
            $_SESSION['user_id'] = $admin['id'];
            $_SESSION['logged_in'] = true;

            if (!empty($_POST['remember'])) {
                $token = bin2hex(random_bytes(32));
                $stmt = $pdo->prepare("UPDATE mohammed_admins SET remember_token=? WHERE id=?");
                $stmt->execute([$token, $admin['id']]);
                setcookie("remember_me", $token, time() + (86400 * 30), "/", "", true, true);
            }

            header('Location: ../index.php');
            exit;
        }

        // Collaborator login
        $stmt = $pdo->prepare("SELECT * FROM mohammed_collaborators WHERE name = ?");
        $stmt->execute([$name]);
        $collab = $stmt->fetch();

        if ($collab && password_verify($password, $collab['password'])) {
            $_SESSION['user_role'] = 'collaborator';
            $_SESSION['user_id'] = $collab['id'];
            $_SESSION['logged_in'] = true;

            if (!empty($_POST['remember'])) {
                $token = bin2hex(random_bytes(32));
                $stmt = $pdo->prepare("UPDATE mohammed_collaborators SET remember_token=? WHERE id=?");
                $stmt->execute([$token, $collab['id']]);
                setcookie("remember_me", $token, time() + (86400 * 30), "/", "", true, true);
            }

            header('Location: ../index.php');
            exit;
        }

        $_SESSION['not_admin'] = true;
        header('Location: ../login.php');
        exit;

    } catch (PDOException $e) {
        $_SESSION['not_admin'] = true;
        header('Location: ../login.php');
        exit;
    }
} else {
    header('Location: ../login.php');
    exit;
}
