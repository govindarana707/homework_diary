-- ============================================
-- Homework Assignments (25 diverse assignments)
-- ============================================
INSERT INTO homework (teacher_id, class_id, subject_id, title, description, due_date, priority, status) VALUES 

-- Mathematics Homework
(1, 1, 1, 'Addition Practice', 'Practice adding single-digit numbers. Complete exercises 1-20 on page 15 of your math workbook.', '2024-12-20', 'medium', 'active'),
(1, 3, 13, 'Multiplication Tables', 'Learn multiplication tables from 2 to 5. Write each table 3 times in your notebook.', '2024-12-22', 'high', 'active'),
(1, 5, 25, 'Fraction Basics', 'Introduction to fractions. Complete the worksheet on identifying and coloring fractions.', '2024-12-21', 'medium', 'active'),
(1, 7, 39, 'Decimal Operations', 'Practice addition, subtraction, multiplication, and division of decimals. Complete problems 1-15 on page 42.', '2024-12-23', 'high', 'active'),

-- English Homework
(2, 1, 2, 'Reading Comprehension', 'Read Chapter 3 of "The Magic Tree House" and answer the comprehension questions on page 25.', '2024-12-19', 'medium', 'active'),
(2, 3, 14, 'Creative Writing', 'Write a short story (150-200 words) about your favorite animal. Use at least 5 adjectives.', '2024-12-21', 'medium', 'active'),
(2, 5, 26, 'Grammar Exercise', 'Complete the grammar worksheet on nouns, verbs, and adjectives. Focus on sentence structure.', '2024-12-20', 'low', 'active'),
(2, 7, 40, 'Essay Writing', 'Write a 300-word essay on "My Best Friend". Include introduction, body, and conclusion.', '2024-12-24', 'high', 'active'),

-- Science Homework
(3, 3, 15, 'Plant Life Cycle', 'Draw and label the life cycle of a plant. Include seed, sprout, and mature plant stages.', '2024-12-22', 'medium', 'active'),
(3, 5, 27, 'Solar System Project', 'Create a model of the solar system showing all 8 planets. Label each planet with key facts.', '2024-12-28', 'high', 'active'),
(3, 7, 41, 'Weather Observation', 'Keep a weather journal for 5 days. Record temperature, precipitation, and cloud cover.', '2024-12-25', 'medium', 'active'),

-- Social Studies Homework
(4, 1, 4, 'Family Tree', 'Create a family tree showing your immediate family members. Include names and relationships.', '2024-12-20', 'low', 'active'),
(4, 3, 16, 'Community Helpers', 'Draw and label 5 different community helpers and write one sentence about each.', '2024-12-21', 'medium', 'active'),
(4, 5, 28, 'Map Skills', 'Complete the map worksheet identifying continents and oceans. Label the compass rose.', '2024-12-23', 'medium', 'active'),

-- Computer Science Homework
(8, 5, 30, 'Introduction to Coding', 'Complete the online coding tutorial on Code.org. Finish the first 10 puzzles.', '2024-12-22', 'medium', 'active'),
(8, 7, 44, 'Internet Safety', 'Create a poster about internet safety rules. Include at least 5 important safety tips.', '2024-12-24', 'high', 'active'),

-- Art Homework
(6, 1, 5, 'Color Mixing', 'Practice mixing primary colors to create secondary colors. Paint a rainbow using mixed colors.', '2024-12-21', 'low', 'active'),
(6, 3, 17, 'Shape Art', 'Create an artwork using only geometric shapes. Use at least 5 different shapes.', '2024-12-22', 'medium', 'active'),
(6, 5, 29, 'Self Portrait', 'Draw a self portrait using pencil. Pay attention to proportions and details.', '2024-12-23', 'medium', 'active'),

