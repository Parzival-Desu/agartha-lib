<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agartha Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .page-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        /* Landing Page - Role Selection */
        .landing-container {
            text-align: center;
            color: white;
        }
        .landing-title {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        .landing-subtitle {
            font-size: 1.2rem;
            margin-bottom: 3rem;
            opacity: 0.9;
        }
        .role-card {
            background: white;
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            cursor: pointer;
            transition: all 0.3s;
            height: 100%;
            min-height: 300px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .role-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 50px rgba(0,0,0,0.3);
        }
        .role-icon {
            font-size: 80px;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .role-title {
            font-size: 1.8rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }
        .role-description {
            color: #666;
            font-size: 0.95rem;
        }
        
        /* Login Cards */
        .auth-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
            max-width: 450px;
            width: 100%;
        }
        .auth-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .auth-body {
            padding: 40px;
        }
        .back-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 0.9rem;
            transition: all 0.3s;
            margin-bottom: 15px;
        }
        .back-btn:hover {
            background: rgba(255,255,255,0.3);
            color: white;
        }
        
        /* Dashboard */
        .dashboard-container {
            display: none;
            background: #f8f9fa;
            min-height: 100vh;
        }
        .sidebar {
            background: white;
            min-height: 100vh;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            padding: 0;
        }
        .sidebar-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            text-align: center;
        }
        .nav-link {
            color: #333;
            padding: 15px 25px;
            border-left: 3px solid transparent;
            transition: all 0.3s;
        }
        .nav-link:hover, .nav-link.active {
            background: #f8f9fa;
            border-left-color: #667eea;
            color: #667eea;
        }
        .main-content {
            padding: 30px;
        }
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 15px;
        }
        .book-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .book-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        .badge-available {
            background: #28a745;
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
        }
        .badge-unavailable {
            background: #dc3545;
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #5568d3 0%, #65408b 100%);
        }
        .content-section {
            display: none;
        }
        .content-section.active {
            display: block;
        }
        .table-responsive {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .hidden {
            display: none !important;
        }
    </style>
</head>
<body>

<!-- LANDING PAGE - ROLE SELECTION -->
<div id="landingPage" class="page-container">
    <div class="landing-container">
        <h1 class="landing-title">
            <i class="bi bi-book"></i> Agartha Library
        </h1>
        <p class="landing-subtitle">Selamat Datang di Agartha Library</p>
        
        <div class="container">
            <div class="row justify-content-center g-4">
                <div class="col-md-5">
                    <div class="role-card" onclick="showUserLoginPage()">
                        <div class="role-icon">
                            <i class="bi bi-person-circle"></i>
                        </div>
                        <h3 class="role-title">Login User</h3>
                        <p class="role-description">
                            Masuk sebagai anggota AgarthaLib untuk meminjam buku dan melihat riwayat peminjaman
                        </p>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="role-card" onclick="showAdminLoginPage()">
                        <div class="role-icon">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <h3 class="role-title">Login Admin</h3>
                        <p class="role-description">
                            Masuk sebagai administrator untuk mengelola buku, user, dan peminjaman
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- USER LOGIN PAGE -->
<div id="userLoginPage" class="page-container hidden">
    <div class="auth-card">
        <div class="auth-header">
            <button class="back-btn" onclick="showLandingPage()">
                <i class="bi bi-arrow-left"></i> Kembali
            </button>
            <h2><i class="bi bi-person-circle"></i> Login User</h2>
            <p class="mb-0">Masuk ke akun AgarthaLib Anda</p>
        </div>
        <div class="auth-body">
            <form id="userLoginForm">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" name="username" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 mb-3">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </button>
                <div class="text-center">
                    <small>Belum punya akun? <a href="#" onclick="showRegisterPage(event)" class="text-decoration-none fw-bold">Daftar di sini</a></small>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ADMIN LOGIN PAGE -->
<div id="adminLoginPage" class="page-container hidden">
    <div class="auth-card">
        <div class="auth-header">
            <button class="back-btn" onclick="showLandingPage()">
                <i class="bi bi-arrow-left"></i> Kembali
            </button>
            <h2><i class="bi bi-shield-lock"></i> Login Admin</h2>
            <p class="mb-0">Masuk ke panel administrator</p>
        </div>
        <div class="auth-body">
            <form id="adminLoginForm">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" name="username" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 mb-3">
                    <i class="bi bi-shield-check"></i> Login as Admin
                </button>
                <div class="text-center">
                    <small class="text-muted"><i class="bi bi-info-circle"></i> Akun admin sudah tersedia di sistem</small>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- REGISTER PAGE -->
<div id="registerPage" class="page-container hidden">
    <div class="auth-card">
        <div class="auth-header">
            <button class="back-btn" onclick="showUserLoginPage()">
                <i class="bi bi-arrow-left"></i> Kembali
            </button>
            <h2><i class="bi bi-person-plus"></i> Registrasi User</h2>
            <p class="mb-0">Daftar sebagai anggota AgarthaLib</p>
        </div>
        <div class="auth-body">
            <form id="registerForm">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" name="username" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" name="fullname" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text" class="form-control" name="phone" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea class="form-control" name="address" rows="2" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-check-circle"></i> Daftar
                </button>
            </form>
        </div>
    </div>
</div>

<!-- DASHBOARD -->
<div id="dashboardPage" class="dashboard-container">
    <div class="row g-0">
        <!-- SIDEBAR -->
        <div class="col-md-3 col-lg-2 sidebar">
            <div class="sidebar-header">
                <h4><i class="bi bi-book"></i> Agartha Library</h4>
                <small id="userInfo"></small>
            </div>
            <nav class="nav flex-column" id="sidebarMenu"></nav>
            <div class="p-3">
                <button class="btn btn-danger w-100" onclick="logout()">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </div>
        </div>
        
        <!-- MAIN CONTENT -->
        <div class="col-md-9 col-lg-10">
            <div class="main-content">
                <!-- DASHBOARD ADMIN -->
                <div id="dashboardSection" class="content-section">
                    <h2 class="mb-4">Dashboard Admin</h2>
                    <div class="row" id="statsContainer"></div>
                    <div class="mt-4">
                        <h4>Peminjaman Pending</h4>
                        <div class="table-responsive" id="pendingBorrowingsTable"></div>
                    </div>
                </div>
                
                <!-- BOOKS CATALOG -->
                <div id="booksSection" class="content-section">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2>Katalog Buku</h2>
                        <button class="btn btn-primary" onclick="showAddBookModal()" id="addBookBtn" style="display: none;">
                            <i class="bi bi-plus-circle"></i> Tambah Buku
                        </button>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <input type="text" class="form-control" id="searchBooks" placeholder="Cari buku (judul, pengarang, kode)...">
                        </div>
                        <div class="col-md-4">
                            <select class="form-select" id="filterCategory">
                                <option value="all">Semua Kategori</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row" id="booksContainer"></div>
                </div>
                
                <!-- MY BORROWINGS (USER) -->
                <div id="myBorrowingsSection" class="content-section">
                    <h2 class="mb-4">Peminjaman Saya</h2>
                    <div class="table-responsive" id="myBorrowingsTable"></div>
                </div>
                
                <!-- ALL BORROWINGS (ADMIN) -->
                <div id="allBorrowingsSection" class="content-section">
                    <h2 class="mb-4">Semua Peminjaman</h2>
                    <div class="mb-3">
                        <select class="form-select" id="filterStatus" onchange="loadAllBorrowings()">
                            <option value="all">Semua Status</option>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="returned">Returned</option>
                            <option value="overdue">Overdue</option>
                        </select>
                    </div>
                    <div class="table-responsive" id="allBorrowingsTable"></div>
                </div>
                
                <!-- USERS MANAGEMENT (ADMIN) -->
                <div id="usersSection" class="content-section">
                    <h2 class="mb-4">Manajemen User</h2>
                    <div class="table-responsive" id="usersTable"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODALS -->
<!-- Add/Edit Book Modal -->
<div class="modal fade" id="bookModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bookModalTitle">Tambah Buku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="bookForm">
                    <input type="hidden" name="id" id="bookId">
                    <div class="mb-3">
                        <label class="form-label">Kode Buku</label>
                        <input type="text" class="form-control" name="book_code" id="bookCode" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pengarang</label>
                        <input type="text" class="form-control" name="author" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Penerbit</label>
                        <input type="text" class="form-control" name="publisher" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tahun</label>
                        <input type="number" class="form-control" name="year" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <input type="text" class="form-control" name="category" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" class="form-control" name="stock" required min="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cover URL</label>
                        <input type="text" class="form-control" name="cover_url" id="coverUrl" placeholder="images/nama-buku.jpg">
                        <small class="text-muted">Contoh: images/lotm.jpg</small>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const apiUrl = 'api.php'; // Ubah ke https://domainanda.my.id/api.php saat hosting
let currentUser = null;
let bookModal = null;

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    bookModal = new bootstrap.Modal(document.getElementById('bookModal'));
    checkSession();
    
    // Event Listeners
    document.getElementById('userLoginForm').addEventListener('submit', handleUserLogin);
    document.getElementById('adminLoginForm').addEventListener('submit', handleAdminLogin);
    document.getElementById('registerForm').addEventListener('submit', handleRegister);
    document.getElementById('searchBooks').addEventListener('input', debounce(loadBooks, 500));
    document.getElementById('filterCategory').addEventListener('change', loadBooks);
    document.getElementById('bookForm').addEventListener('submit', handleBookSubmit);
});

