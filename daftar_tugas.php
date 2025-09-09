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
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTaskModal">
                                <i class="bi bi-plus-circle"></i> Tambah Tugas
                            </button>
                        </div>

                        <!-- Filter Buttons -->
                        <div class="btn-group mb-4" role="group">
                            <input type="radio" class="btn-check" name="filter" id="all" checked>
                            <label class="btn btn-outline-primary" for="all">Semua</label>
                            
                            <input type="radio" class="btn-check" name="filter" id="pending">
                            <label class="btn btn-outline-warning" for="pending">Pending</label>
                            
                            <input type="radio" class="btn-check" name="filter" id="completed">
                            <label class="btn btn-outline-success" for="completed">Selesai</label>
                        </div>

                        <!-- Task List -->
                        <div id="taskList">
                            <!-- Task Item 1 -->
                            <div class="card mb-3 task-item" data-status="pending">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center">
                                                <input type="checkbox" class="form-check-input me-3" onchange="toggleTask(this)">
                                                <div>
                                                    <h6 class="mb-1">Menyelesaikan laporan bulanan</h6>
                                                    <small class="text-muted">
                                                        <i class="bi bi-calendar"></i> Deadline: 15 Sep 2025 |
                                                        <span class="badge bg-primary">Kerja</span>
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-outline-secondary" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Task Item 2 -->
                            <div class="card mb-3 task-item" data-status="completed">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center">
                                                <input type="checkbox" class="form-check-input me-3" checked onchange="toggleTask(this)">
                                                <div>
                                                    <h6 class="mb-1 text-decoration-line-through text-muted">Membaca buku JavaScript</h6>
                                                    <small class="text-muted">
                                                        <i class="bi bi-calendar-check"></i> Selesai: 08 Sep 2025 |
                                                        <span class="badge bg-success">Belajar</span>
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-outline-secondary" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Task Item 3 -->
                            <div class="card mb-3 task-item" data-status="pending">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center">
                                                <input type="checkbox" class="form-check-input me-3" onchange="toggleTask(this)">
                                                <div>
                                                    <h6 class="mb-1">Olahraga pagi</h6>
                                                    <small class="text-muted">
                                                        <i class="bi bi-calendar"></i> Deadline: 10 Sep 2025 |
                                                        <span class="badge bg-warning">Personal</span>
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-outline-secondary" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Task Modal -->
    <div class="modal fade" id="addTaskModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Tugas Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Judul Tugas:</label>
                            <input type="text" class="form-control" placeholder="Masukkan judul tugas">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kategori:</label>
                            <select class="form-select">
                                <option value="kerja">Kerja</option>
                                <option value="personal">Personal</option>
                                <option value="belajar">Belajar</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deadline:</label>
                            <input type="date" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi:</label>
                            <textarea class="form-control" rows="3" placeholder="Deskripsi tugas (opsional)"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary">Simpan Tugas</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleTask(checkbox) {
            const taskItem = checkbox.closest('.task-item');
            const taskTitle = taskItem.querySelector('h6');
            
            if (checkbox.checked) {
                taskTitle.classList.add('text-decoration-line-through', 'text-muted');
                taskItem.setAttribute('data-status', 'completed');
            } else {
                taskTitle.classList.remove('text-decoration-line-through', 'text-muted');
                taskItem.setAttribute('data-status', 'pending');
            }
        }

        // Filter functionality
        document.querySelectorAll('input[name="filter"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const filter = this.id;
                const tasks = document.querySelectorAll('.task-item');
                
                tasks.forEach(task => {
                    if (filter === 'all') {
                        task.style.display = 'block';
                    } else if (filter === 'pending') {
                        task.style.display = task.getAttribute('data-status') === 'pending' ? 'block' : 'none';
                    } else if (filter === 'completed') {
                        task.style.display = task.getAttribute('data-status') === 'completed' ? 'block' : 'none';
                    }
                });
            });
        });
    </script>
</body>
</html>