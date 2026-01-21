-- ============================================
-- Parents (20 parents with diverse backgrounds)
-- ============================================
INSERT INTO users (name, email, password, role, status) VALUES 
('John Johnson', 'john.johnson@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent', 'active'),
('Mary Smith', 'mary.smith@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent', 'active'),
('Robert Brown', 'robert.brown@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent', 'active'),
('Jennifer Davis', 'jennifer.davis@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent', 'active'),
('William Wilson', 'william.wilson@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent', 'active'),
('Patricia Moore', 'patricia.moore@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent', 'active'),
('David Taylor', 'david.taylor@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent', 'active'),
('Linda Anderson', 'linda.anderson@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent', 'active'),
('James Thomas', 'james.thomas@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent', 'active'),
('Barbara Jackson', 'barbara.jackson@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent', 'active'),
('Richard White', 'richard.white@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent', 'active'),
('Susan Harris', 'susan.harris@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent', 'active'),
('Joseph Martin', 'joseph.martin@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent', 'active'),
('Nancy Thompson', 'nancy.thompson@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent', 'active'),
('Charles Garcia', 'charles.garcia@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent', 'active'),
('Karen Martinez', 'karen.martinez@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent', 'active'),
('Thomas Robinson', 'thomas.robinson@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent', 'active'),
('Betty Clark', 'betty.clark@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent', 'active'),
('Christopher Lewis', 'chris.lewis@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent', 'active'),
('Dorothy Lee', 'dorothy.lee@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent', 'active');

INSERT INTO parents (user_id, phone, occupation, address) VALUES 
(10, '+1-555-1001', 'Software Engineer', '123 Oak Street, Springfield'),
(11, '+1-555-1002', 'Teacher', '456 Maple Avenue, Springfield'),
(12, '+1-555-1003', 'Doctor', '789 Pine Road, Springfield'),
(13, '+1-555-1004', 'Nurse', '321 Elm Street, Springfield'),
(14, '+1-555-1005', 'Business Owner', '654 Cedar Lane, Springfield'),
(15, '+1-555-1006', 'Accountant', '987 Birch Way, Springfield'),
(16, '+1-555-1007', 'Lawyer', '147 Walnut Drive, Springfield'),
(17, '+1-555-1008', 'Marketing Manager', '258 Cherry Boulevard, Springfield'),
(18, '+1-555-1009', 'Police Officer', '369 Spruce Street, Springfield'),
(19, '+1-555-1010', 'Chef', '741 Ash Avenue, Springfield'),
(20, '+1-555-1011', 'Architect', '852 Willow Road, Springfield'),
(21, '+1-555-1012', 'Pharmacist', '963 Poplar Lane, Springfield'),
(22, '+1-555-1013', 'Electrician', '159 Sycamore Drive, Springfield'),
(23, '+1-555-1014', 'Graphic Designer', '357 Chestnut Street, Springfield'),
(24, '+1-555-1015', 'Pilot', '456 Beech Avenue, Springfield'),
(25, '+1-555-1016', 'Journalist', '753 Redwood Boulevard, Springfield'),
(26, '+1-555-1017', 'Veterinarian', '951 Fir Lane, Springfield'),
(27, '+1-555-1018', 'Real Estate Agent', '246 Spruce Way, Springfield'),
(28, '+1-555-1019', 'Professor', '135 Maple Drive, Springfield'),
(29, '+1-555-1020', 'Dentist', '864 Pine Court, Springfield');