// Page Navigation
function showLandingPage() {
    hideAllPages();
    document.getElementById('landingPage').classList.remove('hidden');
}

function showUserLoginPage() {
    hideAllPages();
    document.getElementById('userLoginPage').classList.remove('hidden');
}

function showAdminLoginPage() {
    hideAllPages();
    document.getElementById('adminLoginPage').classList.remove('hidden');
}

function showRegisterPage(e) {
    if (e) e.preventDefault();
    hideAllPages();
    document.getElementById('registerPage').classList.remove('hidden');
}

function hideAllPages() {
    document.getElementById('landingPage').classList.add('hidden');
    document.getElementById('userLoginPage').classList.add('hidden');
    document.getElementById('adminLoginPage').classList.add('hidden');
    document.getElementById('registerPage').classList.add('hidden');
    document.getElementById('dashboardPage').style.display = 'none';
}

// Auth Functions
function checkSession() {
    fetch(apiUrl, {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'action=check_session'
    })
    .then(res => res.json())
    .then(data => {
        if (data.logged_in) {
            currentUser = data;
            showDashboard();
        } else {
            showLandingPage();
        }
    });
}

function handleUserLogin(e) {
    e.preventDefault();
    const formData = new FormData(e.target);
    formData.append('action', 'login_user');
    
    fetch(apiUrl, {method: 'POST', body: formData})
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showAlert('success', data.message);
            checkSession();
        } else {
            showAlert('danger', data.message);
        }
    });
}

