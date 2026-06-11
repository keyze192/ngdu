<?php
$page_title = 'График совещаний';
require_once '../../includes/config.php';
require_once '../../includes/header.php';

// Текущая дата для календаря
$current_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
$current_week_start = date('Y-m-d', strtotime('monday this week', strtotime($current_date)));
$current_week_end = date('Y-m-d', strtotime('sunday this week', strtotime($current_date)));

// Получаем неделю вперед/назад
$prev_week = date('Y-m-d', strtotime($current_week_start . ' -7 days'));
$next_week = date('Y-m-d', strtotime($current_week_start . ' +7 days'));

// Данные совещаний (в реальном проекте - из БД)
$meetings = [
    // Понедельник
    ['day' => 'monday', 'time' => '09:00', 'title' => 'Планерка руководства', 'room' => 'Зал заседаний (каб. 201)', 'organizer' => 'Главный инженер', 'type' => 'mandatory', 'repeat' => 'weekly'],
    ['day' => 'monday', 'time' => '11:00', 'title' => 'Совещание по производственной безопасности', 'room' => 'Кабинет ОТ и ПБ (каб. 115)', 'organizer' => 'Отдел охраны труда', 'type' => 'mandatory', 'repeat' => 'weekly'],
    ['day' => 'monday', 'time' => '14:00', 'title' => 'Оперативное совещание диспетчерской службы', 'room' => 'Диспетчерская (каб. 101)', 'organizer' => 'Диспетчерская служба', 'type' => 'daily', 'repeat' => 'daily'],
    
    // Вторник
    ['day' => 'tuesday', 'time' => '10:00', 'title' => 'Совещание по капитальному ремонту скважин', 'room' => 'Конференц-зал (каб. 305)', 'organizer' => 'ЦКРС', 'type' => 'mandatory', 'repeat' => 'weekly'],
    ['day' => 'tuesday', 'time' => '15:00', 'title' => 'Заседание профкома', 'room' => 'Профком (каб. 207)', 'organizer' => 'Председатель ППО', 'type' => 'optional', 'repeat' => 'biweekly'],
    
    // Среда
    ['day' => 'wednesday', 'time' => '09:30', 'title' => 'Техническое совещание', 'room' => 'Зал заседаний (каб. 201)', 'organizer' => 'Технический отдел', 'type' => 'mandatory', 'repeat' => 'weekly'],
    ['day' => 'wednesday', 'time' => '13:00', 'title' => 'Совещание по экономике и финансам', 'room' => 'Финансовый отдел (каб. 405)', 'organizer' => 'Финансовый директор', 'type' => 'mandatory', 'repeat' => 'weekly'],
    ['day' => 'wednesday', 'time' => '16:00', 'title' => 'Штаб по подготовке к зиме', 'room' => 'Зал заседаний (каб. 201)', 'organizer' => 'Главный инженер', 'type' => 'seasonal', 'repeat' => 'weekly'],
    
    // Четверг
    ['day' => 'thursday', 'time' => '10:00', 'title' => 'Совещание по материально-техническому снабжению', 'room' => 'Отдел снабжения (каб. 310)', 'organizer' => 'Начальник ОМТС', 'type' => 'optional', 'repeat' => 'weekly'],
    ['day' => 'thursday', 'time' => '14:00', 'title' => 'IT-совещание', 'room' => 'IT-отдел (каб. 508)', 'organizer' => 'Руководитель ИТ', 'type' => 'optional', 'repeat' => 'weekly'],
    
    // Пятница
    ['day' => 'friday', 'time' => '09:00', 'title' => 'Итоговая планерка недели', 'room' => 'Зал заседаний (каб. 201)', 'organizer' => 'Начальник управления', 'type' => 'mandatory', 'repeat' => 'weekly'],
    ['day' => 'friday', 'time' => '11:30', 'title' => 'Совещание по охране окружающей среды', 'room' => 'Экологический отдел (каб. 125)', 'organizer' => 'Главный эколог', 'type' => 'mandatory', 'repeat' => 'weekly'],
    ['day' => 'friday', 'time' => '15:00', 'title' => 'Планерка выходного дня', 'room' => 'Диспетчерская (каб. 101)', 'organizer' => 'Диспетчерская служба', 'type' => 'daily', 'repeat' => 'daily'],
];

