<?php
session_start();

if (!isset($_SESSION['admin_logged_substitutions']) || $_SESSION['admin_type'] !== 'substitutions') {
    header('Location: ../../admin.php');
    exit;
}

require_once '../../includes/config.php';
require_once '../../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $substitute_id = intval($_POST['substitute_id']);
    $absent_id = intval($_POST['absent_id']);
    $start_date = $_POST['start_date'];
    $end_date = !empty($_POST['end_date']) ? $_POST['end_date'] : null;
    $reason = $_POST['reason'];
    
    if ($substitute_id && $absent_id && $start_date) {
        $stmt = $conn->prepare("INSERT INTO substitutions (substitute_id, absent_id, start_date, end_date, reason, is_active) VALUES (?, ?, ?, ?, ?, 1)");
        $stmt->bind_param("iisss", $substitute_id, $absent_id, $start_date, $end_date, $reason);
        $stmt->execute();
        header('Location: admin_substitution.php');
        exit;
    }
}

if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM substitutions WHERE id = ?");
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();
    header('Location: admin_substitution.php');
    exit;
}

$employees = $conn->query("SELECT id, full_name, department FROM employees ORDER BY full_name");
$substitutions = $conn->query("
    SELECT s.*, 
           sub.full_name as substitute_name, sub.department as substitute_dept,
           abs.full_name as absent_name, abs.department as absent_dept
    FROM substitutions s
    JOIN employees sub ON sub.id = s.substitute_id
    JOIN employees abs ON abs.id = s.absent_id
    WHERE s.is_active = 1
    ORDER BY s.start_date DESC
");
?>

<div class="section">
    <div class="section-header">
        <h2>🔄 Управление замещениями</h2>
        <a href="../../admin.php?reset=1" class="btn-outline">← Выйти в панель</a>
    </div>
    
    <div class="admin-form-card">
        <h3>➕ Назначить замещение</h3>
        <form method="POST">
            <div class="admin-form-grid">
                <select name="substitute_id" required>
                    <option value="">Кто замещает</option>
                    <?php 
                    $emps = $conn->query("SELECT id, full_name, department FROM employees ORDER BY full_name");
                    while($emp = $emps->fetch_assoc()): ?>
                        <option value="<?= $emp['id'] ?>"><?= htmlspecialchars($emp['full_name']) ?> (<?= htmlspecialchars($emp['department']) ?>)</option>
                    <?php endwhile; ?>
                </select>
                
                <select name="absent_id" required>
                    <option value="">Кого замещает</option>
                    <?php 
                    $emps2 = $conn->query("SELECT id, full_name, department FROM employees ORDER BY full_name");
                    while($emp = $emps2->fetch_assoc()): ?>
                        <option value="<?= $emp['id'] ?>"><?= htmlspecialchars($emp['full_name']) ?> (<?= htmlspecialchars($emp['department']) ?>)</option>
                    <?php endwhile; ?>
                </select>
                
                <input type="date" name="start_date" required>
                <input type="date" name="end_date">
                <select name="reason">
                    <option value="Отпуск">🌴 Отпуск</option>
                    <option value="Больничный">🤒 Больничный</option>
                    <option value="Командировка">✈️ Командировка</option>
                    <option value="Обучение">📚 Обучение</option>
                </select>
            </div>
            <button type="submit" name="save" class="btn" style="margin-top: 20px;">💾 Сохранить</button>
        </form>
    </div>
    
    <div class="admin-table-card">
        <h3>📋 Активные замещения</h3>
        <?php if ($substitutions->num_rows > 0): ?>
            <table class="admin-table">
                <thead>
                    <tr><th>Замещает</th><th>Заменяет</th><th>Период</th><th>Причина</th><th></th></tr>
                </thead>
                <tbody>
                    <?php while($row = $substitutions->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['substitute_name']) ?><br><small><?= htmlspecialchars($row['substitute_dept']) ?></small></td>
                            <td><?= htmlspecialchars($row['absent_name']) ?><br><small><?= htmlspecialchars($row['absent_dept']) ?></small></td>
                            <td>с <?= date('d.m.Y', strtotime($row['start_date'])) ?><?= $row['end_date'] ? ' до ' . date('d.m.Y', strtotime($row['end_date'])) : '' ?></td>
                            <td><?= htmlspecialchars($row['reason']) ?></td>
                            <td><a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Завершить замещение?')" style="color: #E74C3C;">✅ Завершить</a></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state-premium">
                <div class="icon">🔄</div>
                <p>Нет активных замещений</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>