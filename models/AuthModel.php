<?php
class AuthModel
{
    private PDO $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    private function value($data, $key)
    {
        if (isset($data[$key])) {
            return $data[$key];
        }
        return '';
    }

    public function csrfToken()
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
        }
        return $_SESSION['csrf_token'];
    }

    public function verifyCsrf($token)
    {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    public function isValidEmail($email)
    {
        return filter_var(trim($email), FILTER_VALIDATE_EMAIL) !== false;
    }


    public function login($username, $password)
    {
        $stmt = $this->pdo->prepare(
            'SELECT u.User_ID, u.Username, u.Password_hash, r.role_name
             FROM Users u
             JOIN user_roles r ON (r.role_id = u.role_id)
             WHERE u.Username = :username LIMIT 1'
        );
        $stmt->execute(['username' => trim($username)]);
        $row = $stmt->fetch();
        if ($row && password_verify($password, $row['Password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $row['User_ID'];
            $_SESSION['username'] = $row['Username'];
            $_SESSION['role'] = $row['role_name'];
            $_SESSION['student_id'] = $this->findStudentIdByUserId($row['User_ID']);
            $_SESSION['teacher_id'] = $this->findTeacherIdByUserId($row['User_ID']);
            return true;
        }
        return false;
    }

    public function currentUser()
    {
        if (empty($_SESSION['user_id'])) {
            return null;
        }
        $user = [
            'user_id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'role' => $_SESSION['role'],
            'student_id' => null,
            'teacher_id' => null,
        ];
        if (isset($_SESSION['student_id'])) {
            $user['student_id'] = $_SESSION['student_id'];
        }
        if (isset($_SESSION['teacher_id'])) {
            $user['teacher_id'] = $_SESSION['teacher_id'];
        }
        return $user;
    }

    public function requireRole(array $allowedRoles)
    {
        $user = $this->currentUser();
        if (!$user || !in_array($user['role'], $allowedRoles, true)) {
            http_response_code(403);
            die('Нямате права за достъп до тази страница.');
        }
        return $user;
    }

    public function logout()
    {
        $_SESSION = [];
        session_destroy();
    }


    public function registerUser(array $data)
    {
        $role = trim($this->value($data, 'role'));
        if ($role === '') {
            $role = 'student';
        }
        if (!in_array($role, ['student', 'teacher', 'admin'], true)) {
            throw new RuntimeException('Невалидна роля.');
        }

        $username = trim($this->value($data, 'username'));
        $email = trim($this->value($data, 'email'));
        $password = $this->value($data, 'password');
        if (strlen($username) < 3 || strlen($username) > 30 || str_contains($username, ' ')) {
            throw new RuntimeException('Потребителското име трябва да е 3-30 символа без интервали.');
        }
        if (!$this->isValidEmail($email) || strlen($email) > 30) {
            throw new RuntimeException('Невалиден имейл адрес (макс. 30 символа).');
        }
        if (strlen($password) < 6) {
            throw new RuntimeException('Паролата трябва да е поне 6 символа.');
        }

        $studentName = trim($this->value($data, 'student_name'));
        $facultyNumber = trim($this->value($data, 'faculty_number'));
        $specialtyId = $this->value($data, 'specialty_id');
        $teacherName = trim($this->value($data, 'teacher_name'));
        $departmentId = $this->value($data, 'department_id');
        $academicTitleId = $this->value($data, 'academic_title_id');

        if ($role === 'student') {
            if (mb_strlen($studentName) < 3 || mb_strlen($studentName) > 30) {
                throw new RuntimeException('Името на студента трябва да е 3-30 символа.');
            }
            if ($facultyNumber === '') {
                throw new RuntimeException('Въведете факултетен номер.');
            }
            if ($specialtyId <= 0) {
                throw new RuntimeException('Изберете специалност.');
            }
        } elseif ($role === 'teacher') {
            if (mb_strlen($teacherName) < 3 || mb_strlen($teacherName) > 30) {
                throw new RuntimeException('Името на преподавателя трябва да е 3-30 символа.');
            }
            if ($departmentId <= 0 || $academicTitleId <= 0) {
                throw new RuntimeException('Изберете катедра и академична длъжност.');
            }
        }

        $this->pdo->beginTransaction();
        try {
            $stmtRole = $this->pdo->prepare('SELECT role_id FROM user_roles WHERE role_name = :r LIMIT 1');
            $stmtRole->execute(['r' => $role]);
            $roleId = $stmtRole->fetchColumn();
            if (!$roleId) {
                throw new RuntimeException('Ролята не е намерена в системата.');
            }

            $stmtU = $this->pdo->prepare('INSERT INTO Users (Username, Password_hash, email, role_id) VALUES (:u, :p, :e, :r)');
            $stmtU->execute([
                'u' => $username,
                'p' => password_hash($password, PASSWORD_BCRYPT),
                'e' => $email,
                'r' => $roleId,
            ]);
            $userId = $this->pdo->lastInsertId();

            if ($role === 'student') {
                $stmtS = $this->pdo->prepare(
                    'INSERT INTO Students (User_id, Specialty_ID, faculty_number, student_name)
                     VALUES (:uid, :sp, :fn, :name)'
                );
                $stmtS->execute(['uid' => $userId, 'sp' => $specialtyId, 'fn' => $facultyNumber, 'name' => $studentName]);
            } elseif ($role === 'teacher') {
                $stmtT = $this->pdo->prepare(
                    'INSERT INTO teachers (user_id, department_id, academic_title_id, teacher_name)
                     VALUES (:uid, :dept, :title, :name)'
                );
                $stmtT->execute(['uid' => $userId, 'dept' => $departmentId, 'title' => $academicTitleId, 'name' => $teacherName]);
            }
            $this->pdo->commit();
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Потребителят вече съществува.');
            }
            throw $e;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    private function findStudentIdByUserId($userId)
    {
        $stmt = $this->pdo->prepare('SELECT Student_ID FROM Students WHERE User_id = :uid LIMIT 1');
        $stmt->execute(['uid' => $userId]);
        $val = $stmt->fetchColumn();
        if ($val !== false) {
            return $val;
        }
        return null;
    }

    private function findTeacherIdByUserId($userId)
    {
        $stmt = $this->pdo->prepare('SELECT teacher_id FROM teachers WHERE user_id = :uid LIMIT 1');
        $stmt->execute(['uid' => $userId]);
        $val = $stmt->fetchColumn();
        if ($val !== false) {
            return $val;
        }
        return null;
    }
    public function changePassword($userId, $currentPassword, $newPassword, $confirmPassword)
    {
        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            throw new RuntimeException('Попълнете всички полета за парола.');
        }
        if (strlen($newPassword) < 6) {
            throw new RuntimeException('Новата парола трябва да е поне 6 символа.');
        }
        if ($newPassword !== $confirmPassword) {
            throw new RuntimeException('Новата парола и потвърждението не съвпадат.');
        }
        if ($currentPassword === $newPassword) {
            throw new RuntimeException('Новата парола трябва да е различна от текущата.');
        }

        $stmt = $this->pdo->prepare('SELECT Password_hash FROM Users WHERE User_ID = :uid LIMIT 1');
        $stmt->execute(['uid' => $userId]);
        $hash = $stmt->fetchColumn();
        if (!$hash || !password_verify($currentPassword, $hash)) {
            throw new RuntimeException('Текущата парола е грешна.');
        }

        $upd = $this->pdo->prepare('UPDATE Users SET Password_hash = :p WHERE User_ID = :uid');
        $upd->execute([
            'p' => password_hash($newPassword, PASSWORD_BCRYPT),
            'uid' => $userId,
        ]);
    }
}