<?php include("header.php"); ?>
<div class="card">
<h2>Катедри</h2>
<form method="post" action="index.php?page=departments">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<input type="text" name="department_name" maxlength="100" placeholder="Име на катедра" required>
<button type="submit" name="add_department" value="1">Добави катедра</button>
</form>
<table>
<thead><tr><th>Катедра</th><th>Действия</th></tr></thead>
<tbody>
<?php foreach ($departments as $d) { ?>
<tr>
<td><?= e($d['department_name']) ?></td>
<td>
<form method="post" action="index.php?page=departments" style="display:inline">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<input type="hidden" name="department_id" value="<?= e($d['department_ID']) ?>">
<input type="text" name="department_name" value="<?= e($d['department_name']) ?>" maxlength="100" required>
<button type="submit" name="update_department" value="1">Запази</button>
</form>
<form method="post" action="index.php?page=departments" style="display:inline">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<input type="hidden" name="department_id" value="<?= e($d['department_ID']) ?>">
<button type="submit" name="delete_department" value="1">Изтрий</button>
</form>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

<div class="card">
<h2>Специалности</h2>
<form method="post" action="index.php?page=departments">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<select name="department_id">
<?php foreach ($departments as $d) { ?>
<option value="<?= e($d['department_ID']) ?>"><?= e($d['department_name']) ?></option>
<?php } ?>
</select>
<input type="text" name="specialty_name" maxlength="100" placeholder="Име на специалност" required>
<button type="submit" name="add_specialty" value="1">Добави специалност</button>
</form>
<table>
<thead><tr><th>Специалност</th><th>Катедра</th><th>Действия</th></tr></thead>
<tbody>
<?php foreach ($specialties as $sp) { ?>
<tr>
<td><?= e($sp['specialty_name']) ?></td>
<td><?= e($sp['department_name']) ?></td>
<td>
<form method="post" action="index.php?page=departments" style="display:inline">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<input type="hidden" name="specialty_id" value="<?= e($sp['specialty_ID']) ?>">
<input type="text" name="specialty_name" value="<?= e($sp['specialty_name']) ?>" maxlength="100" required>
<select name="department_id">
<?php foreach ($departments as $d) { ?>
<?php
$selDept = '';
if ($sp['department_id'] == $d['department_ID']) {
    $selDept = 'selected';
}
?>
<option value="<?= e($d['department_ID']) ?>" <?= $selDept ?>><?= e($d['department_name']) ?></option>
<?php } ?>
</select>
<button type="submit" name="update_specialty" value="1">Запази</button>
</form>
<form method="post" action="index.php?page=departments" style="display:inline">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<input type="hidden" name="specialty_id" value="<?= e($sp['specialty_ID']) ?>">
<button type="submit" name="delete_specialty" value="1">Изтрий</button>
</form>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
<div class="card">
<h2>Преподаватели</h2>
<table>
<thead><tr><th>Име</th><th>Длъжност</th><th>Катедра</th><th>Телефон</th><th>Действия</th></tr></thead>
<tbody>
<?php foreach ($teachers as $t) { ?>
<tr>
<td><?= e($t['teacher_name']) ?></td>
<td><?= e($t['academic_title_name']) ?></td>
<td><?= e($t['department_name']) ?></td>
<td><?= e($t['phone_number']) ?></td>
<td>
<form method="post" action="index.php?page=departments" style="display:inline">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<input type="hidden" name="teacher_id" value="<?= e($t['teacher_id']) ?>">
<input type="text" name="teacher_name" value="<?= e($t['teacher_name']) ?>" maxlength="30" size="18" required>
<input type="text" name="phone_number" value="<?= e($t['phone_number']) ?>" maxlength="30" size="10" placeholder="Телефон">
<select name="department_id">
<?php foreach ($departments as $d) { ?>
<?php
$selDept = '';
if ($t['department_id'] == $d['department_ID']) {
$selDept = 'selected';
}
?>
<option value="<?= e($d['department_ID']) ?>" <?= $selDept ?>><?= e($d['department_name']) ?></option>
<?php } ?>
</select>
<select name="academic_title_id">
<?php foreach ($titles as $ti) { ?>
<?php
$selTitle = '';
if ($t['academic_title_id'] == $ti['academic_title_id']) {
$selTitle = 'selected';
}
?>
<option value="<?= e($ti['academic_title_id']) ?>" <?= $selTitle ?>><?= e($ti['academic_title_name']) ?></option>
<?php } ?>
</select>
<button type="submit" name="update_teacher" value="1">Запази</button>
</form>
<form method="post" action="index.php?page=departments" style="display:inline">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<input type="hidden" name="teacher_id" value="<?= e($t['teacher_id']) ?>">
<button type="submit" name="delete_teacher" value="1">Изтрий</button>
</form>
</td>
</tr>
<?php } ?>
</tbody>
</table>
<p><a href="index.php?page=register">Регистрация на нов преподавател</a></p>
</div>
<?php include("footer.php"); ?>