function handleAdminLogin(e) {
    e.preventDefault();
    const formData = new FormData(e.target);
    formData.append('action', 'login_admin');
    
    fetch(apiUrl, {method: 'POST', body: formData})
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showAlert('success', data.message);
            checkSession();
        } else {
            showAlert('danger', data.message);
        }
    });
}

function handleRegister(e) {
    e.preventDefault();
    const formData = new FormData(e.target);
    formData.append('action', 'register_user');
    
    fetch(apiUrl, {method: 'POST', body: formData})
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showAlert('success', data.message);
            setTimeout(() => showUserLoginPage(), 2000);
        } else {
            showAlert('danger', data.message);
        }
    });
}

function logout() {
    fetch(apiUrl, {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'action=logout'
    })
    .then(() => {
        location.reload();
    });
}

function showDashboard() {
    hideAllPages();
    document.getElementById('dashboardPage').style.display = 'block';
    
    document.getElementById('userInfo').textContent = `${currentUser.username}`;
    
    if (currentUser.user_type === 'admin') {
        setupAdminMenu();
        showSection('dashboardSection');
        loadStats();
        loadPendingBorrowings();
    } else {
        setupUserMenu();
        showSection('booksSection');
        loadBooks(); // Load books for user on first load
    }
    
    loadCategories();
}

