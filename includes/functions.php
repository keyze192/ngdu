<?php
// Получить сегодняшних именинников
function getTodayBirthdays($conn) {
    $today = date('m-d');
    $sql = "SELECT * FROM employees WHERE DATE_FORMAT(birth_date, '%m-%d') = '$today' ORDER BY full_name";
    return $conn->query($sql);
}

// Получить именинников в ближайшие N дней
function getUpcomingBirthdays($conn, $days = 7) {
    $sql = "SELECT *, 
            CONCAT(YEAR(CURDATE()), '-', DATE_FORMAT(birth_date, '%m-%d')) AS this_year_bd
            FROM employees 
            HAVING this_year_bd BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL $days DAY)
            ORDER BY this_year_bd
            LIMIT 20";
    return $conn->query($sql);
}

// Получить всех сотрудников с пагинацией 
function getAllEmployees($conn, $limit = 50, $offset = 0) {
    $sql = "SELECT id, tab_number, full_name, birth_date, department, position, phone, email 
            FROM employees 
            ORDER BY tab_number 
            LIMIT $limit OFFSET $offset";
    return $conn->query($sql);
}

// Подсчёт всех сотрудников
function getTotalEmployees($conn) {
    $result = $conn->query("SELECT COUNT(*) as total FROM employees");
    $row = $result->fetch_assoc();
    return $row['total'];
}

// Поиск сотрудников
function searchEmployees($conn, $search) {
    $search = $conn->real_escape_string($search);
    $sql = "SELECT * FROM employees WHERE full_name LIKE '%$search%' OR department LIKE '%$search%' ORDER BY full_name";
    return $conn->query($sql);
}

// Добавить сотрудника
function addEmployee($conn, $data) {
    $sql = "INSERT INTO employees (full_name, birth_date, department, position, phone, email) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $data['full_name'], $data['birth_date'], $data['department'], $data['position'], $data['phone'], $data['email']);
    return $stmt->execute();
}

// Удалить сотрудника
function deleteEmployee($conn, $id) {
    $sql = "DELETE FROM employees WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
?>