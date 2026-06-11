<?php
$page_title = 'Замещение сотрудников';
require_once '../../includes/config.php';
require_once '../../includes/header.php';

$substitutions = $conn->query("
    SELECT s.*, 
           sub.full_name as substitute_name, sub.department as substitute_dept, sub.position as substitute_pos,
           abs.full_name as absent_name, abs.department as absent_dept, abs.position as absent_pos
    FROM substitutions s
    JOIN employees sub ON sub.id = s.substitute_id
    JOIN employees abs ON abs.id = s.absent_id
    WHERE s.is_active = 1 AND (s.end_date IS NULL OR s.end_date >= CURDATE())
    ORDER BY s.start_date ASC
");
?>

<div class="page-container">
    <div class="section">
        <div class="section-header">
            <h2>🔄 Замещение сотрудников</h2>
            <p>Кто временно исполняет обязанности отсутствующих коллег</p>
        </div>
        
        <?php if ($substitutions->num_rows > 0): ?>
            <div class="substitution-list">
                <?php while($row = $substitutions->fetch_assoc()): ?>
                    <div class="substitution-item">
                        <div class="substitution-person">
                            <div class="person-avatar">👤</div>
                            <div class="person-info">
                                <div class="person-name"><?= htmlspecialchars($row['substitute_name']) ?></div>
                                <div class="person-dept"><?= htmlspecialchars($row['substitute_dept']) ?></div>
                                <div class="person-position"><?= htmlspecialchars($row['substitute_pos']) ?></div>
                            </div>
                        </div>
                        <div class="substitution-arrow"><span>→ ЗАМЕЩАЕТ →</span></div>
                        <div class="substitution-person">
                            <div class="person-avatar absent">📌</div>
                            <div class="person-info">
                                <div class="person-name"><?= htmlspecialchars($row['absent_name']) ?></div>
                                <div class="person-dept"><?= htmlspecialchars($row['absent_dept']) ?></div>
                                <div class="person-position"><?= htmlspecialchars($row['absent_pos']) ?></div>
                            </div>
                        </div>
                        <div class="substitution-details">
                            <span>📅 с <?= date('d.m.Y', strtotime($row['start_date'])) ?></span>
                            <?php if($row['end_date']): ?>
                                <span>до <?= date('d.m.Y', strtotime($row['end_date'])) ?></span>
                            <?php endif; ?>
                            <span class="reason">📌 <?= htmlspecialchars($row['reason']) ?></span>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state-text">
                <div class="empty-state-icon">🔄</div>
                <p>Нет активных замещений</p>
                <small>На данный момент все сотрудники на своих местах</small>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>