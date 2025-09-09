<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang - To-Do List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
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
                                <a href="daftar_tugas.php" class="nav-link">
                                    <i class="bi bi-list-check"></i> Daftar Tugas
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="tentang.php" class="nav-link active">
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
                        <div class="text-center mb-4">
                            <i class="bi bi-check2-circle text-primary" style="font-size: 4rem;"></i>
                            <h3 class="mt-3">Tentang To-Do List App</h3>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <i class="bi bi-bullseye text-primary h2"></i>
                                        <h5 class="card-title">Misi</h5>
                                        <p class="card-text">
                                            Membantu Anda mengorganisir tugas-tugas harian dengan lebih efektif dan meningkatkan produktivitas.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <i class="bi bi-eye text-success h2"></i>
                                        <h5 class="card-title">Visi</h5>
                                        <p class="card-text">
                                            Menjadi aplikasi manajemen tugas yang sederhana namun powerful untuk kehidupan sehari-hari.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <h5><i class="bi bi-gear"></i> Fitur Utama</h5>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <ul class="list-unstyled">
                                            <li class="mb-2">
                                                <i class="bi bi-check-circle text-success"></i>
                                                Dashboard dengan visualisasi data
                                            </li>
                                            <li class="mb-2">
                                                <i class="bi bi-check-circle text-success"></i>
                                                Manajemen tugas yang mudah
                                            </li>
                                            <li class="mb-2">
                                                <i class="bi bi-check-circle text-success"></i>
                                                Kategorisasi tugas
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <ul class="list-unstyled">
                                            <li class="mb-2">
                                                <i class="bi bi-check-circle text-success"></i>
                                                Filter dan pencarian
                                            </li>
                                            <li class="mb-2">
                                                <i class="bi bi-check-circle text-success"></i>
                                                Reminder deadline
                                            </li>
                                            <li class="mb-2">
                                                <i class="bi bi-check-circle text-success"></i>
                                                Progress tracking
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <h5><i class="bi bi-code-slash"></i> Informasi Teknis</h5>
                                <div class="table-responsive mt-3">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th width="30%">Versi</th>
                                            <td>1.0.0</td>
                                        </tr>
                                        <tr>
                                            <th>Framework</th>
                                            <td>Bootstrap 5.3.0</td>
                                        </tr>
                                        <tr>
                                            <th>Charts</th>
                                            <td>Chart.js 3.9.1</td>
                                        </tr>
                                        <tr>
                                            <th>Icons</th>
                                            <td>Bootstrap Icons 1.10.0</td>
                                        </tr>
                                        <tr>
                                            <th>Browser Support</th>
                                            <td>Chrome, Firefox, Safari, Edge</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <h5><i class="bi bi-person-circle"></i> Developer</h5>
                                <div class="card mt-3">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                                                <i class="bi bi-person text-white h3 mb-0"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-1">Tim Developer</h6>
                                                <p class="mb-0 text-muted">
                                                    Dikembangkan dengan ❤️ untuk membantu produktivitas sehari-hari
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <p class="text-muted">
                                <i class="bi bi-calendar"></i> 
                                Copyright © 2025 To-Do List App. All rights reserved.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>