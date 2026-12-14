<?php include("header.php"); ?>
<?php if ($user['role'] === 'student') { ?>
<div class="card">
<h2>Кандидатстване за стипендия (мин. успех 4.00)</h2>
<form method="post" action="index.php?page=scholarships">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<select name="semester_enrollment_id">
<?php foreach ($enrollments as $en) { ?>
<option value="<?= e($en['semester_enrollment_id']) ?>">
<?= e($en['faculty_number']) ?> <?= e($en['student_name']) ?> - <?= e($en['semester_name']) ?> (курс <?= e($en['course']) ?>)
</option>
<?php } ?>
</select>
<button type="submit" name="apply_scholarship" value="1">Подай заявление</button>
</form>
<p style="font-size:12px;color:#475569;">Успехът се изчислява от въведените оценки за семестъра и се записва в заявлението.</p>
</div>
<?php } ?>
<div class="card">
<h2>Заявления</h2>
<table>
<thead><tr><th>Студент</th><th>Семестър</th><th>Успех</th><th>Статус</th><th>Мотив / решение</th><th>Обработено на</th></tr></thead>
<tbody>
<?php foreach ($apps as $a) { ?>
<tr>
<td><?= e($a['faculty_number']) ?> <?= e($a['student_name']) ?></td>
<td><?= e($a['semester_name']) ?></td>
<td><?= e($a['gpa']) ?></td>
<td><?= e($a['status_name']) ?></td>
<td>
<?php if ($user['role'] === 'admin' && $a['status_name'] === 'Чакаща') { ?>
<form method="post" action="index.php?page=scholarships" style="display:inline">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<input type="hidden" name="application_id" value="<?= e($a['application_id']) ?>">
<select name="decision">
<option value="Одобрена">Одобрена</option>
<option value="Отхвърлена">Отхвърлена</option>
</select>
<input type="text" name="comment" placeholder="Мотив" size="18" maxlength="255" required>
<button type="submit" name="review_scholarship" value="1">Запиши решение</button>
</form>
<?php } else { ?>
<?= e($a['reviewer_comment']) ?>
<?php if ($a['reviewer_name']) { ?>
<small>(<?= e($a['reviewer_name']) ?>)</small>
<?php } ?>
<?php } ?>
</td>
<td><?= e($a['reviewed_at']) ?></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
<?php include("footer.php"); ?>