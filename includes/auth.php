<?php
// includes/auth.php - безопасная авторизация
session_start();

// Хэш пароля "surgut2025" (сгенерирован через password_hash)
// Можете сгенерировать свой через: echo password_hash('surgut2025', PASSWORD_DEFAULT);
define('ADMIN_PASSWORD_HASH', '$2y$10$YourHashHere'); // ЗАМЕНИТЕ на реальный хэш!

function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === true;
}

function loginAdmin($password) {
    if (password_verify($password, ADMIN_PASSWORD_HASH)) {
        $_SESSION['admin_logged'] = true;
        $_SESSION['admin_login_time'] = time();
        return true;
    }
    return false;
}

function logoutAdmin() {
    session_destroy();
}

// Проверка времени сессии (закрытие через 8 часов бездействия)
function checkSessionTimeout() {
    if (isset($_SESSION['admin_login_time']) && (time() - $_SESSION['admin_login_time'] > 28800)) {
        logoutAdmin();
        return false;
    }
    return true;
}
?>