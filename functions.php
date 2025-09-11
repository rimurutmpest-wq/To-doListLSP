<?php
require_once 'config.php';

// CREATE - Menambah tugas baru
function addTask($task_name) {
    global $conn;
    
    $stmt = mysqli_prepare($conn, "INSERT INTO tasks (task_name, status, created_at) VALUES (?, 0, NOW())");
    mysqli_stmt_bind_param($stmt, "s", $task_name);
    
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    return $result;
}

// READ - Mengambil semua tugas
function getAllTasks() {
    global $conn;
    
    $stmt = mysqli_prepare($conn, "SELECT id, task_name, status, created_at FROM tasks ORDER BY created_at DESC");
    mysqli_stmt_execute($stmt);
    
    $result = mysqli_stmt_get_result($stmt);
    $tasks = mysqli_fetch_all($result, MYSQLI_ASSOC);
    
    mysqli_stmt_close($stmt);
    
    return $tasks;
}

// READ - Mengambil tugas berdasarkan status
function getTasksByStatus($status) {
    global $conn;
    
    $stmt = mysqli_prepare($conn, "SELECT id, task_name, status, created_at FROM tasks WHERE status = ? ORDER BY created_at DESC");
    mysqli_stmt_bind_param($stmt, "i", $status);
    mysqli_stmt_execute($stmt);
    
    $result = mysqli_stmt_get_result($stmt);
    $tasks = mysqli_fetch_all($result, MYSQLI_ASSOC);
    
    mysqli_stmt_close($stmt);
    
    return $tasks;
}

// UPDATE - Mengupdate status tugas
function updateTaskStatus($id, $status) {
    global $conn;
    
    $stmt = mysqli_prepare($conn, "UPDATE tasks SET status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $status, $id);
    
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    return $result;
}

// UPDATE - Mengupdate nama tugas
function updateTaskName($id, $task_name) {
    global $conn;
    
    $stmt = mysqli_prepare($conn, "UPDATE tasks SET task_name = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $task_name, $id);
    
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    return $result;
}

// DELETE - Menghapus tugas
function deleteTask($id) {
    global $conn;
    
    $stmt = mysqli_prepare($conn, "DELETE FROM tasks WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    return $result;
}
?>