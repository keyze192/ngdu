<?php
$page_title = 'График совещаний';
require_once '../../includes/config.php';
require_once '../../includes/header.php';
?>

<div class="page-container">
    <div class="section">
        <div class="section-header">
            <h2>📅 График совещаний НГДУ «Сургутнефть»</h2>
        </div>
        
        <div class="filter-bar">
            <select id="weekFilter" class="filter-select">
                <option value="0">📅 Текущая неделя</option>
                <option value="1">📅 Следующая неделя</option>
            </select>
        </div>
        
        <div id="scheduleContent">
            <div class="placeholder-block">
                <div class="placeholder-icon">📊</div>
                <h3>График совещаний на неделю</h3>
                <p>Данные загружаются из корпоративной системы...</p>
                <p>Актуальный график можно посмотреть в PDF</p>
                <a href="#" class="btn btn-gold">📄 Открыть PDF</a>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('weekFilter')?.addEventListener('change', function() {
    const container = document.getElementById('scheduleContent');
    if (container) {
        container.innerHTML = '<div class="placeholder-block"><div class="placeholder-icon">🔄</div><h3>Загрузка...</h3><p>Обновление графика совещаний</p></div>';
        setTimeout(() => {
            window.open('/surgutneft/assets/docs/Graf_sov.pdf', '_blank');
            location.reload();
        }, 800);
    }
});
</script>

<?php require_once '../../includes/footer.php'; ?>