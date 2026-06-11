<?php
session_start();

// Пароль для входа в хаб
$hub_password = 'surgut2025';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['access'])) {
    if ($_POST['secret'] === $hub_password) {
        $_SESSION['hub_access'] = true;
    }
}

if (!isset($_SESSION['hub_access'])) {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Доступ</title>
        <link rel="stylesheet" href="css/style.css">
        <style>
            body {
                background: linear-gradient(135deg, #1E4A6E, #0F3550);
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
            }
            .access-box {
                background: white;
                border-radius: 24px;
                padding: 40px;
                width: 350px;
                text-align: center;
            }
            .access-box input {
                width: 100%;
                padding: 12px;
                margin: 15px 0;
                border: 2px solid #ddd;
                border-radius: 12px;
                text-align: center;
            }
            .access-box button {
                background: #1E4A6E;
                color: white;
                padding: 12px;
                border: none;
                border-radius: 12px;
                width: 100%;
                cursor: pointer;
            }
        </style>
    </head>
    <body>
        <div class="access-box">
            <h2>🔐 Введите пароль</h2>
            <form method="POST">
                <input type="password" name="secret" placeholder="Пароль" autofocus>
                <button type="submit" name="access">Войти</button>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Админ-хаб</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .admin-hub {
            max-width: 1200px;
            margin: 50px auto;
            padding: 20px;
        }
        .hub-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .hub-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }
        .hub-card {
            background: white;
            border-radius: 24px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            text-decoration: none;
            color: inherit;
            display: block;
        }
        .hub-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }
        .hub-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }
        .hub-card h3 {
            color: #1E4A6E;
            margin-bottom: 10px;
        }
        .hub-card p {
            color: #666;
            font-size: 14px;
        }
        .logout-btn {
            background: #E74C3C;
            color: white;
            padding: 10px 20px;
            border-radius: 30px;
            text-decoration: none;
        }
        .logout-btn:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>
    <div class="admin-hub">
        <div class="hub-header">
            <h1>🏭 Панель управления</h1>
            <a href="?logout=1" class="logout-btn">🚪 Выйти</a>
        </div>
        
        <div class="hub-cards">
            <a href="admin.php" class="hub-card">
                <div class="hub-icon">👥</div>
                <h3>Сотрудники</h3>
                <p>Добавление, редактирование, удаление сотрудников</p>
            </a>
            
            <a href="modules/employees/admin_substitution.php" class="hub-card">
                <div class="hub-icon">🔄</div>
                <h3>Замещения</h3>
                <p>Управление замещением сотрудников</p>
            </a>
            
            <a href="modules/schedule/admin.php" class="hub-card">
                <div class="hub-icon">📅</div>
                <h3>Совещания</h3>
                <p>График совещаний и планерок</p>
            </a>
        </div>
    </div>
</body>
</html>
