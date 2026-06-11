<?php
session_start();

if (!isset($_SESSION['admin_logged_employees']) || $_SESSION['admin_type'] !== 'employees') {
    header('Location: admin.php');
    exit;
}

require_once 'includes/config.php';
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
    header('Location: admin_employees.php');
    exit;
}

if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM employees WHERE id = ?");
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();
    header('Location: admin_employees.php');
    exit;
}

$employees = $conn->query("SELECT * FROM employees ORDER BY tab_number");
?>

<div class="section">
    <div class="section-header">
        <h2>👥 Управление сотрудниками</h2>
        <a href="admin.php?reset=1" class="btn-outline">← Выйти в панель</a>
    </div>
    
    <div class="admin-form-card">
        <h3>➕ Добавить сотрудника</h3>
        <form method="POST">
            <div class="admin-form-grid">
                <input type="text" name="tab_number" placeholder="Табельный номер">
                <input type="text" name="full_name" placeholder="ФИО" required>
                <input type="date" name="birth_date">
                <input type="text" name="department" placeholder="Отдел">
                <input type="text" name="position" placeholder="Должность">
                <input type="text" name="phone" placeholder="Телефон">
                <input type="email" name="email" placeholder="Email">
            </div>
            <button type="submit" name="add" class="btn" style="margin-top: 20px;">💾 Сохранить</button>
        </form>
    </div>
    
    <div class="admin-table-card">
        <h3>📋 Список сотрудников</h3>
        <table class="admin-table">
            <thead>
                <tr><th>Таб.№</th><th>ФИО</th><th>Отдел</th><th>Должность</th><th>Телефон</th><th></th></tr>
            </thead>
            <tbody>
                <?php while($row = $employees->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['tab_number'] ?? '—') ?></td>
                    <td><strong><?= htmlspecialchars($row['full_name']) ?></strong></td>
                    <td><?= htmlspecialchars($row['department'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($row['position'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($row['phone'] ?? '—') ?></td>
                    <td><a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Удалить?')" style="color: #E74C3C;">🗑️</a></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>