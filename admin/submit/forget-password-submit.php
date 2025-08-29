<?php
require_once '../session-init.php';
require_once '../../db.php'; 
require '../../csrf.php';

$token = generate_csrf_token();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
     if (!validate_csrf_token($_POST['secure_token'])) {
        die("Invalid request!");
    }
    
    $email = trim($_POST['email']);
    $email = strip_tags($email);
    $email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { 
        $_SESSION['invalid_mail'] = "Please enter a valid email address.";
        header('Location: ../forget-password.php');
        exit;
    }

    $stmt = $pdo->prepare("SELECT id FROM mohammed_admins WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $role = 'admin';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM mohammed_collaborators WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $role = 'collaborator';
        } else {
            $_SESSION['valid_mail'] = "If this email exists, a reset link has been sent.";   // Even if the email is not found in both tables, show this message so the user does not know if the email exists or not
            header('Location: ../forget-password.php');
            exit;
        }
    }

    $reset_token = bin2hex(random_bytes(16));
    $expires = date("Y-m-d H:i:s", strtotime('+5 minutes'));

    $stmt = $pdo->prepare("INSERT INTO password_resets (user_id, user_type, token, expires) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE token=?, expires=?");
    $stmt->execute([$user['id'], $role, $reset_token, $expires, $reset_token, $expires]);

    $resetLink = "https://mohammedalvaki.htmcssjs.com/multi-pages/lead-management/admin/reset-password.php?token=$reset_token&type=$role";

    $to      = $email;
    $subject = "Password Reset Request";
    $message = "Click this link to reset your password: $resetLink\nThis link expires in 5 minutes.";
    $headers = "From: no-reply@alvaki.com\r\n";

    mail($to, $subject, $message, $headers);

    $_SESSION['valid_mail'] = "If this email exists, a reset link has been sent.";
    header('Location: ../forget-password.php');
    exit;
}
