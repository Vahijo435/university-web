<?php include("header.php"); ?>
<?php if ($user['role'] === 'admin' || $user['role'] === 'teacher') { ?>
<div class="card">
<h2>Поставяне на оценка</h2>
<form method="post" action="index.php?page=grades">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<select name="enrollment_subject_id">
<?php foreach ($rows as $r) { ?>
<option value="<?= e($r['enrollment_subject_id']) ?>">
<?= e($r['faculty_number']) ?> <?= e($r['student_name']) ?> - <?= e($r['subject_name']) ?> (<?= e($r['semester_name']) ?>)
</option>
<?php } ?>
</select>
<?php if ($user['role'] === 'admin') { ?>
<select name="teacher_id">
<?php foreach ($teachers as $t) { ?>
<option value="<?= e($t['teacher_id']) ?>"><?= e($t['teacher_name']) ?></option>
<?php } ?>
</select>
<?php } ?>
<input type="number" name="grade" step="0.25" min="2" max="6" placeholder="2.00-6.00" style="width:100px" required>
<input type="text" name="reason" placeholder="Причина (3-30 символа)" minlength="3" maxlength="30" size="24" required>
<button type="submit">Запиши оценка</button>
</form>
</div>
<?php } ?>

<div class="card">
<h2>Оценки</h2>
<table>
<thead><tr><th>Фак. №</th><th>Студент</th><th>Дисциплина</th><th>Семестър</th><th>Статус</th><th>Оценка</th><th>Преподавател</th><?php if ($user['role'] === 'admin' || $user['role'] === 'teacher') { ?><th>Анулиране</th><?php } ?></tr></thead>
<tbody>
<?php foreach ($rows as $r) { ?>
<tr>
<td><?= e($r['faculty_number']) ?></td>
<td><?= e($r['student_name']) ?></td>
<td><?= e($r['subject_name']) ?></td>
<td><?= e($r['semester_name']) ?></td>
<td><?= e($r['enrollment_status_name']) ?></td>
<?php
$gradeText = 'Без оценка';
if ($r['grade_id']) {
    $gradeText = e($r['grade']);
}
?>
<td><?= $gradeText ?></td>
<td><?= e($r['teacher_name']) ?></td>
<?php if ($user['role'] === 'admin' || $user['role'] === 'teacher') { ?>
<td>
<?php if ($r['grade_id']) { ?>
<form method="post" action="index.php?page=grades" style="display:inline">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<input type="hidden" name="grade_id" value="<?= e($r['grade_id']) ?>">
<input type="text" name="reason" placeholder="Причина" minlength="3" maxlength="30" size="16" required>
<button type="submit" name="annul_grade" value="1">Анулирай</button>
</form>
<?php } ?>
</td>
<?php } ?>
</tr>
<?php } ?>
</tbody>
</table>
</div>
<?php include("footer.php"); ?>