// Функция для получения совещаний на конкретный день
function getMeetingsForDay($day, $meetings) {
    $result = [];
    foreach ($meetings as $meeting) {
        if ($meeting['day'] === $day) {
            $result[] = $meeting;
        }
    }
    return $result;
}

// Дни недели на русском
$days_ru = [
    'monday' => 'Понедельник',
    'tuesday' => 'Вторник',
    'wednesday' => 'Среда',
    'thursday' => 'Четверг',
    'friday' => 'Пятница',
];

// Типы совещаний
$type_config = [
    'mandatory' => ['icon' => '⭐', 'color' => '#C9A84C', 'bg' => 'rgba(201,168,76,0.1)', 'label' => 'Обязательное'],
    'optional' => ['icon' => '📋', 'color' => '#2C6F9E', 'bg' => 'rgba(44,111,158,0.08)', 'label' => 'По желанию'],
    'daily' => ['icon' => '🔄', 'color' => '#27AE60', 'bg' => 'rgba(39,174,96,0.08)', 'label' => 'Ежедневно'],
    'seasonal' => ['icon' => '❄️', 'color' => '#E67E22', 'bg' => 'rgba(230,126,34,0.08)', 'label' => 'Сезонное'],
    'biweekly' => ['icon' => '📅', 'color' => '#8E44AD', 'bg' => 'rgba(142,68,173,0.08)', 'label' => 'Раз в 2 недели'],
];

$repeat_labels = [
    'daily' => 'Ежедневно',
    'weekly' => 'Еженедельно',
    'biweekly' => 'Раз в 2 недели',
    'seasonal' => 'Сезонное'
];

$week_days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];
$today_name = strtolower(date('l'));
?>

