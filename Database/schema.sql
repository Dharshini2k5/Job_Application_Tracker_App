CREATE DATABASE job_tracker;

USE job_tracker;

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE jobs (
    job_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    company_name VARCHAR(100),
    job_title VARCHAR(100),
    status VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

CREATE TABLE interviews (
    interview_id INT AUTO_INCREMENT PRIMARY KEY,
    job_id INT,
    round_name VARCHAR(100),
    interview_date DATE,
    mode VARCHAR(50),
    FOREIGN KEY (job_id) REFERENCES jobs(job_id)
);

CREATE TABLE notes (
    note_id INT AUTO_INCREMENT PRIMARY KEY,
    job_id INT,
    note_text TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (job_id) REFERENCES jobs(job_id)
);

SHOW TABLES;

ALTER TABLE jobs
MODIFY status ENUM(
    'Applied',
    'Interview Scheduled',
    'Interview Completed',
    'Offered',
    'Rejected'
) DEFAULT 'Applied';

ALTER TABLE jobs
ADD updated_at TIMESTAMP
DEFAULT CURRENT_TIMESTAMP
ON UPDATE CURRENT_TIMESTAMP;

ALTER TABLE interviews
ADD interview_time TIME AFTER interview_date,
ADD location VARCHAR(255),
ADD notes TEXT;

ALTER TABLE interviews
CHANGE round_name round_title VARCHAR(100);

ALTER TABLE users
MODIFY name VARCHAR(100) NOT NULL,
MODIFY email VARCHAR(100) NOT NULL,
MODIFY password VARCHAR(255) NOT NULL;

ALTER TABLE notes
DROP FOREIGN KEY notes_ibfk_1;

ALTER TABLE notes
ADD CONSTRAINT fk_notes_job
FOREIGN KEY (job_id)
REFERENCES jobs(job_id)
ON DELETE CASCADE;

CREATE INDEX idx_jobs_user ON jobs(user_id);
CREATE INDEX idx_interviews_job ON interviews(job_id);
CREATE INDEX idx_notes_job ON notes(job_id);

DESCRIBE users;
DESCRIBE jobs;
DESCRIBE interviews;
DESCRIBE notes;

-- Index for dashboard filtering
CREATE INDEX idx_jobs_user_id ON jobs(user_id);

CREATE INDEX idx_jobs_status ON jobs(status);

-- Composite index for faster status-based dashboard queries
CREATE INDEX idx_jobs_user_status ON jobs(user_id, status);

CREATE INDEX idx_interviews_job_id ON interviews(job_id);

EXPLAIN
SELECT COUNT(*) FROM jobs
WHERE user_id = 1 AND status = 'Applied';