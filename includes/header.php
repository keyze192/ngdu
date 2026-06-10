<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?> - <?= $page_title ?? 'Информационный портал' ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/surgutneft/css/style.css">
</head>
<body>

<header class="header">
    <div class="container">
        <div class="logo">
            <h1>🏭 НГДУ «Сургутнефть»</h1>
            <p>Информационный портал</p>
        </div>
    </div>
</header>

<nav class="nav">
    <div class="container">
        <ul>
            <li><a href="/surgutneft/index.php">🏠 Главная</a></li>
            <li><a href="/surgutneft/modules/birthdays/index.php">🎂 Дни рождения</a></li>
            <li><a href="/surgutneft/modules/directory/index.php">📞 Телефонный справочник</a></li>
            <li><a href="/surgutneft/modules/employees/substitution.php">🔄 Замещение сотрудников</a></li>
            <li><a href="/surgutneft/modules/ooop/index.php">🏖️ ОООП</a></li>
            <li><a href="/surgutneft/modules/profkom/index.php">👥 Профком</a></li>
            <li><a href="/surgutneft/modules/schedule/index.php">📅 График совещаний</a></li>
            <li><a href="/surgutneft/modules/documents/index.php">📁 Документы</a></li>
        </ul>
    </div>
</nav>

<main class="main">
    <div class="container">

<script>
function loadStats() {
    fetch('/surgutneft/modules/birthdays/api.php?action=stats')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const totalEl = document.getElementById('totalEmployeesHero');
                const deptsEl = document.getElementById('totalDepartmentsHero');
                const todayEl = document.getElementById('todayBirthdaysHero');
                if (totalEl) totalEl.innerText = data.total;
                if (deptsEl) deptsEl.innerText = data.departments;
                if (todayEl) todayEl.innerText = data.today;
            }
        })
        .catch(err => console.error('API error:', err));
}
document.addEventListener('DOMContentLoaded', loadStats);
</script>