<?php

class DatabaseInitializer
{
    private $pdo;
    public function __construct()
    {
        $this->pdo = new PDO(
            'mysql:host=localhost;port=3307;charset=utf8mb4',
            'root',
            '',
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
    }

    public function setup(): void
    {
        $pdo = $this->pdo;

        $sql = "CREATE DATABASE IF NOT EXISTS university_db";
        $pdo->exec($sql);

        $pdo->exec("USE university_db");

        $sql = "CREATE TABLE IF NOT EXISTS user_roles (
            role_id INT NOT NULL AUTO_INCREMENT,
            role_name VARCHAR(30) NOT NULL,
            PRIMARY KEY (role_id),
            UNIQUE (role_name)
        )";
        $pdo->exec($sql);

        $sql = "CREATE TABLE IF NOT EXISTS Users (
            User_ID INT NOT NULL AUTO_INCREMENT,
            Username VARCHAR(30) NOT NULL,
            Password_hash VARCHAR(255) NOT NULL,
            email VARCHAR(30) NOT NULL,
            role_id INT NOT NULL,
            PRIMARY KEY (User_ID),
            UNIQUE (Username),
            UNIQUE (email),
            FOREIGN KEY (role_id) REFERENCES user_roles(role_id)
        )";
        $pdo->exec($sql);

