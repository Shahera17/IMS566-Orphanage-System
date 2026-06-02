<?php // Starting PHP for IMS566 Project ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activities - Orphanage System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm bg-turquoise">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="#" style="color: var(--gold);">Orphanage Volunteer Coordination System</a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto mt-2 mt-lg-0">
                <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="volunteers.php">Volunteers</a></li>
                <li class="nav-item"><a class="nav-link active" href="activities.php">Activities</a></li>
                <li class="nav-item"><a class="nav-link text-warning" href="index.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container pt-4 pb-2">
    <div class="mb-4 mt-3">
        <h2 class="fw-bold text-dark lh-sm mb-1">Activities Schedule</h2>
        <p class="text-muted small mb-0">Track, schedule, and organize volunteer activities.</p>
    </div>

    <div class="row g-4 mb-5">
        
        <!-- Activity 1: Motivation Talk -->
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm border-0" style="border-bottom: 4px solid var(--gold) !important;">
                <img src="assets/community_hall.jpg" class="card-img-top" alt="Community Hall" style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title fw-bold" style="color: var(--turquoise);">Motivation Talk</h5>
                    <p class="card-text small">
                        <i class="fas fa-calendar-alt me-2"></i>20 May 2026 | 8:30 AM - 11:30 AM<br>
                        <i class="fas fa-map-marker-alt me-2"></i>Community Hall<br>
                        <i class="fas fa-users me-2"></i>Shahrizan Sarip, Rapiah Zainudin
                    </p>
                    <div class="d-flex gap-2">
                        <button class="btn btn-gold w-50" data-bs-toggle="modal" data-bs-target="#detailsModal"
                            data-title="Motivation Talk"
                            data-obj="To inspire orphans to dream big and stay focused on education."
                            data-schedule="08:30 AM: Registration, 09:00 AM: Motivation Slot, 11:30 AM: Closing"
                            data-req="Help with seating arrangements and distribute notes."
                            data-tooltip="View full activity details">Details</button>
                        <button class="btn text-white w-50" style="background-color: var(--turquoise);" data-bs-toggle="modal" data-bs-target="#bookSlotModal" data-activity="Motivation Talk" data-tooltip="Register as volunteer for this activity">Book Slot</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activity 2: Reading Session -->
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm border-0" style="border-bottom: 4px solid var(--gold) !important;">
                <img src="assets/library.jpg" class="card-img-top" alt="Library" style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title fw-bold" style="color: var(--turquoise);">Reading Session</h5>
                    <p class="card-text small">
                        <i class="fas fa-calendar-alt me-2"></i>23 May 2026 | 10:00 AM - 11:00 AM<br>
                        <i class="fas fa-map-marker-alt me-2"></i>Library<br>
                        <i class="fas fa-users me-2"></i>Nurul Izzah Zakaria, Asyraf Halim
                    </p>
                    <div class="d-flex gap-2">
                        <button class="btn btn-gold w-50" data-bs-toggle="modal" data-bs-target="#detailsModal"
                            data-title="Reading Session"
                            data-obj="To improve literacy and promote a reading culture."
                            data-schedule="10:00 AM: Storytelling, 11:00 AM: Personal reading time"
                            data-req="Assist orphans with book selection and reading."
                            data-tooltip="View full activity details">Details</button>
                        <button class="btn text-white w-50" style="background-color: var(--turquoise);" data-bs-toggle="modal" data-bs-target="#bookSlotModal" data-activity="Reading Session" data-tooltip="Register as volunteer for this activity">Book Slot</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activity 3: Health Checkup -->
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm border-0" style="border-bottom: 4px solid var(--gold) !important;">
                <img src="assets/sickbay.jpeg" class="card-img-top" alt="Sick Bay" style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title fw-bold" style="color: var(--turquoise);">Health Checkup</h5>
                    <p class="card-text small">
                        <i class="fas fa-calendar-alt me-2"></i>27 May 2026 | 9:00 AM - 10:30 AM<br>
                        <i class="fas fa-map-marker-alt me-2"></i>Sick Bay<br>
                        <i class="fas fa-users me-2"></i>Dr. Nurshahera Aqilah Hanun Shahrizan
                    </p>
                    <div class="d-flex gap-2">
                        <button class="btn btn-gold w-50" data-bs-toggle="modal" data-bs-target="#detailsModal"
                            data-title="Health Checkup"
                            data-obj="To ensure the physical well-being of all orphans."
                            data-schedule="09:00 AM: Basic Health Screening, 10:30 AM: Consultation"
                            data-req="Assist medical team with registration and movement."
                            data-tooltip="View full activity details">Details</button>
                        <button class="btn text-white w-50" style="background-color: var(--turquoise);" data-bs-toggle="modal" data-bs-target="#bookSlotModal" data-activity="Health Checkup" data-tooltip="Register as volunteer for this activity">Book Slot</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activity 4: Cooking Class -->
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm border-0" style="border-bottom: 4px solid var(--gold) !important;">
                <img src="assets/dining.jpeg" class="card-img-top" alt="Dining Hall" style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title fw-bold" style="color: var(--turquoise);">Cooking Class</h5>
                    <p class="card-text small">
                        <i class="fas fa-calendar-alt me-2"></i>31 May 2026 | 2:00 PM - 4:00 PM<br>
                        <i class="fas fa-map-marker-alt me-2"></i>Dining Hall<br>
                        <i class="fas fa-users me-2"></i>Rapiah Zainudin, Arif Samad
                    </p>
                    <div class="d-flex gap-2">
                        <button class="btn btn-gold w-50" data-bs-toggle="modal" data-bs-target="#detailsModal"
                            data-title="Cooking Class"
                            data-obj="To teach basic culinary skills and healthy eating."
                            data-schedule="02:00 PM: Prep, 03:00 PM: Cooking Demo, 04:00 PM: Food Tasting"
                            data-req="Help prepare ingredients and clean up the kitchen."
                            data-tooltip="View full activity details">Details</button>
                        <button class="btn text-white w-50" style="background-color: var(--turquoise);" data-bs-toggle="modal" data-bs-target="#bookSlotModal" data-activity="Cooking Class" data-tooltip="Register as volunteer for this activity">Book Slot</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activity 5: Gardening & Landscaping -->
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm border-0" style="border-bottom: 4px solid var(--gold) !important;">
                <img src="assets/yard.jpeg" class="card-img-top" alt="Yard" style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title fw-bold" style="color: var(--turquoise);">Gardening & Landscaping</h5>
                    <p class="card-text small">
                        <i class="fas fa-calendar-alt me-2"></i>3 June 2026 | 9:00 AM - 11:00 AM<br>
                        <i class="fas fa-map-marker-alt me-2"></i>Yard<br>
                        <i class="fas fa-users me-2"></i>M. Amirul Amin, M. Aqwan Al-Hakeem
                    </p>
                    <div class="d-flex gap-2">
                        <button class="btn btn-gold w-50" data-bs-toggle="modal" data-bs-target="#detailsModal"
                            data-title="Gardening & Landscaping"
                            data-obj="To teach nature appreciation and basic planting skills."
                            data-schedule="09:00 AM: Planting Session, 11:00 AM: Landscape Design"
                            data-req="Guide orphans in handling gardening tools safely."
                            data-tooltip="View full activity details">Details</button>
                        <button class="btn text-white w-50" style="background-color: var(--turquoise);" data-bs-toggle="modal" data-bs-target="#bookSlotModal" data-activity="Gardening & Landscaping" data-tooltip="Register as volunteer for this activity">Book Slot</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activity 6: Art & Craft Workshop -->
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm border-0" style="border-bottom: 4px solid var(--gold) !important;">
                <img src="assets/living_room.jpg" class="card-img-top" alt="Living Room" style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title fw-bold" style="color: var(--turquoise);">Art & Craft Workshop</h5>
                    <p class="card-text small">
                        <i class="fas fa-calendar-alt me-2"></i>6 June 2026 | 2:00 PM - 3:30 PM<br>
                        <i class="fas fa-map-marker-alt me-2"></i>Living Room<br>
                        <i class="fas fa-users me-2"></i>Hamzah Ahman, Abdul Rahman, Khadijah Ahmad
                    </p>
                    <div class="d-flex gap-2">
                        <button class="btn btn-gold w-50" data-bs-toggle="modal" data-bs-target="#detailsModal"
                            data-title="Art & Craft Workshop"
                            data-obj="To encourage creative expression through various art mediums."
                            data-schedule="02:00 PM: Workshop Start, 03:30 PM: Showcase"
                            data-req="Assist with distributing materials and guiding creativity."
                            data-tooltip="View full activity details">Details</button>
                        <button class="btn text-white w-50" style="background-color: var(--turquoise);" data-bs-toggle="modal" data-bs-target="#bookSlotModal" data-activity="Art & Craft Workshop" data-tooltip="Register as volunteer for this activity">Book Slot</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activity 7: Basic Life Skills Training -->
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm border-0" style="border-bottom: 4px solid var(--gold) !important;">
                <img src="assets/studyroom.jpeg" class="card-img-top" alt="Study Room" style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title fw-bold" style="color: var(--turquoise);">Basic Life Skills Training</h5>
                    <p class="card-text small">
                        <i class="fas fa-calendar-alt me-2"></i>10 June 2026 | 10:00 AM - 11:30 AM<br>
                        <i class="fas fa-map-marker-alt me-2"></i>Study Room<br>
                        <i class="fas fa-users me-2"></i>Mawar Hisham, Hamdan Rahim, Siti Hani Zaki
                    </p>
                    <div class="d-flex gap-2">
                        <button class="btn btn-gold w-50" data-bs-toggle="modal" data-bs-target="#detailsModal"
                            data-title="Basic Life Skills Training"
                            data-obj="To teach essential daily survival and management skills."
                            data-schedule="10:00 AM: Skills Demo, 11:30 AM: Practical Session"
                            data-req="Provide hands-on guidance for the oprhans."
                            data-tooltip="View full activity details">Details</button>
                        <button class="btn text-white w-50" style="background-color: var(--turquoise);" data-bs-toggle="modal" data-bs-target="#bookSlotModal" data-activity="Basic Life Skills Training" data-tooltip="Register as volunteer for this activity">Book Slot</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Details -->
