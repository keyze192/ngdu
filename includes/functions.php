<?php
// functions.php - БЕЗОПАСНАЯ ВЕРСИЯ

// Получить сегодняшних именинников (БЕЗОПАСНО)
function getTodayBirthdays($conn) {
    $today = date('m-d');
    $sql = "SELECT * FROM employees WHERE DATE_FORMAT(birth_date, '%m-%d') = ? ORDER BY full_name";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $today);
    $stmt->execute();
    return $stmt->get_result();
}

// Получить именинников в ближайшие N дней (БЕЗОПАСНО)
function getUpcomingBirthdays($conn, $days = 7) {
    $sql = "SELECT *, 
            CONCAT(YEAR(CURDATE()), '-', DATE_FORMAT(birth_date, '%m-%d')) AS this_year_bd
            FROM employees 
            HAVING this_year_bd BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)
            ORDER BY this_year_bd
            LIMIT 20";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $days);
    $stmt->execute();
    return $stmt->get_result();
}

// Получить всех сотрудников с пагинацией (БЕЗОПАСНО)
function getAllEmployees($conn, $limit = 50, $offset = 0) {
    $sql = "SELECT id, tab_number, full_name, birth_date, department, position, phone, email 
            FROM employees 
            ORDER BY tab_number 
            LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $limit, $offset);
    $stmt->execute();
    return $stmt->get_result();
}

// Подсчёт всех сотрудников (БЕЗОПАСНО)
function getTotalEmployees($conn) {
    $result = $conn->query("SELECT COUNT(*) as total FROM employees");
    if (!$result) return 0;
    $row = $result->fetch_assoc();
    return $row['total'] ?? 0;
}

// Поиск сотрудников (БЕЗОПАСНО)
function searchEmployees($conn, $search) {
    $sql = "SELECT * FROM employees WHERE full_name LIKE ? OR department LIKE ? ORDER BY full_name";
    $search_param = "%{$search}%";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ss', $search_param, $search_param);
    $stmt->execute();
    return $stmt->get_result();
}

// Добавить сотрудника (уже был безопасный)
function addEmployee($conn, $data) {
    $sql = "INSERT INTO employees (full_name, birth_date, department, position, phone, email) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", 
        $data['full_name'], 
        $data['birth_date'], 
        $data['department'], 
        $data['position'], 
        $data['phone'], 
        $data['email']
    );
    return $stmt->execute();
}

// Удалить сотрудника (уже был безопасный)
function deleteEmployee($conn, $id) {
    $sql = "DELETE FROM employees WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
?>