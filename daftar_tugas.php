<?php
require_once 'functions.php'; // Menggunakan functions.php yang lengkap

$message = '';
$messageType = '';

// Handle CRUD operations
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Tambah tugas
    if(isset($_POST['add_task']) && !empty($_POST['task_name'])) {
        if(addTask($_POST['task_name'])) {
            $message = 'Tugas berhasil ditambahkan!';
            $messageType = 'success';
        } else {
            $message = 'Gagal menambahkan tugas!';
            $messageType = 'danger';
        }
    }
    
    // Update status - FIXED LOGIC
    if(isset($_POST['update_status'])) {
        $id = $_POST['task_id'];
        $current_status = $_POST['current_status']; // Ambil status saat ini
        $new_status = ($current_status == 1) ? 0 : 1; // Toggle status
        
        if(updateTaskStatus($id, $new_status)) {
            $status_text = ($new_status == 1) ? 'selesai' : 'pending';
            $message = "Status tugas berhasil diubah ke {$status_text}!";
            $messageType = 'success';
        } else {
            $message = 'Gagal mengubah status tugas!';
            $messageType = 'danger';
        }
    }
    
    // Update nama tugas - menggunakan updateTask() dari crud_functions.php
    if(isset($_POST['update_name']) && !empty($_POST['new_task_name'])) {
        $id = $_POST['task_id'];
        $new_name = $_POST['new_task_name'];
        if(updateTask($id, $new_name)) { // Menggunakan updateTask()
            $message = 'Nama tugas berhasil diupdate!';
            $messageType = 'success';
        } else {
            $message = 'Gagal mengupdate nama tugas!';
            $messageType = 'danger';
        }
    }
    
    // Hapus tugas
    if(isset($_POST['delete_task'])) {
        $id = $_POST['task_id'];
        if(deleteTask($id)) {
            $message = 'Tugas berhasil dihapus!';
            $messageType = 'success';
        } else {
            $message = 'Gagal menghapus tugas!';
            $messageType = 'danger';
        }
    }
}

// Get filter
$filter = $_GET['filter'] ?? 'all';

// Menggunakan fungsi dari crud_functions.php
$allTasks = getAllTasks();

// Get tasks based on filter
if($filter == 'pending') {
    $tasks = [];
    foreach($allTasks as $task) {
        if($task['status'] == 0) {
            $tasks[] = $task;
        }
    }
} elseif($filter == 'completed') {
    $tasks = [];
    foreach($allTasks as $task) {
        if($task['status'] == 1) {
            $tasks[] = $task;
        }
    }
} else {
    $tasks = $allTasks;
}

