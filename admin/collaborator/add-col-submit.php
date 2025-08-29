<?php
require_once '../session-init.php';
require_once './../admin-auth.php';
require_once '../../db.php';
require '../../csrf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
     if (!validate_csrf_token($_POST['secure_token'])) {
        die("Invalid request!");
    }
    
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    
    $can_read   = 1;
    $can_add    = isset($_POST['can_add']) ? 1 : 0;
    $can_delete = isset($_POST['can_delete']) ? 1 : 0;
    $can_update = isset($_POST['can_update']) ? 1 : 0;

    $name = strip_tags($name);
    $name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    
    $email = strip_tags($email);
    $email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    if (empty($name) || empty($password) || empty($email)) {
        $_SESSION['error'] = "Name and password can't be empty.";
        header('Location: ./add-col.php');
        exit;
    }
    
    $stmt = $pdo->prepare("SELECT * FROM mohammed_collaborators WHERE email = ? ");
    $stmt->execute([$email]);
    $col = $stmt->fetch();
    
    if ($col && $col['email'] === $email) {
        $_SESSION['error'] = "This email is already used.";
        header('Location: ./add-col.php');
        exit;
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO mohammed_collaborators (name, password, email, can_add, can_read, can_delete, can_update) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $passwordHash, $email, $can_add, $can_read, $can_delete, $can_update]);

        $to = $email;
        $subject = "Your collaborator account details";
        $message = "Hello $name,\n\nYour collaborator account has been created.\nYour password is: $password\n\nPlease keep it safe.";
        $headers = "From: no-reply@alvaki.com\r\n";
        $headers .= "Content-Type: text/plain; charset=utf-8\r\n";

        mail($to, $subject, $message, $headers);

        $_SESSION['added'] = true;
        header('Location: ./add-col.php');
        exit;
    } catch (PDOException $e) {
        header('Location: ./add-col.php');
        exit;
    }
} else {
    header('Location: ./collaborators.php');
    exit;
}
