<?php
require_once 'functions.php';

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
    
    // Update status
    if(isset($_POST['update_status'])) {
        $id = $_POST['task_id'];
        $status = $_POST['new_status'];
        if(updateTaskStatus($id, $status)) {
            $message = 'Status tugas berhasil diupdate!';
            $messageType = 'success';
        }
    }
    
    // Update nama tugas
    if(isset($_POST['update_name']) && !empty($_POST['new_task_name'])) {
        $id = $_POST['task_id'];
        $new_name = $_POST['new_task_name'];
        if(updateTaskName($id, $new_name)) {
            $message = 'Nama tugas berhasil diupdate!';
            $messageType = 'success';
        }
    }
    
    // Hapus tugas
    if(isset($_POST['delete_task'])) {
        $id = $_POST['task_id'];
        if(deleteTask($id)) {
            $message = 'Tugas berhasil dihapus!';
            $messageType = 'success';
        }
    }
}

// Get filter
$filter = $_GET['filter'] ?? 'all';

// Get tasks based on filter
if($filter == 'pending') {
    $tasks = getTasksByStatus(0);
} elseif($filter == 'completed') {
    $tasks = getTasksByStatus(1);
} else {
    $tasks = getAllTasks();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List - CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header">
                        <h4 class="text-center text-primary">
                            <i class="bi bi-check2-circle"></i> To-Do List
                        </h4>
                    </div>
                    <div class="card-body">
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
                               Semua (<?= count(getAllTasks()) ?>)
                            </a>
                            <a href="?filter=pending" 
                               class="btn <?= $filter == 'pending' ? 'btn-warning' : 'btn-outline-warning' ?>">
                               Pending (<?= count(getTasksByStatus(0)) ?>)
                            </a>
                            <a href="?filter=completed" 
                               class="btn <?= $filter == 'completed' ? 'btn-success' : 'btn-outline-success' ?>">
                               Selesai (<?= count(getTasksByStatus(1)) ?>)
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
                                        <!-- Checkbox untuk toggle status -->
                                        <div class="col-auto">
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                                                <input type="hidden" name="new_status" value="<?= $task['status'] ? 0 : 1 ?>">
                                                <input type="checkbox" class="form-check-input" 
                                                       <?= $task['status'] ? 'checked' : '' ?>
                                                       onchange="this.form.submit()" name="update_status">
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
                                    <h5 class="text-primary"><?= count(getAllTasks()) ?></h5>
                                    <small class="text-muted">Total Tugas</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center">
                                    <h5 class="text-success"><?= count(getTasksByStatus(1)) ?></h5>
                                    <small class="text-muted">Selesai</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center">
                                    <h5 class="text-warning"><?= count(getTasksByStatus(0)) ?></h5>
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
</body>
</html>