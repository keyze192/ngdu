<?php
$page_title = 'Телефонный справочник';
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
require_once '../../includes/header.php';



// Получаем параметры поиска и фильтра
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$department_filter = isset($_GET['department']) ? trim($_GET['department']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 50;
$offset = ($page - 1) * $limit;

// Базовый запрос
$sql_where = "WHERE 1=1";
$params = [];
$types = "";

if (!empty($search)) {
    $sql_where .= " AND (full_name LIKE ? OR department LIKE ? OR position LIKE ? OR phone LIKE ? OR tab_number LIKE ?)";
    $search_param = "%$search%";
    $params = [$search_param, $search_param, $search_param, $search_param, $search_param];
    $types = "sssss";
}

if (!empty($department_filter)) {
    $sql_where .= " AND department = ?";
    $params[] = $department_filter;
    $types .= "s";
}

// Подсчёт общего количества
$count_sql = "SELECT COUNT(*) as total FROM employees $sql_where";
$count_stmt = $conn->prepare($count_sql);
if (!empty($params)) {
    $count_stmt->bind_param($types, ...$params);
}
$count_stmt->execute();
$total_result = $count_stmt->get_result();
$total = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total / $limit);

// Основной запрос с пагинацией
$sql = "SELECT id, tab_number, full_name, department, position, phone, email FROM employees $sql_where ORDER BY department, full_name LIMIT $limit OFFSET $offset";
$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$employees = $stmt->get_result();

// Получаем список отделов для фильтра
$departments_result = $conn->query("SELECT DISTINCT department FROM employees WHERE department IS NOT NULL AND department != '' ORDER BY department");
$departments = [];
while ($row = $departments_result->fetch_assoc()) {
    $departments[] = $row['department'];
}
?>

<div class="section">
    <div class="directory-header">
        <h1>📞 Телефонный справочник</h1>
        <p>Поиск сотрудников НГДУ «Сургутнефть»</p>
    </div>

    <!-- Форма поиска и фильтрации -->
    <div class="filters-bar">
        <form method="GET" class="filters-row">
            <div class="search-box">
                <input type="text" name="search" placeholder="🔍 Поиск по ФИО, отделу, должности, телефону или табельному номеру..." 
                       value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="filter-box">
                <select name="department" onchange="this.form.submit()">
                    <option value="">📁 Все отделы</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?= htmlspecialchars($dept) ?>" <?= $department_filter == $dept ? 'selected' : '' ?>>
                            <?= htmlspecialchars($dept) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <button type="submit" class="btn-search">🔍 Найти</button>
            </div>
            <?php if (!empty($search) || !empty($department_filter)): ?>
                <div>
                    <a href="?" class="reset-btn">🔄 Сбросить</a>
                </div>
            <?php endif; ?>
        </form>
    </div>

    <!-- Статистика -->
    <div class="stats-bar">
        <div class="stats-count">
            📊 Найдено сотрудников: <strong><?= $total ?></strong>
        </div>
        <div class="stats-count">
            📞 Показано: <?= $employees->num_rows ?> из <?= $total ?>
        </div>
    </div>

    <!-- Таблица с сотрудниками -->
    <div class="table-wrapper">
        <?php if ($employees->num_rows > 0): ?>
            <table class="directory-table">
                <thead>
                    <tr>
                        <th>Таб. №</th>
                        <th>Сотрудник</th>
                        <th>Отдел</th>
                        <th>Должность</th>
                        <th>Телефон</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $employees->fetch_assoc()): ?>
                        <tr>
                            <td class="tab-number"><?= htmlspecialchars($row['tab_number'] ?? '—') ?></td>
                            <td>
                                <div class="employee-cell">
                                    <div class="employee-avatar">
                                        <?= mb_substr($row['full_name'], 0, 1) ?>
                                    </div>
                                    <div class="employee-name">
                                        <strong><?= htmlspecialchars($row['full_name']) ?></strong>
                                    </div>
                                </div>
                            </td>
                            <td class="employee-department"><?= htmlspecialchars($row['department'] ?? '—') ?></td>
                            <td class="employee-position"><?= htmlspecialchars($row['position'] ?? '—') ?></td>
                            <td class="employee-phone">
                                <?php if (!empty($row['phone'])): ?>
                                    <a href="tel:<?= $row['phone'] ?>" class="phone-link">
                                        📞 <?= htmlspecialchars($row['phone']) ?>
                                    </a>
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                            <td class="employee-email">
                                <?php if (!empty($row['email'])): ?>
                                    <a href="mailto:<?= $row['email'] ?>" class="email-link">
                                        ✉️ <?= htmlspecialchars($row['email']) ?>
                                    </a>
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state">
                <p>😕 Сотрудники не найдены</p>
                <p>Попробуйте изменить параметры поиска</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Пагинация -->
    <?php if ($total_pages > 1): ?>
    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>&department=<?= urlencode($department_filter) ?>">← Назад</a>
        <?php endif; ?>
        
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <?php if ($i <= 3 || $i > $total_pages - 3 || abs($i - $page) <= 2): ?>
                <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&department=<?= urlencode($department_filter) ?>" 
                   class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
            <?php elseif ($i == 4 && $page > 5 || $i == $total_pages - 3 && $page < $total_pages - 4): ?>
                <span>...</span>
            <?php endif; ?>
        <?php endfor; ?>
        
        <?php if ($page < $total_pages): ?>
            <a href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>&department=<?= urlencode($department_filter) ?>">Вперёд →</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../../includes/footer.php'; ?>