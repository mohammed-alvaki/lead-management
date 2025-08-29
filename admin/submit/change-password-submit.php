<?php
require_once '../session-init.php';
require_once '../admin-auth.php';
require '../../csrf.php';
require '../../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if (!validate_csrf_token($_POST['secure_token'])) {
        die("Invalid request!");
    }
    
    $id               = $_POST['id'];
    $old_password     = $_POST['old_password'];
    $new_password     = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    $role = $_SESSION['user_role'];

    if (!$id || !ctype_digit($id)) {
        $_SESSION['error'] = "Invalid ID.";
        header("Location: ../change-password.php?id=$id");
        exit;
    }

    if (empty($old_password) || empty($new_password) || empty($confirm_password)) {
        $_SESSION['error'] = "Please fill all fields.";
        header("Location: ../change-password.php?id=$id");
        exit;
    }
    
    if ($new_password !== $confirm_password) {
        $_SESSION['error'] = "Passwords do not match.";
        header("Location: ../change-password.php?id=$id");
        exit;
    }

    try {
        if ($role === 'admin') {
            $stmt = $pdo->prepare("SELECT password FROM mohammed_admins WHERE id = ?");
        } elseif ($role === 'collaborator') {
            $stmt = $pdo->prepare("SELECT password FROM mohammed_collaborators WHERE id = ?");
        } else {
            $_SESSION['error'] = "Unknown role.";
            header("Location: ../change-password.php?id=$id");
            exit;
        }

        $stmt->execute([$id]);
        $user = $stmt->fetch();

        if (!$user) {
            $_SESSION['error'] = "User not found.";
            header("Location: ../change-password.php?id=$id");
            exit;
        }

        if (!password_verify($old_password, $user['password'])) {
            $_SESSION['error'] = "Old password is incorrect.";
            header("Location: ../change-password.php?id=$id");
            exit;
        }

        $new_hashed = password_hash($new_password, PASSWORD_DEFAULT);

        if ($role === 'admin') {
            $update = $pdo->prepare("UPDATE mohammed_admins SET password = ? WHERE id = ?");
        } else {
            $update = $pdo->prepare("UPDATE mohammed_collaborators SET password = ? WHERE id = ?");
        }

        $update->execute([$new_hashed, $id]);

        $_SESSION['success'] = "Password updated successfully.";
        header("Location: ../change-password.php");
        exit;

    } catch (PDOException $e) {
        $_SESSION['error'] = "Database error: " . $e->getMessage();
        header("Location: ../change-password.php?id=$id");
        exit;
    }
} else {
    header("Location: ../index.php");
    exit;
}
