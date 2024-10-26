INSERT INTO user (email, password, role, nama)
VALUES
    ('alice@example.com', '$2y$10$OUWhP4tE1QKk36hWzE8idOnvs9liIyh1sH/K2fpi2ocsWX8ye33e2', 'jobseeker', 'Alice Johnson'),
    ('bob@example.com', '$2y$10$3WOE8bDMQ2HFlP46lpi1veCRMLmQ/leX3IgxiPLf5wq67qjtlPLJC', 'jobseeker', 'Bob Smith'),
    ('charlie@example.com', '$2y$10$M45FMfYtAmFZNZD.XT3jOeZiUFHf3FUFhGEqdZqHwNoAo7OQk8jtK', 'jobseeker', 'Charlie Brown'),
    ('dave@example.com', '$2y$10$9pcws8b8QBhZhlx8rbTcCeb.rxw8Aq6vv62Ql6tTAJ47nY/TfDphy', 'jobseeker', 'Dave White'),
    ('emma@company.com', '$2y$10$XIt8rccLsGxE17r2hL0SPePFSsxfi21dE9LP43mQjA1pZs2MsZoqO', 'company', 'Emma Corp'),
    ('frank@company.com', '$2y$10$gWGvQNoVkZTQw8WbXi47Feh7IFRpqtOqrFVMh7G6Lkv.EdfJXZJAi', 'company', 'Frank Enterprises'),
    ('grace@company.com', '$2y$10$3iAxTPe6zFQ1GqyvxA4cLO4.efcX3jk6UunIZkqgdTaN6XOwc8Axm', 'company', 'Grace Tech'),
    ('harry@company.com', '$2y$10$l/eh78.TQNENVnhjxttMkO..QrDBnZgmXzto/IvP2zManeoCY1JQa', 'company', 'Harry Solutions'),
    ('irene@example.com', '$2y$10$cTeuADy7RuLzdnm043jx9OQ7WHdbIxSsWjbsE8qVfylq0LbgE6/0y', 'jobseeker', 'Irene Taylor'),
    ('jack@example.com', '$2y$10$rDK5JtdY27N9yy7fno5roeqepkdfS5nvm56RDhWTTYJj8g0VjQw0i', 'jobseeker', 'Jack Daniels');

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
    (5, 'Software Engineer', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', 'full-time', 'on-site', TRUE, '2024-01-10 09:00:00', '2024-01-10 09:00:00'),
    (5, 'Data Scientist', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', 'full-time', 'hybrid', TRUE, '2024-02-15 10:30:00', '2024-02-15 10:30:00'),
    (6, 'Product Manager', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', 'full-time', 'remote', TRUE, '2024-03-05 11:45:00', '2024-03-05 11:45:00'),
    (9, 'UX Designer', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', 'part-time', 'on-site', TRUE, '2024-01-20 08:15:00', '2024-01-20 08:15:00'),
    (7, 'DevOps Engineer', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', 'internship', 'hybrid', TRUE, '2024-04-01 14:00:00', '2024-04-01 14:00:00'),
    (7, 'Marketing Specialist', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', 'full-time', 'remote', TRUE, '2024-02-28 12:00:00', '2024-02-28 12:00:00'),
    (8, 'QA Engineer', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', 'part-time', 'on-site', TRUE, '2024-03-15 13:30:00', '2024-03-15 13:30:00'),
    (1, 'Frontend Developer', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', 'full-time', 'hybrid', TRUE, '2024-01-25 16:45:00', '2024-01-25 16:45:00'),
    (6, 'Backend Developer', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', 'internship', 'remote', TRUE, '2024-02-10 15:15:00', '2024-02-10 15:15:00'),
    (3, 'HR Manager', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', 'full-time', 'on-site', TRUE, '2024-03-20 17:00:00', '2024-03-20 17:00:00');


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
    (1, 1, 'assets/pdf/cv1.pdf', 'assets/videos/video1.mp4', 'waiting', NULL, '2024-10-01 10:00:00'),
    (2, 1, 'assets/pdf/cv2.pdf', NULL, 'waiting', NULL, '2024-10-02 11:15:00'),
    (2, 2, 'assets/pdf/cv2.pdf', NULL, 'accepted', 'Your qualifications are impressive and align well with our requirements, making you a strong candidate for the position.', '2024-10-03 09:30:00'),
    (3, 3, 'assets/pdf/cv3.pdf', 'assets/videos/video3.mp4', 'waiting', NULL, '2024-10-04 14:45:00'),
    (4, 4, 'assets/pdf/cv4.pdf', NULL, 'waiting', NULL, '2024-10-05 08:20:00'),
    (9, 5, 'assets/pdf/cv5.pdf', 'assets/videos/video5.mp4', 'waiting', NULL, '2024-10-06 16:00:00'),
    (10, 6, 'assets/pdf/cv6.pdf', NULL, 'waiting', NULL, '2024-10-07 12:30:00'),
    (1, 7, 'assets/pdf/cv7.pdf', 'assets/videos/video7.mp4', 'accepted', 'Your qualifications are impressive and align well with our requirements, making you a strong candidate for the position.', '2024-10-08 10:05:00'),
    (2, 8, 'assets/pdf/cv8.pdf', NULL, 'rejected', 'After careful consideration, we believe your experience does not fully match the specific needs of our team at this time.', '2024-10-09 15:20:00'),
    (3, 9, 'assets/pdf/cv9.pdf', 'assets/videos/video9.mp4', 'waiting', NULL, '2024-10-10 09:50:00'),
    (4, 10, 'assets/pdf/cv10.pdf', NULL, 'waiting', NULL, '2024-10-11 13:35:00');

