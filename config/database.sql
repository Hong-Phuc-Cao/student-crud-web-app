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
    course_code    VARCHAR(20) NOT NULL,
    course_name    VARCHAR(100) NOT NULL
);

-- ==========================================
--  MAJOR
--  A major has many classes (1:N)
-- ==========================================
CREATE TABLE majors (
    major_id       SERIAL PRIMARY KEY,
    major_code    VARCHAR(20) NOT NULL,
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

-- INSERT INTO students (student_code, student_name, student_email, student_phone, class_id)
-- VALUES
-- ('B2301111', 'Nguyen Van A', 'a@gmail.com', '0901xxxxxx',1),
-- ('B2401111', 'Tran Thi B', 'b@gmail.com', '0902xxxxxx',2),
-- ('B2501111', 'Le Van C', 'c@gmail.com', '0903xxxxxx',3);

-- Test info:

-- select s.*, c.class_code, cr.course_name, m.major_name
-- from students s
-- join classes c on s.class_id = c.class_id
-- left join courses cr on c.course_id = cr.course_id
-- left join majors m on c.major_id = m.major_id