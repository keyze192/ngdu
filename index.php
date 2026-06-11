<?php
$page_title = 'Главная';
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

$today_birthdays = getTodayBirthdays($conn);
$upcoming_birthdays = getUpcomingBirthdays($conn, 7);
?>

<!-- Hero-блок -->
<div class="hero">
    <div class="container">
        <h2>Добро пожаловать в информационный портал</h2>
        <p>НГДУ «Сургутнефть» — старейшее предприятие в структуре ПАО «Сургутнефтегаз»</p>
        <div class="hero-stats">
            <div class="stat-item">
                <div class="stat-number" id="totalEmployeesHero">--</div>
                <div class="stat-label">Сотрудников</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" id="totalDepartmentsHero">--</div>
                <div class="stat-label">Подразделений</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" id="todayBirthdaysHero">--</div>
                <div class="stat-label">Сегодня ДР</div>
            </div>
        </div>
    </div>
</div>

<!-- СЛАЙДШОУ С ПРАВИЛАМИ БЕЗОПАСНОСТИ -->
<div class="slider-section">
    <div class="slider-container">
        <div class="slider-wrapper" id="mainSlider">
            <div class="slide">
                <img src="/surgutneft/assets/images/zapret_telefony_16kh9.svg" alt="Запрет телефонов">
            </div>
            <div class="slide">
                <img src="/surgutneft/assets/images/zapret_fleshki_16kh9.svg" alt="Запрет флешек">
            </div>
            <div class="slide">
                <img src="/surgutneft/assets/images/zapret_fleshki_4kh3.svg" alt="Запрет носителей">
            </div>
            <div class="slide">
                <img src="/surgutneft/assets/images/zapret_telefony_4kh3.svg" alt="Запрет телефонов">
            </div>
            <div class="slide">
                <img src="/surgutneft/assets/images/zapret_parolya_4kh3.svg" alt="Запрет паролей">
            </div>
        </div>
        
        <!-- Кнопки навигации -->
        <button class="slider-btn prev" id="prevSlide">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
        </button>
        <button class="slider-btn next" id="nextSlide">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
        </button>
        
        <!-- Индикаторы (точки) -->
        <div class="slider-dots" id="sliderDots"></div>
    </div>
</div>

<!-- Блок: Сегодняшние именинники -->
<div class="section">
    <div class="section-header">
        <h2>🎂 Сегодня празднуют</h2>
    </div>
    <div class="birthday-grid">
        <?php if ($today_birthdays->num_rows > 0): ?>
            <?php while($row = $today_birthdays->fetch_assoc()): ?>
                <div class="birthday-card today">
                    <div class="birthday-avatar">🎉</div>
                    <div class="birthday-info">
                        <div class="birthday-name"><?= htmlspecialchars($row['full_name']) ?></div>
                        <div class="birthday-dept"><?= htmlspecialchars($row['department'] ?? '—') ?></div>
                        <div class="birthday-position"><?= htmlspecialchars($row['position'] ?? '—') ?></div>
                    </div>
                    <div class="birthday-badge">
                        <span class="badge badge-today">🎂 СЕГОДНЯ!</span>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="empty-message">Сегодня дней рождений нет.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Блок: Ближайшие дни рождения  -->
<div class="section">
    <div class="section-header">
        <h2>📅 Ближайшие дни рождения</h2>
        <a href="/surgutneft/modules/birthdays/index.php" class="btn btn-outline">Все сотрудники →</a>
    </div>
    
    <div class="upcoming-list">
        <?php if ($upcoming_birthdays->num_rows > 0): ?>
            <?php 
            $current_date = new DateTime();
            while($row = $upcoming_birthdays->fetch_assoc()): 
                $birth_date = new DateTime($row['birth_date']);
                $this_year_birth = new DateTime(date('Y') . '-' . $birth_date->format('m-d'));
                if ($this_year_birth < $current_date) {
                    $this_year_birth->modify('+1 year');
                }
                $diff = $current_date->diff($this_year_birth);
                $days_until = $diff->days;
                
                $is_today = ($days_until == 0);
                $is_soon = ($days_until <= 3);
            ?>
                <div class="upcoming-item <?= $is_today ? 'today-item' : ($is_soon ? 'soon-item' : '') ?>">
                    <div class="upcoming-date-box">
                        <div class="upcoming-day"><?= $birth_date->format('d') ?></div>
                        <div class="upcoming-month"><?= $birth_date->format('M') ?></div>
                    </div>
                    <div class="upcoming-info">
                        <div class="upcoming-name"><?= htmlspecialchars($row['full_name']) ?></div>
                        <div class="upcoming-details">
                            <span class="upcoming-dept">🏭 <?= htmlspecialchars($row['department'] ?? '—') ?></span>
                            <span class="upcoming-pos">💼 <?= htmlspecialchars($row['position'] ?? '—') ?></span>
                        </div>
                    </div>
                    <div class="upcoming-days">
                        <?php if ($is_today): ?>
                            <span class="days-badge today-badge">🔥 СЕГОДНЯ!</span>
                        <?php elseif ($days_until == 1): ?>
                            <span class="days-badge soon-badge">⏰ ЗАВТРА!</span>
                        <?php else: ?>
                            <span class="days-badge">через <?= $days_until ?> дн.</span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="empty-message">Ближайших дней рождений нет.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Блок: Быстрый доступ -->
<div class="section">
    <div class="section-header">
        <h2>⚡ Быстрый доступ</h2>
    </div>
    <div class="quick-links">
        <a href="<?= SITE_URL ?>/modules/birthdays/index.php" class="btn">🎂 Дни рождения</a>
        <a href="<?= SITE_URL ?>/modules/directory/index.php " class="btn btn-outline">📞 Телефонный справочник</a>
        <a href="/modules/documents/" class="btn btn-outline">📁 Документы</a>
    </div>
</div>

<script>
// Загрузка динамической статистики
fetch('/modules/birthdays/api.php?action=stats')
    .then(response => response.json())
    .then(data => {
        if (data.total) document.getElementById('statTotal').innerText = data.total;
        if (data.departments) document.getElementById('statDepts').innerText = data.departments;
        if (data.month_birthdays) document.getElementById('statMonth').innerText = data.month_birthdays;
    })
    .catch(err => console.error('Ошибка загрузки статистики', err));
</script>

<?php require_once 'includes/footer.php'; ?>