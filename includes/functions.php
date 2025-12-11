<?php
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function displayMessage($type, $message) {
    return '<div class="alert alert-' . $type . '">' . $message . '</div>';
}

function redirect($url) {
    header("Location: " . $url);
    exit;
}
?>