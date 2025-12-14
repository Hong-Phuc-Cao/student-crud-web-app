-- ==========================================
--  DROP OLD TABLES (for development only)
-- ==========================================
DROP TABLE IF EXISTS students CASCADE;
DROP TABLE IF EXISTS classes CASCADE;
DROP TABLE IF EXISTS majors CASCADE;
DROP TABLE IF EXISTS courses CASCADE;

-- ==========================================
--  COURSE
--  A course can have many classes (1:N)
-- ==========================================
CREATE TABLE courses (
    course_id      SERIAL PRIMARY KEY,
    course_code    VARCHAR(20) UNIQUE NOT NULL,
    course_name    VARCHAR(100) NOT NULL
);

-- ==========================================
--  MAJOR
--  A major has many classes (1:N)
-- ==========================================
CREATE TABLE majors (
    major_id       SERIAL PRIMARY KEY,
    major_code    VARCHAR(20) UNIQUE NOT NULL,
    major_name     VARCHAR(100) NOT NULL
);

-- ==========================================
--  CLASS
--  A class belongs to:
--     - one major (N:1)
--     - one course (N:1)
--  A class has many students (1:N)
-- ==========================================
CREATE TABLE classes (
    class_id       SERIAL PRIMARY KEY,
    class_code     VARCHAR(20) UNIQUE NOT NULL,

    course_id      INT NOT NULL,
    major_id       INT NOT NULL,

    CONSTRAINT fk_class_course
        FOREIGN KEY (course_id)
        REFERENCES courses(course_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_class_major
        FOREIGN KEY (major_id)
        REFERENCES majors(major_id)
        ON DELETE CASCADE
);

-- ==========================================
--  STUDENT
--  A student belongs to one class (N:1)
-- ==========================================
CREATE TABLE students (
    student_id     SERIAL PRIMARY KEY,
    student_code   VARCHAR(20) UNIQUE NOT NULL,
    student_name   VARCHAR(100) NOT NULL,
    student_email  VARCHAR(120) UNIQUE NOT NULL,
    student_phone   VARCHAR(20) UNIQUE NOT NULL,
    student_avatar  BYTEA NULL,
    student_role  VARCHAR(20) DEFAULT 'student',
    student_password VARCHAR(255) NULL,
    class_id       INT NOT NULL,

    CONSTRAINT fk_student_class
        FOREIGN KEY (class_id)
        REFERENCES classes(class_id)
        ON DELETE CASCADE
);

-- ==========================================
-- SAMPLE DATA
-- ==========================================

INSERT INTO majors (major_code, major_name)
VALUES
('KHMT','Khoa học máy tính'),
('HTTT','Hệ thống thông tin'),
('CNTT','Công nghệ thông tin');

INSERT INTO courses (course_code, course_name)
VALUES
('K49', 'Khóa 49'),
('K50', 'Khóa 50'),
('K51', 'Khóa 51');

INSERT INTO classes (class_code, course_id, major_id)
VALUES
('KHMT01', 1, 1),
('HTTT01', 2, 2),
('CNTT01', 3, 3);

-- First account; use this to login
INSERT INTO students (
    student_code,
    student_name,
    student_email,
    student_phone,
    student_avatar,
    student_role,
    student_password,
    class_id
) VALUES (
    'B2201111',
    'Nguyen Van A',
    'vana@example.com',
    '0912345678',
    NULL,
    'student',
    '$2a$12$uQ0c4d3afeuV3WaHbiTrwu6gMPQNqHVb4JEBFs/gLyimSIXG3fGhC',
    1
);