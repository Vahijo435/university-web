<?php include("header.php"); ?>
<div class="card" style="max-width:440px;margin:40px auto;">
<h2>Вход в университетския портал</h2>
<form method="post" action="index.php?page=login">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<p><label>Потребителско име<br><input type="text" name="username" required style="width:94%"></label></p>
<p><label>Парола<br><input type="password" name="password" required style="width:94%"></label></p>
<button type="submit">Влез</button>
</form>
<p style="font-size:12px;color:#475569;">Демо профили (парола за всички: password123): admin · ppetrov (преподавател) · s2101 (студент)</p>
</div>
<?php include("footer.php"); ?>