        $sql = "CREATE TABLE IF NOT EXISTS academic_titles (
            academic_title_id INT NOT NULL AUTO_INCREMENT,
            academic_title_name VARCHAR(30) NOT NULL,
            PRIMARY KEY (academic_title_id),
            UNIQUE (academic_title_name)
        )";
        $pdo->exec($sql);

        $sql = "CREATE TABLE IF NOT EXISTS departments (
            department_ID INT NOT NULL AUTO_INCREMENT,
            department_name VARCHAR(100) NOT NULL,
            PRIMARY KEY (department_ID),
            UNIQUE (department_name)
        )";
        $pdo->exec($sql);

        $sql = "CREATE TABLE IF NOT EXISTS specialties (
            specialty_ID INT NOT NULL AUTO_INCREMENT,
            department_id INT NOT NULL,
            specialty_name VARCHAR(100) NOT NULL,
            PRIMARY KEY (specialty_ID),
            FOREIGN KEY (department_id) REFERENCES departments(department_ID)
        )";
        $pdo->exec($sql);

        $sql = "CREATE TABLE IF NOT EXISTS semesters (
            semester_id INT NOT NULL AUTO_INCREMENT,
            semester_name VARCHAR(30) NOT NULL,
            PRIMARY KEY (semester_id),
            UNIQUE (semester_name)
        )";
        $pdo->exec($sql);

        $sql = "CREATE TABLE IF NOT EXISTS subjects (
            subject_id INT NOT NULL AUTO_INCREMENT,
            department_id INT NOT NULL,
            subject_name VARCHAR(30) NOT NULL,
            credits INT NOT NULL CHECK (credits > 0),
            PRIMARY KEY (subject_id),
            FOREIGN KEY (department_id) REFERENCES departments(department_ID)
        )";
        $pdo->exec($sql);

        $sql = "CREATE TABLE IF NOT EXISTS enrollment_status (
            enrollment_status_id INT NOT NULL AUTO_INCREMENT,
            enrollment_status_name VARCHAR(30) NOT NULL,
            PRIMARY KEY (enrollment_status_id),
            UNIQUE (enrollment_status_name)
        )";
        $pdo->exec($sql);

        $sql = "CREATE TABLE IF NOT EXISTS action_grade_history (
            action_id INT NOT NULL AUTO_INCREMENT,
            action_name VARCHAR(50) NOT NULL,
            PRIMARY KEY (action_id),
            UNIQUE (action_name)
        )";
        $pdo->exec($sql);

        $sql = "CREATE TABLE IF NOT EXISTS scholarship_application_status (
            application_status_id INT NOT NULL AUTO_INCREMENT,
            status_name VARCHAR(50) NOT NULL,
            PRIMARY KEY (application_status_id),
            UNIQUE (status_name)
        )";
        $pdo->exec($sql);

        $sql = "CREATE TABLE IF NOT EXISTS teachers (
            teacher_id INT NOT NULL AUTO_INCREMENT,
            user_id INT NOT NULL,
            department_id INT NOT NULL,
            teacher_name VARCHAR(30) NOT NULL,
            phone_number VARCHAR(30),
            hire_date DATE,
            academic_title_id INT NOT NULL,
            UCN VARCHAR(30),
            PRIMARY KEY (teacher_id),
            UNIQUE (user_id),
            UNIQUE (UCN),
            FOREIGN KEY (user_id) REFERENCES Users(User_ID),
            FOREIGN KEY (department_id) REFERENCES departments(department_ID),
            FOREIGN KEY (academic_title_id) REFERENCES academic_titles(academic_title_id)
        )";
        $pdo->exec($sql);

        $sql = "CREATE TABLE IF NOT EXISTS Students (
            Student_ID INT NOT NULL AUTO_INCREMENT,
            User_id INT NOT NULL,
            Specialty_ID INT NOT NULL,
            faculty_number VARCHAR(30) NOT NULL,
            student_name VARCHAR(30) NOT NULL,
            phone_number VARCHAR(30),
            UCN VARCHAR(30),
            PRIMARY KEY (Student_ID),
            UNIQUE (User_id),
            UNIQUE (faculty_number),
            UNIQUE (UCN),
            FOREIGN KEY (User_id) REFERENCES Users(User_ID),
            FOREIGN KEY (Specialty_ID) REFERENCES specialties(specialty_ID)
        )";
        $pdo->exec($sql);

        $sql = "CREATE TABLE IF NOT EXISTS open_courses (
            open_course_id INT NOT NULL AUTO_INCREMENT,
            subject_id INT NOT NULL,
            semester_id INT NOT NULL,
            PRIMARY KEY (open_course_id),
            UNIQUE (subject_id, semester_id),
            FOREIGN KEY (subject_id) REFERENCES subjects(subject_id),
            FOREIGN KEY (semester_id) REFERENCES semesters(semester_id)
        )";
        $pdo->exec($sql);

        $sql = "CREATE TABLE IF NOT EXISTS teacher_assignments (
            teacher_assignment_id INT NOT NULL AUTO_INCREMENT,
            open_course_id INT NOT NULL,
            teacher_id INT NOT NULL,
            PRIMARY KEY (teacher_assignment_id),
            UNIQUE (open_course_id, teacher_id),
            FOREIGN KEY (open_course_id) REFERENCES open_courses(open_course_id),
            FOREIGN KEY (teacher_id) REFERENCES teachers(teacher_id)
        )";
        $pdo->exec($sql);

        $sql = "CREATE TABLE IF NOT EXISTS semester_enrollments (
            semester_enrollment_ID INT NOT NULL AUTO_INCREMENT,
            student_id INT NOT NULL,
            semester_id INT NOT NULL,
            course INT NOT NULL CHECK (course >= 1 AND course <= 6),
            enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
            enrollment_status_id INT NOT NULL,
            PRIMARY KEY (semester_enrollment_ID),
            UNIQUE (student_id, semester_id),
            FOREIGN KEY (student_id) REFERENCES Students(Student_ID),
            FOREIGN KEY (semester_id) REFERENCES semesters(semester_id),
            FOREIGN KEY (enrollment_status_id) REFERENCES enrollment_status(enrollment_status_id)
        )";
        $pdo->exec($sql);

        $sql = "CREATE TABLE IF NOT EXISTS enrollment_subjects (
            enrollment_subject_id INT NOT NULL AUTO_INCREMENT,
            semester_enrollment_id INT NOT NULL,
            open_course_id INT NOT NULL,
            PRIMARY KEY (enrollment_subject_id),
            UNIQUE (semester_enrollment_id, open_course_id),
            FOREIGN KEY (semester_enrollment_id) REFERENCES semester_enrollments(semester_enrollment_ID),
            FOREIGN KEY (open_course_id) REFERENCES open_courses(open_course_id)
        )";
        $pdo->exec($sql);

        $sql = "CREATE TABLE IF NOT EXISTS grades (
            grade_id INT NOT NULL AUTO_INCREMENT,
            enrollment_subject_id INT NOT NULL,
            grade DECIMAL(3, 2) NOT NULL CHECK (grade >= 2.00 AND grade <= 6.00),
            graded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
            graded_by_teacher_id INT NOT NULL,
            PRIMARY KEY (grade_id),
            UNIQUE (enrollment_subject_id),
            FOREIGN KEY (enrollment_subject_id) REFERENCES enrollment_subjects(enrollment_subject_id),
            FOREIGN KEY (graded_by_teacher_id) REFERENCES teachers(teacher_id)
        )";
        $pdo->exec($sql);

        $sql = "CREATE TABLE IF NOT EXISTS grade_history (
            grade_history_id INT NOT NULL AUTO_INCREMENT,
            enrollment_subject_id INT NOT NULL,
            old_grade DECIMAL(3, 2) CHECK (old_grade IS NULL OR (old_grade >= 2.00 AND old_grade <= 6.00)),
            new_grade DECIMAL(3, 2) NOT NULL CHECK (new_grade >= 2.00 AND new_grade <= 6.00),
            action_id INT NOT NULL,
            changed_by_user_id INT NOT NULL,
            changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
            reason VARCHAR(30),
            PRIMARY KEY (grade_history_id),
            FOREIGN KEY (enrollment_subject_id) REFERENCES enrollment_subjects(enrollment_subject_id),
            FOREIGN KEY (action_id) REFERENCES action_grade_history(action_id),
            FOREIGN KEY (changed_by_user_id) REFERENCES Users(User_ID)
        )";
        $pdo->exec($sql);

        $sql = "CREATE TABLE IF NOT EXISTS enrollment_history (
            enrollment_history_id INT NOT NULL AUTO_INCREMENT,
            semester_enrollment_id INT NOT NULL,
            old_status_id INT NOT NULL,
            new_status_id INT NOT NULL,
            changed_by_user_id INT NOT NULL,
            changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
            reason VARCHAR(255),
            PRIMARY KEY (enrollment_history_id),
            FOREIGN KEY (semester_enrollment_id) REFERENCES semester_enrollments(semester_enrollment_ID),
            FOREIGN KEY (old_status_id) REFERENCES enrollment_status(enrollment_status_id),
            FOREIGN KEY (new_status_id) REFERENCES enrollment_status(enrollment_status_id),
            FOREIGN KEY (changed_by_user_id) REFERENCES Users(User_ID)
        )";
        $pdo->exec($sql);

        $sql = "CREATE TABLE IF NOT EXISTS scholarship_applications (
            application_id INT NOT NULL AUTO_INCREMENT,
            semester_enrollment_id INT NOT NULL,
            gpa DECIMAL(3, 2) NOT NULL CHECK (gpa >= 2.00 AND gpa <= 6.00),
            application_status_id INT NOT NULL,
            reviewer_user_id INT NULL,
            reviewer_comment VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
            reviewed_at TIMESTAMP NULL,
            PRIMARY KEY (application_id),
            UNIQUE (semester_enrollment_id),
            FOREIGN KEY (semester_enrollment_id) REFERENCES semester_enrollments(semester_enrollment_ID),
            FOREIGN KEY (application_status_id) REFERENCES scholarship_application_status(application_status_id),
            FOREIGN KEY (reviewer_user_id) REFERENCES Users(User_ID)
        )";
        $pdo->exec($sql);


        $pdo->exec('DROP PROCEDURE IF EXISTS sp_save_grade');
        $pdo->exec("CREATE PROCEDURE sp_save_grade(
            IN p_enrollment_subject_id INT,
            IN p_teacher_id INT,
            IN p_changed_by_user_id INT,
            IN p_grade DECIMAL(3,2),
            IN p_reason VARCHAR(255)
        )
        BEGIN
            DECLARE v_grade_id INT DEFAULT NULL;
            DECLARE v_old_grade DECIMAL(3,2) DEFAULT NULL;
            DECLARE v_action_id INT DEFAULT NULL;
            DECLARE EXIT HANDLER FOR SQLEXCEPTION
            BEGIN
                ROLLBACK;
                RESIGNAL;
            END;
            IF p_grade < 2.00 OR p_grade > 6.00 THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Оценката трябва да бъде между 2.00 и 6.00.';
            END IF;
            IF CHAR_LENGTH(TRIM(p_reason)) < 3 OR CHAR_LENGTH(TRIM(p_reason)) > 30 THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Причината трябва да е между 3 и 30 символа.';
            END IF;
            START TRANSACTION;
            SELECT grade_id, grade INTO v_grade_id, v_old_grade
            FROM grades
            WHERE enrollment_subject_id = p_enrollment_subject_id
            LIMIT 1;
            IF v_grade_id IS NULL THEN
                INSERT INTO grades (enrollment_subject_id, grade, graded_by_teacher_id)
                VALUES (p_enrollment_subject_id, p_grade, p_teacher_id);
                SELECT action_id INTO v_action_id FROM action_grade_history
                WHERE action_name = 'Създадена оценка' LIMIT 1;
            ELSE
                UPDATE grades
                SET grade = p_grade, graded_by_teacher_id = p_teacher_id, graded_at = CURRENT_TIMESTAMP
                WHERE grade_id = v_grade_id;
                SELECT action_id INTO v_action_id FROM action_grade_history
                WHERE action_name = 'Актуализирана оценка' LIMIT 1;
            END IF;
            IF v_action_id IS NULL THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Липсва действие в action_grade_history.';
            END IF;
            INSERT INTO grade_history (enrollment_subject_id, old_grade, new_grade, action_id, changed_by_user_id, reason)
            VALUES (p_enrollment_subject_id, v_old_grade, p_grade, v_action_id, p_changed_by_user_id, TRIM(p_reason));
            COMMIT;
        END");

        $pdo->exec('DROP PROCEDURE IF EXISTS sp_annul_grade');
        $pdo->exec("CREATE PROCEDURE sp_annul_grade(
            IN p_grade_id INT,
            IN p_changed_by_user_id INT,
            IN p_reason VARCHAR(255)
        )
        BEGIN
            DECLARE v_enrollment_subject_id INT DEFAULT NULL;
            DECLARE v_old_grade DECIMAL(3,2) DEFAULT NULL;
            DECLARE v_action_id INT DEFAULT NULL;
            DECLARE EXIT HANDLER FOR SQLEXCEPTION
            BEGIN
                ROLLBACK;
                RESIGNAL;
            END;
            IF CHAR_LENGTH(TRIM(p_reason)) < 3 OR CHAR_LENGTH(TRIM(p_reason)) > 30 THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Причината трябва да е между 3 и 30 символа.';
            END IF;
            START TRANSACTION;
            SELECT enrollment_subject_id, grade INTO v_enrollment_subject_id, v_old_grade
            FROM grades WHERE grade_id = p_grade_id FOR UPDATE;
            IF v_enrollment_subject_id IS NULL THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Оценката не съществува или вече е анулирана.';
            END IF;
            SELECT action_id INTO v_action_id FROM action_grade_history
            WHERE action_name = 'Анулирана оценка' LIMIT 1;
            IF v_action_id IS NULL THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Липсва действие в action_grade_history.';
            END IF;
            DELETE FROM grades WHERE grade_id = p_grade_id;
            INSERT INTO grade_history (enrollment_subject_id, old_grade, new_grade, action_id, changed_by_user_id, reason)
            VALUES (v_enrollment_subject_id, v_old_grade, v_old_grade, v_action_id, p_changed_by_user_id, TRIM(p_reason));
            COMMIT;
        END");

        $pdo->exec('DROP PROCEDURE IF EXISTS sp_report_avg_by_specialty');
        $pdo->exec("CREATE PROCEDURE sp_report_avg_by_specialty(IN p_semester_id INT)
        BEGIN
            SELECT
                sp.specialty_name AS 'Специалност',
                COUNT(DISTINCT st.Student_ID) AS 'Брой студенти',
                COUNT(g.grade) AS 'Брой оценки',
                ROUND(AVG(g.grade), 2) AS 'Среден успех',
                MIN(g.grade) AS 'Мин. оценка',
                MAX(g.grade) AS 'Макс. оценка'
            FROM specialties sp
            JOIN Students st ON st.Specialty_ID = sp.specialty_ID
            JOIN semester_enrollments se ON se.student_id = st.Student_ID AND se.semester_id = p_semester_id
            JOIN enrollment_subjects es ON es.semester_enrollment_id = se.semester_enrollment_ID
            JOIN grades g ON g.enrollment_subject_id = es.enrollment_subject_id
            GROUP BY sp.specialty_ID, sp.specialty_name
            ORDER BY AVG(g.grade) DESC;
        END");
        
        $stmt = $pdo->query("SELECT COUNT(*) FROM departments");
        $count = $stmt->fetch(PDO::FETCH_NUM)[0];

        if ($count == 0) {
            try {
                $pdo->beginTransaction();

                $stmt = $pdo->prepare("INSERT INTO user_roles (role_id, role_name) VALUES (:role_id, :role_name)");
                $stmt->execute(['role_id' => 1, 'role_name' => 'admin']);
                $stmt->execute(['role_id' => 2, 'role_name' => 'teacher']);
                $stmt->execute(['role_id' => 3, 'role_name' => 'student']);

                $defaultPassword = password_hash('password123', PASSWORD_DEFAULT);

                $stmt = $pdo->prepare("INSERT INTO Users (User_ID, Username, Password_hash, email, role_id) VALUES (:id, :username, :password, :email, :role_id)");
                $stmt->execute(['id' => 1, 'username' => 'admin',   'password' => $defaultPassword, 'email' => 'admin@tu-varna.bg',   'role_id' => 1]);
                $stmt->execute(['id' => 2, 'username' => 'ppetrov', 'password' => $defaultPassword, 'email' => 'petrov@tu-varna.bg',  'role_id' => 2]);
                $stmt->execute(['id' => 3, 'username' => 'mivanova','password' => $defaultPassword, 'email' => 'ivanova@tu-varna.bg', 'role_id' => 2]);
                $stmt->execute(['id' => 4, 'username' => 's2101',   'password' => $defaultPassword, 'email' => 's2101@tu-varna.bg',   'role_id' => 3]);
                $stmt->execute(['id' => 5, 'username' => 's2102',   'password' => $defaultPassword, 'email' => 's2102@tu-varna.bg',   'role_id' => 3]);
                $stmt->execute(['id' => 6,  'username' => 'dstoyanov', 'password' => $defaultPassword, 'email' => 'd.stoyanov@tu-varna.bg', 'role_id' => 2]);
                $stmt->execute(['id' => 7,  'username' => 'rkoleva',   'password' => $defaultPassword, 'email' => 'r.koleva@tu-varna.bg',   'role_id' => 2]);
                $stmt->execute(['id' => 8,  'username' => 's2103', 'password' => $defaultPassword, 'email' => 's2103@tu-varna.bg', 'role_id' => 3]);
                $stmt->execute(['id' => 9,  'username' => 's2104', 'password' => $defaultPassword, 'email' => 's2104@tu-varna.bg', 'role_id' => 3]);
                $stmt->execute(['id' => 10, 'username' => 's2105', 'password' => $defaultPassword, 'email' => 's2105@tu-varna.bg', 'role_id' => 3]);
                $stmt->execute(['id' => 11, 'username' => 's2106', 'password' => $defaultPassword, 'email' => 's2106@tu-varna.bg', 'role_id' => 3]);
                $stmt->execute(['id' => 12, 'username' => 's2107', 'password' => $defaultPassword, 'email' => 's2107@tu-varna.bg', 'role_id' => 3]);
                $stmt->execute(['id' => 13, 'username' => 's2108', 'password' => $defaultPassword, 'email' => 's2108@tu-varna.bg', 'role_id' => 3]);
                $stmt->execute(['id' => 14, 'username' => 's2109', 'password' => $defaultPassword, 'email' => 's2109@tu-varna.bg', 'role_id' => 3]);
                $stmt->execute(['id' => 15, 'username' => 's2110', 'password' => $defaultPassword, 'email' => 's2110@tu-varna.bg', 'role_id' => 3]);

                $stmt = $pdo->prepare("INSERT INTO academic_titles (academic_title_id, academic_title_name) VALUES (:id, :name)");
                $stmt->execute(['id' => 1, 'name' => 'доц.']);
                $stmt->execute(['id' => 2, 'name' => 'д-р']);
                $stmt->execute(['id' => 3, 'name' => 'проф.']);
                $stmt->execute(['id' => 4, 'name' => 'ас.']);

                $stmt = $pdo->prepare("INSERT INTO departments (department_ID, department_name) VALUES (:id, :name)");
                $stmt->execute(['id' => 1, 'name' => 'Компютърни науки и технологии']);
                $stmt->execute(['id' => 2, 'name' => 'Комуникационна техника и технологии']);
                $stmt->execute(['id' => 3, 'name' => 'Електронна техника и микроелектроника']);

                $stmt = $pdo->prepare("INSERT INTO specialties (specialty_ID, department_id, specialty_name) VALUES (:id, :department_id, :name)");
                $stmt->execute(['id' => 1, 'department_id' => 1, 'name' => 'Компютърни системи и технологии']);
                $stmt->execute(['id' => 2, 'department_id' => 1, 'name' => 'Изкуствен интелект']);
                $stmt->execute(['id' => 3, 'department_id' => 2, 'name' => 'Информационни и комуникационни технологии']);
                $stmt->execute(['id' => 4, 'department_id' => 2, 'name' => 'Телекомуникации']);
                $stmt->execute(['id' => 5, 'department_id' => 3, 'name' => 'Биомедицинска Електроника']);
                $stmt->execute(['id' => 6, 'department_id' => 3, 'name' => 'Електроника']);

                $stmt = $pdo->prepare("INSERT INTO teachers (teacher_id, user_id, department_id, teacher_name, phone_number, hire_date, academic_title_id, UCN) VALUES (:id, :user_id, :dept_id, :name, :phone, :hire_date, :title_id, :ucn)");
                $stmt->execute(['id' => 1, 'user_id' => 2, 'dept_id' => 1, 'name' => 'Петър Петров',  'phone' => '0888111222', 'hire_date' => '2018-09-01', 'title_id' => 1, 'ucn' => '8001011111']);
                $stmt->execute(['id' => 2, 'user_id' => 3, 'dept_id' => 2, 'name' => 'Мария Иванова', 'phone' => '0888333444', 'hire_date' => '2020-02-15', 'title_id' => 2, 'ucn' => '8502022222']);
                $stmt->execute(['id' => 3, 'user_id' => 6, 'dept_id' => 3, 'name' => 'Димитър Стоянов', 'phone' => '0888999000', 'hire_date' => '2015-10-01', 'title_id' => 3, 'ucn' => '7503033333']);
                $stmt->execute(['id' => 4, 'user_id' => 7, 'dept_id' => 1, 'name' => 'Росица Колева',   'phone' => '0888222333', 'hire_date' => '2021-03-01', 'title_id' => 4, 'ucn' => '9004044444']);

                $stmt = $pdo->prepare("INSERT INTO Students (Student_ID, User_id, Specialty_ID, faculty_number, student_name, phone_number, UCN) VALUES (:id, :user_id, :specialty_id, :faculty_num, :name, :phone, :ucn)");
                $stmt->execute(['id' => 1, 'user_id' => 4, 'specialty_id' => 1, 'faculty_num' => '21621501', 'name' => 'Иван Георгиев',   'phone' => '0888555666', 'ucn' => '0341013333']);
                $stmt->execute(['id' => 2, 'user_id' => 5, 'specialty_id' => 1, 'faculty_num' => '21621502', 'name' => 'Елена Димитрова', 'phone' => '0888777888', 'ucn' => '0342024444']);
                $stmt->execute(['id' => 3,  'user_id' => 8,  'specialty_id' => 1, 'faculty_num' => '21621503', 'name' => 'Георги Илиев',       'phone' => '0888100200', 'ucn' => '0343035555']);
                $stmt->execute(['id' => 4,  'user_id' => 9,  'specialty_id' => 2, 'faculty_num' => '21621504', 'name' => 'Мария Николова',     'phone' => '0888100201', 'ucn' => '0344046666']);
                $stmt->execute(['id' => 5,  'user_id' => 10, 'specialty_id' => 2, 'faculty_num' => '21621505', 'name' => 'Николай Атанасов',   'phone' => '0888100202', 'ucn' => '0345057777']);
                $stmt->execute(['id' => 6,  'user_id' => 11, 'specialty_id' => 3, 'faculty_num' => '21621506', 'name' => 'Анна Петкова',       'phone' => '0888100203', 'ucn' => '0346068888']);
                $stmt->execute(['id' => 7,  'user_id' => 12, 'specialty_id' => 3, 'faculty_num' => '21621507', 'name' => 'Виктор Симеонов',    'phone' => '0888100204', 'ucn' => '0347079999']);
                $stmt->execute(['id' => 8,  'user_id' => 13, 'specialty_id' => 1, 'faculty_num' => '21621508', 'name' => 'Десислава Иванова',  'phone' => '0888100205', 'ucn' => '0348081111']);
                $stmt->execute(['id' => 9,  'user_id' => 14, 'specialty_id' => 2, 'faculty_num' => '21621509', 'name' => 'Кристиян Маринов',   'phone' => '0888100206', 'ucn' => '0349092222']);
                $stmt->execute(['id' => 10, 'user_id' => 15, 'specialty_id' => 3, 'faculty_num' => '21621510', 'name' => 'Симона Тодорова',    'phone' => '0888100207', 'ucn' => '0350103333']);

                $stmt = $pdo->prepare("INSERT INTO semesters (semester_id, semester_name) VALUES (:id, :name)");
                $stmt->execute(['id' => 1, 'name' => 'Зимен 2026/2027']);
                $stmt->execute(['id' => 2, 'name' => 'Летен 2027']);
                $stmt->execute(['id' => 3, 'name' => 'Зимен 2025/2026']);

                $stmt = $pdo->prepare("INSERT INTO subjects (subject_id, department_id, subject_name, credits) VALUES (:id, :dept_id, :name, :credits)");
                $stmt->execute(['id' => 1, 'dept_id' => 1, 'name' => 'Web приложения', 'credits' => 6]);
                $stmt->execute(['id' => 2, 'dept_id' => 1, 'name' => 'ООП', 'credits' => 5]);
                $stmt->execute(['id' => 3, 'dept_id' => 1, 'name' => 'Бази от данни', 'credits' => 6]);
                $stmt->execute(['id' => 4, 'dept_id' => 3, 'name' => 'Електроника', 'credits' => 6]);
                $stmt->execute(['id' => 5, 'dept_id' => 2, 'name' => 'Математика', 'credits' => 5]);
                $stmt->execute(['id' => 6, 'dept_id' => 3, 'name' => 'Сензорна техника', 'credits' => 6]);
                $stmt->execute(['id' => 7, 'dept_id' => 2, 'name' => 'Дискретни структури', 'credits' => 5]);
                $stmt->execute(['id' => 8, 'dept_id' => 2, 'name' => 'Мобилни комуникации', 'credits' => 5]);

                $stmt = $pdo->prepare("INSERT INTO open_courses (open_course_id, subject_id, semester_id) VALUES (:id, :subject_id, :semester_id)");
                $stmt->execute(['id' => 1, 'subject_id' => 1, 'semester_id' => 1]);
                $stmt->execute(['id' => 2, 'subject_id' => 2, 'semester_id' => 1]);
                $stmt->execute(['id' => 3, 'subject_id' => 3, 'semester_id' => 1]);
                $stmt->execute(['id' => 4, 'subject_id' => 4, 'semester_id' => 1]);
                $stmt->execute(['id' => 5, 'subject_id' => 5, 'semester_id' => 1]);
                $stmt->execute(['id' => 6, 'subject_id' => 6, 'semester_id' => 1]);
                $stmt->execute(['id' => 7, 'subject_id' => 7, 'semester_id' => 3]);
                $stmt->execute(['id' => 8, 'subject_id' => 8, 'semester_id' => 2]);
                $stmt->execute(['id' => 9, 'subject_id' => 1, 'semester_id' => 2]);
                $stmt->execute(['id' => 10, 'subject_id' => 3, 'semester_id' => 2]);

                $stmt = $pdo->prepare("INSERT INTO teacher_assignments (teacher_assignment_id, open_course_id, teacher_id) VALUES (:id, :open_course_id, :teacher_id)");
                $stmt->execute(['id' => 1, 'open_course_id' => 1, 'teacher_id' => 1]);
                $stmt->execute(['id' => 2, 'open_course_id' => 2, 'teacher_id' => 1]);
                $stmt->execute(['id' => 3, 'open_course_id' => 3, 'teacher_id' => 2]);
                $stmt->execute(['id' => 4, 'open_course_id' => 4, 'teacher_id' => 4]);
                $stmt->execute(['id' => 5, 'open_course_id' => 5, 'teacher_id' => 2]);
                $stmt->execute(['id' => 6, 'open_course_id' => 6, 'teacher_id' => 3]);
                $stmt->execute(['id' => 7, 'open_course_id' => 7, 'teacher_id' => 2]);
                $stmt->execute(['id' => 8, 'open_course_id' => 8, 'teacher_id' => 2]);
                $stmt->execute(['id' => 9, 'open_course_id' => 9, 'teacher_id' => 1]);
                $stmt->execute(['id' => 10, 'open_course_id' => 10, 'teacher_id' => 3]);
                $stmt->execute(['id' => 11, 'open_course_id' => 1, 'teacher_id' => 4]);

                $stmt = $pdo->prepare("INSERT INTO enrollment_status (enrollment_status_id, enrollment_status_name) VALUES (:id, :name)");
                $stmt->execute(['id' => 1, 'name' => 'Записан']);
                $stmt->execute(['id' => 2, 'name' => 'Заверил']);
                $stmt->execute(['id' => 3, 'name' => 'Прекъснал']);

                $stmt = $pdo->prepare("INSERT INTO semester_enrollments (semester_enrollment_ID, student_id, semester_id, course, enrolled_at, enrollment_status_id) VALUES (:id, :student_id, :semester_id, :course, :enrolled_at, :status_id)");
                $stmt->execute(['id' => 1,  'student_id' => 1,  'semester_id' => 1, 'course' => 1, 'enrolled_at' => date('Y-m-d H:i:s'), 'status_id' => 1]);
                $stmt->execute(['id' => 2,  'student_id' => 2,  'semester_id' => 1, 'course' => 1, 'enrolled_at' => date('Y-m-d H:i:s'), 'status_id' => 1]);
                $stmt->execute(['id' => 3,  'student_id' => 3,  'semester_id' => 1, 'course' => 1, 'enrolled_at' => date('Y-m-d H:i:s', strtotime('-50 days')),'status_id' => 1]);
                $stmt->execute(['id' => 4,  'student_id' => 4,  'semester_id' => 1, 'course' => 2, 'enrolled_at' => date('Y-m-d H:i:s', strtotime('-50 days')),'status_id' => 1]);
                $stmt->execute(['id' => 5,  'student_id' => 5,  'semester_id' => 1, 'course' => 2, 'enrolled_at' => date('Y-m-d H:i:s', strtotime('-48 days')),'status_id' => 1]);
                $stmt->execute(['id' => 6,  'student_id' => 6,  'semester_id' => 1, 'course' => 3, 'enrolled_at' => date('Y-m-d H:i:s', strtotime('-48 days')),'status_id' => 1]);
                $stmt->execute(['id' => 7,  'student_id' => 7,  'semester_id' => 1, 'course' => 3, 'enrolled_at' => date('Y-m-d H:i:s', strtotime('-45 days')),'status_id' => 1]);
                $stmt->execute(['id' => 8,  'student_id' => 8,  'semester_id' => 1, 'course' => 1, 'enrolled_at' => date('Y-m-d H:i:s', strtotime('-45 days')),'status_id' => 1]);
                $stmt->execute(['id' => 9,  'student_id' => 9,  'semester_id' => 1, 'course' => 2, 'enrolled_at' => date('Y-m-d H:i:s', strtotime('-40 days')),'status_id' => 1]);
                $stmt->execute(['id' => 10, 'student_id' => 10, 'semester_id' => 1, 'course' => 3, 'enrolled_at' => date('Y-m-d H:i:s', strtotime('-40 days')),'status_id' => 1]);
                $stmt->execute(['id' => 11, 'student_id' => 1,  'semester_id' => 3, 'course' => 1, 'enrolled_at' => date('Y-m-d H:i:s', strtotime('-400 days')),'status_id' => 2]);
                $stmt->execute(['id' => 12, 'student_id' => 2,  'semester_id' => 3, 'course' => 1, 'enrolled_at' => date('Y-m-d H:i:s', strtotime('-400 days')),'status_id' => 2]);
                $stmt->execute(['id' => 13, 'student_id' => 3,  'semester_id' => 3, 'course' => 1, 'enrolled_at' => date('Y-m-d H:i:s', strtotime('-395 days')),'status_id' => 2]);
                $stmt->execute(['id' => 14, 'student_id' => 4,  'semester_id' => 3, 'course' => 2, 'enrolled_at' => date('Y-m-d H:i:s', strtotime('-395 days')),'status_id' => 3]);
                $stmt->execute(['id' => 15, 'student_id' => 5,  'semester_id' => 2, 'course' => 2, 'enrolled_at' => date('Y-m-d H:i:s', strtotime('-10 days')), 'status_id' => 1]);
                $stmt->execute(['id' => 16, 'student_id' => 6,  'semester_id' => 2, 'course' => 3, 'enrolled_at' => date('Y-m-d H:i:s', strtotime('-10 days')), 'status_id' => 1]);

                $stmt = $pdo->prepare("INSERT INTO enrollment_subjects (enrollment_subject_id, semester_enrollment_id, open_course_id) VALUES (:id, :enrollment_id, :course_id)");
                $stmt->execute(['id' => 1, 'enrollment_id' => 1, 'course_id' => 1]);
                $stmt->execute(['id' => 2, 'enrollment_id' => 1, 'course_id' => 2]);
                $stmt->execute(['id' => 3, 'enrollment_id' => 2, 'course_id' => 1]);
                $stmt->execute(['id' => 4,  'enrollment_id' => 3,  'course_id' => 1]);
                $stmt->execute(['id' => 5,  'enrollment_id' => 3,  'course_id' => 2]);
                $stmt->execute(['id' => 6,  'enrollment_id' => 4,  'course_id' => 3]);
                $stmt->execute(['id' => 7,  'enrollment_id' => 4,  'course_id' => 5]);
                $stmt->execute(['id' => 8,  'enrollment_id' => 5,  'course_id' => 3]);
                $stmt->execute(['id' => 9,  'enrollment_id' => 5,  'course_id' => 5]);
                $stmt->execute(['id' => 10, 'enrollment_id' => 6,  'course_id' => 6]);
                $stmt->execute(['id' => 11, 'enrollment_id' => 6,  'course_id' => 4]);
                $stmt->execute(['id' => 12, 'enrollment_id' => 7,  'course_id' => 6]);
                $stmt->execute(['id' => 13, 'enrollment_id' => 7,  'course_id' => 4]);
                $stmt->execute(['id' => 14, 'enrollment_id' => 8,  'course_id' => 1]);
                $stmt->execute(['id' => 15, 'enrollment_id' => 8,  'course_id' => 2]);
                $stmt->execute(['id' => 16, 'enrollment_id' => 9,  'course_id' => 3]);
                $stmt->execute(['id' => 17, 'enrollment_id' => 9,  'course_id' => 5]);
                $stmt->execute(['id' => 18, 'enrollment_id' => 10, 'course_id' => 6]);
                $stmt->execute(['id' => 19, 'enrollment_id' => 10, 'course_id' => 4]);
                $stmt->execute(['id' => 20, 'enrollment_id' => 11, 'course_id' => 7]);
                $stmt->execute(['id' => 21, 'enrollment_id' => 12, 'course_id' => 7]);
                $stmt->execute(['id' => 22, 'enrollment_id' => 13, 'course_id' => 7]);
                $stmt->execute(['id' => 23, 'enrollment_id' => 14, 'course_id' => 7]);
                $stmt->execute(['id' => 24, 'enrollment_id' => 15, 'course_id' => 9]);
                $stmt->execute(['id' => 25, 'enrollment_id' => 16, 'course_id' => 10]);
                $stmt->execute(['id' => 26, 'enrollment_id' => 1,  'course_id' => 4]);
                $stmt->execute(['id' => 27, 'enrollment_id' => 2,  'course_id' => 2]);

                $stmt = $pdo->prepare("INSERT INTO grades (grade_id, enrollment_subject_id, grade, graded_by_teacher_id) VALUES (:id, :subject_id, :grade, :teacher_id)");
                $stmt->execute(['id' => 1, 'subject_id' => 1, 'grade' => 5.50, 'teacher_id' => 1]);
                $stmt->execute(['id' => 2, 'subject_id' => 3, 'grade' => 6.00, 'teacher_id' => 1]);
                $stmt->execute(['id' => 3, 'subject_id' => 2,'grade' => 4.50, 'teacher_id' => 1]);
                $stmt->execute(['id' => 4,  'subject_id' => 4,  'grade' => 2.00, 'teacher_id' => 1]);
                $stmt->execute(['id' => 5,  'subject_id' => 6,  'grade' => 5.75, 'teacher_id' => 2]);
                $stmt->execute(['id' => 6,  'subject_id' => 7,  'grade' => 6.00, 'teacher_id' => 2]);
                $stmt->execute(['id' => 7,  'subject_id' => 8,  'grade' => 5.00, 'teacher_id' => 2]);
                $stmt->execute(['id' => 8,  'subject_id' => 10, 'grade' => 5.50, 'teacher_id' => 3]);
                $stmt->execute(['id' => 9,  'subject_id' => 11, 'grade' => 5.25, 'teacher_id' => 4]);
                $stmt->execute(['id' => 10, 'subject_id' => 12, 'grade' => 4.50, 'teacher_id' => 3]);
                $stmt->execute(['id' => 11, 'subject_id' => 14, 'grade' => 6.00, 'teacher_id' => 1]);
                $stmt->execute(['id' => 12, 'subject_id' => 15, 'grade' => 5.50, 'teacher_id' => 1]);
                $stmt->execute(['id' => 13, 'subject_id' => 16, 'grade' => 3.50, 'teacher_id' => 2]);
                $stmt->execute(['id' => 14, 'subject_id' => 17, 'grade' => 2.00, 'teacher_id' => 2]);
                $stmt->execute(['id' => 15, 'subject_id' => 18, 'grade' => 5.00, 'teacher_id' => 3]);
                $stmt->execute(['id' => 16, 'subject_id' => 20, 'grade' => 5.50, 'teacher_id' => 2]);
                $stmt->execute(['id' => 17, 'subject_id' => 21, 'grade' => 6.00, 'teacher_id' => 2]);
                $stmt->execute(['id' => 18, 'subject_id' => 22, 'grade' => 4.00, 'teacher_id' => 2]);
                $stmt->execute(['id' => 19, 'subject_id' => 23, 'grade' => 2.00, 'teacher_id' => 2]);
                $stmt->execute(['id' => 20, 'subject_id' => 27, 'grade' => 5.25, 'teacher_id' => 1]);

                $stmt = $pdo->prepare("INSERT INTO action_grade_history (action_id, action_name) VALUES (:id, :name)");
                $stmt->execute(['id' => 1, 'name' => 'Създадена оценка']);
                $stmt->execute(['id' => 2, 'name' => 'Актуализирана оценка']);
                $stmt->execute(['id' => 3, 'name' => 'Анулирана оценка']);

                $stmt = $pdo->prepare("INSERT INTO grade_history (grade_history_id, enrollment_subject_id, old_grade, new_grade, action_id, changed_by_user_id, reason) VALUES (:id, :enrollment_subject_id, :old_grade, :new_grade, :action_id, :user_id, :reason)");
                $stmt->execute(['id' => 1, 'enrollment_subject_id' => 1, 'old_grade' => null, 'new_grade' => 5.50, 'action_id' => 1, 'user_id' => 2, 'reason' => 'Първоначална оценка']);
                $stmt->execute(['id' => 2,'enrollment_subject_id' => 2,'old_grade' => null,'new_grade' => 4.50,'action_id' => 1,'user_id' => 2,'reason' => 'Първоначална оценка']);
                $stmt->execute(['id' => 3,  'enrollment_subject_id' => 3,  'old_grade' => null, 'new_grade' => 6.00, 'action_id' => 1, 'user_id' => 2, 'reason' => 'Първоначална оценка']);
                $stmt->execute(['id' => 4,  'enrollment_subject_id' => 4,  'old_grade' => null, 'new_grade' => 3.00, 'action_id' => 1, 'user_id' => 2, 'reason' => 'Първоначален изпит']);
                $stmt->execute(['id' => 5,  'enrollment_subject_id' => 4,  'old_grade' => 3.00, 'new_grade' => 2.00, 'action_id' => 2, 'user_id' => 1, 'reason' => 'Корекция след проверка']);
                $stmt->execute(['id' => 6,  'enrollment_subject_id' => 5,  'old_grade' => null, 'new_grade' => 4.00, 'action_id' => 1, 'user_id' => 2, 'reason' => 'Първоначална оценка']);
                $stmt->execute(['id' => 7,  'enrollment_subject_id' => 5,  'old_grade' => 4.00, 'new_grade' => 4.00, 'action_id' => 3, 'user_id' => 1, 'reason' => 'Анулирана по заповед']);
                $stmt->execute(['id' => 8,  'enrollment_subject_id' => 6,  'old_grade' => null, 'new_grade' => 5.75, 'action_id' => 1, 'user_id' => 3, 'reason' => 'Редовен изпит']);
                $stmt->execute(['id' => 9,  'enrollment_subject_id' => 7,  'old_grade' => null, 'new_grade' => 6.00, 'action_id' => 1, 'user_id' => 3, 'reason' => 'Отличен изпит']);
                $stmt->execute(['id' => 10, 'enrollment_subject_id' => 8,  'old_grade' => null, 'new_grade' => 5.00, 'action_id' => 1, 'user_id' => 3, 'reason' => 'Редовен изпит']);
                $stmt->execute(['id' => 11, 'enrollment_subject_id' => 10, 'old_grade' => null, 'new_grade' => 5.50, 'action_id' => 1, 'user_id' => 6, 'reason' => 'Редовен изпит']);
                $stmt->execute(['id' => 12, 'enrollment_subject_id' => 11, 'old_grade' => null, 'new_grade' => 5.25, 'action_id' => 1, 'user_id' => 7, 'reason' => 'Курсов проект']);
                $stmt->execute(['id' => 13, 'enrollment_subject_id' => 12, 'old_grade' => null, 'new_grade' => 4.00, 'action_id' => 1, 'user_id' => 6, 'reason' => 'Редовен изпит']);
                $stmt->execute(['id' => 14, 'enrollment_subject_id' => 12, 'old_grade' => 4.00, 'new_grade' => 4.50, 'action_id' => 2, 'user_id' => 1, 'reason' => 'Корекция по молба']);
                $stmt->execute(['id' => 15, 'enrollment_subject_id' => 14, 'old_grade' => null, 'new_grade' => 6.00, 'action_id' => 1, 'user_id' => 2, 'reason' => 'Отличен изпит']);
                $stmt->execute(['id' => 16, 'enrollment_subject_id' => 15, 'old_grade' => null, 'new_grade' => 5.50, 'action_id' => 1, 'user_id' => 2, 'reason' => 'Курсов проект']);
                $stmt->execute(['id' => 17, 'enrollment_subject_id' => 16, 'old_grade' => null, 'new_grade' => 3.50, 'action_id' => 1, 'user_id' => 3, 'reason' => 'Редовен изпит']);
                $stmt->execute(['id' => 18, 'enrollment_subject_id' => 17, 'old_grade' => null, 'new_grade' => 2.00, 'action_id' => 1, 'user_id' => 3, 'reason' => 'Неиздържан изпит']);
                $stmt->execute(['id' => 19, 'enrollment_subject_id' => 18, 'old_grade' => null, 'new_grade' => 5.00, 'action_id' => 1, 'user_id' => 6, 'reason' => 'Редовен изпит']);
                $stmt->execute(['id' => 20, 'enrollment_subject_id' => 20, 'old_grade' => null, 'new_grade' => 5.50, 'action_id' => 1, 'user_id' => 3, 'reason' => 'Редовен изпит']);
                $stmt->execute(['id' => 21, 'enrollment_subject_id' => 21, 'old_grade' => null, 'new_grade' => 6.00, 'action_id' => 1, 'user_id' => 3, 'reason' => 'Отличен изпит']);
                $stmt->execute(['id' => 22, 'enrollment_subject_id' => 22, 'old_grade' => null, 'new_grade' => 4.00, 'action_id' => 1, 'user_id' => 3, 'reason' => 'Редовен изпит']);
                $stmt->execute(['id' => 23, 'enrollment_subject_id' => 23, 'old_grade' => null, 'new_grade' => 2.00, 'action_id' => 1, 'user_id' => 3, 'reason' => 'Неиздържан изпит']);
                $stmt->execute(['id' => 24, 'enrollment_subject_id' => 27, 'old_grade' => null, 'new_grade' => 5.25, 'action_id' => 1, 'user_id' => 2, 'reason' => 'Курсов проект']);

                $stmt = $pdo->prepare("INSERT INTO enrollment_history (enrollment_history_id, semester_enrollment_id, old_status_id, new_status_id, changed_by_user_id, reason) VALUES (:id, :enrollment_id, :old_status, :new_status, :user_id, :reason)");
                $stmt->execute(['id' => 1, 'enrollment_id' => 1, 'old_status' => 1, 'new_status' => 1, 'user_id' => 1, 'reason' => 'Първоначално записване']);
                $stmt->execute(['id' => 2, 'enrollment_id' => 2, 'old_status' => 1, 'new_status' => 1, 'user_id' => 1, 'reason' => 'Първоначално записване']);
                $stmt->execute(['id' => 3, 'enrollment_id' => 3, 'old_status' => 1, 'new_status' => 1, 'user_id' => 1, 'reason' => 'Първоначално записване']);
                $stmt->execute(['id' => 4, 'enrollment_id' => 11, 'old_status' => 1, 'new_status' => 2, 'user_id' => 1, 'reason' => 'Заверен семестър']);
                $stmt->execute(['id' => 5, 'enrollment_id' => 12, 'old_status' => 1, 'new_status' => 2, 'user_id' => 1, 'reason' => 'Заверен семестър']);
                $stmt->execute(['id' => 6, 'enrollment_id' => 13, 'old_status' => 1, 'new_status' => 2, 'user_id' => 1, 'reason' => 'Заверен семестър']);
                $stmt->execute(['id' => 7, 'enrollment_id' => 14, 'old_status' => 1, 'new_status' => 3, 'user_id' => 1, 'reason' => 'Прекъсване по молба на студента']);

                $stmt = $pdo->prepare("INSERT INTO scholarship_application_status (application_status_id, status_name) VALUES (:id, :name)");
                $stmt->execute(['id' => 1, 'name' => 'Чакаща']);
                $stmt->execute(['id' => 2, 'name' => 'Одобрена']);
                $stmt->execute(['id' => 3, 'name' => 'Отхвърлена']);

                $stmt = $pdo->prepare("INSERT INTO scholarship_applications (application_id,semester_enrollment_id, gpa, application_status_id, reviewer_user_id, reviewer_comment,created_at,reviewed_at) VALUES (:id, :semester_enrollment_id, :gpa, :application_status_id,:reviewer_user_id, :reviewer_comment, NOW(),:reviewed_at)");
                $stmt->execute(['id' => 1, 'semester_enrollment_id' => 1, 'gpa' => 5.00, 'application_status_id' => 2, 'reviewer_user_id' => 1,'reviewer_comment' => 'Одобрен поради добър академичен успех','reviewed_at' => date('Y-m-d H:i:s')]);
                $stmt->execute(['id' => 2, 'semester_enrollment_id' => 2,'gpa' => 6.00,'application_status_id' => 1, 'reviewer_user_id' => null,'reviewer_comment' => null,'reviewed_at' => null]);
                $stmt->execute(['id' => 3, 'semester_enrollment_id' => 4, 'gpa' => 5.88, 'application_status_id' => 1, 'reviewer_user_id' => null, 'reviewer_comment' => null, 'reviewed_at' => null]);
                $stmt->execute(['id' => 4, 'semester_enrollment_id' => 8, 'gpa' => 5.75, 'application_status_id' => 2, 'reviewer_user_id' => 1, 'reviewer_comment' => 'Отличен успех за семестъра', 'reviewed_at' => date('Y-m-d H:i:s', strtotime('-3 days'))]);
                $stmt->execute(['id' => 5, 'semester_enrollment_id' => 9, 'gpa' => 2.75, 'application_status_id' => 3, 'reviewer_user_id' => 1, 'reviewer_comment' => 'Нисък среден успех', 'reviewed_at' => date('Y-m-d H:i:s', strtotime('-2 days'))]);
                $stmt->execute(['id' => 6, 'semester_enrollment_id' => 6, 'gpa' => 5.38, 'application_status_id' => 1, 'reviewer_user_id' => null, 'reviewer_comment' => null, 'reviewed_at' => null]);
                $stmt->execute(['id' => 7, 'semester_enrollment_id' => 11, 'gpa' => 5.50, 'application_status_id' => 2, 'reviewer_user_id' => 1, 'reviewer_comment' => 'Одобрен за минал семестър', 'reviewed_at' => date('Y-m-d H:i:s', strtotime('-100 days'))]);
                $pdo->commit();
            } catch (Exception $e) {
                $pdo->rollBack();
                echo "Грешка: " . $e->getMessage();
            }
        }

        $this->pdo = null;
    }
}

$db = new DatabaseInitializer();
$db->setup();
?>