-- Database: db_perpustakaan
CREATE DATABASE IF NOT EXISTS db_perpustakaan;
USE db_perpustakaan;

-- Tabel admins
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel books (dengan cover_url)
CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_code VARCHAR(20) NOT NULL UNIQUE,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(100) NOT NULL,
    publisher VARCHAR(100),
    year INT,
    category VARCHAR(50),
    stock INT DEFAULT 0,
    available_stock INT DEFAULT 0,
    cover_url VARCHAR(255) DEFAULT 'images/placeholder.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel borrowings
CREATE TABLE IF NOT EXISTS borrowings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    borrow_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE NULL,
    status ENUM('pending', 'approved', 'returned', 'overdue') DEFAULT 'pending',
    approved_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (approved_by) REFERENCES admins(id) ON DELETE SET NULL
);

-- Insert default admin (username: admin, password: admin123)
-- Hash untuk password "admin123"
INSERT INTO admins (username, password, email) VALUES 
('admin', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhLm', 'admin@perpustakaan.com');

-- Insert sample books dengan cover
INSERT INTO books (book_code, title, author, publisher, year, category, stock, available_stock, cover_url) VALUES
-- Web Novels & Light Novels (Yang lu request)
('BK-001', 'Lord of the Mysteries', 'Cuttlefish That Loves Diving', 'Qidian International', 2018, 'Dark Fantasy', 8, 8, 'images/lotm.jpg'),
('BK-002', 'Shadow Slave', 'Guiltythree', 'WebNovel', 2022, 'Dark Fantasy', 7, 7, 'images/shadow-slave.jpg'),
('BK-003', 'Omniscient Readers Viewpoint', 'Sing Shong', 'Munpia', 2018, 'Action Fantasy', 10, 10, 'images/orv.jpg'),
('BK-004', 'Reverend Insanity', 'Gu Zhen Ren', 'Qidian', 2016, 'Xianxia', 6, 6, 'images/reverend-insanity.jpg'),
('BK-005', 'That Time I Got Reincarnated as a Slime', 'Fuse', 'Micro Magazine', 2014, 'Isekai', 12, 12, 'images/tensura.jpg'),
('BK-006', 'Re:Zero - Starting Life in Another World', 'Tappei Nagatsuki', 'Media Factory', 2014, 'Isekai', 10, 10, 'images/rezero.jpg'),
('BK-007', 'Mushoku Tensei: Jobless Reincarnation', 'Rifujin na Magonote', 'Media Factory', 2014, 'Isekai', 9, 9, 'images/mushoku-tensei.jpg'),
('BK-008', 'Spice and Wolf', 'Isuna Hasekura', 'ASCII Media Works', 2006, 'Adventure Romance', 8, 8, 'images/spice-and-wolf.jpg'),
('BK-009', 'The Apothecary Diaries', 'Natsu Hyuuga', 'Hero Bunko', 2014, 'Mystery Historical', 7, 7, 'images/apothecary-diaries.jpg'),

-- Fantasy & Adventure Classics
('BK-010', 'Harry Potter and the Philosophers Stone', 'J.K. Rowling', 'Bloomsbury', 1997, 'Fantasy', 10, 10, 'images/harry-potter.jpg'),
('BK-011', 'The Hobbit', 'J.R.R. Tolkien', 'George Allen & Unwin', 1937, 'Fantasy', 6, 6, 'images/the-hobbit.jpg'),
('BK-012', 'Percy Jackson: The Lightning Thief', 'Rick Riordan', 'Disney Hyperion', 2005, 'Fantasy', 7, 7, 'images/percy-jackson.jpg'),
('BK-013', 'The Chronicles of Narnia', 'C.S. Lewis', 'Geoffrey Bles', 1950, 'Fantasy', 5, 5, 'images/narnia.jpg'),

-- Mystery & Thriller
('BK-014', 'Sherlock Holmes: A Study in Scarlet', 'Arthur Conan Doyle', 'Ward Lock & Co', 1887, 'Mystery', 6, 6, 'images/sherlock-holmes.jpg'),
('BK-015', 'Murder on the Orient Express', 'Agatha Christie', 'Collins Crime Club', 1934, 'Mystery', 5, 5, 'images/murder-orient-express.jpg'),
('BK-016', 'The Girl with the Dragon Tattoo', 'Stieg Larsson', 'Norstedts Förlag', 2005, 'Thriller', 4, 4, 'images/girl-dragon-tattoo.jpg'),
('BK-017', 'Gone Girl', 'Gillian Flynn', 'Crown Publishing', 2012, 'Thriller', 6, 6, 'images/gone-girl.jpg'),

-- Romance
('BK-018', 'Pride and Prejudice', 'Jane Austen', 'T. Egerton', 1813, 'Romance', 8, 8, 'images/pride-prejudice.jpg'),
('BK-019', 'The Notebook', 'Nicholas Sparks', 'Warner Books', 1996, 'Romance', 5, 5, 'images/the-notebook.jpg'),
('BK-020', 'Me Before You', 'Jojo Moyes', 'Penguin Books', 2012, 'Romance', 7, 7, 'images/me-before-you.jpg'),

-- Science Fiction
('BK-021', 'Dune', 'Frank Herbert', 'Chilton Books', 1965, 'Sci-Fi', 5, 5, 'images/dune.jpg'),
('BK-022', 'The Martian', 'Andy Weir', 'Crown Publishing', 2011, 'Sci-Fi', 6, 6, 'images/the-martian.jpg'),
('BK-023', 'Ready Player One', 'Ernest Cline', 'Crown Publishing', 2011, 'Sci-Fi', 8, 8, 'images/ready-player-one.jpg'),

-- Indonesian Literature
('BK-024', 'Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 'Fiksi Indonesia', 12, 12, 'images/laskar-pelangi.jpg'),
('BK-025', 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Hasta Mitra', 1980, 'Fiksi Indonesia', 10, 10, 'images/bumi-manusia.jpg'),
('BK-026', 'Perahu Kertas', 'Dee Lestari', 'Bentang Pustaka', 2009, 'Romance Indonesia', 8, 8, 'images/perahu-kertas.jpg'),
('BK-027', 'Ayat-Ayat Cinta', 'Habiburrahman El Shirazy', 'Republika', 2004, 'Romance Indonesia', 9, 9, 'images/ayat-ayat-cinta.jpg'),
('BK-028', 'Sang Pemimpi', 'Andrea Hirata', 'Bentang Pustaka', 2006, 'Fiksi Indonesia', 7, 7, 'images/sang-pemimpi.jpg');