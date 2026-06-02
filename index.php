<?php // Starting PHP for IMS566 Project ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Orphanage Volunteer Coordination System</title>
    <link rel="icon" type="image/png" href="https://img.icons8.com/color/48/hands-helping.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-image: url('https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=1600');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            position: relative;
        }
        
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(0,150,136,0.65), rgba(0,0,0,0.55));
            z-index: -1;
            pointer-events: none;
        }
        
        .bg-turquoise {
            background: linear-gradient(135deg, #009688 0%, #00796b 100%) !important;
        }
        
        .btn-turquoise {
            background-color: #009688;
            color: white;
            transition: all 0.2s ease;
        }
        
        .btn-turquoise:hover {
            background: linear-gradient(135deg, #D4AF37, #b8952e);
            color: #2C3E50;
        }
        
        .login-card {
            max-width: 450px;
            width: 100%;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-top: 4px solid #D4AF37 !important;
        }
        
        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2) !important;
        }
        
        .form-control:focus, .input-group-text:focus-within {
            border-color: #D4AF37 !important;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2) !important;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #fff5f5, #ffe0e0);
            border-left: 4px solid #D4AF37;
            border-radius: 10px;
        }
        
        .fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @media (max-width: 480px) {
            .login-card { margin: 15px; }
            .card-body { padding: 1.5rem !important; }
        }
        
        .dark-mode-toggle {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #009688, #006666);
            color: white;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            z-index: 1000;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }
        
        .dark-mode-toggle:hover {
            transform: scale(1.1);
            background: linear-gradient(135deg, #D4AF37, #b8952e);
            color: #2C3E50;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100">

<div class="card login-card border-0 shadow-sm rounded-3 overflow-hidden">
    <div class="bg-turquoise text-white text-center py-4 px-3">
        <div class="mb-2">
            <i class="fas fa-hands-helping fa-2x"></i>
        </div>
        <h4 class="fw-bold mb-0">Orphanage Volunteer</h4>
        <small class="text-white-50">Coordination System</small>
    </div>

    <div class="card-body p-4 p-md-5">
        <h3 class="fw-bold text-dark mb-1">Sign In</h3>
        <p class="text-muted small mb-4">Please enter your credentials to access the dashboard.</p>

        <div id="errorAlert" class="alert alert-danger d-none fade-in py-2 px-3 small d-flex align-items-center mb-3">
            <i class="fas fa-exclamation-circle me-2"></i>
            <div>Username or password incorrect!</div>
        </div>

        <form id="loginForm">
            <div class="mb-3">
                <label class="form-label small fw-medium text-secondary">Username / Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-user small"></i></span>
                    <input type="text" class="form-control bg-light border-start-0 ps-0 small" id="username" placeholder="Enter username" required>
                </div>
            </div>

            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label small fw-medium text-secondary mb-0">Password</label>
                    <a href="#" class="text-decoration-none small text-muted">Forgot?</a>
                </div>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-lock small"></i></span>
                    <input type="password" class="form-control bg-light border-start-0 ps-0 small" id="password" placeholder="Enter password" required>
                </div>
            </div>

            <button type="submit" class="btn btn-turquoise w-100 py-2 fw-medium rounded-2 shadow-sm mb-3">
                Login <i class="fas fa-sign-in-alt ms-1 small"></i>
            </button>
        </form>

        <div class="text-center mt-2">
            <span class="text-muted small">Don't have an account? <a href="register.php" class="text-decoration-none fw-medium" style="color: #009688;">Request Access</a></span>
        </div>
    </div>
</div>

<!-- 1. PINDAHKAN BUTANG INI KE SINI (DI ATAS SCRIPT) -->
<button class="dark-mode-toggle" id="darkModeToggle">
    <i class="fas fa-moon"></i>
</button>

<!-- 2. BARU DIIKUTI OLEH TAG SCRIPT -->
<script>
    document.getElementById('loginForm').addEventListener('submit', function(event) {
        event.preventDefault(); 
        
        const usernameInput = document.getElementById('username').value;
        const passwordInput = document.getElementById('password').value;
        const errorAlert = document.getElementById('errorAlert');

        const correctUsername = "admin";
        const correctPassword = "1234";

        if (usernameInput === correctUsername && passwordInput === correctPassword) {
            errorAlert.classList.add('d-none');
            window.location.href = 'dashboard.php';
        } else {
            errorAlert.classList.remove('d-none');
            document.getElementById('password').value = "";
        }
    });
    
    const darkModeToggle = document.getElementById('darkModeToggle');
    if (darkModeToggle) {
        if (localStorage.getItem('darkMode') === 'enabled') {
            document.body.classList.add('dark-mode');
            darkModeToggle.innerHTML = '<i class="fas fa-sun"></i>';
        }
        
        darkModeToggle.addEventListener('click', function() {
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
</script>

</body>
</html>
<?php // End of PHP ?>