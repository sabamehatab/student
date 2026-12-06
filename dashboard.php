<?php
require_once __DIR__ . '/includes/auth.php';

$count = fn(string $table): int => (int)$pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
$stats = [
    ['Students',      $count('students'),        'students'],
    ['Courses',       $count('courses'),         'courses'],
    ['Registrations', $count('student_courses'), 'register'],
    ['Marks entries', $count('marks'),           'marks'],
];

$recent = $pdo->query(
    "SELECT student_id, roll_no, full_name, department FROM students ORDER BY student_id DESC LIMIT 5"
)->fetchAll();

$today = $pdo->query(
    "SELECT COUNT(*) AS total, SUM(status = 'Present') AS present
     FROM attendance WHERE attendance_date = CURDATE()"
)->fetch();
$attendancePercent = (int)$today['total'] > 0
    ? fmt_pct(percentage((float)$today['present'], (float)$today['total']))
    : '—';

$pageTitle = 'Dashboard';
$active = 'dashboard';
require __DIR__ . '/includes/header.php';
?>
<div class="dashboard-page">
<div class="page-head dashboard-head">
  <div>
    <h1>Dashboard</h1>
    <p>A clear overview of your institution's records.</p>
  </div>
  <a class="btn btn-primary" href="<?= url('students/form.php') ?>"><?= icon('plus', 16) ?>Add student</a>
</div>

<div class="stat-grid">
  <?php foreach ($stats as [$label, $value, $ico]): ?>
    <section class="stat">
      <div class="stat-icon" aria-hidden="true"><?= icon($ico, 20) ?></div>
      <div class="stat-top"><?= e($label) ?></div>
      <div class="stat-value"><?= $value ?></div>
    </section>
  <?php endforeach; ?>
  <section class="stat">
    <div class="stat-icon stat-icon-green" aria-hidden="true"><?= icon('attendance', 20) ?></div>
    <div class="stat-top">Today's attendance</div>
    <div class="stat-value"><?= e($attendancePercent) ?></div>
    <p class="stat-note"><?= (int)$today['total'] ?> <?= (int)$today['total'] === 1 ? 'record' : 'records' ?> today</p>
  </section>
</div>

<section class="panel dashboard-panel">
  <div class="panel-head">
    <h2>Recently added students</h2>
  </div>
  <?php if (!$recent): ?>
    <div class="empty">No students have been added yet.</div>
  <?php else: ?>
  <div class="table-wrap">
    <table class="table dashboard-table">
      <thead><tr><th>Roll no</th><th>Name</th><th>Department</th></tr></thead>
      <tbody>
      <?php foreach ($recent as $s): ?>
        <tr>
          <td class="cell-muted"><?= e($s['roll_no']) ?></td>
          <td><a class="cell-strong" href="<?= url('students/view.php?id=' . $s['student_id']) ?>"><?= e($s['full_name']) ?></a></td>
          <td><?= e($s['department'] ?: '—') ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
