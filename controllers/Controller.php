<?php
include_once("models/AuthModel.php");
include_once("models/AcademicModel.php");
include_once("models/ReportModel.php");

class Controller
{
    private AuthModel $auth;
    private AcademicModel $academic;
    private ReportModel $reports;

    private $pageRoles = [
        'login'        => '*',
        'logout'       => '*',
        'dashboard'    => 'admin,teacher,student',
        'departments'  => 'admin',
        'subjects'     => 'admin',
        'register'     => 'admin',
        'students'     => 'admin,teacher',
        'enrollments'  => 'admin,teacher,student',
        'grades'       => 'admin,teacher,student',
        'history'      => 'admin,teacher',
        'reports'      => 'admin',
        'scholarships' => 'admin,student',
        'transfers'    => 'admin',
    ];

    private $allowedViews = ['login', 'dashboard', 'departments', 'subjects', 'students', 'register', 'enrollments', 'transfers', 'grades', 'scholarships', 'history', 'reports'];

    public function __construct(PDO $pdo)
    {
        $this->auth = new AuthModel($pdo);
        $this->academic = new AcademicModel($pdo);
        $this->reports = new ReportModel($pdo);
    }

    private function post($key)
    {
        if (isset($_POST[$key])) {
            return $_POST[$key];
        }
        return '';
    }

    public function invoke()
    {
        $page = 'dashboard';
        if (isset($_GET['page'])) {
            $page = $_GET['page'];
        }
        if (!isset($this->pageRoles[$page])) {
            $page = 'dashboard';
        }

        $user = $this->auth->currentUser();
        $csrfToken = $this->auth->csrfToken();
        $error = null;
        $success = null;

        $roles = $this->pageRoles[$page];
        if ($roles !== '*') {
            if (!$user) {
                header('Location: index.php?page=login');
                exit;
            }
            $this->auth->requireRole(explode(',', $roles));
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->auth->verifyCsrf($this->post('csrf_token'))) {
                http_response_code(403);
                die('Невалиден CSRF защитен маркер.');
            }
        }

        if ($page === 'logout') {
            $this->auth->logout();
            header('Location: index.php?page=login');
            exit;
        }

