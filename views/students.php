<?php include("header.php"); ?>
<div class="card">
<h2>Студенти - търсене, филтър и странициране</h2>
<form method="get" action="index.php">
<input type="hidden" name="page" value="students">
<input type="text" name="search" value="<?= e($search) ?>" placeholder="Име или факултетен номер">
<select name="specialty_id">
<option value="0">Всички специалности</option>
<?php foreach ($specialties as $sp) { ?>
<?php
$selected = '';
if ($specFilter == $sp['specialty_ID']) {
    $selected = 'selected';
}
?>
<option value="<?= e($sp['specialty_ID']) ?>" <?= $selected ?>><?= e($sp['specialty_name']) ?></option>
<?php } ?>
</select>
<button type="submit">Филтрирай</button>
</form>

<table>
<thead><tr><th>Фак. номер</th><th>Име</th><th>Специалност</th><th>Телефон</th><th>Имейл</th><?php if ($user['role'] === 'admin') { ?><th>Действия</th><?php } ?></tr></thead>
<tbody>
<?php foreach ($paged['items'] as $st) { ?>
<tr>
<td><?= e($st['faculty_number']) ?></td>
<td><?= e($st['student_name']) ?></td>
<td><?= e($st['specialty_name']) ?></td>
<td><?= e($st['phone_number']) ?></td>
<td><?= e($st['email']) ?></td>
<?php if ($user['role'] === 'admin') { ?>
<td>
<form method="post" action="index.php?page=students" style="display:inline">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<input type="hidden" name="student_id" value="<?= e($st['student_id']) ?>">
<input type="text" name="student_name" value="<?= e($st['student_name']) ?>" size="18" maxlength="30" required>
<input type="text" name="phone_number" value="<?= e($st['phone_number']) ?>" size="10" maxlength="30" placeholder="Телефон">
<select name="specialty_id">
<?php foreach ($specialties as $sp) { ?>
<?php
$sel = '';
if ($st['Specialty_ID'] == $sp['specialty_ID']) {
    $sel = 'selected';
}
?>
<option value="<?= e($sp['specialty_ID']) ?>" <?= $sel ?>><?= e($sp['specialty_name']) ?></option>
<?php } ?>
</select>
<button type="submit">Запази</button>
</form>
<form method="post" action="index.php?page=students" style="display:inline">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<input type="hidden" name="student_id" value="<?= e($st['student_id']) ?>">
<button type="submit" name="delete_student" value="1">Изтрий</button>
</form>
</td>
<?php } ?>
</tr>
<?php } ?>
</tbody>
</table>

<p style="margin-top:12px;">
Страница <?= e($paged['page']) ?> от <?= e($paged['totalPages']) ?> (общо <?= e($paged['total']) ?>)
<?php if ($paged['page'] > 1) { ?>
· <a href="index.php?page=students&p=<?= e($paged['page'] - 1) ?>&search=<?= urlencode($search) ?>&specialty_id=<?= e($specFilter) ?>">Предишна</a>
<?php } ?>
<?php if ($paged['page'] < $paged['totalPages']) { ?>
· <a href="index.php?page=students&p=<?= e($paged['page'] + 1) ?>&search=<?= urlencode($search) ?>&specialty_id=<?= e($specFilter) ?>">Следваща</a>
<?php } ?>
</p>
<?php if ($user['role'] === 'admin') { ?>
<p><a href="index.php?page=register">Регистрация на нов потребител</a></p>
<?php } ?>
</div>
<?php include("footer.php"); ?>