<?php
require_once '../session-init.php';
require_once '../admin-auth.php';
require_once '../../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $leadId = $_POST['id'];
    $newStatus = $_POST['status'];
    $userId = $_SESSION['user_id'];
    $role = $_SESSION['user_role'];

    if (!$leadId) {
        header('Location: ../index.php');
        exit;
    }

    if ($newStatus !== 'lead' && $newStatus !== 'contact' && $newStatus !== 'junk') {
        header('Location: ../index.php');
        exit;
    }

    try {

        $stmt = $pdo->prepare("SELECT * FROM mohammed_admins WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if (!$user) {
            $_SESSION['converted'] = 'User not found or unauthorized.';
            header('Location: ../index.php');
            exit;
        }

        $stmt = $pdo->prepare("SELECT * FROM mohammed_leads WHERE id = ?");
        $stmt->execute([$leadId]);
        $lead = $stmt->fetch();

        if (!$lead) {
            $_SESSION['converted'] = 'Lead not found.';
            header('Location: ../index.php');
            exit;
        }

        $stmt = $pdo->prepare("UPDATE mohammed_leads SET status = ? WHERE id = ?");
        $stmt->execute([$newStatus, $leadId]);

        $_SESSION['converted'] = "Lead status updated successfully.";
        header('Location: ../index.php');
        exit;

    } catch (PDOException $e) {
        die("Database error: " . $e->getMessage());
    }
} else {
    header('Location: ../index.php');
    exit;
}
?>
