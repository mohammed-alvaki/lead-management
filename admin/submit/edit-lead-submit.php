<?php
require_once '../session-init.php';
require_once '../admin-auth.php'; 
require_once '../../db.php';
require '../../csrf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
     if (!validate_csrf_token($_POST['secure_token'])) {
        die("Invalid request!");
    }
    
    $id      = intval($_POST['id']);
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
        header('Location: ../edit-lead.php?id=' . $id);
        exit;
    } 
    
    $stmt = $pdo->prepare("SELECT * FROM mohammed_leads WHERE email = ? AND id != ?");
    $stmt->execute([$email, $id]);
    $lead = $stmt->fetch();
    
    if ($lead) {
        $_SESSION['error'] = true;
        header('Location: ../edit-lead.php?id=' . $id);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("UPDATE mohammed_leads SET name = ?, email = ?, phone = ?, comment = ? WHERE id = ?");
        $stmt->execute([$name, $email, $phone, $comment, $id]);

        $_SESSION['updated'] = true;
        header('Location: ../edit-lead.php?id=' . $id);
        exit;
    } catch (PDOException $e) {
        echo "The error is: " . $e->getMessage();
    }
} else {
    header('Location: ../index.php');
    exit;
}
