<?php
include_once("config.php");
include_once("models/AuthModel.php");
include_once("models/AcademicModel.php");

class UniversityTests
{
    private $pdo;
    private $auth;
    private $academic;
    private $passed = 0;
    private $failed = 0;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->auth = new AuthModel($pdo);
        $this->academic = new AcademicModel($pdo);
    }

    private function test1()
    {
        try {
            $old = $this->pdo->query('SELECT grade FROM grades WHERE enrollment_subject_id = 4')->fetchColumn();
            $histBefore = $this->pdo->query('SELECT COUNT(*) FROM grade_history WHERE enrollment_subject_id = 4')->fetchColumn();

            $this->academic->saveGradeViaProcedure(4, 1, 2, 5.50, 'Автотест оценка');

            $new = $this->pdo->query('SELECT grade FROM grades WHERE enrollment_subject_id = 4')->fetchColumn();
            $histAfter = $this->pdo->query('SELECT COUNT(*) FROM grade_history WHERE enrollment_subject_id = 4')->fetchColumn();

            $this->academic->saveGradeViaProcedure(4, 1, 2, $old, 'Възстановяване');

            if ($new == 5.50 && $histAfter > $histBefore) {
                $this->passed++;
                echo '[OK]   Тест 1: успешно sp_save_grade - оценката е записана и журналирана' . PHP_EOL;
            } else {
                $this->failed++;
                echo '[FAIL] Тест 1: оценката или журналът не са обновени' . PHP_EOL;
            }
        } catch (Throwable $e) {
            $this->failed++;
            echo '[FAIL] Тест 1: ' . $e->getMessage() . PHP_EOL;
        }
    }

    private function test2()
    {
        try {
            $before = $this->pdo->query('SELECT grade FROM grades WHERE enrollment_subject_id = 1')->fetchColumn();
            $refused = false;
            try {
                $this->academic->saveGradeViaProcedure(1, 1, 2, 6.50, 'Невалидна оценка');
            } catch (Throwable $e) {
                $refused = str_contains($e->getMessage(), 'между 2.00 и 6.00');
            }
            $after = $this->pdo->query('SELECT grade FROM grades WHERE enrollment_subject_id = 1')->fetchColumn();

            if ($refused && $before == $after) {
                $this->passed++;
                echo '[OK]   Тест 2: sp_save_grade отказва 6.50 и оценката е непроменена' . PHP_EOL;
            } else {
                $this->failed++;
                echo '[FAIL] Тест 2: отказът или непроменената стойност не са потвърдени' . PHP_EOL;
            }
        } catch (Throwable $e) {
            $this->failed++;
            echo '[FAIL] Тест 2: ' . $e->getMessage() . PHP_EOL;
        }
    }

    private function test3()
    {
        try {
            $emailOk = $this->auth->isValidEmail('student@tu-varna.bg') === true
                    && $this->auth->isValidEmail('nevaliden-email') === false;
            $refused = false;
            try {
                $this->auth->registerUser([
                    'role' => 'student',
                    'username' => 'test_dup_user',
                    'email' => 'test_dup@tu-varna.bg',
                    'password' => 'secret123',
                    'student_name' => 'Дублиран Студент',
                    'faculty_number' => '21621501',
                    'specialty_id' => 1,
                ]);
            } catch (Throwable $e) {
                $refused = str_contains($e->getMessage(), 'Потребителят вече съществува');
            }

            if ($emailOk && $refused) {
                $this->passed++;
                echo '[OK]   Тест 3: e-mail валидацията работи и дублиран фак. номер се отказва' . PHP_EOL;
            } else {
                $this->failed++;
                echo '[FAIL] Тест 3: валидаторите не се държат както се очаква' . PHP_EOL;
            }
        } catch (Throwable $e) {
            $this->failed++;
            echo '[FAIL] Тест 3: ' . $e->getMessage() . PHP_EOL;
        }
    }

    private function test4()
    {
        try {
            $refused = false;
            try {
                $this->academic->saveGradeViaProcedure(23, 2, 1, 5.00, 'Прекъснал семестър');
            } catch (Throwable $e) {
                $refused = str_contains($e->getMessage(), 'не е активно записан');
            }

            if ($refused) {
                $this->passed++;
                echo '[OK]   Тест 4: оценка при неактивно записване е отказана' . PHP_EOL;
            } else {
                $this->failed++;
                echo '[FAIL] Тест 4: оценката не беше отказана' . PHP_EOL;
            }
        } catch (Throwable $e) {
            $this->failed++;
            echo '[FAIL] Тест 4: ' . $e->getMessage() . PHP_EOL;
        }
    }

    private function test5()
    {
        try {
            $gradeId = $this->pdo->query('SELECT grade_id FROM grades WHERE enrollment_subject_id = 4')->fetchColumn();
            $value = $this->pdo->query('SELECT grade FROM grades WHERE enrollment_subject_id = 4')->fetchColumn();
            $histSql = "SELECT COUNT(*)
                        FROM grade_history gh
                        JOIN action_grade_history a ON (a.action_id = gh.action_id)
                        WHERE gh.enrollment_subject_id = 4 AND a.action_name = 'Анулирана оценка'";
            $before = $this->pdo->query($histSql)->fetchColumn();

            $this->academic->annulGradeViaProcedure($gradeId, 1, 'Анулиране от автотест');

            $left = $this->pdo->query('SELECT COUNT(*) FROM grades WHERE enrollment_subject_id = 4')->fetchColumn();
            $after = $this->pdo->query($histSql)->fetchColumn();

            $this->academic->saveGradeViaProcedure(4, 1, 2, $value, 'Възстановяване');

            if ($left == 0 && $after > $before) {
                $this->passed++;
                echo '[OK]   Тест 5: анулираната оценка е изтрита, но историята е запазена' . PHP_EOL;
            } else {
                $this->failed++;
                echo '[FAIL] Тест 5: изтриването или историята не са потвърдени' . PHP_EOL;
            }
        } catch (Throwable $e) {
            $this->failed++;
            echo '[FAIL] Тест 5: ' . $e->getMessage() . PHP_EOL;
        }
    }

    public function run()
    {
        $this->test1();
        $this->test2();
        $this->test3();
        $this->test4();
        $this->test5();

        echo PHP_EOL . 'Резултат: ' . $this->passed . ' успешни, ' . $this->failed . ' неуспешни (общо 5 теста).' . PHP_EOL;
        if ($this->failed > 0) {
            exit(1);
        }
    }
}

$tests = new UniversityTests($pdo);
$tests->run();