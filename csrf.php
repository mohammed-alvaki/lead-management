<?php
function generate_csrf_token() {
    if (empty($_SESSION['secure_token'])) {
        $_SESSION['secure_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['secure_token'];
}

function validate_csrf_token($token) {
    return $_SESSION['secure_token'] === $token;
}
?>
