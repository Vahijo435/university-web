<?php include("header.php"); ?>
<div class="card">
<h2>Журнал на оценките (само за четене)</h2>
<table>
<thead><tr><th>Студент</th><th>Дисциплина</th><th>Семестър</th><th>Действие</th><th>Стара</th><th>Нова</th><th>Причина</th><th>Променил</th><th>Дата</th></tr></thead>
<tbody>
<?php foreach ($gradeHistory as $gh) { ?>
<tr>
<td><?= e($gh['faculty_number']) ?> <?= e($gh['student_name']) ?></td>
<td><?= e($gh['subject_name']) ?></td>
<td><?= e($gh['semester_name']) ?></td>
<td><?= e($gh['action_name']) ?></td>
<?php
$oldGradeText = '-';
if ($gh['old_grade'] !== null) {
    $oldGradeText = e($gh['old_grade']);
}
?>
<td><?= $oldGradeText ?></td>
<td><?= e($gh['new_grade']) ?></td>
<td><?= e($gh['reason']) ?></td>
<td><?= e($gh['changed_by']) ?></td>
<td><?= e($gh['changed_at']) ?></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

<div class="card">
<h2>Журнал на статусите по семестри (само за четене)</h2>
<table>
<thead><tr><th>Студент</th><th>Семестър</th><th>Курс</th><th>Статус</th><th>Причина</th><th>Променил</th><th>Дата</th></tr></thead>
<tbody>
<?php foreach ($enrollmentHistory as $eh) { ?>
<tr>
<td><?= e($eh['faculty_number']) ?> <?= e($eh['student_name']) ?></td>
<td><?= e($eh['semester_name']) ?></td>
<td><?= e($eh['course']) ?></td>
<td><?= e($eh['old_status']) ?> -> <?= e($eh['new_status']) ?></td>
<td><?= e($eh['reason']) ?></td>
<td><?= e($eh['changed_by']) ?></td>
<td><?= e($eh['changed_at']) ?></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
<?php include("footer.php"); ?>