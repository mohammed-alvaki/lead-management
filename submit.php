<?php
session_start();
require './csrf.php';
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token($_POST['secure_token'])) {
        die("Invalid request!");
    }

    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $phone   = trim($_POST['phone']);
    $comment = trim($_POST['comment']);

    $name    = strip_tags($name);
    $name    = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    
    $email   = strip_tags($email);
    $email   = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    $email   = filter_var($email, FILTER_SANITIZE_EMAIL);
    
    $phone   = strip_tags($phone);
    $phone   = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');
    
    $comment = strip_tags($comment);
    $comment = htmlspecialchars($comment, ENT_QUOTES, 'UTF-8');


    if (!empty($name) && !empty($email) && !empty($phone)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO mohammed_leads (name, email, phone, comment) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $comment]);

            unset($_SESSION['secure_token']);

            $_SESSION['submitted'] = true;
            header('Location: thanks.php');
            exit;
        } catch (PDOException $e) {
            echo "Database error: " . $e->getMessage();
            exit;
        }
    } else {
        echo "Please fill in all required fields.";
    }
} else {
    
    header('Location: index.php');
    exit;
}
