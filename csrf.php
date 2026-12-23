<?php
// Formun gerçekten bu siteden gönderildiğini doğrulayan CSRF yardımcıları.
// Kullanmadan önce session_start() çağrılmış olmalıdır.

function csrf_token() {
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}

function csrf_gecerli() {
    $gelen = $_POST["csrf_token"] ?? null;
    return is_string($gelen) && hash_equals(csrf_token(), $gelen);
}
