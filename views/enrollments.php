<?php include("header.php"); ?>
<?php if ($user['role'] === 'admin') { ?>
<div class="card">
<h2>Ново записване по дисциплина</h2>
<form method="get" action="index.php">
<input type="hidden" name="page" value="enrollments">
<select name="semester_id" onchange="this.form.submit()">
<?php foreach ($semesters as $sm) { ?>
<?php
$sel = '';
if ($selectedSemesterId == $sm['semester_id']) {
    $sel = 'selected';
}
?>
<option value="<?= e($sm['semester_id']) ?>" <?= $sel ?>><?= e($sm['semester_name']) ?></option>
<?php } ?>
</select>
</form>

<form method="post" action="index.php?page=enrollments">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<select name="student_id">
<?php foreach ($students as $st) { ?>
<option value="<?= e($st['student_id']) ?>"><?= e($st['faculty_number']) ?> - <?= e($st['student_name']) ?></option>
<?php } ?>
</select>
<input type="number" name="course" min="1" max="6" value="1" style="width:70px" required>
<select name="open_course_id">
<?php foreach ($openCourses as $c) { ?>
<option value="<?= e($c['open_course_id']) ?>"><?= e($c['subject_name']) ?> (<?= e($c['credits']) ?> кредита)</option>
<?php } ?>
</select>
<button type="submit">Запиши</button>
</form>
<?php if (count($openCourses) === 0) { ?>
<p>Няма отворени курсове за избрания семестър. Добавете ги от „Дисциплини и курсове“.</p>
<?php } ?>
</div>
<?php } ?>

<div class="card">
<h2>Семестриални записвания</h2>
<table>
<thead><tr><th>Фак. номер</th><th>Студент</th><th>Семестър</th><th>Курс</th><th>Статус</th><th>Дата</th></tr></thead>
<tbody>
<?php foreach ($enrollments as $en) { ?>
<tr>
<td><?= e($en['faculty_number']) ?></td>
<td><?= e($en['student_name']) ?></td>
<td><?= e($en['semester_name']) ?></td>
<td><?= e($en['course']) ?></td>
<td><?= e($en['enrollment_status_name']) ?></td>
<td><?= e($en['enrolled_at']) ?></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

<div class="card">
<h2>Записани дисциплини</h2>
<table>
<thead><tr><th>Фак. номер</th><th>Студент</th><th>Дисциплина</th><th>Семестър</th><th>Курс</th><th>Оценка</th></tr></thead>
<tbody>
<?php foreach ($subjects as $r) { ?>
<tr>
<td><?= e($r['faculty_number']) ?></td>
<td><?= e($r['student_name']) ?></td>
<td><?= e($r['subject_name']) ?></td>
<td><?= e($r['semester_name']) ?></td>
<td><?= e($r['course']) ?></td>
<?php
$gradeText = 'Без оценка';
if ($r['grade_id']) {
    $gradeText = e($r['grade']);
}
?>
<td><?= $gradeText ?></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
<?php include("footer.php"); ?>