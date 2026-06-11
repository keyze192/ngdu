<?php
session_start();

// Массив с админками и их паролями
$admins = [
    'employees' => [
        'name' => 'Сотрудники',
        'description' => 'Добавление, редактирование и удаление сотрудников',
        'icon' => '👥',
        'color' => '#1E4A6E',
        'password' => 'surgut2025',
        'file' => 'admin_employees.php'
    ],
    'substitutions' => [
        'name' => 'Замещения',
        'description' => 'Назначение и управление замещениями сотрудников',
        'icon' => '🔄',
        'color' => '#2C6F9E',
        'password' => 'zam2025',
        'file' => 'modules/employees/admin_substitution.php'
    ],
    'meetings' => [
        'name' => 'Совещания',
        'description' => 'Управление графиком совещаний и планерок',
        'icon' => '📅',
        'color' => '#C9A84C',
        'password' => 'meet2025',
        'file' => 'modules/schedule/admin.php'
    ]
];

// Обработка выбора админки
if (isset($_GET['select']) && isset($admins[$_GET['select']])) {
    $_SESSION['selected_admin'] = $_GET['select'];
    header('Location: admin.php');
    exit;
}

// Обработка входа в админку
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $selected = $_SESSION['selected_admin'] ?? null;
    if ($selected && isset($admins[$selected])) {
        if ($_POST['password'] === $admins[$selected]['password']) {
            $_SESSION['admin_logged_' . $selected] = true;
            $_SESSION['admin_type'] = $selected;
            header('Location: ' . $admins[$selected]['file']);
            exit;
        } else {
            $error = "Неверный пароль для раздела «{$admins[$selected]['name']}»";
        }
    }
}

// Сброс выбора
if (isset($_GET['reset'])) {
    unset($_SESSION['selected_admin']);
    header('Location: admin.php');
    exit;
}

$selected_admin = $_SESSION['selected_admin'] ?? null;
$selected_data = $selected_admin ? $admins[$selected_admin] : null;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель - НГДУ Сургутнефть</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="admin-body">
    <div class="admin-container">
        
        <?php if (!$selected_data): ?>
            <div class="admin-header">
                <h1>🏭 Панель управления</h1>
                <p>Выберите раздел для управления</p>
            </div>
            <div class="admin-grid">
                <?php foreach ($admins as $key => $admin): ?>
                    <div class="admin-card" onclick="location.href='?select=<?= $key ?>'">
                        <div class="admin-icon"><?= $admin['icon'] ?></div>
                        <h3 style="color: <?= $admin['color'] ?>"><?= $admin['name'] ?></h3>
                        <p><?= $admin['description'] ?></p>
                        <span class="admin-badge">🔐 Требуется пароль</span>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="admin-hint">🔒 Каждый раздел защищен своим паролем</div>
        <?php else: ?>
            <div class="password-box">
                <a href="?reset=1" class="back-link">← Вернуться к выбору</a>
                <div class="selected-icon"><?= $selected_data['icon'] ?></div>
                <h3><?= $selected_data['name'] ?></h3>
                <div class="selected-desc"><?= $selected_data['description'] ?></div>
                <?php if (isset($error)): ?>
                    <div class="error-message">❌ <?= $error ?></div>
                <?php endif; ?>
                <form method="POST">
                    <input type="password" name="password" placeholder="Введите пароль" autofocus>
                    <button type="submit" name="login">🔓 Войти в раздел</button>
                </form>
            </div>
        <?php endif; ?>
        
    </div>
</body>
</html>