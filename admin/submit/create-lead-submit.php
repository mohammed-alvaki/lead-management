<?php
require_once '../session-init.php';
require_once '../admin-auth.php';
require_once '../../db.php';
require '../../csrf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
     if (!validate_csrf_token($_POST['secure_token'])) {
        die("Invalid request!");
    }
    
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $phone   = trim($_POST['phone']);
    $comment = trim($_POST['comment']);

    $name = strip_tags($name);
    $name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');

    $email = strip_tags($email);
    $email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    $phone = strip_tags($phone);
    $phone = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');

    $comment = strip_tags($comment);
    $comment = htmlspecialchars($comment, ENT_QUOTES, 'UTF-8');

    if (empty($name) || empty($email) || empty($phone)) {
        header('Location: ../create-lead.php');
        exit;
    }
    
    $stmt = $pdo->prepare("SELECT * FROM mohammed_leads WHERE email = ? ");
    $stmt->execute([$email]);
    $lead = $stmt->fetch();
    
    if ($lead && $lead['email'] === $email) {
        $_SESSION['error'] = true;
        header('Location: ../create-lead.php');
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO mohammed_leads (name, email, phone, comment) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $comment]);

        $_SESSION['added'] = true;
        header('Location: ../create-lead.php');
        exit;
    } catch (PDOException $e) {
        header('Location: ../create-lead.php');
        exit;
    }
} else {
    header('Location: ../index.php');
    exit;
}
