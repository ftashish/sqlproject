-- 1. LOGIN SYSTEM TABLE (Fixes your "no such table" error)
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL,
    role TEXT NOT NULL
);

-- 2. UNIVERSITY INFO TABLE
CREATE TABLE IF NOT EXISTS university_info (
    uni_id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT,
    location TEXT,
    established_year INT,
    contact_email TEXT
);

-- 3. HOSTEL TABLE
CREATE TABLE IF NOT EXISTS hostel (
    hostel_id INTEGER PRIMARY KEY AUTOINCREMENT,
    hostel_name TEXT,
    capacity INT,
    warden_name TEXT,
    contact_number TEXT
);

-- 4. LIBRARY BOOKS TABLE
CREATE TABLE IF NOT EXISTS library_books (
    book_id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT,
    author TEXT,
    publisher TEXT,
    available_copies INT
);

-- 5. EXAM SCHEDULE TABLE
CREATE TABLE IF NOT EXISTS exam_schedule (
    exam_id INTEGER PRIMARY KEY AUTOINCREMENT,
    course_name TEXT,
    exam_date TEXT,
    exam_time TEXT,
    hall_number TEXT
);

-- 6. INSERT DATA FROM YOUR SHEET
INSERT OR IGNORE INTO university_info (name, location, established_year, contact_email) VALUES 
('Green Valley University', 'New York', 1998, 'info@gvu.edu'),
('Sunrise Technical University', 'California', 2005, 'contact@stu.edu'),
('Global Science University', 'Texas', 1985, 'admin@gsu.edu');

INSERT OR IGNORE INTO hostel (hostel_name, capacity, warden_name, contact_number) VALUES 
('Boys Hostel A', 200, 'Mr. Sharma', '9876543210'),
('Girls Hostel B', 180, 'Mrs. Mehta', '9123456780'),
('International Hostel', 120, 'Dr. Khan', '9988776655');

INSERT OR IGNORE INTO library_books (title, author, publisher, available_copies) VALUES 
('Database Management Systems', 'Raghu Ramakrishnan', 'McGraw Hill', 10),
('Python Programming', 'John Zelle', 'Franklin Beedle', 7),
('Computer Networks', 'Andrew S. Tanenbaum', 'Pearson', 5),
('Artificial Intelligence', 'Stuart Russell', 'Pearson', 4);

INSERT OR IGNORE INTO exam_schedule (course_name, exam_date, exam_time, hall_number) VALUES 
('Database Systems', '2026-05-10', '10:00 AM - 1:00 PM', 'Hall 101'),
('Operating Systems', '2026-05-12', '2:00 PM - 5:00 PM', 'Hall 202'),
('Computer Networks', '2026-05-15', '9:00 AM - 12:00 PM', 'Hall 303');