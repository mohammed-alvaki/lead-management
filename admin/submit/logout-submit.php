<?php
require_once '../session-init.php';
session_unset();
session_destroy();

header('Location: ../login.php');
exit;
