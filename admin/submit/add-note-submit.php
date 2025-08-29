<?php
require_once '../session-init.php';
require_once '../../db.php';
require '../../csrf.php';

$token = generate_csrf_token();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
     if (!validate_csrf_token($_POST['secure_token'])) {
        die("Invalid request!");
    }
    
    $lead_id = $_POST['lead_id'];
    $note = $_POST['note'];

    if ($lead_id && $note !== '') {
        $stmt = $pdo->prepare("UPDATE mohammed_leads SET note = ? WHERE id = ?");
        $stmt->execute([$note, $lead_id]);

        $_SESSION['note_updated'] = true;
    }
}

header('Location: ../index.php');
exit;
?>
