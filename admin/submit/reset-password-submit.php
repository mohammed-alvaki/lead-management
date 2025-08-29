<?php
require_once '../session-init.php';
require_once '../../db.php';
require '../../csrf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!validate_csrf_token($_POST['secure_token'])) {
        die("Invalid request!");
    }

    $reset_token      = $_POST['reset_token']; 
    $type             = $_POST['type'];
    $new_password     = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (!$reset_token || !$type || !$new_password || !$confirm_password) {
        $_SESSION['reset_error'] = "All fields are required.";
        header("Location: ../reset-password.php?token=$reset_token&type=$type");
        exit;
    }

    if ($new_password !== $confirm_password) {
        $_SESSION['reset_error'] = "Passwords do not match.";
        header("Location: ../reset-password.php?token=$reset_token&type=$type");
        exit;
    }

    $stmt = $pdo->prepare("SELECT user_id, expires FROM password_resets WHERE token = ? AND user_type = ?");
    $stmt->execute([$reset_token, $type]);
    $reset = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$reset) {
        $_SESSION['reset_error'] = "Invalid token.";
        header('Location: ../forget-password.php');
        exit;
    }

    if (strtotime($reset['expires']) < time()) {
        $_SESSION['reset_error'] = "Token expired.";
        header("Location: ../reset-password.php?token=$reset_token&type=$type");
        exit;
    }

    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

    if ($type === 'admin') {
        $table = 'mohammed_admins';
    } elseif ($type === 'collaborator') {
        $table = 'mohammed_collaborators';
    } else {
        $_SESSION['reset_error'] = "Invalid user type.";
        header('Location: ../forget-password.php');
        exit;
    }


    $stmt = $pdo->prepare("UPDATE $table SET password = ? WHERE id = ?");
    $stmt->execute([$hashed_password, $reset['user_id']]);


    $stmt = $pdo->prepare("DELETE FROM password_resets WHERE token = ?");
    $stmt->execute([$reset_token]);


    $_SESSION['reset_success'] = "Password has been reset successfully.";
    header("Location: ../reset-password.php?token=$reset_token&type=$type&done=1");
    exit;
} else {
    header('Location: ../forget-password.php');
    exit;
}
?>
