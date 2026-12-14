<?php
class AcademicModel
{
    private PDO $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getDepartments()
    {
        return $this->pdo->query('SELECT department_ID, department_name FROM departments ORDER BY department_name ASC')->fetchAll();
    }

    public function addDepartment($name)
    {
        $trimmed = trim($name);
        if (mb_strlen($trimmed) < 2 || mb_strlen($trimmed) > 100) {
            throw new RuntimeException('Името на катедрата трябва да е 2-100 символа.');
        }
        try {
            $stmt = $this->pdo->prepare('INSERT INTO departments (department_name) VALUES (:name)');
            $stmt->execute(['name' => $trimmed]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Такава катедра вече съществува.');
            }
            throw $e;
        }
    }

    public function getSpecialties()
    {
        return $this->pdo->query(
            'SELECT sp.specialty_ID, sp.specialty_name, sp.department_id, d.department_name
             FROM specialties sp
             JOIN departments d ON (d.department_ID = sp.department_id)
             ORDER BY sp.specialty_name ASC'
        )->fetchAll();
    }

    public function addSpecialty($departmentId, $name)
    {
        $trimmed = trim($name);
        if (mb_strlen($trimmed) < 2 || mb_strlen($trimmed) > 100) {
            throw new RuntimeException('Името на специалността трябва да е 2-100 символа.');
        }
        if ($departmentId <= 0) {
            throw new RuntimeException('Изберете катедра.');
        }
        try {
            $stmt = $this->pdo->prepare('INSERT INTO specialties (department_id, specialty_name) VALUES (:dept, :name)');
            $stmt->execute(['dept' => $departmentId, 'name' => $trimmed]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Избраната катедра не съществува.');
            }
            throw $e;
        }
    }

    public function getSubjects()
    {
        return $this->pdo->query(
            'SELECT sub.subject_id, sub.subject_name, sub.department_id, sub.credits, d.department_name
             FROM subjects sub
             JOIN departments d ON (d.department_ID = sub.department_id)
             ORDER BY sub.subject_name ASC'
        )->fetchAll();
    }

    public function addSubject($name, $departmentId, $credits)
    {
        $trimmed = trim($name);
        if (mb_strlen($trimmed) < 2 || mb_strlen($trimmed) > 30) {
            throw new RuntimeException('Името на дисциплината трябва да е 2-30 символа.');
        }
        if ($departmentId <= 0) {
            throw new RuntimeException('Изберете катедра.');
        }
        if ($credits < 1 || $credits > 15) {
            throw new RuntimeException('Кредитите трябва да са между 1 и 15.');
        }
        try {
            $stmt = $this->pdo->prepare('INSERT INTO subjects (department_id, subject_name, credits) VALUES (:dept, :n, :cr)');
            $stmt->execute(['dept' => $departmentId, 'n' => $trimmed, 'cr' => $credits]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Избраната катедра не съществува.');
            }
            throw $e;
        }
    }

    public function getSemesters()
    {
        return $this->pdo->query('SELECT semester_id, semester_name FROM semesters ORDER BY semester_id ASC')->fetchAll();
    }

    public function addSemester($name)
    {
        $trimmed = trim($name);
        if (mb_strlen($trimmed) < 2 || mb_strlen($trimmed) > 30) {
            throw new RuntimeException('Името на семестъра трябва да е 2-30 символа.');
        }
        try {
            $stmt = $this->pdo->prepare('INSERT INTO semesters (semester_name) VALUES (:name)');
            $stmt->execute(['name' => $trimmed]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Такъв семестър вече съществува.');
            }
            throw $e;
        }
    }

    public function getAcademicTitles()
    {
        return $this->pdo->query('SELECT academic_title_id, academic_title_name FROM academic_titles ORDER BY academic_title_id ASC')->fetchAll();
    }

    public function getTeachers()
    {
        return $this->pdo->query(
            'SELECT t.teacher_id, t.teacher_name, t.phone_number, t.department_id, t.academic_title_id, atit.academic_title_name, d.department_name
             FROM teachers t
             JOIN academic_titles atit ON (atit.academic_title_id = t.academic_title_id)
             JOIN departments d ON (d.department_ID = t.department_id)
             ORDER BY t.teacher_name ASC'
        )->fetchAll();
    }