<div class="container">
    <!-- Заголовок -->
    <div class="schedule-header">
        <h1>📅 График совещаний и планерок</h1>
        <p>НГДУ «Сургутнефть» — актуальное расписание на неделю</p>
    </div>
    
    <!-- Навигация по неделям -->
    <div class="week-navigation">
        <a href="?date=<?= $prev_week ?>" class="week-nav-btn">← Предыдущая неделя</a>
        <div class="week-info">
            <div class="week-dates">
                <?= date('d', strtotime($current_week_start)) ?> — <?= date('d.m.Y', strtotime($current_week_end)) ?>
            </div>
            <div class="week-range">
                <?= date('j F', strtotime($current_week_start)) ?> — <?= date('j F Y', strtotime($current_week_end)) ?>
            </div>
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <a href="?date=<?= date('Y-m-d') ?>" class="today-btn">📅 Сегодня</a>
            <a href="?date=<?= $next_week ?>" class="week-nav-btn next">Следующая неделя →</a>
        </div>
    </div>
    
    <!-- Фильтры -->
    <div class="filters-section">
        <div class="filter-group">
            <button class="filter-chip active" data-filter="all">📌 Все</button>
            <button class="filter-chip" data-filter="mandatory">⭐ Обязательные</button>
            <button class="filter-chip" data-filter="optional">📋 По желанию</button>
            <button class="filter-chip" data-filter="daily">🔄 Ежедневные</button>
        </div>
        <a href="#" class="pdf-export" id="pdfExportBtn">
            📄 Экспорт в PDF
        </a>
    </div>
    
    <!-- Сетка расписания -->
    <div class="schedule-grid" id="scheduleGrid">
        <?php foreach ($week_days as $index => $day_key):
            $day_meetings = getMeetingsForDay($day_key, $meetings);
            $day_date = date('d.m', strtotime($current_week_start . ' +' . $index . ' days'));
            $is_today = ($today_name === $day_key && date('Y-m-d') >= $current_week_start && date('Y-m-d') <= $current_week_end);
        ?>
        <div class="day-card" data-day="<?= $day_key ?>">
            <div class="day-header <?= $is_today ? 'today' : '' ?>">
                <div class="day-name"><?= $days_ru[$day_key] ?></div>
                <div class="day-date"><?= $day_date ?></div>
            </div>
            <div class="meetings-list">
                <?php if (!empty($day_meetings)): ?>
                    <?php foreach ($day_meetings as $meeting): 
                        $type = $type_config[$meeting['type']];
                    ?>
                    <div class="meeting-item" style="border-left-color: <?= $type['color'] ?>" 
                         data-title="<?= htmlspecialchars($meeting['title']) ?>"
                         data-time="<?= $meeting['time'] ?>"
                         data-room="<?= htmlspecialchars($meeting['room']) ?>"
                         data-organizer="<?= htmlspecialchars($meeting['organizer']) ?>"
                         data-type="<?= $meeting['type'] ?>"
                         data-type-label="<?= $type['label'] ?>"
                         data-type-icon="<?= $type['icon'] ?>"
                         data-repeat="<?= $meeting['repeat'] ?>">
                        <div class="meeting-time">🕐 <?= $meeting['time'] ?></div>
                        <div class="meeting-title"><?= htmlspecialchars($meeting['title']) ?></div>
                        <div class="meeting-room">📍 <?= htmlspecialchars($meeting['room']) ?></div>
                        <div class="meeting-organizer">👤 <?= htmlspecialchars($meeting['organizer']) ?></div>
                        <span class="meeting-type" style="background: <?= $type['bg'] ?>; color: <?= $type['color'] ?>">
                            <?= $type['icon'] ?> <?= $type['label'] ?>
                        </span>
                        <span class="repeat-badge">
                            <?= $repeat_labels[$meeting['repeat']] ?? '' ?>
                        </span>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-day">
                        <div class="empty-icon">📭</div>
                        <p>Нет совещаний</p>
                        <small>Время для работы</small>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Легенда -->
    <div class="legend">
        <div class="legend-item"><div class="legend-color" style="background: #C9A84C;"></div><span>⭐ Обязательные</span></div>
        <div class="legend-item"><div class="legend-color" style="background: #2C6F9E;"></div><span>📋 По желанию</span></div>
        <div class="legend-item"><div class="legend-color" style="background: #27AE60;"></div><span>🔄 Ежедневные</span></div>
        <div class="legend-item"><div class="legend-color" style="background: #E67E22;"></div><span>❄️ Сезонные</span></div>
        <div class="legend-item"><div class="legend-color" style="background: #8E44AD;"></div><span>📆 Раз в 2 недели</span></div>
    </div>
</div>

<!-- Модальное окно -->
<div class="modal" id="meetingModal">
    <div class="modal-content">
        <button class="modal-close" onclick="closeModal()">✕</button>
        <div class="modal-icon" id="modalIcon">⭐</div>
        <h3 class="modal-title" id="modalTitle">Совещание</h3>
        <div class="modal-detail"><span class="label">🕐 Время:</span><span id="modalTime">--:--</span></div>
        <div class="modal-detail"><span class="label">📍 Место:</span><span id="modalRoom">---</span></div>
        <div class="modal-detail"><span class="label">👤 Организатор:</span><span id="modalOrganizer">---</span></div>
        <div class="modal-detail"><span class="label">🏷️ Тип:</span><span id="modalType">---</span></div>
        <div class="modal-detail"><span class="label">🔄 Повтор:</span><span id="modalRepeat">---</span></div>
        <div class="modal-footer">
            <button class="btn-add-calendar" onclick="addToCalendar()">📅 Добавить в календарь</button>
        </div>
    </div>
