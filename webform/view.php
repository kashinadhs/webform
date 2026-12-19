<?php
require __DIR__ . '/config.php';
$rows = getPDO()->query('SELECT * FROM submissions ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Submissions</title>
  <style>
    body { font-family: system-ui, Arial, sans-serif; padding: 24px; background: #f5f7fb; }
    table { border-collapse: collapse; width: 100%; background: #fff; }
    th, td { border: 1px solid #d1d5db; padding: 8px 10px; text-align: left; font-size: .9rem; }
    th { background: #4f46e5; color: #fff; }
  </style>
</head>
<body>
  <h1>Saved submissions (<?= count($rows) ?>)</h1>
  <table>
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Course</th><th>Message</th><th>Date (UTC)</th></tr>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= (int)$r['id'] ?></td>
        <td><?= htmlspecialchars($r['full_name']) ?></td>
        <td><?= htmlspecialchars($r['email']) ?></td>
        <td><?= htmlspecialchars($r['phone']) ?></td>
        <td><?= htmlspecialchars($r['course']) ?></td>
        <td><?= htmlspecialchars($r['message']) ?></td>
        <td><?= htmlspecialchars($r['created_at']) ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>