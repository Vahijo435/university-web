<?php include("header.php"); ?>
<div class="card">
<h2>Статуси и заверки по семестър</h2>
<form method="post" action="index.php?page=transfers">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<select name="semester_enrollment_id">
<?php foreach ($enrollments as $en) { ?>
<option value="<?= e($en['semester_enrollment_id']) ?>">
<?= e($en['faculty_number']) ?> <?= e($en['student_name']) ?> - <?= e($en['semester_name']) ?> (<?= e($en['enrollment_status_name']) ?>)
</option>
<?php } ?>
</select>
<select name="new_status_id">
<?php foreach ($statuses as $ss) { ?>
<option value="<?= e($ss['enrollment_status_id']) ?>"><?= e($ss['enrollment_status_name']) ?></option>
<?php } ?>
</select>
<input type="text" name="reason" placeholder="Заповед / основание" maxlength="255" size="30" required>
<button type="submit">Промени</button>
</form>
</div>

<div class="card">
<h2>Журнал на статусите (само за четене)</h2>
<table>
<thead><tr><th>Студент</th><th>Семестър</th><th>Курс</th><th>Статус</th><th>Причина</th><th>Променил</th><th>Дата</th></tr></thead>
<tbody>
<?php foreach ($history as $h) { ?>
<tr>
<td><?= e($h['faculty_number']) ?> <?= e($h['student_name']) ?></td>
<td><?= e($h['semester_name']) ?></td>
<td><?= e($h['course']) ?></td>
<td><?= e($h['old_status']) ?> -> <?= e($h['new_status']) ?></td>
<td><?= e($h['reason']) ?></td>
<td><?= e($h['changed_by']) ?></td>
<td><?= e($h['changed_at']) ?></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
<?php include("footer.php"); ?>