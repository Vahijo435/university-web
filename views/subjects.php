<?php include("header.php"); ?>
<div class="card">
<h2>Учебни дисциплини</h2>
<form method="post" action="index.php?page=subjects">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<input type="text" name="subject_name" maxlength="30" placeholder="Наименование" required>
<select name="department_id">
<?php foreach ($departments as $d) { ?>
<option value="<?= e($d['department_ID']) ?>"><?= e($d['department_name']) ?></option>
<?php } ?>
</select>
<input type="number" name="credits" min="1" max="15" value="5" style="width:70px" required>
<button type="submit" name="add_subject" value="1">Добави дисциплина</button>
</form>
<table>
<thead><tr><th>Дисциплина</th><th>Катедра</th><th>Кредити</th><th>Действия</th></tr></thead>
<tbody>
<?php foreach ($subjects as $s) { ?>
<tr>
<td><?= e($s['subject_name']) ?></td>
<td><?= e($s['department_name']) ?></td>
<td><?= e($s['credits']) ?></td>
<td>
<form method="post" action="index.php?page=subjects" style="display:inline">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<input type="hidden" name="subject_id" value="<?= e($s['subject_id']) ?>">
<input type="text" name="subject_name" value="<?= e($s['subject_name']) ?>" maxlength="30" size="16" required>
<select name="department_id">
<?php foreach ($departments as $d) { ?>
<?php
$selDept = '';
if ($s['department_id'] == $d['department_ID']) {
    $selDept = 'selected';
}
?>
<option value="<?= e($d['department_ID']) ?>" <?= $selDept ?>><?= e($d['department_name']) ?></option>
<?php } ?>
</select>
<input type="number" name="credits" value="<?= e($s['credits']) ?>" min="1" max="15" style="width:55px" required>
<button type="submit" name="update_subject" value="1">Запази</button>
</form>
<form method="post" action="index.php?page=subjects" style="display:inline">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<input type="hidden" name="subject_id" value="<?= e($s['subject_id']) ?>">
<button type="submit" name="delete_subject" value="1">Изтрий</button>
</form>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

<div class="card">
<h2>Семестри</h2>
<form method="post" action="index.php?page=subjects">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<input type="text" name="semester_name" maxlength="30" placeholder="напр. Летен 2028" required>
<button type="submit" name="add_semester" value="1">Добави семестър</button>
</form>
<table>
<thead><tr><th>Семестър</th><th>Действия</th></tr></thead>
<tbody>
<?php foreach ($semesters as $sm) { ?>
<tr>
<td><?= e($sm['semester_name']) ?></td>
<td>
<form method="post" action="index.php?page=subjects" style="display:inline">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<input type="hidden" name="semester_id" value="<?= e($sm['semester_id']) ?>">
<input type="text" name="semester_name" value="<?= e($sm['semester_name']) ?>" maxlength="30" required>
<button type="submit" name="update_semester" value="1">Запази</button>
</form>
<form method="post" action="index.php?page=subjects" style="display:inline">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<input type="hidden" name="semester_id" value="<?= e($sm['semester_id']) ?>">
<button type="submit" name="delete_semester" value="1">Изтрий</button>
</form>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

<div class="card">
<h2>Отворени курсове</h2>
<form method="post" action="index.php?page=subjects">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<select name="subject_id">
<?php foreach ($subjects as $s) { ?>
<option value="<?= e($s['subject_id']) ?>"><?= e($s['subject_name']) ?></option>
<?php } ?>
</select>
<select name="semester_id">
<?php foreach ($semesters as $sm) { ?>
<option value="<?= e($sm['semester_id']) ?>"><?= e($sm['semester_name']) ?></option>
<?php } ?>
</select>
<button type="submit" name="add_open_course" value="1">Отвори курс</button>
</form>
<table>
<thead><tr><th>Дисциплина</th><th>Семестър</th><th>Кредити</th><th>Действие</th></tr></thead>
<tbody>
<?php foreach ($courses as $c) { ?>
<tr>
<td><?= e($c['subject_name']) ?></td>
<td><?= e($c['semester_name']) ?></td>
<td><?= e($c['credits']) ?></td>
<td>
<form method="post" action="index.php?page=subjects" style="display:inline">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<input type="hidden" name="open_course_id" value="<?= e($c['open_course_id']) ?>">
<button type="submit" name="remove_open_course" value="1">Премахни</button>
</form>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
<div class="card">
<h2>Преподавателски назначения</h2>
<form method="post" action="index.php?page=subjects">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<select name="teacher_id">
<?php foreach ($teachers as $t) { ?>
<option value="<?= e($t['teacher_id']) ?>"><?= e($t['teacher_name']) ?> (<?= e($t['academic_title_name']) ?>)</option>
<?php } ?>
</select>
<select name="open_course_id">
<?php foreach ($courses as $c) { ?>
<option value="<?= e($c['open_course_id']) ?>"><?= e($c['subject_name']) ?> - <?= e($c['semester_name']) ?></option>
<?php } ?>
</select>
<button type="submit" name="assign_teacher" value="1">Назначи преподавател</button>
</form>
<table>
<thead><tr><th>Преподавател</th><th>Длъжност</th><th>Курс</th><th>Действие</th></tr></thead>
<tbody>
<?php foreach ($assignments as $a) { ?>
<tr>
<td><?= e($a['teacher_name']) ?></td>
<td><?= e($a['academic_title_name']) ?></td>
<td><?= e($a['subject_name']) ?> - <?= e($a['semester_name']) ?></td>
<td>
<form method="post" action="index.php?page=subjects" style="display:inline">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<input type="hidden" name="assignment_id" value="<?= e($a['assignment_id']) ?>">
<button type="submit" name="remove_assignment" value="1">Премахни</button>
</form>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
<?php include("footer.php"); ?>