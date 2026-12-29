CREATE DATABASE IF NOT EXISTS carepulse_camp;
USE carepulse_camp;

CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    token_id VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(120) NOT NULL,
    age INT NOT NULL,
    gender VARCHAR(20) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    email VARCHAR(120) NOT NULL,
    blood_group VARCHAR(10) NOT NULL,
    city VARCHAR(80) NOT NULL,
    camp_slot VARCHAR(40) NOT NULL,
    screenings TEXT NOT NULL,
    other_concern VARCHAR(255) DEFAULT '',
    medical_notes TEXT,
    doc_path VARCHAR(255) DEFAULT '',
    doc_original_name VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
