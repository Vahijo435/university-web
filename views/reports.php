<?php
include("header.php");

function renderReportTable($rows)
{
    if (count($rows) === 0) {
        echo '<p>Няма данни.</p>';
        return;
    }
    echo '<table><thead><tr>';
    foreach (array_keys($rows[0]) as $col) {
        echo '<th>' . e($col) . '</th>';
    }
    echo '</tr></thead><tbody>';
    foreach ($rows as $row) {
        echo '<tr>';
        foreach ($row as $val) {
            if ($val === null) {
                echo '<td>-</td>';
            } else {
                echo '<td>' . e($val) . '</td>';
            }
        }
        echo '</tr>';
    }
    echo '</tbody></table>';
}
?>
<div class="card">
<h2>Справки</h2>
<form method="get" action="index.php">
<input type="hidden" name="page" value="reports">
<?php if ($user['role'] !== 'student') { ?>
<select name="student_id">
<?php foreach ($students as $st) { ?>
<?php
$stSel = '';
if ($studId == $st['student_id']) {
    $stSel = 'selected';
}
?>
<option value="<?= e($st['student_id']) ?>" <?= $stSel ?>><?= e($st['faculty_number']) ?> <?= e($st['student_name']) ?></option>
<?php } ?>
</select>
<?php } ?>
<select name="semester_id">
<?php foreach ($semesters as $sm) { ?>
<?php
$smSel = '';
if ($semId == $sm['semester_id']) {
    $smSel = 'selected';
}
?>
<option value="<?= e($sm['semester_id']) ?>" <?= $smSel ?>><?= e($sm['semester_name']) ?></option>
<?php } ?>
</select>
<button type="submit">Покажи</button>
</form>
</div>

<div class="card"><h3>1. Академична справка на студент</h3><?php renderReportTable($r1); ?></div>
<div class="card"><h3>2. Среден успех по специалност</h3><?php renderReportTable($r2); ?></div>
<div class="card"><h3>3. Среден успех по специалност и курс</h3><?php renderReportTable($r3); ?></div>
<div class="card"><h3>4. Отличници (среден успех >= 5.50)</h3><?php renderReportTable($r4); ?></div>
<div class="card"><h3>5. Натовареност на преподаватели</h3><?php renderReportTable($r5); ?></div>
<div class="card"><h3>6. Записани без оценка над 30 дни</h3><?php renderReportTable($r6); ?></div>
<div class="card"><h3>7. Непокрити кредити (без оценка или слаба)</h3><?php renderReportTable($r7); ?></div>
<div class="card"><h3>8. Обобщение на стипендиите по статус</h3><?php renderReportTable($r8); ?></div>
<?php include("footer.php"); ?>