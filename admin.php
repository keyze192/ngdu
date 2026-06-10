<?php
session_start();

// Простейшая авторизация (пароль прямо в коде)
$correct_user = 'admin';
$correct_pass = 'surgut2025';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    if ($_POST['username'] === $correct_user && $_POST['password'] === $correct_pass) {
        $_SESSION['admin_logged'] = true;
        $_SESSION['admin_user'] = $correct_user;
        // Перенаправляем, чтобы убрать повторную отправку формы
        header('Location: admin.php');
        exit;
    } else {
        $error = "Неверный логин или пароль";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

// Если не авторизован — показываем форму входа
if (!isset($_SESSION['admin_logged'])) {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Вход в админ-панель</title>
        <link rel="stylesheet" href="css/style.css">
        <style>
            .login-box {
                max-width: 400px;
                margin: 100px auto;
                padding: 40px;
                background: white;
                border-radius: 24px;
                text-align: center;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            }
            .login-box input {
                width: 100%;
                padding: 12px;
                margin: 10px 0;
                border: 1px solid #ddd;
                border-radius: 8px;
                font-size: 16px;
            }
            .login-box button {
                width: 100%;
                padding: 12px;
                background: #1E4A6E;
                color: white;
                border: none;
                border-radius: 8px;
                font-size: 16px;
                cursor: pointer;
                margin-top: 10px;
            }
            .login-box button:hover {
                background: #2C6F9E;
            }
            .error {
                color: red;
                margin-bottom: 15px;
            }
        </style>
    </head>
    <body style="background: #F0F4F8;">
        <div class="login-box">
            <h2 style="color: #1E4A6E;">🔐 Вход в админку</h2>
            <?php if (isset($error)): ?>
                <div class="error"><?= $error ?></div>
            <?php endif; ?>
            <form method="POST">
                <input type="text" name="username" placeholder="Логин" required autofocus>
                <input type="password" name="password" placeholder="Пароль" required>
                <button type="submit" name="login">Войти</button>
            </form>
            <p style="margin-top: 20px; color:#999; font-size: 14px;">Логин: admin | Пароль: surgut2025</p>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// ========== ДАЛЬШЕ ИДЁТ КОД АДМИНКИ ПОСЛЕ УСПЕШНОГО ВХОДА ==========

require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

// Добавление сотрудника
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $stmt = $conn->prepare("INSERT INTO employees (tab_number, full_name, birth_date, department, position, phone, email) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", 
        $_POST['tab_number'], 
        $_POST['full_name'], 
        $_POST['birth_date'], 
        $_POST['department'], 
        $_POST['position'], 
        $_POST['phone'], 
        $_POST['email']
    );
    $stmt->execute();
    header('Location: admin.php');
    exit;
}

// Удаление сотрудника
if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM employees WHERE id = ?");
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();
    header('Location: admin.php');
    exit;
}

$employees = $conn->query("SELECT * FROM employees ORDER BY tab_number");
?>

<style>
    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 15px;
    }
    .form-grid input, .form-grid select {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
    }
    .btn-small {
        background: #E74C3C;
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        text-decoration: none;
        font-size: 12px;
    }
    .btn-small:hover {
        background: #c0392b;
    }
    .data-table {
        width: 100%;
        border-collapse: collapse;
    }
    .data-table th, .data-table td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }
    .data-table th {
        background: #1E4A6E;
        color: white;
    }
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .btn-outline {
        background: #6c757d;
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
    }
    .btn-outline:hover {
        background: #5a6268;
    }
    .btn {
        background: #1E4A6E;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
    }
    .btn:hover {
        background: #2C6F9E;
    }
</style>

<div class="section">
    <div class="section-header">
        <h2>➕ Добавить сотрудника</h2>
        <a href="?logout=1" class="btn-outline">🚪 Выйти</a>
    </div>
    
    <form method="POST">
        <div class="form-grid">
            <input type="text" name="tab_number" placeholder="👤 Табельный номер" required>
            <input type="text" name="full_name" placeholder="📛 ФИО" required>
            <input type="date" name="birth_date" required>
            <input type="text" name="department" placeholder="🏭 Отдел/Цех">
            <input type="text" name="position" placeholder="💼 Должность">
            <input type="text" name="phone" placeholder="📞 Телефон">
            <input type="email" name="email" placeholder="✉️ Email">
        </div>
        <button type="submit" name="add" class="btn" style="margin-top: 20px;">💾 Сохранить сотрудника</button>
    </form>
</div>

<div class="section">
    <div class="section-header">
        <h2>📋 Список сотрудников (<?= $employees->num_rows ?>)</h2>
    </div>
    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Таб. №</th>
                    <th>ФИО</th>
                    <th>Дата рождения</th>
                    <th>Отдел</th>
                    <th>Должность</th>
                    <th>Телефон</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
            <?php while($row = $employees->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['tab_number'] ?? '—') ?></td>
                <td><strong><?= htmlspecialchars($row['full_name']) ?></strong></td>
                <td><?= date('d.m.Y', strtotime($row['birth_date'])) ?></td>
                <td><?= htmlspecialchars($row['department'] ?? '—') ?></td>
                <td><?= htmlspecialchars($row['position'] ?? '—') ?></td>
                <td><?= htmlspecialchars($row['phone'] ?? '—') ?></td>
                <td><a href="?delete=<?= $row['id'] ?>" class="btn-small" onclick="return confirm('Удалить сотрудника?')">🗑️ Удалить</a></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>