function setupAdminMenu() {
    document.getElementById('addBookBtn').style.display = 'inline-block';
    document.getElementById('sidebarMenu').innerHTML = `
        <a class="nav-link active" href="#" onclick="showSection('dashboardSection')">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a class="nav-link" href="#" onclick="showSection('booksSection')">
            <i class="bi bi-book"></i> Katalog Buku
        </a>
        <a class="nav-link" href="#" onclick="showSection('allBorrowingsSection')">
            <i class="bi bi-journal-text"></i> Semua Peminjaman
        </a>
        <a class="nav-link" href="#" onclick="showSection('usersSection')">
            <i class="bi bi-people"></i> Manajemen User
        </a>
    `;
}

function setupUserMenu() {
    document.getElementById('sidebarMenu').innerHTML = `
        <a class="nav-link active" href="#" onclick="showSection('booksSection')">
            <i class="bi bi-book"></i> Katalog Buku
        </a>
        <a class="nav-link" href="#" onclick="showSection('myBorrowingsSection')">
            <i class="bi bi-journal-text"></i> Peminjaman Saya
        </a>
    `;
}

function showSection(sectionId) {
    document.querySelectorAll('.content-section').forEach(s => s.classList.remove('active'));
    document.getElementById(sectionId).classList.add('active');
    
    document.querySelectorAll('.nav-link').forEach(link => link.classList.remove('active'));
    event.target.classList.add('active');
    
    if (sectionId === 'booksSection') {
        loadBooks();
    } else if (sectionId === 'myBorrowingsSection') {
        loadMyBorrowings();
    } else if (sectionId === 'allBorrowingsSection') {
        loadAllBorrowings();
    } else if (sectionId === 'usersSection') {
        loadUsers();
    } else if (sectionId === 'dashboardSection') {
        loadStats();
        loadPendingBorrowings();
    }
}

// Stats Functions
function loadStats() {
    fetch(apiUrl + '?action=get_stats')
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const stats = data.data;
            document.getElementById('statsContainer').innerHTML = `
                <div class="col-md-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: #e3f2fd; color: #2196f3;">
                            <i class="bi bi-book"></i>
                        </div>
                        <h3>${stats.total_books}</h3>
                        <p class="text-muted mb-0">Total Buku</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: #f3e5f5; color: #9c27b0;">
                            <i class="bi bi-people"></i>
                        </div>
                        <h3>${stats.total_users}</h3>
                        <p class="text-muted mb-0">Total User</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: #e8f5e9; color: #4caf50;">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <h3>${stats.active_borrowings}</h3>
                        <p class="text-muted mb-0">Peminjaman Aktif</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: #fff3e0; color: #ff9800;">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                        <h3>${stats.pending_borrowings}</h3>
                        <p class="text-muted mb-0">Pending Approval</p>
                    </div>
                </div>
            `;
        }
    });
}

function loadPendingBorrowings() {
    fetch(apiUrl + '?action=get_borrowings&status=pending')
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            let html = '<table class="table"><thead><tr><th>User</th><th>Buku</th><th>Tanggal Pinjam</th><th>Jatuh Tempo</th><th>Aksi</th></tr></thead><tbody>';
            
            if (data.data.length === 0) {
                html += '<tr><td colspan="5" class="text-center">Tidak ada peminjaman pending</td></tr>';
            } else {
                data.data.forEach(b => {
                    html += `
                        <tr>
                            <td>${b.user_name}</td>
                            <td>${b.title}</td>
                            <td>${b.borrow_date}</td>
                            <td>${b.due_date}</td>
                            <td>
                                <button class="btn btn-sm btn-success" onclick="approveBorrowing(${b.id})">
                                    <i class="bi bi-check"></i> Approve
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="rejectBorrowing(${b.id})">
                                    <i class="bi bi-x"></i> Reject
                                </button>
                            </td>
                        </tr>
                    `;
                });
            }
            
            html += '</tbody></table>';
            document.getElementById('pendingBorrowingsTable').innerHTML = html;
        }
    });
}

