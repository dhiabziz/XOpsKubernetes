/* ntar password HARUS dienkripsi */
INSERT INTO user (email, password, role, nama)
VALUES
    ('alice@example.com', 'password1', 'jobseeker', 'Alice Johnson'),
    ('bob@example.com', 'password2', 'jobseeker', 'Bob Smith'),
    ('charlie@example.com', 'password3', 'jobseeker', 'Charlie Brown'),
    ('dave@example.com', 'password4', 'jobseeker', 'Dave White'),
    ('emma@company.com', 'password5', 'company', 'Emma Corp'),
    ('frank@company.com', 'password6', 'company', 'Frank Enterprises'),
    ('grace@company.com', 'password7', 'company', 'Grace Tech'),
    ('harry@company.com', 'password8', 'company', 'Harry Solutions'),
    ('irene@example.com', 'password9', 'jobseeker', 'Irene Taylor'),
    ('jack@example.com', 'password10', 'jobseeker', 'Jack Daniels');

INSERT INTO companydetail (user_id, lokasi, about)
VALUES
    (1, 'New York, NY', 'Headquartered in NYC with global branches.'),
    (2, 'Los Angeles, CA', 'Pioneers in e-commerce platforms.'),
    (3, 'Chicago, IL', 'Innovators in digital advertising solutions.'),
    (4, 'San Francisco, CA', 'A startup revolutionizing online retail.'),
    (5, 'New York, NY', 'A leading provider of software solutions.'),
    (6, 'Los Angeles, CA', 'Innovative enterprise in the tech industry.'),
    (7, 'Chicago, IL', 'Tech company focused on AI and machine learning.'),
    (8, 'San Francisco, CA', 'Providing cutting-edge software services.'),
    (9, 'Seattle, WA', 'Corporate solutions for modern businesses.'),
    (10, 'Austin, TX', 'Specializing in cloud-based platforms.');
    
INSERT INTO lowongan (company_id, posisi, deskripsi, jenis_pekerjaan, jenis_lokasi, is_open, created_at, updated_at)
VALUES
    (5, 'Software Engineer', '<p><strong>Job Description:</strong> Developing scalable software solutions.</p><p><strong>Requirements:</strong></p><ul><li>Bachelor''s degree in Computer Science or related field</li><li>Proficiency in languages such as Java, Python, or C#</li><li>Experience with version control systems like Git</li><li>Strong problem-solving skills</li></ul>', 'full-time', 'on-site', TRUE, '2024-01-10 09:00:00', '2024-01-10 09:00:00'),
    (5, 'Data Scientist', '<p><strong>Job Description:</strong> Analyze large datasets to drive business decisions.</p><p><strong>Requirements:</strong></p><ul><li>Master''s degree in Data Science or related field</li><li>Strong knowledge of statistical analysis</li><li>Experience with tools like R or Python</li><li>Familiarity with machine learning algorithms</li></ul>', 'full-time', 'hybrid', TRUE, '2024-02-15 10:30:00', '2024-02-15 10:30:00'),
    (6, 'Product Manager', '<p><strong>Job Description:</strong> Lead product development and lifecycle.</p><p><strong>Requirements:</strong></p><ul><li>Bachelor''s degree in Business or related field</li><li>Experience in product management</li><li>Excellent communication skills</li><li>Ability to work cross-functionally</li></ul>', 'full-time', 'remote', TRUE, '2024-03-05 11:45:00', '2024-03-05 11:45:00'),
    (9, 'UX Designer', '<p><strong>Job Description:</strong> Design user interfaces and experiences.</p><p><strong>Requirements:</strong></p><ul><li>Bachelor''s degree in Design or related field</li><li>Proficiency in design tools like Sketch or Adobe XD</li><li>Strong portfolio</li><li>Experience in user research and usability testing</li></ul>', 'part-time', 'on-site', TRUE, '2024-01-20 08:15:00', '2024-01-20 08:15:00'),
    (7, 'DevOps Engineer', '<p><strong>Job Description:</strong> Automate cloud infrastructure.</p><p><strong>Requirements:</strong></p><ul><li>Bachelor''s degree in Computer Science or related field</li><li>Experience with CI/CD tools</li><li>Proficiency in cloud services like AWS or Azure</li><li>Scripting skills in Bash or Python</li></ul>', 'internship', 'hybrid', TRUE, '2024-04-01 14:00:00', '2024-04-01 14:00:00'),
    (7, 'Marketing Specialist', '<p><strong>Job Description:</strong> Drive digital marketing campaigns.</p><p><strong>Requirements:</strong></p><ul><li>Bachelor’s degree in Marketing or related field</li><li>Experience with SEO/SEM strategies</li><li>Strong analytical skills</li><li>Proficiency in marketing tools like Google Analytics</li></ul>', 'full-time', 'remote', TRUE, '2024-02-28 12:00:00', '2024-02-28 12:00:00'),
    (8, 'QA Engineer', '<p><strong>Job Description:</strong> Test and ensure the quality of software.</p><p><strong>Requirements:</strong></p><ul><li>Bachelor''s degree in Computer Science or related field</li><li>Experience with automated testing tools</li><li>Strong attention to detail</li><li>Excellent problem-solving skills</li></ul>', 'part-time', 'on-site', TRUE, '2024-03-15 13:30:00', '2024-03-15 13:30:00'),
    (1, 'Frontend Developer', '<p><strong>Job Description:</strong> Build user-friendly web interfaces.</p><p><strong>Requirements:</strong></p><ul><li>Bachelor''s degree in Computer Science or related field</li><li>Proficiency in HTML, CSS, JavaScript, and frameworks like React or Angular</li><li>Strong UI/UX sensibility</li></ul>', 'full-time', 'hybrid', TRUE, '2024-01-25 16:45:00', '2024-01-25 16:45:00'),
    (6, 'Backend Developer', '<p><strong>Job Description:</strong> Develop server-side logic and APIs.</p><p><strong>Requirements:</strong></p><ul><li>Bachelor''s degree in Computer Science or related field</li><li>Experience with server-side languages like Node.js or Ruby on Rails</li><li>Knowledge of database management</li><li>Strong analytical skills</li></ul>', 'internship', 'remote', TRUE, '2024-02-10 15:15:00', '2024-02-10 15:15:00'),
    (3, 'HR Manager', '<p><strong>Job Description:</strong> Manage human resources and recruitment.</p><p><strong>Requirements:</strong></p><ul><li>Bachelor''s degree in Human Resources or related field</li><li>Experience in HR management</li><li>Strong interpersonal skills</li><li>Knowledge of employment laws and regulations</li></ul>', 'full-time', 'on-site', TRUE, '2024-03-20 17:00:00', '2024-03-20 17:00:00');


