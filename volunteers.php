<?php // Starting PHP for IMS566 Project ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Volunteer Directory - Orphanage System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="d-flex flex-column min-vh-100 bg-light">

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm bg-turquoise w-100">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="#" style="color: var(--gold);">Orphanage Volunteer Coordination System</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link active" href="volunteers.php">Volunteers</a></li>
                <li class="nav-item"><a class="nav-link" href="activities.php">Activities</a></li>
                <li class="nav-item"><a class="nav-link text-warning" href="index.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container-xl px-3 pt-4 pb-2">
    
    <div class="row align-items-center mb-4 mt-3 g-3">
        <div class="col-12 col-md-7">
            <h2 class="fw-bold text-dark lh-sm mb-1">Volunteer Directory</h2>
            <p class="text-muted small mb-0">Manage and monitor volunteer participation and skills.</p>
        </div>
        <div class="col-12 col-md-5 d-flex justify-content-md-end">
            <div class="input-group shadow-sm" style="max-width: 360px; width: 100%;">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                <input type="text" id="volunteerSearch" class="form-control border-start-0" placeholder="Search by name or skills..." data-tooltip="Search volunteers by name or skills">
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3 mb-5 overflow-hidden">
        <div class="table-responsive" style="overflow-x: auto !important; -webkit-overflow-scrolling: touch;">
            <table class="table table-hover align-middle mb-0" style="min-width: 900px !important;">
                <thead class="bg-light text-secondary text-uppercase small fw-bold">
                    <tr>
                        <th class="ps-4 py-3" style="width: 10%;">Rank</th>
                        <th style="width: 25%;">Name</th>
                        <th style="width: 8%;">Age</th>
                        <th style="width: 22%;">Contact Info</th>
                        <th style="width: 25%;">Skills</th>
                        <th class="pe-4" style="width: 10%;">Status</th>
                    </tr>
                </thead>
                <tbody id="volunteerTableBody">
                    <tr>
                        <td class="ps-4"><i class="fas fa-trophy rank-gold"></i> #1</td>
                        <td><div class="fw-bold">Nurul Izzah Zakaria</div><span class="text-muted small">ID: V-2026-001</span></td>
                        <td>24</td>
                        <td><div class="small">izzah@gmail.com</div><div class="small text-muted">012-3456789</div></td>
                        <td><span class="badge skill-badge skill-edu text-dark">Educational Skills</span> <span class="badge skill-badge skill-psy text-dark">Psychological Skills</span></td>
                        <td class="pe-4"><span class="badge badge-active px-3 py-2">Active</span></td>
                    </tr>
                    <tr>
                        <td class="ps-4"><i class="fas fa-trophy rank-silver"></i> #2</td>
                        <td><div class="fw-bold">Rapiah Zainudin</div><span class="text-muted small">ID: V-2026-002</span></td>
                        <td>30</td>
                        <td><div class="small">rapiah.z@gmail.com</div><div class="small text-muted">017-9876543</div></td>
                        <td><span class="badge skill-badge skill-cook text-dark">Cooking Skills</span> <span class="badge skill-badge skill-clean text-dark">Cleaning Skills</span></td>
                        <td class="pe-4"><span class="badge badge-active px-3 py-2">Active</span></td>
                    </tr>
                    <tr>
                        <td class="ps-4"><i class="fas fa-trophy rank-bronze"></i> #3</td>
                        <td><div class="fw-bold">Dr. Nurshahera</div><span class="text-muted small">ID: V-2026-003</span></td>
                        <td>25</td>
                        <td><div class="small">nurshahera@gmail.com</div><div class="small text-muted">013-1122334</div></td>
                        <td><span class="badge skill-badge skill-med text-dark">Medical Skills</span> <span class="badge skill-badge skill-life text-dark">Life Skills</span></td>
                        <td class="pe-4"><span class="badge badge-active px-3 py-2">Active</span></td>
                    </tr>
                    <tr>
                        <td class="ps-4 text-muted">#4</td>
                        <td><div class="fw-bold">Shahrizan Sarip</div><span class="text-muted small">ID: V-2026-004</span></td>
                        <td>35</td>
                        <td><div class="small">shahrizansarip@gmail.com</div><div class="small text-muted">019-7592568</div></td>
                        <td><span class="badge skill-badge skill-psy text-dark">Psychological Skills</span> <span class="badge skill-badge skill-innov text-dark">Innovation & Creativity Skills</span></td>
                        <td class="pe-4"><span class="badge badge-active px-3 py-2">Active</span></td>
                    </tr>
                    <tr>
                        <td class="ps-4 text-muted">#5</td>
                        <td><div class="fw-bold">Fahmi Talib</div><span class="text-muted small">ID: V-2026-005</span></td>
                        <td>22</td>
                        <td><div class="small">fahmi@gmail.com</div><div class="small text-muted">019-5566778</div></td>
                        <td><span class="badge skill-badge skill-creative text-dark">Creativity Skills</span></td>
                        <td class="pe-4"><span class="badge badge-inactive px-3 py-2">Inactive</span></td>
                    </tr>
                    <tr>
                        <td class="ps-4 text-muted">#6</td>
                        <td><div class="fw-bold">Asyraf Halim</div><span class="text-muted small">ID: V-2026-006</span></td>
                        <td>35</td>
                        <td><div class="small">asyraf@gmail.com</div><div class="small text-muted">013-7846902</div></td>
                        <td><span class="badge skill-badge skill-edu text-dark">Educational Skills</span></td>
                        <td class="pe-4"><span class="badge badge-active px-3 py-2">Active</span></td>
                    </tr>
                    <tr>
                        <td class="ps-4 text-muted">#7</td>
                        <td><div class="fw-bold">M. Amirul Amin</div><span class="text-muted small">ID: V-2026-007</span></td>
                        <td>24</td>
                        <td><div class="small">a.amin@gmail.com</div><div class="small text-muted">011-3806792</div></td>
                        <td><span class="badge skill-badge skill-clean text-dark">Cleaning Skills</span></td>
                        <td class="pe-4"><span class="badge badge-inactive px-3 py-2">Inactive</span></td>
                    </tr>
                    <tr>
                        <td class="ps-4 text-muted">#8</td>
                        <td><div class="fw-bold">M. Aqwan Al-Hakeem</div><span class="text-muted small">ID: V-2026-008</span></td>
                        <td>21</td>
                        <td><div class="small">aqwan@gmail.com</div><div class="small text-muted">012-2357936</div></td>
                        <td><span class="badge skill-badge skill-clean text-dark">Cleaning Skills</span> <span class="badge skill-badge skill-innov text-dark">Innovation & Creativity Skills</span></td>
                        <td class="pe-4"><span class="badge badge-active px-3 py-2">Active</span></td>
                    </tr>
                    <tr>
                        <td class="ps-4 text-muted">#9</td>
                        <td><div class="fw-bold">Hasbullah Muhammad</div><span class="text-muted small">ID: V-2026-009</span></td>
                        <td>31</td>
                        <td><div class="small">hasbullah@gmail.com</div><div class="small text-muted">015-6985631</div></td>
                        <td><span class="badge skill-badge skill-psy text-dark">Psychological Skills</span></td>
                        <td class="pe-4"><span class="badge badge-active px-3 py-2">Active</span></td>
                    </tr>
                    <tr>
                        <td class="ps-4 text-muted">#10</td>
                        <td><div class="fw-bold">Arif Samad</div><span class="text-muted small">ID: V-2026-010</span></td>
                        <td>35</td>
                        <td><div class="small">arif@gmail.com</div><div class="small text-muted">018-4595389</div></td>
                        <td><span class="badge skill-badge skill-med text-dark">Medical Skills</span> <span class="badge skill-badge skill-life text-dark">Life Skills</span></td>
                        <td class="pe-4"><span class="badge badge-active px-3 py-2">Active</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<footer class="py-4 mt-auto bg-light border-top text-center w-100">
    <p class="text-muted small mb-0">&copy; 2026 Orphanage Volunteer Coordination System. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>

<button class="dark-mode-toggle" id="darkModeToggle">
    <i class="fas fa-moon"></i>
</button>

</body>
</html>
<?php // End of PHP ?>