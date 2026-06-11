<?php
session_start();

if (!isset($_SESSION['admin_logged_meetings']) || $_SESSION['admin_type'] !== 'meetings') {
    header('Location: ../../admin.php');
    exit;
}

require_once '../../includes/config.php';
require_once '../../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $stmt = $conn->prepare("INSERT INTO meetings (title, description, day_of_week, meeting_time, location, organizer, meeting_type) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $_POST['title'], $_POST['description'], $_POST['day_of_week'], $_POST['meeting_time'], $_POST['location'], $_POST['organizer'], $_POST['meeting_type']);
    $stmt->execute();
    header('Location: admin.php');
    exit;
}

if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM meetings WHERE id = ?");
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();
    header('Location: admin.php');
    exit;
}

$meetings = $conn->query("SELECT * FROM meetings ORDER BY day_of_week, meeting_time");
$days = ['monday'=>'Понедельник', 'tuesday'=>'Вторник', 'wednesday'=>'Среда', 'thursday'=>'Четверг', 'friday'=>'Пятница'];
?>

<div class="section">
    <div class="section-header">
        <h2>📅 Управление совещаниями</h2>
        <a href="../../admin.php?reset=1" class="btn-outline">← Выйти в панель</a>
    </div>

    <div class="admin-form-card">
        <h3>➕ Добавить совещание</h3>
        <form method="POST">
            <div class="admin-form-grid">
                <input type="text" name="title" placeholder="Название" required>
                <textarea name="description" placeholder="Описание" rows="2"></textarea>
                <select name="day_of_week" required>
                    <option value="">День недели</option>
                    <option value="monday">Понедельник</option>
                    <option value="tuesday">Вторник</option>
                    <option value="wednesday">Среда</option>
                    <option value="thursday">Четверг</option>
                    <option value="friday">Пятница</option>
                </select>
                <input type="time" name="meeting_time" required>
                <input type="text" name="location" placeholder="Место (кабинет)">
                <input type="text" name="organizer" placeholder="Организатор">
                <select name="meeting_type">
                    <option value="mandatory">⭐ Обязательное</option>
                    <option value="optional">📋 По желанию</option>
                    <option value="daily">🔄 Ежедневное</option>
                </select>
            </div>
            <button type="submit" name="add" class="btn" style="margin-top: 20px;">💾 Сохранить</button>
        </form>
    </div>
    
    <div class="admin-table-card">
        <h3>📋 Список совещаний</h3>
        <?php if ($meetings->num_rows > 0): ?>
            <table class="admin-table">
                <thead>
                    <tr><th>День</th><th>Время</th><th>Название</th><th>Место</th><th></th></tr>
                </thead>
                <tbody>
                    <?php while($row = $meetings->fetch_assoc()): ?>
                        <tr>
                            <td><?= $days[$row['day_of_week']] ?></td>
                            <td><?= date('H:i', strtotime($row['meeting_time'])) ?></td>
                            <td><strong><?= htmlspecialchars($row['title']) ?></strong><br><small><?= htmlspecialchars($row['description']) ?></small></td>
                            <td><?= htmlspecialchars($row['location'] ?? '—') ?></td>
                            <td><a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Удалить?')" style="color: #E74C3C;">🗑️</a></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state-premium">
                <div class="icon">📅</div>
                <p>Нет добавленных совещаний</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>