INSERT INTO attachmentlowongan (lowongan_id, file_path)
VALUES
    (1, 'files/job1_attachment1.pdf'),
    (1, 'files/job1_attachment2.pdf'),
    (2, 'files/job2_attachment1.pdf'),
    (3, 'files/job3_attachment1.pdf'),
    (4, 'files/job4_attachment1.pdf'),
    (5, 'files/job5_attachment1.pdf'),
    (6, 'files/job6_attachment1.pdf'),
    (7, 'files/job7_attachment1.pdf'),
    (8, 'files/job8_attachment1.pdf'),
    (9, 'files/job9_attachment1.pdf');

INSERT INTO lamaran (user_id, lowongan_id, cv_path, video_path, status, status_reason, created_at)
VALUES
    (1, 1, 'files/cv1.pdf', 'files/video1.mp4', 'waiting', NULL, '2024-10-01 10:00:00'),
    (2, 1, 'files/cv2.pdf', NULL, 'waiting', NULL, '2024-10-02 11:15:00'),
    (2, 2, 'files/cv2.pdf', NULL, 'accepted', 'Your qualifications are impressive and align well with our requirements, making you a strong candidate for the position.', '2024-10-03 09:30:00'),
    (3, 3, 'files/cv3.pdf', 'files/video3.mp4', 'waiting', NULL, '2024-10-04 14:45:00'),
    (4, 4, 'files/cv4.pdf', NULL, 'waiting', NULL, '2024-10-05 08:20:00'),
    (9, 5, 'files/cv5.pdf', 'files/video5.mp4', 'waiting', NULL, '2024-10-06 16:00:00'),
    (10, 6, 'files/cv6.pdf', NULL, 'waiting', NULL, '2024-10-07 12:30:00'),
    (1, 7, 'files/cv7.pdf', 'files/video7.mp4', 'accepted', 'Your qualifications are impressive and align well with our requirements, making you a strong candidate for the position.', '2024-10-08 10:05:00'),
    (2, 8, 'files/cv8.pdf', NULL, 'rejected', 'After careful consideration, we believe your experience does not fully match the specific needs of our team at this time.', '2024-10-09 15:20:00'),
    (3, 9, 'files/cv9.pdf', 'files/video9.mp4', 'waiting', NULL, '2024-10-10 09:50:00'),
    (4, 10, 'files/cv10.pdf', NULL, 'waiting', NULL, '2024-10-11 13:35:00');

