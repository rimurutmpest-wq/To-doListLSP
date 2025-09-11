<?php
require_once 'config.php';

// Function to get all tasks
function getAllTasks() {
    global $conn;
    $sql = "SELECT id, task_name, status, created_at FROM tasks ORDER BY created_at DESC";
    $stmt = mysqli_prepare($conn, $sql);
    
    if (!$stmt) {
        return false;
    }
    
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $tasks = [];
    
    while ($row = mysqli_fetch_assoc($result)) {
        $tasks[] = $row;
    }
    
    mysqli_stmt_close($stmt);
    return $tasks;
}

// Function to add a new task
function addTask($task_name) {
    global $conn;
    $sql = "INSERT INTO tasks (task_name, status, created_at) VALUES (?, 0, NOW())";
    $stmt = mysqli_prepare($conn, $sql);
    
    if (!$stmt) {
        return false;
    }
    
    mysqli_stmt_bind_param($stmt, "s", $task_name);
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    return $result;
}

// Function to update task status
function updateTaskStatus($id, $status) {
    global $conn;
    $sql = "UPDATE tasks SET status = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    
    if (!$stmt) {
        return false;
    }
    
    mysqli_stmt_bind_param($stmt, "ii", $status, $id);
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    return $result;
}

// Function to update task name
function updateTask($id, $task_name) {
    global $conn;
    $sql = "UPDATE tasks SET task_name = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    
    if (!$stmt) {
        return false;
    }
    
    mysqli_stmt_bind_param($stmt, "si", $task_name, $id);
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    return $result;
}

// Function to delete a task
function deleteTask($id) {
    global $conn;
    $sql = "DELETE FROM tasks WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    
    if (!$stmt) {
        return false;
    }
    
    mysqli_stmt_bind_param($stmt, "i", $id);
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    return $result;
}

// Function to get task by ID
function getTaskById($id) {
    global $conn;
    $sql = "SELECT id, task_name, status, created_at FROM tasks WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    
    if (!$stmt) {
        return false;
    }
    
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $task = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    
    return $task;
}

// Function to get task statistics
function getTaskStats() {
    global $conn;
    $stats = [];
    
    // Total tasks
    $sql = "SELECT COUNT(*) as total FROM tasks";
    $result = mysqli_query($conn, $sql);
    $stats['total'] = mysqli_fetch_assoc($result)['total'];
    
    // Completed tasks
    $sql = "SELECT COUNT(*) as completed FROM tasks WHERE status = 1";
    $result = mysqli_query($conn, $sql);
    $stats['completed'] = mysqli_fetch_assoc($result)['completed'];
    
    // Pending tasks
    $stats['pending'] = $stats['total'] - $stats['completed'];
    
    // Completion rate
    $stats['completion_rate'] = $stats['total'] > 0 ? round(($stats['completed'] / $stats['total']) * 100) : 0;
    
    return $stats;
}

// Function to get weekly activity (for dashboard chart)
function getWeeklyActivity() {
    global $conn;
    $sql = "SELECT DATE_FORMAT(created_at, '%a') as day, COUNT(*) as count 
            FROM tasks 
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) 
            GROUP BY DATE(created_at), DATE_FORMAT(created_at, '%a')
            ORDER BY created_at";
    
    $result = mysqli_query($conn, $sql);
    $activity = [];
    
    // Initialize days with 0
    $days = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
    foreach ($days as $day) {
        $activity[$day] = 0;
    }
    
    // Fill with actual data
    while ($row = mysqli_fetch_assoc($result)) {
        $activity[$row['day']] = $row['count'];
    }
    
    return array_values($activity);
}
?>