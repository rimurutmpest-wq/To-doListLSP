<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - To-Do List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header text-center">
                        <h4><i class="bi bi-box-arrow-right"></i> Logout</h4>
                    </div>
                    <div class="card-body text-center">
                        <div class="mb-4">
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                        </div>
                        <h5 class="card-title">Logout Berhasil!</h5>
                        <p class="card-text text-muted">
                            Anda telah berhasil keluar dari sistem. Terima kasih telah menggunakan To-Do List App.
                        </p>
                        
                        <div class="d-grid gap-2 mt-4">
                            <a href="login.php" class="btn btn-primary">
                                <i class="bi bi-box-arrow-in-right"></i> Login Kembali
                            </a>
                        </div>
                        
                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="bi bi-shield-check"></i>
                                Sesi Anda telah dihapus dengan aman
                            </small>
                        </div>
                    </div>
                    <div class="card-footer text-center text-muted">
                        <small>
                            <i class="bi bi-clock"></i>
                            <span id="currentTime"></span>
                        </small>
                    </div>
                </div>
                
                <!-- Quick Stats Card -->
                <div class="card mt-4">
                    <div class="card-body text-center">
                        <h6 class="card-title">
                            <i class="bi bi-graph-up"></i> Sesi Terakhir
                        </h6>
                        <div class="row mt-3">
                            <div class="col-4">
                                <div class="text-primary">
                                    <i class="bi bi-check-circle h4"></i>
                                    <div><small>Tugas Selesai</small></div>
                                    <div><strong>8</strong></div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="text-success">
                                    <i class="bi bi-clock h4"></i>
                                    <div><small>Waktu Online</small></div>
                                    <div><strong>2h 15m</strong></div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="text-info">
                                    <i class="bi bi-trophy h4"></i>
                                    <div><small>Produktivitas</small></div>
                                    <div><strong>92%</strong></div>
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
        // Update current time
        function updateTime() {
            const now = new Date();
            const options = {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                timeZoneName: 'short'
            };
            document.getElementById('currentTime').textContent = now.toLocaleString('id-ID', options);
        }
        
        // Update time immediately and then every second
        updateTime();
        setInterval(updateTime, 1000);
        
        // Auto redirect after 10 seconds (optional)
        setTimeout(function() {
            // Uncomment the next line if you want auto redirect
            // window.location.href = 'login.php';
        }, 10000);
    </script>