<div class="modal fade" id="detailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: var(--turquoise);">
                <h5 class="modal-title fw-bold" id="modalTitle">Activity Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="fw-bold text-muted small text-uppercase">Objectives</label>
                    <p id="modalObj" class="mb-1 text-dark"></p>
                </div>
                <div class="mb-3">
                    <label class="fw-bold text-muted small text-uppercase">Proposed Schedule</label>
                    <p id="modalSchedule" class="mb-1 text-dark"></p>
                </div>
                <div>
                    <label class="fw-bold text-muted small text-uppercase">Volunteer Task</label>
                    <p id="modalReq" class="mb-1 text-dark"></p>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Book Slot -->
<div class="modal fade" id="bookSlotModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: var(--turquoise);">
                <h5 class="modal-title fw-bold">Volunteer Registration</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="bookingForm">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">Activity Selected</label>
                        <input type="text" class="form-control bg-light fw-bold" id="activityDisplay" readonly style="color: var(--turquoise);">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">Full Name</label>
                        <input type="text" class="form-control" placeholder="Enter your full name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">Phone Number</label>
                        <input type="tel" class="form-control" placeholder="e.g. 012-3456789" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">Role Preference</label>
                        <select class="form-select">
                            <option value="facilitator">Facilitator</option>
                            <option value="assistant">General Assistant</option>
                            <option value="logistic">Logistic & Setup</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn text-white px-4" style="background-color: var(--turquoise);">Confirm Booking</button>
                </div>
            </form>
        </div>
    </div>
</div>

<footer class="py-4 mt-5 bg-light border-top text-center">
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