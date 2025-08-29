<?php

if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header('Location: /multi-pages/lead-management/admin/login.php');
    exit;
}