</div>

<script>
// Фильтрация совещаний
const filterChips = document.querySelectorAll('.filter-chip');
let currentFilter = 'all';

filterChips.forEach(chip => {
    chip.addEventListener('click', function() {
        filterChips.forEach(c => c.classList.remove('active'));
        this.classList.add('active');
        currentFilter = this.dataset.filter;
        filterMeetings();
    });
});

function filterMeetings() {
    const dayCards = document.querySelectorAll('.day-card');
    
    dayCards.forEach(card => {
        const meetings = card.querySelectorAll('.meeting-item');
        let visibleCount = 0;
        
        meetings.forEach(meeting => {
            const type = meeting.dataset.type;
            if (currentFilter === 'all' || type === currentFilter) {
                meeting.style.display = 'block';
                visibleCount++;
            } else {
                meeting.style.display = 'none';
            }
        });
        
        const emptyDiv = card.querySelector('.empty-day');
        if (visibleCount === 0) {
            if (!emptyDiv || emptyDiv.querySelector('p')?.innerText !== 'Нет совещаний по фильтру') {
                const meetingsList = card.querySelector('.meetings-list');
                const existingEmpty = meetingsList.querySelector('.empty-day');
                if (existingEmpty && existingEmpty !== emptyDiv) existingEmpty.remove();
                if (!meetingsList.querySelector('.empty-day')) {
                    const newEmpty = document.createElement('div');
                    newEmpty.className = 'empty-day';
                    newEmpty.innerHTML = '<div class="empty-icon">🔍</div><p>Нет совещаний по фильтру</p><small>Измените параметры поиска</small>';
                    meetingsList.appendChild(newEmpty);
                }
            }
        } else {
            const filterEmpty = card.querySelector('.empty-day');
            if (filterEmpty && filterEmpty.querySelector('p')?.innerText === 'Нет совещаний по фильтру') {
                filterEmpty.remove();
            }
        }
    });
}

// Модальное окно
const modal = document.getElementById('meetingModal');

function openModal(meetingData) {
    document.getElementById('modalIcon').innerHTML = meetingData.typeIcon;
    document.getElementById('modalTitle').innerHTML = meetingData.title;
    document.getElementById('modalTime').innerHTML = meetingData.time;
    document.getElementById('modalRoom').innerHTML = meetingData.room;
    document.getElementById('modalOrganizer').innerHTML = meetingData.organizer;
    document.getElementById('modalType').innerHTML = `${meetingData.typeIcon} ${meetingData.typeLabel}`;
    document.getElementById('modalRepeat').innerHTML = meetingData.repeat;
    modal.classList.add('active');
}

function closeModal() {
    modal.classList.remove('active');
}

// Добавляем обработчики на клик по встречам
document.querySelectorAll('.meeting-item').forEach(item => {
    item.addEventListener('click', function() {
        openModal({
            title: this.dataset.title,
            time: this.dataset.time,
            room: this.dataset.room,
            organizer: this.dataset.organizer,
            typeIcon: this.dataset.typeIcon,
            typeLabel: this.dataset.typeLabel,
            repeat: this.dataset.repeat
        });
    });
});

// Закрытие модалки по клику вне
modal.addEventListener('click', function(e) {
    if (e.target === modal) closeModal();
});

// Экспорт в PDF
document.getElementById('pdfExportBtn').addEventListener('click', function(e) {
    e.preventDefault();
    window.print();
});

// Добавление в календарь
function addToCalendar() {
    alert('📅 Функция добавления в календарь будет доступна в ближайшее время.');
}

// Анимация при загрузке
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.day-card');
    cards.forEach((card, i) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        setTimeout(() => {
            card.style.transition = 'all 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, i * 100);
    });
});
</script>

<?php require_once '../../includes/footer.php'; ?>