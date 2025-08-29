<?php
require_once '../session-init.php';
require_once '../admin-auth.php';
require_once '../../db.php';
require '../../csrf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
     if (!validate_csrf_token($_POST['secure_token'])) {
        die("Invalid request!");
    }
    
    $id       = intval($_POST['id']);
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);

    $name = strip_tags($name);
    $name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');

    if (empty($name) || empty($email)) {
        $_SESSION['error'] = "Name and password can\'t be empty.";
        header('Location: ../profile.php?id=' . $id);
        exit;
    }

   $stmt = $pdo->prepare(" SELECT * FROM mohammed_collaborators WHERE email = ? AND id != ? ");
    $stmt->execute([$email, $id]);
    $col = $stmt->fetch();
    
    if ($col) { 
        $_SESSION['error'] = "This email is already used.";
        header('Location: ../profile.php?id=' . $id);
        exit;
    }
    
    try {

        if ($_SESSION['user_role'] === 'admin') {
            $stmt = $pdo->prepare("UPDATE mohammed_admins SET name = ?, email = ? WHERE id = ?");
            $stmt->execute([$name, $email, $id]);
        } elseif ($_SESSION['user_role'] === 'collaborator') {
            $stmt = $pdo->prepare("UPDATE mohammed_collaborators SET name = ?, email = ? WHERE id = ?");
            $stmt->execute([$name, $email, $id]);
        } else {
           die("Unauthorized role detected.");
        }

        $_SESSION['updated'] = true;
        header('Location: ../profile.php?id=' . $id);
        exit;
    } catch (PDOException $e) {
        echo "The error is: " . $e->getMessage();
    }
} else {
    header('Location: ../index.php');
    exit;
}