        if ($page === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($this->auth->login($this->post('username'), $this->post('password'))) {
                header('Location: index.php?page=dashboard');
                exit;
            }
            $error = 'Грешно потребителско име или парола.';
        }

        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user) {
                if ($page === 'departments') {
                    if (isset($_POST['add_department'])) {
                        $this->academic->addDepartment($this->post('department_name'));
                        $success = 'Катедрата е добавена.';
                    }
                    if (isset($_POST['add_specialty'])) {
                        $this->academic->addSpecialty($this->post('department_id'), $this->post('specialty_name'));
                        $success = 'Специалността е добавена.';
                    }
                    if (isset($_POST['update_teacher'])) {
                        $this->academic->updateTeacher($this->post('teacher_id'),$this->post('teacher_name'),$this->post('phone_number'),$this->post('department_id'),$this->post('academic_title_id'));
                        $success = 'Данните на преподавателя са обновени.';
                    }
                    if (isset($_POST['delete_teacher'])) {
                        $this->academic->deleteTeacher($this->post('teacher_id'));
                        $success = 'Преподавателят е изтрит.';
                    }
                    if (isset($_POST['update_department'])) {
                        $this->academic->updateDepartment($this->post('department_id'), $this->post('department_name'));
                        $success = 'Катедрата е обновена.';
                    }
                    if (isset($_POST['delete_department'])) {
                        $this->academic->deleteDepartment($this->post('department_id'));
                        $success = 'Катедрата е изтрита.';
                    }
                    if (isset($_POST['update_specialty'])) {
                        $this->academic->updateSpecialty($this->post('specialty_id'), $this->post('department_id'), $this->post('specialty_name'));
                        $success = 'Специалността е обновена.';
                    }
                    if (isset($_POST['delete_specialty'])) {
                        $this->academic->deleteSpecialty($this->post('specialty_id'));
                        $success = 'Специалността е изтрита.';
                    }
                }

                if ($page === 'subjects') {
                    if (isset($_POST['add_subject'])) {
                        $this->academic->addSubject($this->post('subject_name'), $this->post('department_id'), $this->post('credits'));
                        $success = 'Дисциплината е добавена.';
                    }
                    if (isset($_POST['add_semester'])) {
                        $this->academic->addSemester($this->post('semester_name'));
                        $success = 'Семестърът е добавен.';
                    }
                    if (isset($_POST['add_open_course'])) {
                        $this->academic->addOpenCourse($this->post('subject_id'), $this->post('semester_id'));
                        $success = 'Курсът е отворен за семестъра.';
                    }
                    if (isset($_POST['assign_teacher'])) {
                        $this->academic->assignTeacherToOpenCourse($this->post('teacher_id'), $this->post('open_course_id'));
                        $success = 'Преподавателят е назначен към курса.';
                    }
                    if (isset($_POST['remove_assignment'])) {
                        $this->academic->removeTeacherAssignment($this->post('assignment_id'));
                        $success = 'Назначението е премахнато.';
                    }
                    if (isset($_POST['update_subject'])) {
                        $this->academic->updateSubject($this->post('subject_id'), $this->post('subject_name'), $this->post('department_id'), $this->post('credits'));
                        $success = 'Дисциплината е обновена.';
                    }
                    if (isset($_POST['delete_subject'])) {
                        $this->academic->deleteSubject($this->post('subject_id'));
                        $success = 'Дисциплината е изтрита.';
                    }
                    if (isset($_POST['update_semester'])) {
                        $this->academic->updateSemester($this->post('semester_id'), $this->post('semester_name'));
                        $success = 'Семестърът е обновен.';
                    }
                    if (isset($_POST['delete_semester'])) {
                        $this->academic->deleteSemester($this->post('semester_id'));
                        $success = 'Семестърът е изтрит.';
                    }
                    if (isset($_POST['remove_open_course'])) {
                        $this->academic->removeOpenCourse($this->post('open_course_id'));
                        $success = 'Отвореният курс е премахнат.';
                    }
                }
                if ($page === 'register') {
                    $this->auth->registerUser($_POST);
                    $success = 'Потребителят е регистриран успешно.';
                }
                if ($page === 'dashboard' && isset($_POST['change_password'])) {
                    $this->auth->changePassword(
                        $user['user_id'],
                        $this->post('current_password'),
                        $this->post('new_password'),
                        $this->post('confirm_password')
                    );
                    $success = 'Паролата е сменена успешно.';
                }
                if ($page === 'students') {
                    $this->auth->requireRole(['admin']);
                    if (isset($_POST['delete_student'])) {
                        $this->academic->deleteStudent($this->post('student_id'));
                        $success = 'Студентът е изтрит.';
                    } else {
                        $this->academic->updateStudent(
                            $this->post('student_id'),
                            $this->post('student_name'),
                            $this->post('phone_number'),
                            $this->post('specialty_id')
                        );
                        $success = 'Данните на студента са обновени.';
                    }
                }
                if ($page === 'enrollments') {
                    $this->auth->requireRole(['admin']);
                    $sid = $this->post('student_id');
                    $this->academic->enrollStudent($sid, $this->post('open_course_id'), $this->post('course'), $user['user_id']);
                    $success = 'Записването е потвърдено (транзакция).';
                }
                if ($page === 'transfers') {
                    $this->academic->changeEnrollmentStatus(
                        $this->post('semester_enrollment_id'),
                        $this->post('new_status_id'),
                        $user['user_id'],
                        $this->post('reason')
                    );
                    $success = 'Статусът е променен и записан в журнала.';
                }
                if ($page === 'grades') {
                    $this->auth->requireRole(['admin', 'teacher']);
                    if (isset($_POST['annul_grade'])) {
                        $tid = 0;
                        if ($user['role'] === 'teacher') {
                            $tid = $user['teacher_id'];
                        }
                        $this->academic->annulGradeViaProcedure($this->post('grade_id'), $user['user_id'], $this->post('reason'), $tid);
                        $success = 'Оценката е анулирана със запазване на историята.';
                    } else {
                        $tid = $this->post('teacher_id');
                        if ($user['role'] === 'teacher') {
                            $tid = $user['teacher_id'];
                        }
                        $this->academic->saveGradeViaProcedure(
                            $this->post('enrollment_subject_id'),
                            $tid,
                            $user['user_id'],
                            $this->post('grade'),
                            $this->post('reason')
                        );
                        $success = 'Оценката е записана чрез sp_save_grade.';
                    }
                }
                if ($page === 'scholarships') {
                    if (isset($_POST['apply_scholarship'])) {
                        $this->auth->requireRole(['student']);                        
                        $this->academic->applyForScholarship($this->post('semester_enrollment_id'), $user['student_id']);
                        $success = 'Заявлението за стипендия е подадено.';
                    }
                    if (isset($_POST['review_scholarship'])) {
                        $this->auth->requireRole(['admin']);
                        $this->academic->reviewScholarship(
                            $this->post('application_id'),
                            $user['user_id'],
                            $this->post('decision'),
                            $this->post('comment')
                        );
                        $success = 'Решението по стипендията е записано.';
                    }
                }
            }
        } catch (Throwable $e) {
            $error = $e->getMessage();
        }

        if (!in_array($page, $this->allowedViews, true)) {
            $page = 'dashboard';
        }

        if ($page === 'dashboard') {
            $courses = $this->academic->getOpenCourses();
        }
        if ($page === 'departments') {
            $departments = $this->academic->getDepartments();
            $specialties = $this->academic->getSpecialties();
            $teachers = $this->academic->getTeachers();
            $titles = $this->academic->getAcademicTitles();
        }
        if ($page === 'subjects') {
            $subjects = $this->academic->getSubjects();
            $departments = $this->academic->getDepartments();
            $semesters = $this->academic->getSemesters();
            $teachers = $this->academic->getTeachers();
            $courses = $this->academic->getOpenCourses();
            $assignments = $this->academic->getTeacherAssignments();
        }
        if ($page === 'students') {
            $search = '';
            if (isset($_GET['search'])) {
                $search = $_GET['search'];
            }
            $specFilter = 0;
            if (isset($_GET['specialty_id'])) {
                $specFilter = $_GET['specialty_id'];
            }
            $pageNum = 1;
            if (isset($_GET['p'])) {
                $pageNum = $_GET['p'];
            }
            $paged = $this->academic->getStudentsPaginated($search, $specFilter, $pageNum, 5);
            $specialties = $this->academic->getSpecialties();
        }
        if ($page === 'register') {
            $specialties = $this->academic->getSpecialties();
            $departments = $this->academic->getDepartments();
            $titles = $this->academic->getAcademicTitles();
        }
        if ($page === 'enrollments') {
            $studentFilter = 0;
            if ($user['role'] === 'student') {
                $studentFilter = $user['student_id'];
            }
            $enrollments = $this->academic->getSemesterEnrollments($studentFilter);
            $subjects = $this->academic->getEnrollmentSubjects($studentFilter);
            $students = [];
            $semesters = [];
            $openCourses = [];
            $selectedSemesterId = 0;
            if ($user['role'] === 'admin') {
                $semesters = $this->academic->getSemesters();
                if (isset($semesters[0]['semester_id'])) {
                    $selectedSemesterId = $semesters[0]['semester_id'];
                }
                if (isset($_GET['semester_id'])) {
                    $selectedSemesterId = $_GET['semester_id'];
                }
                $openCourses = $this->academic->getOpenCourses($selectedSemesterId);
                    $students = $this->academic->getStudentsList();
            }
        }
        if ($page === 'transfers') {
            $enrollments = $this->academic->getSemesterEnrollments(0);
            $statuses = $this->academic->getEnrollmentStatuses();
            $history = $this->academic->getEnrollmentHistory();
        }
        if ($page === 'grades') {
            $studentFilter = 0;
            $teacherFilter = 0;
            if ($user['role'] === 'student') {
                $studentFilter = $user['student_id'];
            }
            if ($user['role'] === 'teacher') {
                $teacherFilter = $user['teacher_id'];
            }
            $rows = $this->academic->getEnrollmentSubjects($studentFilter, $teacherFilter);
            $teachers = $this->academic->getTeachers();
        }
        if ($page === 'scholarships') {
            $studentFilter = 0;
            $enrollments = [];
            if ($user['role'] === 'student') {
                $studentFilter = $user['student_id'];
                $enrollments = $this->academic->getSemesterEnrollments($studentFilter);
            }
            $apps = $this->academic->getScholarships($studentFilter);
        }
        if ($page === 'history') {
            $gradeHistory = $this->academic->getGradeHistory();
            $enrollmentHistory = $this->academic->getEnrollmentHistory();
        }
        if ($page === 'reports') {
            $semesters = $this->academic->getSemesters();
            $students = $this->academic->getStudentsList();
            $semId = 0;
            if (isset($semesters[0]['semester_id'])) {
                $semId = $semesters[0]['semester_id'];
            }
            if (isset($_GET['semester_id'])) {
                $semId = $_GET['semester_id'];
            }
            $studId = 0;
            if (isset($students[0]['student_id'])) {
                $studId = $students[0]['student_id'];
            }
            if (isset($_GET['student_id'])) {
                $studId = $_GET['student_id'];
            }
            $r1 = $this->reports->report1StudentTranscript($studId);
            $r2 = $this->reports->report2AvgBySpecialty($semId);
            $r3 = $this->reports->report3AvgByCourseAndSpecialty();
            $r4 = $this->reports->report4HonorsStudents();
            $r5 = $this->reports->report5TeacherWorkload();
            $r6 = $this->reports->report6UngradedOver30Days();
            $r7 = $this->reports->report7UncoveredCredits();
            $r8 = $this->reports->report8ScholarshipSummary();
        }

        include("views/" . $page . ".php");
    }
}