<?php
header('Content-Type: application/json');
require_once 'db.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

// ==================== AUTH FUNCTIONS ====================
if ($action === 'login_admin') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    
    $query = "SELECT * FROM admins WHERE username = '$username'";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $admin = mysqli_fetch_assoc($result);
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['user_type'] = 'admin';
            echo json_encode(['success' => true, 'message' => 'Login berhasil']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Password salah']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Username tidak ditemukan']);
    }
}

elseif ($action === 'login_user') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    
    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_username'] = $user['username'];
            $_SESSION['user_fullname'] = $user['fullname'];
            $_SESSION['user_type'] = 'user';
            echo json_encode(['success' => true, 'message' => 'Login berhasil']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Password salah']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Username tidak ditemukan']);
    }
}

elseif ($action === 'register_user') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    
    // Check if username exists
    $check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
    if (mysqli_num_rows($check) > 0) {
        echo json_encode(['success' => false, 'message' => 'Username sudah digunakan']);
        exit;
    }
    
    $query = "INSERT INTO users (username, password, fullname, email, phone, address) 
              VALUES ('$username', '$password', '$fullname', '$email', '$phone', '$address')";
    
    if (mysqli_query($conn, $query)) {
        echo json_encode(['success' => true, 'message' => 'Registrasi berhasil, silakan login']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Registrasi gagal: ' . mysqli_error($conn)]);
    }
}

elseif ($action === 'logout') {
    session_destroy();
    echo json_encode(['success' => true, 'message' => 'Logout berhasil']);
}

elseif ($action === 'check_session') {
    if (isset($_SESSION['user_type'])) {
        echo json_encode([
            'success' => true,
            'logged_in' => true,
            'user_type' => $_SESSION['user_type'],
            'user_id' => $_SESSION['user_id'] ?? $_SESSION['admin_id'] ?? null,
            'username' => $_SESSION['user_username'] ?? $_SESSION['admin_username'] ?? null,
            'fullname' => $_SESSION['user_fullname'] ?? null
        ]);
    } else {
        echo json_encode(['success' => true, 'logged_in' => false]);
    }
}

// ==================== BOOKS FUNCTIONS ====================
elseif ($action === 'get_books') {
    $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
    $category = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : '';
    
    $query = "SELECT * FROM books WHERE 1=1";
    
    if ($search) {
        $query .= " AND (title LIKE '%$search%' OR author LIKE '%$search%' OR book_code LIKE '%$search%')";
    }
    
    if ($category && $category !== 'all') {
        $query .= " AND category = '$category'";
    }
    
    $query .= " ORDER BY title ASC";
    
    $result = mysqli_query($conn, $query);
    $books = [];
    
    while ($row = mysqli_fetch_assoc($result)) {
        $books[] = $row;
    }
    
    echo json_encode(['success' => true, 'data' => $books]);
}

