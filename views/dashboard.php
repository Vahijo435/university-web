<?php include("header.php"); ?>
<div class="card">
<h2>Добре дошли, <?= e($user['username']) ?></h2>
<p>Роля: <?= e($user['role']) ?></p>
</div>
<div class="card">
<h3>Отворени курсове</h3>
<table>
<thead><tr><th>Дисциплина</th><th>Катедра</th><th>Семестър</th><th>Кредити</th></tr></thead>
<tbody>
<?php foreach ($courses as $c) { ?>
<tr>
<td><?= e($c['subject_name']) ?></td>
<td><?= e($c['department_name']) ?></td>
<td><?= e($c['semester_name']) ?></td>
<td><?= e($c['credits']) ?></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
<div class="card">
<h3>Смяна на парола</h3>
<form method="post" action="index.php?page=dashboard">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<input type="password" name="current_password" placeholder="Текуща парола" required>
<input type="password" name="new_password" placeholder="Нова парола (мин. 6)" required>
<input type="password" name="confirm_password" placeholder="Потвърди нова парола" required>
<button type="submit" name="change_password" value="1">Смени паролата</button>
</form>
</div>
<?php include("footer.php"); ?>