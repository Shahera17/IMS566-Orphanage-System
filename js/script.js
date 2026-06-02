document.addEventListener('DOMContentLoaded', function() {
    
    // --- 1. LOGIK UNTUK VOLUNTEER PAGE (SEARCH) ---
    const searchInput = document.getElementById('volunteerSearch');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const filter = searchInput.value.toLowerCase();
            const rows = document.querySelectorAll('#volunteerTableBody tr');
            rows.forEach(row => {
                const name = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                const skills = row.querySelector('td:nth-child(5)').textContent.toLowerCase();
                row.style.display = (name.includes(filter) || skills.includes(filter)) ? "" : "none";
            });
        });
    }

    // --- 2a. LOGIK UNTUK ACTIVITIES PAGE (DETAILS MODAL) ---
    const detailsModal = document.getElementById('detailsModal');
    if (detailsModal) {
        detailsModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            document.getElementById('modalTitle').textContent = button.getAttribute('data-title');
            document.getElementById('modalObj').textContent = button.getAttribute('data-obj');
            document.getElementById('modalSchedule').textContent = button.getAttribute('data-schedule');
            document.getElementById('modalReq').textContent = button.getAttribute('data-req');
        });
    }

    // --- 2b. LOGIK UNTUK ACTIVITIES PAGE (BOOK SLOT MODAL) ---
    const bookSlotModal = document.getElementById('bookSlotModal');
    if (bookSlotModal) {
        bookSlotModal.addEventListener('show.bs.modal', function (event) {
            // Tangkap butang yang diklik
            const button = event.relatedTarget; 
            // Ambil data-activity daripada butang tersebut
            const activityName = button.getAttribute('data-activity'); 
            // Masukkan nama aktiviti ke kotak input id="activityDisplay"
            document.getElementById('activityDisplay').value = activityName; 
        });

        // Pilihan: Sediakan alert mesej bila form dihantar (submit)
        const bookingForm = document.getElementById('bookingForm');
        if (bookingForm) {
            bookingForm.addEventListener('submit', function(e) {
                e.preventDefault();
                alert('Thank you for volunteering! Your slot has been booked.');
                // Tutup modal secara automatik selepas klik OK
                bootstrap.Modal.getInstance(bookSlotModal).hide();
                bookingForm.reset(); // Bersihkan form semula
            });
        }
    }

    // --- 3. LOGIK UNTUK DASHBOARD (CHARTS) ---
    const ctxSkills = document.getElementById('skillsChart');
    const ctxAge = document.getElementById('ageChart');

    if (ctxSkills) {
        new Chart(ctxSkills.getContext('2d'), {
            type: 'bar',
            data: {
                labels: ['Educational', 'Psychological', 'Cooking', 'Cleaning', 'Medical', 'Life Skills', 'Creativity', 'Innovation'],
                datasets: [{
                    label: 'Volunteers',
                    data: [3, 4, 1, 3, 2, 2, 2, 3],
                    backgroundColor: ['#cfe2ff', '#f3e5f5', '#fff3cd', '#efebe9', '#f8d7da', '#d1e7dd', '#fce4ec', '#e0f2f1'],
                    borderWidth: 1
                }]
            },
            options: { 
                indexAxis: 'y', 
                responsive: true, 
                maintainAspectRatio: false,
                plugins: { legend: { display: false } }
            }
        });
    }

    if (ctxAge) {
        new Chart(ctxAge.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['18-24', '25-30', '31-35', '36+'],
                datasets: [{
                    data: [4, 3, 3, 0],
                    backgroundColor: ['#008B8B', '#D4AF37', '#20B2AA', '#B8860B']
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }
});

// ============================================
// DARK MODE TOGGLE
// ============================================

const darkModeToggle = document.getElementById('darkModeToggle');
if (darkModeToggle) {
    // Check local storage untuk dark mode preference
    if (localStorage.getItem('darkMode') === 'enabled') {
        document.body.classList.add('dark-mode');
        darkModeToggle.innerHTML = '<i class="fas fa-sun"></i>';
    }
    
    darkModeToggle.addEventListener('click', () => {
        document.body.classList.toggle('dark-mode');
        
        if (document.body.classList.contains('dark-mode')) {
            localStorage.setItem('darkMode', 'enabled');
            darkModeToggle.innerHTML = '<i class="fas fa-sun"></i>';
        } else {
            localStorage.setItem('darkMode', 'disabled');
            darkModeToggle.innerHTML = '<i class="fas fa-moon"></i>';
        }
    });
}

// ============================================
// SCROLL TO TOP BUTTON
// ============================================

// Buat button scroll to top
const scrollTopBtn = document.createElement('button');
scrollTopBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
scrollTopBtn.className = 'scroll-top-btn';
scrollTopBtn.id = 'scrollTopBtn';
document.body.appendChild(scrollTopBtn);

// Show/hide button based on scroll position
window.addEventListener('scroll', function() {
    if (window.scrollY > 300) {
        scrollTopBtn.classList.add('show');
    } else {
        scrollTopBtn.classList.remove('show');
    }
});

// Scroll to top when clicked
scrollTopBtn.addEventListener('click', function() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});

