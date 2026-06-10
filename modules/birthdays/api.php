<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Параметры подключения к БД
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'surgut_birthdays';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    echo json_encode([
        'error' => true,
        'message' => 'Ошибка подключения к БД: ' . $conn->connect_error
    ]);
    exit;
}

$action = $_GET['action'] ?? '';

if ($action === 'stats') {
    // Общее количество сотрудников
    $total_result = $conn->query("SELECT COUNT(*) as total FROM employees");
    $total = $total_result ? (int)$total_result->fetch_assoc()['total'] : 0;
    
    // Количество уникальных подразделений
    $depts_result = $conn->query("SELECT COUNT(DISTINCT department) as depts FROM employees WHERE department IS NOT NULL AND department != ''");
    $depts = $depts_result ? (int)$depts_result->fetch_assoc()['depts'] : 0;
    
    // Именинники сегодня
    $today = date('m-d');
    $today_result = $conn->query("SELECT COUNT(*) as cnt FROM employees WHERE DATE_FORMAT(birth_date, '%m-%d') = '$today'");
    $today_count = $today_result ? (int)$today_result->fetch_assoc()['cnt'] : 0;
    
    // Именинники в этом месяце
    $current_month = date('m');
    $month_result = $conn->query("SELECT COUNT(*) as cnt FROM employees WHERE DATE_FORMAT(birth_date, '%m') = '$current_month'");
    $month_count = $month_result ? (int)$month_result->fetch_assoc()['cnt'] : 0;
    
    echo json_encode([
        'success' => true,
        'total' => $total,
        'departments' => $depts,
        'today' => $today_count,
        'month_birthdays' => $month_count
    ]);
    exit;
}

echo json_encode(['error' => true, 'message' => 'Неизвестное действие']);
?>