    public function getOpenCourses($semesterId = 0)
    {
        $sql = 'SELECT oc.open_course_id, oc.subject_id, oc.semester_id, sub.subject_name, sub.credits,
                       sem.semester_name, d.department_name
                FROM open_courses oc
                JOIN subjects sub ON (sub.subject_id = oc.subject_id)
                JOIN departments d ON (d.department_ID = sub.department_id)
                JOIN semesters sem ON (sem.semester_id = oc.semester_id)';
        if ($semesterId > 0) {
            $sql .= ' WHERE oc.semester_id = :sem ORDER BY sub.subject_name ASC';
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['sem' => $semesterId]);
            return $stmt->fetchAll();
        }
        $sql .= ' ORDER BY sem.semester_id DESC, sub.subject_name ASC';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function addOpenCourse($subjectId, $semesterId)
    {
        if ($subjectId <= 0 || $semesterId <= 0) {
            throw new RuntimeException('Изберете дисциплина и семестър.');
        }
        try {
            $stmt = $this->pdo->prepare('INSERT INTO open_courses (subject_id, semester_id) VALUES (:s, :sem)');
            $stmt->execute(['s' => $subjectId, 'sem' => $semesterId]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Дисциплината вече е отворена за този семестър.');
            }
            throw $e;
        }
    }

    public function getTeacherAssignments()
    {
        return $this->pdo->query(
            'SELECT ta.teacher_assignment_id AS assignment_id, ta.teacher_id, ta.open_course_id,
                    t.teacher_name, atit.academic_title_name, sub.subject_name, sem.semester_name
             FROM teacher_assignments ta
             JOIN teachers t ON (t.teacher_id = ta.teacher_id)
             JOIN academic_titles atit ON (atit.academic_title_id = t.academic_title_id)
             JOIN open_courses oc ON (oc.open_course_id = ta.open_course_id)
             JOIN subjects sub ON (sub.subject_id = oc.subject_id)
             JOIN semesters sem ON (sem.semester_id = oc.semester_id)
             ORDER BY ta.teacher_assignment_id DESC'
        )->fetchAll();
    }

    public function assignTeacherToOpenCourse($teacherId, $openCourseId)
    {
        if ($teacherId <= 0 || $openCourseId <= 0) {
            throw new RuntimeException('Изберете преподавател и отворен курс.');
        }
        try {
            $stmt = $this->pdo->prepare('INSERT INTO teacher_assignments (open_course_id, teacher_id) VALUES (:oc, :tid)');
            $stmt->execute(['oc' => $openCourseId, 'tid' => $teacherId]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Преподавателят вече е назначен към този курс.');
            }
            throw $e;
        }
    }

    public function removeTeacherAssignment($assignmentId)
    {
        if ($assignmentId <= 0) {
            throw new RuntimeException('Невалидно назначение.');
        }
        $stmt = $this->pdo->prepare('SELECT open_course_id, teacher_id FROM teacher_assignments WHERE teacher_assignment_id = :id LIMIT 1');
        $stmt->execute(['id' => $assignmentId]);
        $row = $stmt->fetch();
        if (!$row) {
            throw new RuntimeException('Назначението не съществува.');
        }
        $chk = $this->pdo->prepare(
            'SELECT COUNT(*)
             FROM grades g
             JOIN enrollment_subjects es ON (es.enrollment_subject_id = g.enrollment_subject_id)
             WHERE es.open_course_id = :oc AND g.graded_by_teacher_id = :tid'
        );
        $chk->execute(['oc' => $row['open_course_id'], 'tid' => $row['teacher_id']]);
        if ($chk->fetchColumn() > 0) {
            throw new RuntimeException('Преподавателят има въведени оценки по този курс - назначението се запазва.');
        }
        $del = $this->pdo->prepare('DELETE FROM teacher_assignments WHERE teacher_assignment_id = :id');
        $del->execute(['id' => $assignmentId]);
    }

    public function getStudentsPaginated($search, $specialtyId, $page, $pageSize = 5)
    {
        $where = [];
        $params = [];
        $q = trim($search);
        if ($q !== '') {
            $where[] = '(st.student_name LIKE :q1 OR st.faculty_number LIKE :q2)';
            $params['q1'] = '%' . $q . '%';
            $params['q2'] = '%' . $q . '%';
        }
        if ($specialtyId > 0) {
            $where[] = 'st.Specialty_ID = :sp';
            $params['sp'] = $specialtyId;
        }
        $whereSql = '';
        if (count($where) > 0) {
            $whereSql = 'WHERE ' . implode(' AND ', $where);
        }

        $countStmt = $this->pdo->prepare("SELECT COUNT(*) FROM Students st {$whereSql}");
        $countStmt->execute($params);
        $total = $countStmt->fetchColumn();

        $size = (int)$pageSize;
        if ($size < 1) {
            $size = 5;
        }
        $safePage = (int)$page;
        $totalPages = ceil($total / $size);
        if ($totalPages < 1) {
            $totalPages = 1;
        }
        if ($safePage < 1) {
            $safePage = 1;
        }
        if ($safePage > $totalPages) {
            $safePage = $totalPages;
        }
        $offset = ($safePage - 1) * $size;

        $sql = "SELECT st.Student_ID AS student_id, st.Specialty_ID, st.faculty_number, st.student_name,
                       st.phone_number, sp.specialty_name, u.email
                FROM Students st
                JOIN specialties sp ON (sp.specialty_ID = st.Specialty_ID)
                JOIN Users u ON (u.User_ID = st.User_id)
                {$whereSql}
                ORDER BY st.faculty_number ASC
                LIMIT " . $size . " OFFSET " . $offset;
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return [
            'items' => $stmt->fetchAll(),
            'total' => $total,
            'page' => $safePage,
            'totalPages' => $totalPages,
        ];
    }

