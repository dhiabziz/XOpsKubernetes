CREATE TABLE user (
    user_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(30) NOT NULL,
    role ENUM('jobseeker', 'company') NOT NULL DEFAULT 'jobseeker',
    nama VARCHAR(50) NOT NULL
);

CREATE TABLE companydetail (
    user_id INT(11) PRIMARY KEY,
    lokasi VARCHAR(255) DEFAULT NULL,
    about TEXT DEFAULT NULL,

    FOREIGN KEY (user_id) REFERENCES user(user_id) ON DELETE CASCADE
);

CREATE TABLE lowongan (
    lowongan_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    company_id INT(11) NOT NULL,
    posisi VARCHAR(50) NOT NULL,
    deskripsi TEXT DEFAULT NULL,
    jenis_pekerjaan ENUM('part-time', 'full-time', 'internship') NOT NULL,
    jenis_lokasi ENUM('on-site', 'hybrid', 'remote') NOT NULL,
    is_open BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (company_id) REFERENCES user(user_id) ON DELETE CASCADE
);

CREATE TABLE attachmentlowongan (
    attachment_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    lowongan_id INT(11) NOT NULL,
    file_path VARCHAR(50) NOT NULL,

    FOREIGN KEY (lowongan_id) REFERENCES lowongan(lowongan_id) ON DELETE CASCADE
);

CREATE TABLE lamaran (
    lamaran_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    lowongan_id INT(11) NOT NULL,
    cv_path VARCHAR(50) NOT NULL,
    video_path VARCHAR(50) DEFAULT NULL,
    status ENUM('accepted', 'rejected', 'waiting') NOT NULL DEFAULT 'waiting',
    status_reason TEXT DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES user(user_id) ON DELETE CASCADE,
    FOREIGN KEY (lowongan_id) REFERENCES lowongan(lowongan_id) ON DELETE CASCADE
);