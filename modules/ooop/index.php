<?php
$page_title = 'ОООП - Отдел организации отдыха и профилактики';
require_once '../../includes/config.php';
require_once '../../includes/header.php';
?>

<div class="page-container">
    <div class="section">
        <div class="section-header">
            <h2>🏖️ Отдел организации отдыха и профилактики</h2>
            <p>Санатории, путевки, оздоровление сотрудников</p>
        </div>
        
        <div class="ooop-grid">
            <!-- Анкетирование -->
            <div class="ooop-card">
                <div class="ooop-icon">📊</div>
                <h3>Анкетирование</h3>
                <p>Опросы и анкеты для сотрудников по организации отдыха</p>
                <a href="file://sn-app-web/Web - Справочная информация/ОООП/Анкетирование/" class="btn-ooop" target="_blank">
                    📁 Открыть папку
                </a>
            </div>
            
            <!-- Бланки заявлений на путевки -->
            <div class="ooop-card">
                <div class="ooop-icon">📝</div>
                <h3>Бланки заявлений на путевки</h3>
                <p>Скачать бланки для получения санаторно-курортных путевок</p>
                <a href="file://sn-app-web/Web - Справочная информация/ОООП/Бланки заявлений на путевки" class="btn-ooop" target="_blank">
                    📁 Открыть папку
                </a>
            </div>
            
            <!-- Санатории ОТ Сургут -->
            <div class="ooop-card">
                <div class="ooop-icon">🏨</div>
                <h3>Санатории ОТ Сургут</h3>
                <p>Санатории, принадлежащие ПАО «Сургутнефтегаз»</p>
                <a href="/surgutneft/download.php?file=<?= urlencode('C:/laragon/www/surgutneft/asd.txt') ?>" class="btn-ooop" target="_blank">
                    📄 Открыть файл
                </a>
                <a href="file:///C:/Users/Public/Desktop/Санатории%20ОТ%20Сургут" class="btn-ooop">
                    📂 Открыть папку
                </a>
            </div>
            
            <!-- Положение о распределении путевок -->
            <div class="ooop-card">
                <div class="ooop-icon">📋</div>
                <h3>Положение о распределении путевок</h3>
                <p>Порядок предоставления санаторно-курортного лечения</p>
                <a href="file://sn-app-web/Web - Справочная информация/ОООП/Положение о распределении путевок/" class="btn-ooop" target="_blank">
                    📁 Открыть папку
                </a>
            </div>

            <!-- санатории -->
            <div class="ooop-card">
                <div class="ooop-icon">🗺️</div>
                <h3>Санатории России 2026</h3>
                <p>Графики заездов и самостоятельное бронирование</p>
                <a href="file://sn-app-web/web - Справочная информация/ОООП/Санатории/" class="btn-ooop" target="_blank">Подробнее</a>
            </div>
            
            <!-- Расценки на путевки в санатории -->
            <div class="ooop-card">
                <div class="ooop-icon">💰</div>
                <h3>Расценки на путевки в санатории</h3>
                <p>Актуальные цены на санаторно-курортные путевки</p>
                <a href="file://sn-app-web/Web - Справочная информация/ОООП/Расценки на путевки в санатории" class="btn-ooop" target="_blank">
                    📁 Открыть папку
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>