-- Physical Education Homework
(7, 1, 6, 'Exercise Log', 'Keep a log of physical activities for 3 days. Record 30 minutes of activity each day.', '2024-12-20', 'low', 'active'),
(7, 3, 18, 'Jump Rope Challenge', 'Practice jump rope for 5 minutes each day. Record your progress.', '2024-12-22', 'medium', 'active'),
(7, 5, 31, 'Sports Research', 'Research and write about your favorite sport. Include rules and famous players.', '2024-12-24', 'medium', 'active'),

-- Additional Mixed Assignments
(1, 2, 7, 'Math Review', 'Complete the review worksheet covering all topics from this month.', '2024-12-19', 'high', 'active'),
(2, 4, 20, 'Spelling Practice', 'Write each spelling word 5 times and use each in a sentence.', '2024-12-20', 'medium', 'active'),
(3, 6, 34, 'Science Quiz Preparation', 'Study for Friday\'s science quiz on ecosystems and food chains.', '2024-12-20', 'high', 'active');

-- ============================================
-- Submissions (40 submissions with various statuses)
-- ============================================
INSERT INTO submissions (homework_id, student_id, submission_text, remarks, grade, status, submitted_at, reviewed_at) VALUES 

-- Submitted and reviewed assignments
(1, 30, 'I completed all 20 addition problems. My answers are: 1+1=2, 2+3=5, 4+2=6, etc.', 'Good work! All answers are correct.', 'A+', 'reviewed', '2024-12-18 10:30:00', '2024-12-18 14:20:00'),
(1, 31, 'Finished the addition practice. I found problems 15-20 challenging but I tried my best.', 'Great effort! Keep practicing the harder problems.', 'A', 'reviewed', '2024-12-18 15:45:00', '2024-12-19 09:15:00'),
(2, 38, 'I wrote all multiplication tables 2-5 three times each. I can now recite them from memory.', 'Excellent work! Very neat handwriting.', 'A+', 'reviewed', '2024-12-19 11:00:00', '2024-12-19 16:30:00'),
(5, 30, 'I read Chapter 3 and answered all questions. My favorite part was when Jack found the magic treehouse.', 'Great reading comprehension! Good detailed answers.', 'A', 'reviewed', '2024-12-17 14:20:00', '2024-12-18 10:00:00'),

-- Submitted but not reviewed
(1, 32, 'Completed all addition problems. Double-checked my answers.', NULL, NULL, 'submitted', '2024-12-18 16:00:00', NULL),
(2, 39, 'Finished multiplication tables. I need more practice with 4 times table.', NULL, NULL, 'submitted', '2024-12-19 09:30:00', NULL),
(5, 31, 'Read the chapter and answered questions. It was very interesting!', NULL, NULL, 'submitted', '2024-12-18 12:15:00', NULL),
(6, 38, 'Wrote a story about my dog Max. He is very playful and loves to fetch balls.', NULL, NULL, 'submitted', '2024-12-19 13:45:00', NULL),
(9, 46, 'Drew the plant life cycle with labels. Used colored pencils for different stages.', NULL, NULL, 'submitted', '2024-12-20 10:00:00', NULL),
(10, 46, 'Created a solar system model using foam balls. Painted each planet according to pictures.', NULL, NULL, 'submitted', '2024-12-20 14:30:00', NULL),

-- Late submissions
(1, 33, 'Sorry for the delay. I completed the addition problems today.', 'Late submission but work is complete.', 'B', 'reviewed', '2024-12-19 17:00:00', '2024-12-20 09:00:00'),
(5, 32, 'Turning in late. I was sick yesterday but finished the reading today.', 'Accepted due to illness. Good work.', 'B+', 'reviewed', '2024-12-19 18:30:00', '2024-12-20 10:30:00'),