-- ============================================
-- Students (40 students distributed across classes)
-- ============================================
INSERT INTO users (name, email, password, role, status) VALUES 
('Emma Johnson', 'emma.johnson@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Oliver Smith', 'oliver.smith@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Sophia Brown', 'sophia.brown@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Liam Davis', 'liam.davis@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Ava Wilson', 'ava.wilson@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Noah Moore', 'noah.moore@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Isabella Taylor', 'isabella.taylor@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Mason Anderson', 'mason.anderson@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Mia Thomas', 'mia.thomas@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Ethan Jackson', 'ethan.jackson@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Charlotte White', 'charlotte.white@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('William Harris', 'william.harris@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Amelia Martin', 'amelia.martin@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('James Thompson', 'james.thompson@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Harper Garcia', 'harper.garcia@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Benjamin Martinez', 'benjamin.martinez@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Evelyn Robinson', 'evelyn.robinson@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Lucas Clark', 'lucas.clark@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Abigail Lewis', 'abigail.lewis@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Henry Lee', 'henry.lee@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Emily Walker', 'emily.walker@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Alexander Hall', 'alexander.hall@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Elizabeth Allen', 'elizabeth.allen@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Michael Young', 'michael.young@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Sofia King', 'sofia.king@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Daniel Wright', 'daniel.wright@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Avery Scott', 'avery.scott@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Matthew Green', 'matthew.green@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Ella Baker', 'ella.baker@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Joseph Adams', 'joseph.adams@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Madison Nelson', 'madison.nelson@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Andrew Carter', 'andrew.carter@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Scarlett Mitchell', 'scarlett.mitchell@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Joshua Perez', 'joshua.perez@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Victoria Roberts', 'victoria.roberts@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Ryan Turner', 'ryan.turner@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Grace Phillips', 'grace.phillips@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Nathan Campbell', 'nathan.campbell@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Chloe Parker', 'chloe.parker@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('Oliver Evans', 'oliver.evans@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active');

INSERT INTO students (user_id, class_id, roll_number, parent_id, admission_date) VALUES 
-- Grade 1-A (4 students)
(30, 1, 'G1A001', 1, '2024-01-15'),
(31, 1, 'G1A002', 2, '2024-01-15'),
(32, 1, 'G1A003', 3, '2024-01-15'),
(33, 1, 'G1A004', 4, '2024-01-15'),

-- Grade 1-B (4 students)
(34, 2, 'G1B001', 5, '2024-01-15'),
(35, 2, 'G1B002', 6, '2024-01-15'),
(36, 2, 'G1B003', 7, '2024-01-15'),
(37, 2, 'G1B004', 8, '2024-01-15'),

-- Grade 2-A (4 students)
(38, 3, 'G2A001', 9, '2023-01-15'),
(39, 3, 'G2A002', 10, '2023-01-15'),
(40, 3, 'G2A003', 11, '2023-01-15'),
(41, 3, 'G2A004', 12, '2023-01-15'),

-- Grade 2-B (4 students)
(42, 4, 'G2B001', 13, '2023-01-15'),
(43, 4, 'G2B002', 14, '2023-01-15'),
(44, 4, 'G2B003', 15, '2023-01-15'),
(45, 4, 'G2B004', 16, '2023-01-15'),

-- Grade 3-A (4 students)
(46, 5, 'G3A001', 17, '2022-01-15'),
(47, 5, 'G3A002', 18, '2022-01-15'),
(48, 5, 'G3A003', 19, '2022-01-15'),
(49, 5, 'G3A004', 20, '2022-01-15'),

-- Grade 3-B (4 students)
(50, 6, 'G3B001', 1, '2022-01-15'),
(51, 6, 'G3B002', 2, '2022-01-15'),
(52, 6, 'G3B003', 3, '2022-01-15'),
(53, 6, 'G3B004', 4, '2022-01-15'),

-- Grade 4-A (4 students)
(54, 7, 'G4A001', 5, '2021-01-15'),
(55, 7, 'G4A002', 6, '2021-01-15'),
(56, 7, 'G4A003', 7, '2021-01-15'),
(57, 7, 'G4A004', 8, '2021-01-15'),

-- Grade 4-B (4 students)
(58, 8, 'G4B001', 9, '2021-01-15'),
(59, 8, 'G4B002', 10, '2021-01-15'),
(60, 8, 'G4B003', 11, '2021-01-15'),
(61, 8, 'G4B004', 12, '2021-01-15'),

-- Grade 5-A (4 students)
(62, 9, 'G5A001', 13, '2020-01-15'),
(63, 9, 'G5A002', 14, '2020-01-15'),
(64, 9, 'G5A003', 15, '2020-01-15'),
(65, 9, 'G5A004', 16, '2020-01-15'),

-- Grade 5-B (4 students)
(66, 10, 'G5B001', 17, '2020-01-15'),
(67, 10, 'G5B002', 18, '2020-01-15'),
(68, 10, 'G5B003', 19, '2020-01-15'),
(69, 10, 'G5B004', 20, '2020-01-15');