// Books Functions
function loadBooks() {
    const search = document.getElementById('searchBooks').value;
    const category = document.getElementById('filterCategory').value;
    
    fetch(apiUrl + `?action=get_books&search=${search}&category=${category}`)
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const container = document.getElementById('booksContainer');
            
            if (data.data.length === 0) {
                container.innerHTML = '<div class="col-12"><p class="text-center">Tidak ada buku ditemukan</p></div>';
                return;
            }
            
            let html = '';
            data.data.forEach(book => {
                const available = book.available_stock > 0;
                const isAdmin = currentUser.user_type === 'admin';
                
                html += `
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="book-card">
                            <div class="text-center mb-3">
                                <img src="${book.cover_url}" alt="${book.title}" 
                                     class="img-fluid rounded" 
                                     style="height: 250px; width: 100%; object-fit: cover;"
                                     onerror="this.src='images/placeholder.jpg'">
                            </div>
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="mb-0" style="font-size: 1rem;">${book.title}</h5>
                                <span class="${available ? 'badge-available' : 'badge-unavailable'}">
                                    ${available ? 'Tersedia' : 'Habis'}
                                </span>
                            </div>
                            <p class="text-muted mb-1 small"><i class="bi bi-person"></i> ${book.author}</p>
                            <p class="text-muted mb-1 small"><i class="bi bi-building"></i> ${book.publisher || '-'}</p>
                            <p class="text-muted mb-1 small"><i class="bi bi-calendar"></i> ${book.year || '-'}</p>
                            <p class="text-muted mb-2 small"><i class="bi bi-tag"></i> ${book.category || '-'}</p>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <small><strong>Kode:</strong> ${book.book_code}</small>
                                <small><strong>Stok:</strong> ${book.available_stock}/${book.stock}</small>
                            </div>
                            <div class="mt-2">
                                ${isAdmin ? `
                                    <button class="btn btn-sm btn-warning" onclick="editBook(${book.id})">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteBook(${book.id})">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                ` : (available ? `
                                    <button class="btn btn-sm btn-primary w-100" onclick="borrowBook(${book.id})">
                                        <i class="bi bi-book"></i> Pinjam Buku
                                    </button>
                                ` : '<button class="btn btn-sm btn-secondary w-100" disabled>Tidak Tersedia</button>')}
                            </div>
                        </div>
                    </div>
                `;
            });
            
            container.innerHTML = html;
        }
    });
}

function loadCategories() {
    fetch(apiUrl + '?action=get_categories')
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const select = document.getElementById('filterCategory');
            const currentValue = select.value;
            select.innerHTML = '<option value="all">Semua Kategori</option>';
            data.data.forEach(cat => {
                select.innerHTML += `<option value="${cat}">${cat}</option>`;
            });
            select.value = currentValue;
        }
    });
}

function showAddBookModal() {
    document.getElementById('bookModalTitle').textContent = 'Tambah Buku';
    document.getElementById('bookForm').reset();
    document.getElementById('bookCode').readOnly = false;
    bookModal.show();
}

function editBook(id) {
    fetch(apiUrl + `?action=get_books`)
    .then(res => res.json())
    .then(data => {
        const book = data.data.find(b => b.id == id);
        if (book) {
            document.getElementById('bookModalTitle').textContent = 'Edit Buku';
            document.getElementById('bookId').value = book.id;
            document.getElementById('bookCode').value = book.book_code;
            document.getElementById('bookCode').readOnly = true;
            document.querySelector('[name="title"]').value = book.title;
            document.querySelector('[name="author"]').value = book.author;
            document.querySelector('[name="publisher"]').value = book.publisher;
            document.querySelector('[name="year"]').value = book.year;
            document.querySelector('[name="category"]').value = book.category;
            document.querySelector('[name="stock"]').value = book.stock;
            document.getElementById('coverUrl').value = book.cover_url || 'images/placeholder.jpg';
            bookModal.show();
        }
    });
}

