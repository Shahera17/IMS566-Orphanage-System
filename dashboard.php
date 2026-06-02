<?php // Starting PHP for IMS566 Project ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Orphanage System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="d-flex flex-column min-vh-100 bg-light">

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm bg-turquoise">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="#" style="color: var(--gold);">Orphanage Volunteer Coordination System</a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto mt-2 mt-lg-0">
                <li class="nav-item"><a class="nav-link active" href="dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="volunteers.php">Volunteers</a></li>
                <li class="nav-item"><a class="nav-link" href="activities.php">Activities</a></li>
                <li class="nav-item"><a class="nav-link text-warning" href="index.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="mb-4">
        <h2 class="fw-bold mb-0">Dashboard Overview</h2>
    </div>

    <div class="row g-4 mb-4">
        <!-- Card 1 -->
        <div class="col-12 col-md-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 text-start bg-white h-100 cursor-pointer" 
                 style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#volunteersModal">
                <div class="d-flex align-items-center">
                    <div class="p-3 bg-light rounded-circle me-3">
                        <i class="fas fa-users fa-lg" style="color: #009688;"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-0">Total Volunteers</p>
                        <h3 class="fw-bold mb-0">10</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="col-12 col-md-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 text-start bg-white h-100 cursor-pointer" 
                 style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#activitiesModal">
                <div class="d-flex align-items-center">
                    <div class="p-3 bg-light rounded-circle me-3">
                        <i class="fas fa-calendar-alt fa-lg" style="color: #009688;"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-0">Total Activities</p>
                        <h3 class="fw-bold mb-0">7</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="col-12 col-md-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 text-start bg-white h-100 cursor-pointer" 
                 style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#upcomingModal">
                <div class="d-flex align-items-center">
                    <div class="p-3 bg-light rounded-circle me-3">
                        <i class="fas fa-clock fa-lg" style="color: #009688;"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-0">Upcoming (May)</p>
                        <h3 class="fw-bold mb-0">3</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="col-12 col-md-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 text-start bg-white h-100 cursor-pointer" 
                 style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#donationsModal">
                <div class="d-flex align-items-center">
                    <div class="p-3 bg-light rounded-circle me-3">
                        <i class="fas fa-heart fa-lg" style="color: #009688;"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-0">Total Donations</p>
                        <h3 class="fw-bold mb-0">RM 4,250</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-4">Volunteer Distribution by Skills</h5>
                    <div style="height: 350px;">
                        <canvas id="skillsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-4">Volunteers by Age</h5>
                    <div style="height: 350px;">
                        <canvas id="ageChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="py-4 mt-auto bg-light border-top text-center">
    <p class="text-muted small mb-0">&copy; 2026 Orphanage Volunteer Coordination System. All Rights Reserved.</p>
</footer>

<!-- Modal Volunteers -->
<div class="modal fade" id="volunteersModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-3">
            <div class="modal-header bg-turquoise text-white py-3">
                <h5 class="modal-title fw-bold"><i class="fas fa-users me-2"></i> Volunteer Summary</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between px-0"><span><i class="fas fa-circle text-success small me-2"></i> Active Volunteers</span><span class="badge bg-success rounded-pill">8 People</span></li>
                    <li class="list-group-item d-flex justify-content-between px-0"><span><i class="fas fa-circle text-secondary small me-2"></i> Inactive Volunteers</span><span class="badge bg-secondary rounded-pill">2 People</span></li>
                    <li class="list-group-item d-flex justify-content-between px-0"><span><i class="fas fa-star text-warning small me-2"></i> New Applications</span><span class="badge bg-warning text-dark rounded-pill">3 Pending</span></li>
                </ul>
            </div>
            <div class="modal-footer border-0 pt-0">
                <a href="volunteers.php" class="btn btn-sm btn-turquoise w-100 py-2">View Full Directory</a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Activities -->
<div class="modal fade" id="activitiesModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-3">
            <div class="modal-header bg-success text-white py-3">
                <h5 class="modal-title fw-bold"><i class="fas fa-calendar-alt me-2"></i> System Activities</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between px-0"><span><i class="fas fa-check-circle text-success small me-2"></i> Completed Activities</span><span class="badge bg-light text-dark border">4</span></li>
                    <li class="list-group-item d-flex justify-content-between px-0"><span><i class="fas fa-spinner text-info fa-spin small me-2"></i> Ongoing</span><span class="badge bg-light text-dark border">0</span></li>
                    <li class="list-group-item d-flex justify-content-between px-0"><span><i class="fas fa-arrow-alt-circle-right text-primary small me-2"></i> Future Planned</span><span class="badge bg-light text-dark border">3</span></li>
                </ul>
            </div>
            <div class="modal-footer border-0 pt-0">
                <a href="activities.php" class="btn btn-sm btn-success w-100 py-2">Manage Activities</a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Upcoming -->
<div class="modal fade" id="upcomingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-3">
            <div class="modal-header bg-info text-white py-3">
                <h5 class="modal-title fw-bold"><i class="fas fa-clock me-2"></i> May Activities</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-2"><strong>Motivation Talk</strong><br><small>20 May 2026 | 8:30 AM</small></div>
                <div class="mb-2"><strong>Reading Program</strong><br><small>24 May 2026 | 10:00 AM</small></div>
                <div><strong>Spring Cleaning</strong><br><small>30 May 2026 | 8:00 AM</small></div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button class="btn btn-sm btn-secondary w-100" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Donations -->
<div class="modal fade" id="donationsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-3">
            <div class="modal-header bg-warning text-dark py-3">
                <h5 class="modal-title fw-bold"><i class="fas fa-heart me-2"></i> Donations</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between px-0">Public Donation<span class="fw-bold">RM 2,150</span></li>
                    <li class="list-group-item d-flex justify-content-between px-0">Corporate Sponsors<span class="fw-bold">RM 1,500</span></li>
                    <li class="list-group-item d-flex justify-content-between px-0">Food & Essentials<span class="fw-bold">RM 600</span></li>
                </ul>
                <hr>
                <div class="d-flex justify-content-between bg-light p-2 rounded"><strong>Total:</strong><strong>RM 4,250</strong></div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button class="btn btn-sm btn-secondary w-100" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>
<button class="dark-mode-toggle" id="darkModeToggle"><i class="fas fa-moon"></i></button>
</body>
</html>
<?php // End of PHP ?> 