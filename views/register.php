<?php include("header.php"); ?>
<div class="card" style="max-width:560px;margin:30px auto;">
<h2>Регистрация на потребител (администратор)</h2>
<form method="post" action="index.php?page=register">
<input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
<p><label>Роля<br>
<select name="role" id="reg-role" style="width:98%" onchange="toggleRoleFields()">
<option value="student">Студент</option>
<option value="teacher">Преподавател</option>
<option value="admin">Администратор</option>
</select>
</label></p>
<p><label>Потребителско име<br><input type="text" name="username" maxlength="30" required style="width:94%"></label></p>
<p><label>Имейл<br><input type="email" name="email" maxlength="30" required style="width:94%"></label></p>
<p><label>Парола (мин. 6 символа)<br><input type="password" name="password" required style="width:94%"></label></p>

<div id="student-fields">
<p><label>Име на студента<br><input type="text" name="student_name" id="f-student-name" maxlength="30" required style="width:94%"></label></p>
<p><label>Факултетен номер<br><input type="text" name="faculty_number" id="f-faculty-number" maxlength="30" required style="width:94%"></label></p>
<p><label>Специалност<br>
<select name="specialty_id" style="width:98%">
<?php foreach ($specialties as $sp) { ?>
<option value="<?= e($sp['specialty_ID']) ?>"><?= e($sp['specialty_name']) ?></option>
<?php } ?>
</select>
</label></p>
</div>

<div id="teacher-fields" style="display:none">
<p><label>Име на преподавателя<br><input type="text" name="teacher_name" id="f-teacher-name" maxlength="30" style="width:94%"></label></p>
<p><label>Катедра<br>
<select name="department_id" style="width:98%">
<?php foreach ($departments as $d) { ?>
<option value="<?= e($d['department_ID']) ?>"><?= e($d['department_name']) ?></option>
<?php } ?>
</select>
</label></p>
<p><label>Академична длъжност<br>
<select name="academic_title_id" style="width:98%">
<?php foreach ($titles as $t) { ?>
<option value="<?= e($t['academic_title_id']) ?>"><?= e($t['academic_title_name']) ?></option>
<?php } ?>
</select>
</label></p>
</div>

<button type="submit">Регистрирай</button>
</form>
<p style="margin-top:12px;"><a href="index.php?page=students">Към списъка със студенти</a></p>
</div>
<script>
function toggleRoleFields() {
    var role = document.getElementById('reg-role').value;
    var stBox = document.getElementById('student-fields');
    var tcBox = document.getElementById('teacher-fields');
    stBox.style.display = 'none';
    tcBox.style.display = 'none';
    document.getElementById('f-student-name').required = false;
    document.getElementById('f-faculty-number').required = false;
    document.getElementById('f-teacher-name').required = false;
    if (role === 'student') {
        stBox.style.display = 'block';
        document.getElementById('f-student-name').required = true;
        document.getElementById('f-faculty-number').required = true;
    }
    if (role === 'teacher') {
        tcBox.style.display = 'block';
        document.getElementById('f-teacher-name').required = true;
    }
}
</script>
<?php include("footer.php"); ?>