    public function updateStudent($studentId, $name, $phone, $specialtyId)
    {
        $trimmed = trim($name);
        if ($studentId <= 0) {
            throw new RuntimeException('Невалиден студент.');
        }
        if (mb_strlen($trimmed) < 3 || mb_strlen($trimmed) > 30) {
            throw new RuntimeException('Името на студента трябва да е 3-30 символа.');
        }
        if ($specialtyId <= 0) {
            throw new RuntimeException('Изберете специалност.');
        }
        $cleanPhone = trim($phone);
        if ($cleanPhone === '') {
            $cleanPhone = null;
        } elseif (mb_strlen($cleanPhone) > 30 || !ctype_digit(str_replace(['+', '-', ' '], '', $cleanPhone))) {
            throw new RuntimeException('Невалиден телефонен номер.');
        }
        $chk = $this->pdo->prepare('SELECT Student_ID FROM Students WHERE Student_ID = :id LIMIT 1');
        $chk->execute(['id' => $studentId]);
        if (!$chk->fetchColumn()) {
            throw new RuntimeException('Студентът не е намерен.');
        }
        try {
            $stmt = $this->pdo->prepare('UPDATE Students SET student_name = :n, phone_number = :p, Specialty_ID = :sp WHERE Student_ID = :id');
            $stmt->execute(['n' => $trimmed, 'p' => $cleanPhone, 'sp' => $specialtyId, 'id' => $studentId]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Избраната специалност не съществува.');
            }
            throw $e;
        }
    }

