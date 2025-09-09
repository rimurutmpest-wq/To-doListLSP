<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - To-Do List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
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
                                <a href="dashboard.php" class="nav-link active">
                                    <i class="bi bi-house"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="daftar_tugas.php" class="nav-link">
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
                        <h5 class="card-title">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </h5>
                        <p class="card-text mb-4">
                            Selamat datang di sistem To-Do List. Berikut adalah analisis aktivitas Anda.
                        </p>
                        
                        <!-- Chart Container -->
                        <div class="row">
                            <div class="col-md-8">
                                <h6><i class="bi bi-bar-chart"></i> Aktivitas Mingguan</h6>
                                <canvas id="weeklyChart" width="400" height="200"></canvas>
                            </div>
                            <div class="col-md-4">
                                <h6><i class="bi bi-pie-chart"></i> Kategori Tugas</h6>
                                <canvas id="categoryChart" width="200" height="200"></canvas>
                            </div>
                        </div>
                        
                        <!-- Statistics Cards -->
                        <div class="row mt-4">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white text-center">
                                    <div class="card-body">
                                        <i class="bi bi-list-ul h3"></i>
                                        <h6 class="mt-2">Total Tugas</h6>
                                        <h4>24</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white text-center">
                                    <div class="card-body">
                                        <i class="bi bi-check-circle h3"></i>
                                        <h6 class="mt-2">Produktivitas</h6>
                                        <h4>85%</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white text-center">
                                    <div class="card-body">
                                        <i class="bi bi-clock h3"></i>
                                        <h6 class="mt-2">Hari Aktif</h6>
                                        <h4>12</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white text-center">
                                    <div class="card-body">
                                        <i class="bi bi-trophy h3"></i>
                                        <h6 class="mt-2">Skor</h6>
                                        <h4>1,240</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Weekly Activity Chart
        const weeklyCtx = document.getElementById('weeklyChart').getContext('2d');
        new Chart(weeklyCtx, {
            type: 'bar',
            data: {
                labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                datasets: [{
                    label: 'Tugas Diselesaikan',
                    data: [12, 8, 15, 10, 7, 6, 4],
                    backgroundColor: 'rgba(13, 110, 253, 0.8)',
                    borderColor: 'rgba(13, 110, 253, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // Category Chart
        const categoryCtx = document.getElementById('categoryChart').getContext('2d');
        new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: ['Kerja', 'Personal', 'Belajar', 'Lainnya'],
                datasets: [{
                    data: [35, 25, 30, 10],
                    backgroundColor: [
                        'rgba(13, 110, 253, 0.8)',
                        'rgba(25, 135, 84, 0.8)',
                        'rgba(255, 193, 7, 0.8)',
                        'rgba(220, 53, 69, 0.8)'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
</body>
</html>