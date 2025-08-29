<?php
require_once '../session-init.php';
require_once './../admin-auth.php';
require_once '../../db.php';
require '../../csrf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
     if (!validate_csrf_token($_POST['secure_token'])) {
        die("Invalid request!");
    }
    
    $id       = intval($_POST['id']);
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

    if (empty($name) || empty($email)) {
        $_SESSION['error'] = "Name or email can\'t be empty";
        header('Location: ./edit-col.php?id=' . $id);
        exit;
    }

    $stmt = $pdo->prepare(" SELECT * FROM mohammed_collaborators WHERE email = ? AND id != ? ");
    $stmt->execute([$email, $id]);
    $col = $stmt->fetch();
    
    if ($col) { 
        $_SESSION['error'] = "This email is already used.";
        header('Location: ./edit-col.php?id=' . $id);
        exit;
    }
    
    try {
        if (!empty($password)) {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE mohammed_collaborators SET name = ?, email = ?, password = ?, can_add = ?, can_read = ?, can_delete = ?, can_update = ? WHERE id = ?");
            $stmt->execute([$name, $email, $passwordHash, $can_add, $can_read, $can_delete, $can_update, $id]);
        } else {

            $stmt = $pdo->prepare("UPDATE mohammed_collaborators SET name = ?, email = ?, can_add = ?, can_read = ?, can_delete = ?, can_update = ? WHERE id = ?");
            $stmt->execute([$name, $email, $can_add, $can_read, $can_delete, $can_update, $id]);
        }

        $_SESSION['updated'] = true;
        header('Location: ./edit-col.php?id=' . $id);
        exit;
    } catch (PDOException $e) {
        header('Location: ./edit-col.php?id=' . $id);
        exit;
    }
} else {
    header('Location: ./collaborators.php');
    exit;
}
