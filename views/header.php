<?php
function e($value)
{
    if ($value === null) {
        return '';
    }
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="bg">
<head>
<meta charset="UTF-8">
<title>Университет - Академична система</title>
<style>
body { font-family: Arial, sans-serif; margin: 0; background: #f8fafc; color: #0f172a; }
header { background: #1e3a5f; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; }
nav a { color: #e2e8f0; text-decoration: none; margin-right: 14px; font-size: 14px; }
nav a:hover { text-decoration: underline; }
main { max-width: 1120px; margin: 24px auto; padding: 0 20px; }
.card { background: #fff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 18px; margin-bottom: 18px; }
table { width: 100%; border-collapse: collapse; margin-top: 10px; }
th, td { border-bottom: 1px solid #e2e8f0; padding: 8px 10px; text-align: left; font-size: 14px; }
th { background: #f1f5f9; }
input, select { padding: 7px 10px; border: 1px solid #cbd5e1; border-radius: 4px; margin-right: 8px; }
button { background: #1e3a5f; color: #fff; border: none; padding: 8px 14px; border-radius: 4px; cursor: pointer; }
.alert-err { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 10px; border-radius: 4px; margin-bottom: 14px; }
.alert-ok { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; padding: 10px; border-radius: 4px; margin-bottom: 14px; }
</style>
</head>
<body>
<header>
<div><strong>Университет</strong></div>
<?php if (!empty($user)) { ?>
<nav>
<a href="index.php?page=dashboard">Табло</a>
<?php if ($user['role'] === 'admin') { ?>
<a href="index.php?page=departments">Катедри и специалности</a>
<a href="index.php?page=subjects">Дисциплини и курсове</a>
<a href="index.php?page=register">Регистрация</a>
<a href="index.php?page=transfers">Статуси и заверки</a>
<a href="index.php?page=reports">Справки</a>
<?php } ?>
<?php if ($user['role'] !== 'student') { ?>
<a href="index.php?page=students">Студенти</a>
<a href="index.php?page=history">Журнали</a>
<?php } ?>
<a href="index.php?page=enrollments">Записвания</a>
<a href="index.php?page=grades">Оценки</a>

<?php if ($user['role'] !== 'teacher') { ?>
<a href="index.php?page=scholarships">Стипендии</a>
<?php } ?>
<a href="index.php?page=logout">Изход (<?= e($user['username']) ?>)</a>
</nav>
<?php } ?>
</header>
<main>
<?php if (!empty($error)) { ?><div class="alert-err"><?= e($error) ?></div><?php } ?>
<?php if (!empty($success)) { ?><div class="alert-ok"><?= e($success) ?></div><?php } ?>