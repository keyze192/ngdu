<?php
$page_title = 'Дни рождения';
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
require_once '../../includes/header.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 50;
$offset = ($page - 1) * $limit;
$total = getTotalEmployees($conn);
$total_pages = ceil($total / $limit);
$employees = getAllEmployees($conn, $limit, $offset);

$current_month = date('m');
$month_name = ['', 'Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь', 'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'];
$month_birthdays = 0;
$month_result = $conn->query("SELECT COUNT(*) as cnt FROM employees WHERE DATE_FORMAT(birth_date, '%m') = '$current_month'");
if ($month_result) {
    $month_birthdays = $month_result->fetch_assoc()['cnt'];
}
?>

<div class="birthdays-page">
    <div class="birthdays-header">
        <h1>🎂 Дни рождения сотрудников</h1>
        <p>Все сотрудники НГДУ «Сургутнефть»</p>
    </div>

    <div class="birthdays-stats">
        <div class="stat-card">
            <div class="stat-number"><?= $total ?></div>
            <div class="stat-label">Всего сотрудников</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $month_birthdays ?></div>
            <div class="stat-label">Именинников в <?= $month_name[(int)$current_month] ?></div>
        </div>
    </div>

    <div class="table-container">
        <table class="birthdays-table">
            <thead>
                <tr><th>Таб. №</th><th>ФИО</th><th>Дата рождения</th><th>Отдел</th><th>Должность</th></tr>
            </thead>
            <tbody>
                <?php if ($employees->num_rows > 0): ?>
                    <?php while($row = $employees->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['tab_number'] ?? '—') ?></td>
                            <td><strong><?= htmlspecialchars($row['full_name']) ?></strong></td>
                            <td><?= !empty($row['birth_date']) ? '<span class="birthday-date">🎂 ' . date('d.m', strtotime($row['birth_date'])) . '</span>' : '<span class="no-date">—</span>' ?></td>
                            <td><?= htmlspecialchars($row['department'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($row['position'] ?? '—') ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr class="empty-row"><td colspan="5"><div class="empty-state"><div class="empty-icon">😕</div><p>Нет данных о сотрудниках</p><small>Добавьте сотрудников через админ-панель</small></div></td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($total_pages > 1): ?>
    <div class="pagination">
        <?php if ($page > 1): ?><a href="?page=<?= $page-1 ?>">← Назад</a><?php endif; ?>
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <?php if ($i <= 2 || $i > $total_pages - 2 || abs($i - $page) <= 2): ?>
                <a href="?page=<?= $i ?>" class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
            <?php elseif ($i == 3 && $page > 4 || $i == $total_pages - 2 && $page < $total_pages - 3): ?>
                <span>...</span>
            <?php endif; ?>
        <?php endfor; ?>
        <?php if ($page < $total_pages): ?><a href="?page=<?= $page+1 ?>">Вперёд →</a><?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../../includes/footer.php'; ?>