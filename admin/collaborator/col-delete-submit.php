<?php
require_once '../session-init.php';
require_once './../admin-auth.php';
require_once '../../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);

    try {
        $stmt = $pdo->prepare("DELETE FROM mohammed_collaborators WHERE id = ?");
        $stmt->execute([$id]);

        $_SESSION['deleted'] = true;
        header('Location: ./collaborators.php');
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    header('Location: ./collaborators.php');
    exit;
}
