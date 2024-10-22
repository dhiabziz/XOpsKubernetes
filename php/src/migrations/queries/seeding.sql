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
    (5, 'Software Engineer', 'Developing scalable software solutions.', 'Full-time', 'on-site', TRUE, NOW(), NOW()),
    (5, 'Data Scientist', 'Analyze large datasets to drive business decisions.', 'Full-time', 'hybrid', TRUE, NOW(), NOW()),
    (6, 'Product Manager', 'Lead product development and lifecycle.', 'Full-time', 'remote', TRUE, NOW(), NOW()),
    (9, 'UX Designer', 'Design user interfaces and experiences.', 'Full-time', 'on-site', TRUE, NOW(), NOW()),
    (7, 'DevOps Engineer', 'Automate cloud infrastructure.', 'Internship', 'hybrid', TRUE, NOW(), NOW()),
    (7, 'Marketing Specialist', 'Drive digital marketing campaigns.', 'Full-time', 'remote', TRUE, NOW(), NOW()),
    (8, 'QA Engineer', 'Test and ensure the quality of software.', 'Part-time', 'on-site', TRUE, NOW(), NOW()),
    (1, 'Frontend Developer', 'Build user-friendly web interfaces.', 'Full-time', 'hybrid', TRUE, NOW(), NOW()),
    (6, 'Backend Developer', 'Develop server-side logic and APIs.', 'Internship', 'remote', TRUE, NOW(), NOW()),
    (3, 'HR Manager', 'Manage human resources and recruitment.', 'Full-time', 'on-site', TRUE, NOW(), NOW());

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
    (1, 1, 'files/cv1.pdf', 'files/video1.mp4', 'waiting', NULL, NOW()),
    (2, 2, 'files/cv2.pdf', NULL, 'waiting', NULL, NOW()),
    (3, 3, 'files/cv3.pdf', 'files/video3.mp4', 'waiting', NULL, NOW()),
    (4, 4, 'files/cv4.pdf', NULL, 'waiting', NULL, NOW()),
    (9, 5, 'files/cv5.pdf', 'files/video5.mp4', 'waiting', NULL, NOW()),
    (10, 6, 'files/cv6.pdf', NULL, 'waiting', NULL, NOW()),
    (1, 7, 'files/cv7.pdf', 'files/video7.mp4', 'accepted', 'Great qualifications.', NOW()),
    (2, 8, 'files/cv8.pdf', NULL, 'rejected', 'Not a good fit.', NOW()),
    (3, 9, 'files/cv9.pdf', 'files/video9.mp4', 'waiting', NULL, NOW()),
    (4, 10, 'files/cv10.pdf', NULL, 'waiting', NULL, NOW());
