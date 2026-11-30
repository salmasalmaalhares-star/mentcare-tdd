
<?php
function isValidEmail($email) {
    if (!is_string($email)) {
        return false;
    }
    $cleanEmail = trim($email);
    if ($cleanEmail === '') {
        return false;
    }
    return filter_var($cleanEmail, FILTER_VALIDATE_EMAIL) !== false;
}
?>