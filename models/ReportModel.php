<?php
class ReportModel
{
    private PDO $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function report1StudentTranscript($studentId)
    {
        $stmt = $this->pdo->prepare(
            "SELECT sem.semester_name AS 'Семестър', se.course AS 'Курс', sub.subject_name AS 'Дисциплина', sub.credits AS 'Кредити',
                    est.enrollment_status_name AS 'Статус', t.teacher_name AS 'Преподавател', g.grade AS 'Оценка', g.graded_at AS 'Дата на оценка'
             FROM enrollment_subjects es
             JOIN semester_enrollments se ON (se.semester_enrollment_ID = es.semester_enrollment_id)
             JOIN semesters sem ON (sem.semester_id = se.semester_id)
             JOIN enrollment_status est ON (est.enrollment_status_id = se.enrollment_status_id)
             JOIN open_courses oc ON (oc.open_course_id = es.open_course_id)
             JOIN subjects sub ON (sub.subject_id = oc.subject_id)
             LEFT JOIN grades g ON (g.enrollment_subject_id = es.enrollment_subject_id)
             LEFT JOIN teachers t ON (t.teacher_id = g.graded_by_teacher_id)
             WHERE se.student_id = :sid
             ORDER BY sem.semester_id ASC, sub.subject_name ASC"
        );
        $stmt->execute(['sid' => $studentId]);
        return $stmt->fetchAll();
    }

    public function report2AvgBySpecialty($semesterId)
    {
        $stmt = $this->pdo->prepare('CALL sp_report_avg_by_specialty(:sem)');
        $stmt->execute(['sem' => $semesterId]);
        $rows = $stmt->fetchAll();
        while ($stmt->nextRowset()) {
        }
        $stmt->closeCursor();
        return $rows;
    }

    public function report3AvgByCourseAndSpecialty()
    {
        return $this->pdo->query(
            "SELECT sp.specialty_name AS 'Специалност', se.course AS 'Курс', COUNT(DISTINCT st.Student_ID) AS 'Брой студенти',
                    COUNT(g.grade_id) AS 'Брой оценки', ROUND(AVG(g.grade), 2) AS 'Среден успех'
             FROM Students st
             JOIN specialties sp ON (sp.specialty_ID = st.Specialty_ID)
             LEFT JOIN semester_enrollments se ON (se.student_id = st.Student_ID)
             LEFT JOIN enrollment_subjects es ON (es.semester_enrollment_id = se.semester_enrollment_ID)
             LEFT JOIN grades g ON (g.enrollment_subject_id = es.enrollment_subject_id)
             GROUP BY sp.specialty_ID, sp.specialty_name, se.course
             ORDER BY sp.specialty_name ASC, se.course ASC"
        )->fetchAll();
    }

    public function report4HonorsStudents()
    {
        return $this->pdo->query(
            "SELECT st.faculty_number AS 'Фак. номер', st.student_name AS 'Студент', sp.specialty_name AS 'Специалност',
                    COUNT(g.grade_id) AS 'Брой оценки', SUM(sub.credits)  AS 'Общо кредити',
                    ROUND(AVG(g.grade), 2) AS 'Среден успех'
             FROM Students st
             JOIN specialties sp ON (sp.specialty_ID = st.Specialty_ID)
             JOIN semester_enrollments se ON (se.student_id = st.Student_ID)
             JOIN enrollment_subjects es ON (es.semester_enrollment_id = se.semester_enrollment_ID)
             JOIN open_courses oc ON (oc.open_course_id = es.open_course_id)
             JOIN subjects sub ON (sub.subject_id = oc.subject_id)
             JOIN grades g ON (g.enrollment_subject_id = es.enrollment_subject_id)
             GROUP BY st.Student_ID, st.faculty_number, st.student_name, sp.specialty_name
             HAVING AVG(g.grade) >= 5.50
             ORDER BY AVG(g.grade) DESC"
        )->fetchAll();
    }

