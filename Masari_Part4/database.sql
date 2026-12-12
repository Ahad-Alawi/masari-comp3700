-- Masari Part IV: import this file into MySQL / phpMyAdmin first.
CREATE DATABASE IF NOT EXISTS masari CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE masari;

CREATE TABLE IF NOT EXISTS majors (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(90) NOT NULL UNIQUE,
 field VARCHAR(60) NOT NULL,
 description VARCHAR(250) NOT NULL
);
CREATE TABLE IF NOT EXISTS careers (
 id INT AUTO_INCREMENT PRIMARY KEY,
 field VARCHAR(60) NOT NULL,
 title VARCHAR(90) NOT NULL UNIQUE,
 skills VARCHAR(250) NOT NULL,
 course VARCHAR(120) NOT NULL
);
CREATE TABLE IF NOT EXISTS employment (
 id INT AUTO_INCREMENT PRIMARY KEY,
 major VARCHAR(90) NOT NULL UNIQUE,
 year2022 INT NOT NULL DEFAULT 0,
 year2023 INT NOT NULL DEFAULT 0,
 year2024 INT NOT NULL DEFAULT 0,
 CHECK (year2022 >= 0 AND year2023 >= 0 AND year2024 >= 0)
);

-- The employment figures are examples from Part II, NOT real Oman statistics.
INSERT IGNORE INTO majors(name, field, description) VALUES
('Computer Science','Technology','Programming, algorithms, databases and computer systems'),
('Statistics','Science','Collecting and analysing data'),
('Business Administration','Business','Finance, management and marketing'),
('Civil Engineering','Engineering','Planning and building roads and bridges'),
('Nursing','Health','Patient care and clinical practice'),
('Education','Education','Teaching and classroom management');
INSERT IGNORE INTO careers(field, title, skills, course) VALUES
('Technology','Software developer','Programming, problem solving','Web development'),
('Technology','Data analyst','Statistics, Excel, R or Python','Data analysis'),
('Business','Accountant','Accounting, Excel','Basic accounting'),
('Business','Marketing officer','Communication, marketing','Digital marketing'),
('Health','Nurse','Patient care, communication','First aid'),
('Health','Lab technician','Laboratory skills, accuracy','Laboratory safety');
INSERT IGNORE INTO employment(major,year2022,year2023,year2024) VALUES
('Business Administration',410,430,450),
('Computer Science',300,320,380),
('Nursing',240,260,290),
('Education',270,250,260),
('Civil Engineering',180,205,225);