function handleBookSubmit(e) {
    e.preventDefault();
    const formData = new FormData(e.target);
    const id = document.getElementById('bookId').value;
    
    // Make sure cover_url is included
    if (!formData.has('cover_url') || formData.get('cover_url') === '') {
        formData.set('cover_url', 'images/placeholder.jpg');
    }
    
    formData.append('action', id ? 'update_book' : 'add_book');
    
    fetch(apiUrl, {method: 'POST', body: formData})
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showAlert('success', data.message);
            bookModal.hide();
            loadBooks();
            loadCategories();
            if (currentUser.user_type === 'admin') {
                loadStats();
            }
        } else {
            showAlert('danger', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('danger', 'Terjadi kesalahan saat menyimpan buku');
    });
}

function deleteBook(id) {
    if (!confirm('Yakin ingin menghapus buku ini?')) return;
    
    const formData = new FormData();
    formData.append('action', 'delete_book');
    formData.append('id', id);
    
    fetch(apiUrl, {method: 'POST', body: formData})
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showAlert('success', data.message);
            loadBooks();
            if (currentUser.user_type === 'admin') {
                loadStats();
            }
        } else {
            showAlert('danger', data.message);
        }
    });
}

// Borrowing Functions
function borrowBook(bookId) {
    const formData = new FormData();
    formData.append('action', 'borrow_book');
    formData.append('book_id', bookId);
    
    fetch(apiUrl, {method: 'POST', body: formData})
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showAlert('success', data.message);
            loadBooks();
        } else {
            showAlert('danger', data.message);
        }
    });
}

function loadMyBorrowings() {
    fetch(apiUrl + `?action=get_borrowings&user_id=${currentUser.user_id}`)
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            let html = '<table class="table"><thead><tr><th>Buku</th><th>Pengarang</th><th>Tanggal Pinjam</th><th>Jatuh Tempo</th><th>Tanggal Kembali</th><th>Status</th></tr></thead><tbody>';
            
            if (data.data.length === 0) {
                html += '<tr><td colspan="6" class="text-center">Belum ada peminjaman</td></tr>';
            } else {
                data.data.forEach(b => {
                    let statusBadge = '';
                    if (b.status === 'pending') statusBadge = '<span class="badge bg-warning">Pending</span>';
                    else if (b.status === 'approved') statusBadge = '<span class="badge bg-success">Approved</span>';
                    else if (b.status === 'returned') statusBadge = '<span class="badge bg-info">Returned</span>';
                    else if (b.status === 'overdue') statusBadge = '<span class="badge bg-danger">Overdue</span>';
                    
                    html += `
                        <tr>
                            <td>${b.title}</td>
                            <td>${b.author}</td>
                            <td>${b.borrow_date}</td>
                            <td>${b.due_date}</td>
                            <td>${b.return_date || '-'}</td>
                            <td>${statusBadge}</td>
                        </tr>
                    `;
                });
            }
            
            html += '</tbody></table>';
            document.getElementById('myBorrowingsTable').innerHTML = html;
        }
    });
}