// Get counts for filter buttons
$pendingTasks = [];
$completedTasks = [];
foreach($allTasks as $task) {
    if($task['status'] == 0) {
        $pendingTasks[] = $task;
    } else {
        $completedTasks[] = $task;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tugas - To-Do List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <!-- Header Title -->
                <div class="text-center mb-4">
                    <h2 class="text-primary">To-Do List</h2>
                </div>
                
                <!-- Navigation Card -->
                <div class="card mb-4">
                    <div class="card-header">
                        <ul class="nav nav-tabs card-header-tabs">
                            <li class="nav-item">
                                <a href="dashboard.php" class="nav-link">
                                    <i class="bi bi-house"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="daftar_tugas.php" class="nav-link active">
                                    <i class="bi bi-list-check"></i> Daftar Tugas
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="tentang.php" class="nav-link">
                                    <i class="bi bi-info-circle"></i> Tentang
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="logout.php" class="nav-link text-danger">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-list-check"></i> Daftar Tugas
                            </h5>
                        </div>
                        
                        <!-- Message Alert -->
                        <?php if($message): ?>
                        <div class="alert alert-<?= $messageType ?> alert-dismissible fade show" role="alert">
                            <?= $message ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Add Task Form -->
                        <div class="row mb-4">
                            <div class="col">
                                <form method="POST" class="d-flex">
                                    <input type="text" name="task_name" class="form-control me-2" 
                                           placeholder="Masukkan tugas baru..." required>
                                    <button type="submit" name="add_task" class="btn btn-primary">
                                        <i class="bi bi-plus"></i> Tambah
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Filter Buttons -->
                        <div class="btn-group mb-4" role="group">
                            <a href="?filter=all" 
                               class="btn <?= $filter == 'all' ? 'btn-primary' : 'btn-outline-primary' ?>">
                               Semua (<?= count($allTasks) ?>)
                            </a>
                            <a href="?filter=pending" 
                               class="btn <?= $filter == 'pending' ? 'btn-warning' : 'btn-outline-warning' ?>">
                               Pending (<?= count($pendingTasks) ?>)
                            </a>
                            <a href="?filter=completed" 
                               class="btn <?= $filter == 'completed' ? 'btn-success' : 'btn-outline-success' ?>">
                               Selesai (<?= count($completedTasks) ?>)
                            </a>
                        </div>

                        <!-- Task List -->
                        <?php if(empty($tasks)): ?>
                            <div class="text-center py-5">
                                <i class="bi bi-inbox display-4 text-muted"></i>
                                <h5 class="mt-3 text-muted">Belum ada tugas</h5>
                                <p class="text-muted">Tambahkan tugas baru di atas.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach($tasks as $task): ?>
                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <!-- Checkbox untuk toggle status - FIXED -->
                                        <div class="col-auto">
                                            <form method="POST" class="d-inline" id="statusForm<?= $task['id'] ?>">
                                                <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                                                <input type="hidden" name="current_status" value="<?= $task['status'] ?>">
                                                <input type="checkbox" class="form-check-input" 
                                                       <?= $task['status'] ? 'checked' : '' ?>
                                                       onchange="document.getElementById('statusForm<?= $task['id'] ?>').submit()" 
                                                       name="update_status">
                                            </form>
                                        </div>
                                        
                                        <!-- Task Info -->
                                        <div class="col">
                                            <h6 class="mb-1 <?= $task['status'] ? 'text-decoration-line-through text-muted' : '' ?>">
                                                <?= htmlspecialchars($task['task_name']) ?>
                                            </h6>
                                            <small class="text-muted">
                                                <i class="bi bi-calendar"></i> 
                                                <?= date('d M Y H:i', strtotime($task['created_at'])) ?>
                                                <span class="badge <?= $task['status'] ? 'bg-success' : 'bg-warning' ?> ms-2">
                                                    <?= $task['status'] ? 'Selesai' : 'Pending' ?>
                                                </span>
                                            </small>
                                        </div>
                                        
                                        <!-- Action Buttons -->
                                        <div class="col-auto">
                                            <button class="btn btn-sm btn-outline-secondary me-1" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editModal<?= $task['id'] ?>"
                                                    title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form method="POST" class="d-inline" 
                                                  onsubmit="return confirm('Yakin ingin hapus tugas ini?')">
                                                <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                                                <button type="submit" name="delete_task" 
                                                        class="btn btn-sm btn-outline-danger" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal<?= $task['id'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Tugas</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form method="POST">
                                            <div class="modal-body">
                                                <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                                                <div class="mb-3">
                                                    <label class="form-label">Nama Tugas:</label>
                                                    <input type="text" name="new_task_name" class="form-control" 
                                                           value="<?= htmlspecialchars($task['task_name']) ?>" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" name="update_name" class="btn btn-primary">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        
                        <!-- Simple Stats -->
                        <div class="row mt-4">
                            <div class="col-md-4">
                                <div class="text-center">
                                    <h5 class="text-primary"><?= count($allTasks) ?></h5>
                                    <small class="text-muted">Total Tugas</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center">
                                    <h5 class="text-success"><?= count($completedTasks) ?></h5>
                                    <small class="text-muted">Selesai</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center">
                                    <h5 class="text-warning"><?= count($pendingTasks) ?></h5>
                                    <small class="text-muted">Pending</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Debug Script - Remove in production -->
    <script>
    // Add some debugging to the checkbox forms
    document.addEventListener('DOMContentLoaded', function() {
        const checkboxes = document.querySelectorAll('input[type="checkbox"][name="update_status"]');
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                console.log('Checkbox clicked for task ID:', this.form.querySelector('input[name="task_id"]').value);
                console.log('Current status:', this.form.querySelector('input[name="current_status"]').value);
                // Small delay to see the change
                setTimeout(() => {
                    this.form.submit();
                }, 100);
            });
        });
    });
    </script>
</body>
</html>