elseif ($action === 'add_book') {
    // Check admin auth
    if (!isset($_SESSION['admin_id'])) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    
    $book_code = mysqli_real_escape_string($conn, $_POST['book_code']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $publisher = mysqli_real_escape_string($conn, $_POST['publisher']);
    $year = intval($_POST['year']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $stock = intval($_POST['stock']);
    $cover_url = isset($_POST['cover_url']) ? mysqli_real_escape_string($conn, $_POST['cover_url']) : 'images/placeholder.jpg';
    
    $query = "INSERT INTO books (book_code, title, author, publisher, year, category, stock, available_stock, cover_url) 
              VALUES ('$book_code', '$title', '$author', '$publisher', $year, '$category', $stock, $stock, '$cover_url')";
    
    if (mysqli_query($conn, $query)) {
        echo json_encode(['success' => true, 'message' => 'Buku berhasil ditambahkan']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menambahkan buku: ' . mysqli_error($conn)]);
    }
}

elseif ($action === 'update_book') {
    // Check admin auth
    if (!isset($_SESSION['admin_id'])) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    
    $id = intval($_POST['id']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $publisher = mysqli_real_escape_string($conn, $_POST['publisher']);
    $year = intval($_POST['year']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $stock = intval($_POST['stock']);
    $cover_url = isset($_POST['cover_url']) ? mysqli_real_escape_string($conn, $_POST['cover_url']) : 'images/placeholder.jpg';
    
    // Update available_stock proportionally
    $current = mysqli_fetch_assoc(mysqli_query($conn, "SELECT stock, available_stock FROM books WHERE id = $id"));
    $diff = $stock - $current['stock'];
    $new_available = $current['available_stock'] + $diff;
    if ($new_available < 0) $new_available = 0;
    
    $query = "UPDATE books SET title='$title', author='$author', publisher='$publisher', 
              year=$year, category='$category', stock=$stock, available_stock=$new_available, cover_url='$cover_url' 
              WHERE id=$id";
    
    if (mysqli_query($conn, $query)) {
        echo json_encode(['success' => true, 'message' => 'Buku berhasil diupdate']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal mengupdate buku: ' . mysqli_error($conn)]);
    }
}

elseif ($action === 'delete_book') {
    // Check admin auth
    if (!isset($_SESSION['admin_id'])) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    
    $id = intval($_POST['id']);
    
    // Check if book has active borrowings
    $check = mysqli_query($conn, "SELECT COUNT(*) as count FROM borrowings WHERE book_id = $id AND status IN ('pending', 'approved')");
    $result = mysqli_fetch_assoc($check);
    
    if ($result['count'] > 0) {
        echo json_encode(['success' => false, 'message' => 'Tidak dapat menghapus buku yang sedang dipinjam']);
        exit;
    }
    
    $query = "DELETE FROM books WHERE id = $id";
    
    if (mysqli_query($conn, $query)) {
        echo json_encode(['success' => true, 'message' => 'Buku berhasil dihapus']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus buku: ' . mysqli_error($conn)]);
    }
}

elseif ($action === 'get_categories') {
    $query = "SELECT DISTINCT category FROM books ORDER BY category";
    $result = mysqli_query($conn, $query);
    $categories = [];
    
    while ($row = mysqli_fetch_assoc($result)) {
        $categories[] = $row['category'];
    }
    
    echo json_encode(['success' => true, 'data' => $categories]);
}

// ==================== BORROWING FUNCTIONS ====================
elseif ($action === 'borrow_book') {
    // Check user auth
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    
    $user_id = $_SESSION['user_id'];
    $book_id = intval($_POST['book_id']);
    
    // Check if book is available
    $book = mysqli_fetch_assoc(mysqli_query($conn, "SELECT available_stock FROM books WHERE id = $book_id"));
    
    if ($book['available_stock'] <= 0) {
        echo json_encode(['success' => false, 'message' => 'Buku tidak tersedia']);
        exit;
    }
    
    // Check if user has pending/approved borrowing for this book
    $check = mysqli_query($conn, "SELECT id FROM borrowings WHERE user_id = $user_id AND book_id = $book_id AND status IN ('pending', 'approved')");
    if (mysqli_num_rows($check) > 0) {
        echo json_encode(['success' => false, 'message' => 'Anda sudah meminjam buku ini']);
        exit;
    }
    
    $borrow_date = date('Y-m-d');
    $due_date = date('Y-m-d', strtotime('+7 days'));
    
    $query = "INSERT INTO borrowings (user_id, book_id, borrow_date, due_date, status) 
              VALUES ($user_id, $book_id, '$borrow_date', '$due_date', 'pending')";
    
    if (mysqli_query($conn, $query)) {
        echo json_encode(['success' => true, 'message' => 'Permintaan peminjaman berhasil, menunggu approval admin']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal meminjam buku: ' . mysqli_error($conn)]);
    }
}

elseif ($action === 'get_borrowings') {
    $status = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
    $user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : null;
    
    $query = "SELECT b.*, bk.title, bk.author, bk.book_code, u.fullname as user_name, u.username, 
              a.username as approved_by_name 
              FROM borrowings b 
              JOIN books bk ON b.book_id = bk.id 
              JOIN users u ON b.user_id = u.id 
              LEFT JOIN admins a ON b.approved_by = a.id 
              WHERE 1=1";
    
    if ($user_id) {
        $query .= " AND b.user_id = $user_id";
    }
    
    if ($status && $status !== 'all') {
        $query .= " AND b.status = '$status'";
    }
    
    $query .= " ORDER BY b.created_at DESC";
    
    $result = mysqli_query($conn, $query);
    $borrowings = [];
    
    while ($row = mysqli_fetch_assoc($result)) {
        $borrowings[] = $row;
    }
    
    echo json_encode(['success' => true, 'data' => $borrowings]);
}

elseif ($action === 'approve_borrowing') {
    // Check admin auth
    if (!isset($_SESSION['admin_id'])) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    
    $id = intval($_POST['id']);
    $admin_id = $_SESSION['admin_id'];
    
    // Get borrowing info
    $borrowing = mysqli_fetch_assoc(mysqli_query($conn, "SELECT book_id FROM borrowings WHERE id = $id"));
    
    // Update borrowing status
    $query = "UPDATE borrowings SET status = 'approved', approved_by = $admin_id WHERE id = $id";
    
    if (mysqli_query($conn, $query)) {
        // Decrease available stock
        mysqli_query($conn, "UPDATE books SET available_stock = available_stock - 1 WHERE id = " . $borrowing['book_id']);
        echo json_encode(['success' => true, 'message' => 'Peminjaman disetujui']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal approve peminjaman: ' . mysqli_error($conn)]);
    }
}

elseif ($action === 'reject_borrowing') {
    // Check admin auth
    if (!isset($_SESSION['admin_id'])) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    
    $id = intval($_POST['id']);
    
    $query = "DELETE FROM borrowings WHERE id = $id";
    
    if (mysqli_query($conn, $query)) {
        echo json_encode(['success' => true, 'message' => 'Peminjaman ditolak']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal reject peminjaman: ' . mysqli_error($conn)]);
    }
}

elseif ($action === 'return_book') {
    // Check admin auth
    if (!isset($_SESSION['admin_id'])) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    
    $id = intval($_POST['id']);
    $return_date = date('Y-m-d');
    
    // Get borrowing info
    $borrowing = mysqli_fetch_assoc(mysqli_query($conn, "SELECT book_id, due_date FROM borrowings WHERE id = $id"));
    
    // Check if overdue
    $status = (strtotime($return_date) > strtotime($borrowing['due_date'])) ? 'overdue' : 'returned';
    
    // Update borrowing
    $query = "UPDATE borrowings SET status = '$status', return_date = '$return_date' WHERE id = $id";
    
    if (mysqli_query($conn, $query)) {
        // Increase available stock
        mysqli_query($conn, "UPDATE books SET available_stock = available_stock + 1 WHERE id = " . $borrowing['book_id']);
        echo json_encode(['success' => true, 'message' => 'Buku berhasil dikembalikan']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal mengembalikan buku: ' . mysqli_error($conn)]);
    }
}

// ==================== DASHBOARD STATS ====================
elseif ($action === 'get_stats') {
    // Check admin auth
    if (!isset($_SESSION['admin_id'])) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    
    $total_books = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM books"))['count'];
    $total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users"))['count'];
    $active_borrowings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM borrowings WHERE status = 'approved'"))['count'];
    $pending_borrowings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM borrowings WHERE status = 'pending'"))['count'];
    $overdue_borrowings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM borrowings WHERE status = 'approved' AND due_date < CURDATE()"))['count'];
    
    echo json_encode([
        'success' => true,
        'data' => [
            'total_books' => $total_books,
            'total_users' => $total_users,
            'active_borrowings' => $active_borrowings,
            'pending_borrowings' => $pending_borrowings,
            'overdue_borrowings' => $overdue_borrowings
        ]
    ]);
}

// ==================== USER MANAGEMENT ====================
elseif ($action === 'get_users') {
    // Check admin auth
    if (!isset($_SESSION['admin_id'])) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    
    $query = "SELECT id, username, fullname, email, phone, address, created_at FROM users ORDER BY fullname";
    $result = mysqli_query($conn, $query);
    $users = [];
    
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
    
    echo json_encode(['success' => true, 'data' => $users]);
}

else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

mysqli_close($conn);
?>