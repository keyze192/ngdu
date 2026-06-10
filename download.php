<?php
// Получаем путь к файлу
$file = isset($_GET['file']) ? $_GET['file'] : '';

if (empty($file)) {
    die('Ошибка: файл не указан');
}

// Декодируем путь
$filepath = urldecode($file);

// Проверяем, существует ли файл
if (!file_exists($filepath)) {
    die('Ошибка: файл не найден по пути:<br>' . htmlspecialchars($filepath));
}

// Определяем MIME-тип по расширению
$ext = strtolower(pathinfo($filepath, PATHINFO_EXTENSION));
$mime_types = [
    'txt' => 'text/plain',
    'pdf' => 'application/pdf',
    'doc' => 'application/msword',
    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'xls' => 'application/vnd.ms-excel',
    'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    'jpg' => 'image/jpeg',
    'png' => 'image/png',
    'gif' => 'image/gif'
];

$mime = isset($mime_types[$ext]) ? $mime_types[$ext] : 'application/octet-stream';

// Отдаём файл для скачивания/открытия
header('Content-Type: ' . $mime);
header('Content-Disposition: inline; filename="' . basename($filepath) . '"');
header('Content-Length: ' . filesize($filepath));
header('Cache-Control: private, max-age=0, must-revalidate');
header('Pragma: public');

readfile($filepath);
exit;
?>