    public function report5TeacherWorkload()
    {
        return $this->pdo->query(
            "SELECT t.teacher_name AS 'Преподавател', atit.academic_title_name AS 'Длъжност', d.department_name AS 'Катедра',
                    COUNT(DISTINCT ta.open_course_id) AS 'Курсове',
                    COUNT(DISTINCT g.grade_id) AS 'Оценени',
                    ROUND(AVG(g.grade), 2) AS 'Средна оценка'
             FROM teachers t
             JOIN academic_titles atit ON (atit.academic_title_id = t.academic_title_id)
             JOIN departments d ON (d.department_ID = t.department_id)
             LEFT JOIN teacher_assignments ta ON (ta.teacher_id = t.teacher_id)
             LEFT JOIN grades g ON (g.graded_by_teacher_id = t.teacher_id)
             GROUP BY t.teacher_id, t.teacher_name, atit.academic_title_name, d.department_name
             ORDER BY COUNT(DISTINCT g.grade_id) DESC"
        )->fetchAll();
    }

    public function report6UngradedOver30Days()
    {
        return $this->pdo->query(
            "SELECT st.faculty_number AS 'Фак. номер', st.student_name AS 'Студент', sub.subject_name AS 'Дисциплина', sem.semester_name AS 'Семестър', se.enrolled_at AS 'Записан на'
             FROM enrollment_subjects es
             JOIN semester_enrollments se ON (se.semester_enrollment_ID = es.semester_enrollment_id)
             JOIN Students st ON (st.Student_ID = se.student_id)
             JOIN semesters sem ON (sem.semester_id = se.semester_id)
             JOIN enrollment_status est ON (est.enrollment_status_id = se.enrollment_status_id)
             JOIN open_courses oc ON (oc.open_course_id = es.open_course_id)
             JOIN subjects sub ON (sub.subject_id = oc.subject_id)
             LEFT JOIN grades g ON (g.enrollment_subject_id = es.enrollment_subject_id)
             WHERE g.grade_id IS NULL
             AND est.enrollment_status_name = 'Записан'
             AND se.enrolled_at <= DATE_SUB(NOW(), INTERVAL 30 DAY)
             ORDER BY se.enrolled_at ASC"
        )->fetchAll();
    }

    public function report7UncoveredCredits()
    {
        return $this->pdo->query(
            "SELECT st.faculty_number AS 'Фак. номер', st.student_name AS 'Студент', sp.specialty_name AS 'Специалност',
                    COUNT(es.enrollment_subject_id) AS 'Непокрити курсове',
                    SUM(sub.credits) AS 'Непокрити кредити'
             FROM Students st
             JOIN specialties sp ON (sp.specialty_ID = st.Specialty_ID)
             JOIN semester_enrollments se ON (se.student_id = st.Student_ID)
             JOIN enrollment_subjects es ON (es.semester_enrollment_id = se.semester_enrollment_ID)
             JOIN open_courses oc ON (oc.open_course_id = es.open_course_id)
             JOIN subjects sub ON (sub.subject_id = oc.subject_id)
             LEFT JOIN grades g ON (g.enrollment_subject_id = es.enrollment_subject_id)
             WHERE g.grade_id IS NULL OR g.grade < 3.00
             GROUP BY st.Student_ID, st.faculty_number, st.student_name, sp.specialty_name
             ORDER BY SUM(sub.credits) DESC"
        )->fetchAll();
    }

    public function report8ScholarshipSummary()
    {
        return $this->pdo->query(
            "SELECT sas.status_name AS 'Статус', COUNT(sa.application_id) AS 'Брой заявления',
                    ROUND(AVG(sa.gpa), 2) AS 'Среден успех', MIN(sa.gpa) AS 'Мин. успех', MAX(sa.gpa) AS 'Макс. успех'
             FROM scholarship_application_status sas
             LEFT JOIN scholarship_applications sa ON (sa.application_status_id = sas.application_status_id)
             GROUP BY sas.application_status_id, sas.status_name
             ORDER BY sas.application_status_id ASC"
        )->fetchAll();
    }
}