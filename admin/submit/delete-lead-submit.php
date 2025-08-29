<?php
require_once '../session-init.php';
require_once '../admin-auth.php'; 
require_once '../../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);

    try {
        $stmt = $pdo->prepare("DELETE FROM mohammed_leads WHERE id = ?");
        $stmt->execute([$id]);

        $_SESSION['deleted'] = true;
        header('Location: ../index.php');
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
    
} else {
    header('Location: ../index.php');
    exit;
}