function loadAllBorrowings() {
    const status = document.getElementById('filterStatus').value;
    
    fetch(apiUrl + `?action=get_borrowings&status=${status}`)
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            let html = '<table class="table"><thead><tr><th>User</th><th>Buku</th><th>Tanggal Pinjam</th><th>Jatuh Tempo</th><th>Tanggal Kembali</th><th>Status</th><th>Approved By</th><th>Aksi</th></tr></thead><tbody>';
            
            if (data.data.length === 0) {
                html += '<tr><td colspan="8" class="text-center">Tidak ada data</td></tr>';
            } else {
                data.data.forEach(b => {
                    let statusBadge = '';
                    if (b.status === 'pending') statusBadge = '<span class="badge bg-warning">Pending</span>';
                    else if (b.status === 'approved') statusBadge = '<span class="badge bg-success">Approved</span>';
                    else if (b.status === 'returned') statusBadge = '<span class="badge bg-info">Returned</span>';
                    else if (b.status === 'overdue') statusBadge = '<span class="badge bg-danger">Overdue</span>';
                    
                    let actions = '';
                    if (b.status === 'pending') {
                        actions = `
                            <button class="btn btn-sm btn-success" onclick="approveBorrowing(${b.id})">
                                <i class="bi bi-check"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="rejectBorrowing(${b.id})">
                                <i class="bi bi-x"></i>
                            </button>
                        `;
                    } else if (b.status === 'approved') {
                        actions = `
                            <button class="btn btn-sm btn-primary" onclick="returnBook(${b.id})">
                                <i class="bi bi-arrow-return-left"></i> Kembalikan
                            </button>
                            <a class="btn btn-sm btn-secondary" href="print.php?borrow_id=${b.id}" target="_blank" title="Print">
                                <i class="bi bi-printer"></i> Print
                            </a>
                        `;
                    }
                    
                    html += `
                        <tr>
                            <td>${b.user_name}</td>
                            <td>${b.title}</td>
                            <td>${b.borrow_date}</td>
                            <td>${b.due_date}</td>
                            <td>${b.return_date || '-'}</td>
                            <td>${statusBadge}</td>
                            <td>${b.approved_by_name || '-'}</td>
                            <td>${actions}</td>
                        </tr>
                    `;
                });
            }
            
            html += '</tbody></table>';
            document.getElementById('allBorrowingsTable').innerHTML = html;
        }
    });
}

function approveBorrowing(id) {
    const formData = new FormData();
    formData.append('action', 'approve_borrowing');
    formData.append('id', id);
    
    fetch(apiUrl, {method: 'POST', body: formData})
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showAlert('success', data.message);
            loadPendingBorrowings();
            loadAllBorrowings();
            loadStats();
            loadBooks();
        } else {
            showAlert('danger', data.message);
        }
    });
}

function rejectBorrowing(id) {
    if (!confirm('Yakin ingin menolak peminjaman ini?')) return;
    
    const formData = new FormData();
    formData.append('action', 'reject_borrowing');
    formData.append('id', id);
    
    fetch(apiUrl, {method: 'POST', body: formData})
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showAlert('success', data.message);
            loadPendingBorrowings();
            loadAllBorrowings();
            loadStats();
        } else {
            showAlert('danger', data.message);
        }
    });
}

function returnBook(id) {
    const formData = new FormData();
    formData.append('action', 'return_book');
    formData.append('id', id);
    
    fetch(apiUrl, {method: 'POST', body: formData})
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showAlert('success', data.message);
            loadAllBorrowings();
            loadStats();
            loadBooks();
        } else {
            showAlert('danger', data.message);
        }
    });
}

// Users Management
function loadUsers() {
    fetch(apiUrl + '?action=get_users')
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            let html = '<table class="table"><thead><tr><th>Username</th><th>Nama Lengkap</th><th>Email</th><th>Telepon</th><th>Alamat</th><th>Terdaftar</th></tr></thead><tbody>';
            
            if (data.data.length === 0) {
                html += '<tr><td colspan="6" class="text-center">Belum ada user terdaftar</td></tr>';
            } else {
                data.data.forEach(u => {
                    html += `
                        <tr>
                            <td>${u.username}</td>
                            <td>${u.fullname}</td>
                            <td>${u.email}</td>
                            <td>${u.phone || '-'}</td>
                            <td>${u.address || '-'}</td>
                            <td>${u.created_at}</td>
                        </tr>
                    `;
                });
            }
            
            html += '</tbody></table>';
            document.getElementById('usersTable').innerHTML = html;
        }
    });
}

// Utility Functions
function showAlert(type, message) {
    const alertHtml = `
        <div class="alert alert-${type} alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3" style="z-index: 9999; min-width: 300px;" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    document.body.insertAdjacentHTML('beforeend', alertHtml);
    setTimeout(() => {
        const alert = document.querySelector('.alert');
        if (alert) alert.remove();
    }, 3000);
}

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}
</script>
</body>
</html>