    public function deleteStudent($studentId)
    {
        if ($studentId <= 0) {
            throw new RuntimeException('Невалиден студент.');
        }
        $stmt = $this->pdo->prepare('SELECT User_id FROM Students WHERE Student_ID = :id LIMIT 1');
        $stmt->execute(['id' => $studentId]);
        $userId = $stmt->fetchColumn();
        if ($userId === false) {
            throw new RuntimeException('Студентът не е намерен.');
        }
        $this->pdo->beginTransaction();
        try {
            $delSt = $this->pdo->prepare('DELETE FROM Students WHERE Student_ID = :id');
            $delSt->execute(['id' => $studentId]);
            $delU = $this->pdo->prepare('DELETE FROM Users WHERE User_ID = :uid');
            $delU->execute(['uid' => $userId]);
            $this->pdo->commit();
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Студентът има семестриални записвания и история - не може да бъде изтрит. Променете статуса му в „Статуси и заверки“.');
            }
            throw $e;
        }
    }

    public function getStudentsList()
    {
        return $this->pdo->query('SELECT Student_ID AS student_id, faculty_number, student_name FROM Students ORDER BY student_name ASC')->fetchAll();
    }

    public function getEnrollmentStatuses()
    {
        return $this->pdo->query('SELECT enrollment_status_id, enrollment_status_name FROM enrollment_status ORDER BY enrollment_status_id ASC')->fetchAll();
    }

    public function getSemesterEnrollments($studentId = 0)
    {
        $sql = 'SELECT se.semester_enrollment_ID AS semester_enrollment_id, se.student_id, se.course,
                       se.enrolled_at, se.enrollment_status_id, st.faculty_number, st.student_name,
                       sem.semester_name, est.enrollment_status_name
                FROM semester_enrollments se
                JOIN Students st ON (st.Student_ID = se.student_id)
                JOIN semesters sem ON (sem.semester_id = se.semester_id)
                JOIN enrollment_status est ON (est.enrollment_status_id = se.enrollment_status_id)';
        if ($studentId > 0) {
            $sql .= ' WHERE se.student_id = :sid ORDER BY se.semester_enrollment_ID DESC';
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['sid' => $studentId]);
            return $stmt->fetchAll();
        }
        $sql .= ' ORDER BY se.semester_enrollment_ID DESC';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function getEnrollmentSubjects($studentId = 0,  $teacherId = 0)
    {
        $sql = 'SELECT es.enrollment_subject_id, es.open_course_id, st.Student_ID AS student_id,
                       st.faculty_number, st.student_name, sub.subject_name, sem.semester_name, se.course,
                       est.enrollment_status_name, g.grade_id, g.grade, t.teacher_name
                FROM enrollment_subjects es
                JOIN semester_enrollments se ON (se.semester_enrollment_ID = es.semester_enrollment_id)
                JOIN Students st ON (st.Student_ID = se.student_id)
                JOIN semesters sem ON (sem.semester_id = se.semester_id)
                JOIN enrollment_status est ON (est.enrollment_status_id = se.enrollment_status_id)
                JOIN open_courses oc ON (oc.open_course_id = es.open_course_id)
                JOIN subjects sub ON (sub.subject_id = oc.subject_id)
                LEFT JOIN grades g ON (g.enrollment_subject_id = es.enrollment_subject_id)
                LEFT JOIN teachers t ON (t.teacher_id = g.graded_by_teacher_id)';
        if ($studentId > 0) {
            $sql .= ' WHERE st.Student_ID = :sid ORDER BY es.enrollment_subject_id DESC';
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['sid' => $studentId]);
            return $stmt->fetchAll();
        }
        if ($teacherId > 0) {
            $sql .= ' JOIN teacher_assignments ta ON (ta.open_course_id = es.open_course_id)
                      WHERE ta.teacher_id = :tid ORDER BY es.enrollment_subject_id DESC';
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['tid' => $teacherId]);
            return $stmt->fetchAll();
        }
        $sql .= ' ORDER BY es.enrollment_subject_id DESC';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function enrollStudent($studentId, $openCourseId, $course, $actorUserId)
    {
        if ($studentId <= 0 || $openCourseId <= 0) {
            throw new RuntimeException('Изберете студент и дисциплина.');
        }
        if ($course < 1 || $course > 6) {
            throw new RuntimeException('Курсът трябва да е между 1 и 6.');
        }

        $this->pdo->beginTransaction();
        try {
            $stmtOc = $this->pdo->prepare('SELECT semester_id FROM open_courses WHERE open_course_id = :oc');
            $stmtOc->execute(['oc' => $openCourseId]);
            $semesterId = $stmtOc->fetchColumn();
            if (!$semesterId) {
                throw new RuntimeException('Невалиден отворен курс.');
            }

            $stmtSe = $this->pdo->prepare(
                'SELECT se.semester_enrollment_ID, est.enrollment_status_name
                 FROM semester_enrollments se
                 JOIN enrollment_status est ON (est.enrollment_status_id = se.enrollment_status_id)
                 WHERE se.student_id = :sid AND se.semester_id = :sem'
            );
            $stmtSe->execute(['sid' => $studentId, 'sem' => $semesterId]);
            $existing = $stmtSe->fetch();

            $isNew = false;
            $statusId = 0;
            if ($existing) {
                if ($existing['enrollment_status_name'] !== 'Записан') {
                    throw new RuntimeException('Семестърът не е със статус „Записан“ - записване по дисциплини е забранено.');
                }
                $seId = $existing['semester_enrollment_ID'];
            } else {
                $stmtSt = $this->pdo->prepare('SELECT enrollment_status_id FROM enrollment_status WHERE enrollment_status_name = :name');
                $stmtSt->execute(['name' => 'Записан']);
                $statusId = $stmtSt->fetchColumn();
                $insSe = $this->pdo->prepare(
                    'INSERT INTO semester_enrollments (student_id, semester_id, course, enrollment_status_id)
                     VALUES (:sid, :sem, :course, :st)'
                );
                $insSe->execute(['sid' => $studentId, 'sem' => $semesterId, 'course' => $course, 'st' => $statusId]);
                $seId = $this->pdo->lastInsertId();
                $isNew = true;
            }

            $insEs = $this->pdo->prepare('INSERT INTO enrollment_subjects (semester_enrollment_id, open_course_id) VALUES (:se, :oc)');
            $insEs->execute(['se' => $seId, 'oc' => $openCourseId]);

            if ($isNew) {
                $insH = $this->pdo->prepare(
                    'INSERT INTO enrollment_history (semester_enrollment_id, old_status_id, new_status_id, changed_by_user_id, reason)
                     VALUES (:se, :ost, :nst, :uid, :reason)'
                );
                $insH->execute([
                    'se' => $seId,
                    'ost' => $statusId,
                    'nst' => $statusId,
                    'uid' => $actorUserId,
                    'reason' => 'Първоначално записване',
                ]);
            }
            $this->pdo->commit();
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Студентът вече е записан по тази дисциплина за семестъра.');
            }
            throw $e;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

public function changeEnrollmentStatus($semesterEnrollmentId, $newStatusId, $actorUserId, $reason)
    {
        $trimmed = trim($reason);
        if ($semesterEnrollmentId <= 0 || $newStatusId <= 0) {
            throw new RuntimeException('Изберете записване и нов статус.');
        }
        if (mb_strlen($trimmed) < 3 || mb_strlen($trimmed) > 255) {
            throw new RuntimeException('Причината трябва да е между 3 и 255 символа.');
        }

        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare('SELECT enrollment_status_id FROM semester_enrollments WHERE semester_enrollment_ID = :id FOR UPDATE');
            $stmt->execute(['id' => $semesterEnrollmentId]);
            $current = $stmt->fetch();
            if (!$current) {
                throw new RuntimeException('Семестриалното записване не е намерено.');
            }
            $upd = $this->pdo->prepare('UPDATE semester_enrollments SET enrollment_status_id = :st WHERE semester_enrollment_ID = :id');
            $upd->execute(['st' => $newStatusId, 'id' => $semesterEnrollmentId]);

            $ins = $this->pdo->prepare(
                'INSERT INTO enrollment_history (semester_enrollment_id, old_status_id, new_status_id, changed_by_user_id, reason)
                 VALUES (:se, :ost, :nst, :uid, :reason)'
            );
            $ins->execute([
                'se' => $semesterEnrollmentId,
                'ost' => $current['enrollment_status_id'],
                'nst' => $newStatusId,
                'uid' => $actorUserId,
                'reason' => $trimmed,
            ]);
            $this->pdo->commit();
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Невалиден статус.');
            }
            throw $e;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function getEnrollmentHistory()
    {
        return $this->pdo->query(
            'SELECT eh.enrollment_history_id, st.faculty_number, st.student_name, sem.semester_name, se.course,
                    os.enrollment_status_name AS old_status, ns.enrollment_status_name AS new_status,
                    u.Username AS changed_by, eh.reason, eh.changed_at
             FROM enrollment_history eh
             JOIN semester_enrollments se ON (se.semester_enrollment_ID = eh.semester_enrollment_id)
             JOIN Students st ON (st.Student_ID = se.student_id)
             JOIN semesters sem ON (sem.semester_id = se.semester_id)
             JOIN enrollment_status os ON (os.enrollment_status_id = eh.old_status_id)
             JOIN enrollment_status ns ON (ns.enrollment_status_id = eh.new_status_id)
             JOIN Users u ON (u.User_ID = eh.changed_by_user_id)
             ORDER BY eh.enrollment_history_id DESC'
        )->fetchAll();
    }

    public function saveGradeViaProcedure($enrollmentSubjectId, $teacherId, $userId, $grade, $reason)
    {
        if ($enrollmentSubjectId <= 0 || $teacherId <= 0) {
            throw new RuntimeException('Изберете записване и преподавател.');
        }
        if (!is_numeric($grade)) {
            throw new RuntimeException('Оценката трябва да е число.');
        }
        $stmt = $this->pdo->prepare(
            'SELECT es.open_course_id, est.enrollment_status_name
             FROM enrollment_subjects es
             JOIN semester_enrollments se ON (se.semester_enrollment_ID = es.semester_enrollment_id)
             JOIN enrollment_status est ON (est.enrollment_status_id = se.enrollment_status_id)
             WHERE es.enrollment_subject_id = :es'
        );
        $stmt->execute(['es' => $enrollmentSubjectId]);
        $row = $stmt->fetch();
        if (!$row) {
            throw new RuntimeException('Няма такова записване по дисциплина.');
        }
        if ($row['enrollment_status_name'] !== 'Записан') {
            throw new RuntimeException('Студентът не е активно записан по курса/семестъра.');
        }
        $chk = $this->pdo->prepare('SELECT teacher_assignment_id FROM teacher_assignments WHERE open_course_id = :oc AND teacher_id = :tid');
        $chk->execute(['oc' => $row['open_course_id'], 'tid' => $teacherId]);
        if (!$chk->fetchColumn()) {
            throw new RuntimeException('Преподавателят не води този курс.');
        }
        $call = $this->pdo->prepare('CALL sp_save_grade(:es, :tid, :uid, :grade, :reason)');
        $call->execute([
            'es' => $enrollmentSubjectId,
            'tid' => $teacherId,
            'uid' => $userId,
            'grade' => $grade,
            'reason' => trim($reason),
        ]);
        while ($call->nextRowset()) {
        }
        $call->closeCursor();
    }

    public function annulGradeViaProcedure($gradeId, $userId, $reason, $teacherId = 0)
    {
        if ($gradeId <= 0) {
            throw new RuntimeException('Невалидна оценка.');
        }
        if ($teacherId > 0) {
            $stmt = $this->pdo->prepare(
                'SELECT es.open_course_id
                 FROM grades g
                 JOIN enrollment_subjects es ON (es.enrollment_subject_id = g.enrollment_subject_id)
                 WHERE g.grade_id = :gid'
            );
            $stmt->execute(['gid' => $gradeId]);
            $row = $stmt->fetch();
            if ($row) {
                $chk = $this->pdo->prepare('SELECT teacher_assignment_id FROM teacher_assignments WHERE open_course_id = :oc AND teacher_id = :tid');
                $chk->execute(['oc' => $row['open_course_id'], 'tid' => $teacherId]);
                if (!$chk->fetchColumn()) {
                    throw new RuntimeException('Преподавателят не води този курс - анулирането е отказано.');
                }
            }
        }
        $call = $this->pdo->prepare('CALL sp_annul_grade(:gid, :uid, :reason)');
        $call->execute(['gid' => $gradeId, 'uid' => $userId, 'reason' => trim($reason)]);
        while ($call->nextRowset()) {
        }
        $call->closeCursor();
    }

    public function getGradeHistory()
    {
        return $this->pdo->query(
            'SELECT gh.grade_history_id, st.faculty_number, st.student_name, sub.subject_name, sem.semester_name,
                    a.action_name, gh.old_grade, gh.new_grade, gh.reason, u.Username AS changed_by, gh.changed_at
             FROM grade_history gh
             JOIN action_grade_history a ON (a.action_id = gh.action_id)
             JOIN Users u ON (u.User_ID = gh.changed_by_user_id)
             JOIN enrollment_subjects es ON (es.enrollment_subject_id = gh.enrollment_subject_id)
             JOIN semester_enrollments se ON (se.semester_enrollment_ID = es.semester_enrollment_id)
             JOIN Students st ON (st.Student_ID = se.student_id)
             JOIN semesters sem ON (sem.semester_id = se.semester_id)
             JOIN open_courses oc ON (oc.open_course_id = es.open_course_id)
             JOIN subjects sub ON (sub.subject_id = oc.subject_id)
             ORDER BY gh.grade_history_id DESC'
        )->fetchAll();
    }

    public function getScholarships($studentId = 0)
    {
        $sql = 'SELECT sa.application_id, sa.application_status_id, sa.gpa, sa.reviewer_comment,
                       sa.created_at, sa.reviewed_at, st.faculty_number, st.student_name,
                       sem.semester_name, se.course, sas.status_name, u.Username AS reviewer_name
                FROM scholarship_applications sa
                JOIN semester_enrollments se ON (se.semester_enrollment_ID = sa.semester_enrollment_id)
                JOIN Students st ON (st.Student_ID = se.student_id)
                JOIN semesters sem ON (sem.semester_id = se.semester_id)
                JOIN scholarship_application_status sas ON (sas.application_status_id = sa.application_status_id)
                LEFT JOIN Users u ON (u.User_ID = sa.reviewer_user_id)';
        if ($studentId > 0) {
            $sql .= ' WHERE se.student_id = :sid ORDER BY sa.application_id DESC';
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['sid' => $studentId]);
            return $stmt->fetchAll();
        }
        $sql .= ' ORDER BY sa.application_id DESC';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function applyForScholarship($semesterEnrollmentId, $ownerStudentId = 0)
    {
        if ($semesterEnrollmentId <= 0) {
            throw new RuntimeException('Изберете семестриално записване.');
        }
        $stmtSe = $this->pdo->prepare('SELECT student_id FROM semester_enrollments WHERE semester_enrollment_ID = :id');
        $stmtSe->execute(['id' => $semesterEnrollmentId]);
        $owner = $stmtSe->fetchColumn();
        if (!$owner) {
            throw new RuntimeException('Невалидно семестриално записване.');
        }
        if ($ownerStudentId > 0 && $owner != $ownerStudentId) {
            throw new RuntimeException('Нямате права да подавате заявление за друг студент.');
        }

        $stmtAvg = $this->pdo->prepare(
            'SELECT ROUND(AVG(g.grade), 2)
             FROM enrollment_subjects es
             JOIN grades g ON (g.enrollment_subject_id = es.enrollment_subject_id)
             WHERE es.semester_enrollment_id = :se'
        );
        $stmtAvg->execute(['se' => $semesterEnrollmentId]);
        $gpa = $stmtAvg->fetchColumn();
        if ($gpa === false || $gpa === null) {
            throw new RuntimeException('Нямате оценени дисциплини за това записване.');
        }
        if ($gpa < 4.00) {
            throw new RuntimeException('Изисква се среден успех минимум 4.00 за семестъра.');
        }

        $stmtSt = $this->pdo->prepare('SELECT application_status_id FROM scholarship_application_status WHERE status_name = :name');
        $stmtSt->execute(['name' => 'Чакаща']);
        $statusId = $stmtSt->fetchColumn();
        if (!$statusId) {
            throw new RuntimeException('Липсва статус „Чакаща“ в справочника.');
        }

        try {
            $ins = $this->pdo->prepare(
                'INSERT INTO scholarship_applications (semester_enrollment_id, gpa, application_status_id)
                 VALUES (:se, :gpa, :st)'
            );
            $ins->execute(['se' => $semesterEnrollmentId, 'gpa' => $gpa, 'st' => $statusId]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Вече има подадено заявление за този семестър.');
            }
            throw $e;
        }
    }

    public function reviewScholarship($applicationId, $reviewerUserId, $decision, $comment)
    {
        if ($applicationId <= 0) {
            throw new RuntimeException('Невалидно заявление.');
        }
        if (!in_array($decision, ['Одобрена', 'Отхвърлена'], true)) {
            throw new RuntimeException('Невалидно решение.');
        }
        $trimmed = trim($comment);
        if (mb_strlen($trimmed) < 3 || mb_strlen($trimmed) > 255) {
            throw new RuntimeException('Мотивът трябва да е между 3 и 255 символа.');
        }
        $stmtSt = $this->pdo->prepare('SELECT application_status_id FROM scholarship_application_status WHERE status_name = :name');
        $stmtSt->execute(['name' => $decision]);
        $statusId = $stmtSt->fetchColumn();
        $stmtPend = $this->pdo->prepare('SELECT application_status_id FROM scholarship_application_status WHERE status_name = :name');
        $stmtPend->execute(['name' => 'Чакаща']);
        $pendingId = $stmtPend->fetchColumn();
        if (!$statusId || !$pendingId) {
            throw new RuntimeException('Липсват статуси в справочника.');
        }
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare('SELECT application_status_id FROM scholarship_applications WHERE application_id = :id FOR UPDATE');
            $stmt->execute(['id' => $applicationId]);
            $row = $stmt->fetch();
            if (!$row) {
                throw new RuntimeException('Заявлението не съществува.');
            }
            if ($row['application_status_id'] != $pendingId) {
                throw new RuntimeException('Заявлението вече е обработено.');
            }
            $upd = $this->pdo->prepare(
                'UPDATE scholarship_applications
                 SET application_status_id = :st, reviewer_user_id = :uid, reviewer_comment = :c, reviewed_at = NOW()
                 WHERE application_id = :id'
            );
            $upd->execute(['st' => $statusId, 'uid' => $reviewerUserId, 'c' => $trimmed, 'id' => $applicationId]);
            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function updateTeacher($id, $name, $phone, $departmentId, $titleId)
    {
        $trimmed = trim($name);
        if ($id <= 0) {
            throw new RuntimeException('Невалиден преподавател.');
        }
        if (mb_strlen($trimmed) < 3 || mb_strlen($trimmed) > 30) {
            throw new RuntimeException('Името на преподавателя трябва да е 3-30 символа.');
        }
        if ($departmentId <= 0 || $titleId <= 0) {
            throw new RuntimeException('Изберете катедра и академична длъжност.');
        }
        $cleanPhone = trim($phone);
        if ($cleanPhone === '') {
            $cleanPhone = null;
        } elseif (mb_strlen($cleanPhone) > 30 || !ctype_digit(str_replace(['+', '-', ' '], '', $cleanPhone))) {
            throw new RuntimeException('Невалиден телефонен номер.');
        }
        $chk = $this->pdo->prepare('SELECT teacher_id FROM teachers WHERE teacher_id = :id LIMIT 1');
        $chk->execute(['id' => $id]);
        if (!$chk->fetchColumn()) {
            throw new RuntimeException('Преподавателят не е намерен.');
        }
        try {
            $stmt = $this->pdo->prepare('UPDATE teachers SET teacher_name = :n, phone_number = :p, department_id = :dept, academic_title_id = :title WHERE teacher_id = :id');
            $stmt->execute(['n' => $trimmed, 'p' => $cleanPhone, 'dept' => $departmentId, 'title' => $titleId, 'id' => $id]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Избраната катедра или академична длъжност не съществува.');
            }
            throw $e;
        }
    }
    public function deleteTeacher($id)
    {
        if ($id <= 0) {
            throw new RuntimeException('Невалиден преподавател.');
        }
        $stmt = $this->pdo->prepare('SELECT user_id FROM teachers WHERE teacher_id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $userId = $stmt->fetchColumn();
        if ($userId === false) {
            throw new RuntimeException('Преподавателят не е намерен.');
        }
        $this->pdo->beginTransaction();
        try {
            $delT = $this->pdo->prepare('DELETE FROM teachers WHERE teacher_id = :id');
            $delT->execute(['id' => $id]);
            $delU = $this->pdo->prepare('DELETE FROM Users WHERE User_ID = :uid');
            $delU->execute(['uid' => $userId]);
            $this->pdo->commit();
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Преподавателят има назначения, оценки или записи в журналите - не може да бъде изтрит.');
            }
            throw $e;
        }
    }
    public function updateDepartment($id, $name)
    {
        $trimmed = trim($name);
        if ($id <= 0) {
            throw new RuntimeException('Невалидна катедра.');
        }
        if (mb_strlen($trimmed) < 2 || mb_strlen($trimmed) > 100) {
            throw new RuntimeException('Името на катедрата трябва да е 2-100 символа.');
        }
        try {
            $stmt = $this->pdo->prepare('UPDATE departments SET department_name = :name WHERE department_ID = :id');
            $stmt->execute(['name' => $trimmed, 'id' => $id]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Такава катедра вече съществува.');
            }
            throw $e;
        }
    }
    public function deleteDepartment($id)
    {
        if ($id <= 0) {
            throw new RuntimeException('Невалидна катедра.');
        }
        try {
            $del = $this->pdo->prepare('DELETE FROM departments WHERE department_ID = :id');
            $del->execute(['id' => $id]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Катедрата има специалности, дисциплини или преподаватели - не може да бъде изтрита.');
            }
            throw $e;
        }
    }
    
    public function updateSpecialty($id, $departmentId, $name)
    {
        $trimmed = trim($name);
        if ($id <= 0 || $departmentId <= 0) {
            throw new RuntimeException('Изберете валидна специалност и катедра.');
        }
        if (mb_strlen($trimmed) < 2 || mb_strlen($trimmed) > 100) {
            throw new RuntimeException('Името на специалността трябва да е 2-100 символа.');
        }
        try {
            $stmt = $this->pdo->prepare('UPDATE specialties SET department_id = :dept, specialty_name = :name WHERE specialty_ID = :id');
            $stmt->execute(['dept' => $departmentId, 'name' => $trimmed, 'id' => $id]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Избраната катедра не съществува.');
            }
            throw $e;
        }
    }

        public function deleteSpecialty($id)
    {
        if ($id <= 0) {
            throw new RuntimeException('Невалидна специалност.');
        }
        try {
            $del = $this->pdo->prepare('DELETE FROM specialties WHERE specialty_ID = :id');
            $del->execute(['id' => $id]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new RuntimeException('В специалността има записани студенти - не може да бъде изтрита.');
            }
            throw $e;
        }
    }
    public function updateSubject($id, $name, $departmentId, $credits)
    {
        $trimmed = trim($name);
        if ($id <= 0 || $departmentId <= 0) {
            throw new RuntimeException('Изберете валидна дисциплина и катедра.');
        }
        if (mb_strlen($trimmed) < 2 || mb_strlen($trimmed) > 30) {
            throw new RuntimeException('Името на дисциплината трябва да е 2-30 символа.');
        }
        if ($credits < 1 || $credits > 15) {
            throw new RuntimeException('Кредитите трябва да са между 1 и 15.');
        }
        try {
            $stmt = $this->pdo->prepare('UPDATE subjects SET department_id = :dept, subject_name = :n, credits = :cr WHERE subject_id = :id');
            $stmt->execute(['dept' => $departmentId, 'n' => $trimmed, 'cr' => $credits, 'id' => $id]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Избраната катедра не съществува.');
            }
            throw $e;
        }
    }
    public function deleteSubject($id)
    {
        if ($id <= 0) {
            throw new RuntimeException('Невалидна дисциплина.');
        }
        try {
            $del = $this->pdo->prepare('DELETE FROM subjects WHERE subject_id = :id');
            $del->execute(['id' => $id]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Дисциплината участва в отворени курсове - не може да бъде изтрита.');
            }
            throw $e;
        }
    }
    public function updateSemester($id, $name)
    {
        $trimmed = trim($name);
        if ($id <= 0) {
            throw new RuntimeException('Невалиден семестър.');
        }
        if (mb_strlen($trimmed) < 2 || mb_strlen($trimmed) > 30) {
            throw new RuntimeException('Името на семестъра трябва да е 2-30 символа.');
        }
        try {
            $stmt = $this->pdo->prepare('UPDATE semesters SET semester_name = :name WHERE semester_id = :id');
            $stmt->execute(['name' => $trimmed, 'id' => $id]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Такъв семестър вече съществува.');
            }
            throw $e;
        }
    }
    
    public function deleteSemester($id)
    {
        if ($id <= 0) {
            throw new RuntimeException('Невалиден семестър.');
        }
        try {
            $del = $this->pdo->prepare('DELETE FROM semesters WHERE semester_id = :id');
            $del->execute(['id' => $id]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Семестърът има курсове или записвания - не може да бъде изтрит.');
            }
            throw $e;
        }
    }
        public function removeOpenCourse($id)
    {
        if ($id <= 0) {
            throw new RuntimeException('Невалиден отворен курс.');
        }
        try {
            $del = $this->pdo->prepare('DELETE FROM open_courses WHERE open_course_id = :id');
            $del->execute(['id' => $id]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Курсът има записани студенти или назначен преподавател - не може да бъде премахнат.');
            }
            throw $e;
        }
    }
}