-- Pending submissions (not submitted yet)
(1, 34, NULL, NULL, NULL, 'pending', NULL, NULL),
(1, 35, NULL, NULL, NULL, 'pending', NULL, NULL),
(1, 36, NULL, NULL, NULL, 'pending', NULL, NULL),
(1, 37, NULL, NULL, NULL, 'pending', NULL, NULL),
(2, 40, NULL, NULL, NULL, 'pending', NULL, NULL),
(2, 41, NULL, NULL, NULL, 'pending', NULL, NULL),
(2, 42, NULL, NULL, NULL, 'pending', NULL, NULL),
(2, 43, NULL, NULL, NULL, 'pending', NULL, NULL),
(5, 33, NULL, NULL, NULL, 'pending', NULL, NULL),
(5, 34, NULL, NULL, NULL, 'pending', NULL, NULL),
(5, 35, NULL, NULL, NULL, 'pending', NULL, NULL),
(5, 36, NULL, NULL, NULL, 'pending', NULL, NULL),
(5, 37, NULL, NULL, NULL, 'pending', NULL, NULL),
(6, 39, NULL, NULL, NULL, 'pending', NULL, NULL),
(6, 40, NULL, NULL, NULL, 'pending', NULL, NULL),
(6, 41, NULL, NULL, NULL, 'pending', NULL, NULL),
(6, 42, NULL, NULL, NULL, 'pending', NULL, NULL),
(6, 43, NULL, NULL, NULL, 'pending', NULL, NULL),
(6, 44, NULL, NULL, NULL, 'pending', NULL, NULL),
(6, 45, NULL, NULL, NULL, 'pending', NULL, NULL),

-- More submitted work
(7, 46, 'Completed the grammar worksheet. I learned about different parts of speech.', NULL, NULL, 'submitted', '2024-12-19 11:20:00', NULL),
(8, 54, 'Wrote essay about my best friend Sarah. We have been friends since kindergarten.', NULL, NULL, 'submitted', '2024-12-20 15:00:00', NULL),
(9, 47, 'Finished plant life cycle drawing. Added colors to make it more realistic.', NULL, NULL, 'submitted', '2024-12-20 09:15:00', NULL),
(10, 47, 'Made solar system with clay. Each planet is proportional in size.', NULL, NULL, 'submitted', '2024-12-20 16:45:00', NULL),
(11, 54, 'Weather journal completed for 5 days. Noted patterns in temperature changes.', NULL, NULL, 'submitted', '2024-12-21 10:30:00', NULL),
(12, 30, 'Drew my family tree with parents, grandparents, and siblings.', NULL, NULL, 'submitted', '2024-12-18 13:00:00', NULL),
(13, 38, 'Drew 5 community helpers: firefighter, doctor, teacher, police officer, and chef.', NULL, NULL, 'submitted', '2024-12-19 14:00:00', NULL),
(14, 46, 'Completed map worksheet. Can now identify all continents and oceans.', NULL, NULL, 'submitted', '2024-12-20 11:00:00', NULL),
(15, 46, 'Finished all 10 coding puzzles on Code.org. The last one was challenging!', NULL, NULL, 'submitted', '2024-12-21 09:00:00', NULL),
(16, 54, 'Created internet safety poster with 5 important rules about online safety.', NULL, NULL, 'submitted', '2024-12-21 14:00:00', NULL),
(17, 30, 'Painted a rainbow by mixing primary colors. Red + Yellow = Orange was my favorite!', NULL, NULL, 'submitted', '2024-12-19 10:00:00', NULL),
(18, 38, 'Created geometric art using circles, triangles, squares, and rectangles.', NULL, NULL, 'submitted', '2024-12-20 12:00:00', NULL),
(19, 46, 'Drew self portrait in pencil. Focused on getting the eye proportions correct.', NULL, NULL, 'submitted', '2024-12-21 11:30:00', NULL),
(20, 30, 'Exercise log completed for 3 days. Did running, cycling, and swimming.', NULL, NULL, 'submitted', '2024-12-18 17:00:00', NULL),
(21, 38, 'Practiced jump rope for 5 minutes each day. Can now do 50 jumps without stopping!', NULL, NULL, 'submitted', '2024-12-20 16:00:00', NULL),
(22, 46, 'Researched basketball. Wrote about rules and Michael Jordan as my favorite player.', NULL, NULL, 'submitted', '2024-12-21 13:00:00', NULL);
