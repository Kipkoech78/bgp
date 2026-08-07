<?php
declare(strict_types=1);

require __DIR__ . '/db_config.php';

if (!defined('DB_CONFIG_READY') || DB_CONFIG_READY !== true) {
  http_response_code(503);
  header('Content-Type: text/plain; charset=utf-8');
  echo 'Server is not configured yet. Set DB credentials and ADMIN_KEY in db_config.php.';
  exit;
}

$key = (string)($_GET['key'] ?? '');
if ($key === '' || !hash_equals(ADMIN_KEY, $key)) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Forbidden';
    exit;
}

$mysqli = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli->connect_error) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Database connection failed';
    exit;
}

$mysqli->set_charset('utf8mb4');
$result = $mysqli->query('SELECT id, full_name, attendance, guest_count, note, submitted_at FROM rsvps ORDER BY submitted_at DESC');
$rows = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    $result->free();
}
$mysqli->close();

function h(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>RSVP Admin</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 24px; background: #f8f6f2; color: #2c251f; }
    h1 { margin-bottom: 14px; }
    table { width: 100%; border-collapse: collapse; background: #fff; }
    th, td { border: 1px solid #dfd4c7; padding: 10px; text-align: left; vertical-align: top; }
    th { background: #f1e7da; }
    .muted { color: #6b6055; font-size: 13px; margin-bottom: 16px; }
  </style>
</head>
<body>
  <h1>RSVP Responses</h1>
  <div class="muted">Share this page only with people who have your key.</div>
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Name</th>
        <th>Attendance</th>
        <th>Guests</th>
        <th>Note</th>
        <th>Submitted</th>
      </tr>
    </thead>
    <tbody>
      <?php if (count($rows) === 0): ?>
        <tr>
          <td colspan="6">No RSVPs yet.</td>
        </tr>
      <?php else: ?>
        <?php foreach ($rows as $row): ?>
          <tr>
            <td><?= h((string)$row['id']) ?></td>
            <td><?= h((string)$row['full_name']) ?></td>
            <td><?= h((string)$row['attendance']) ?></td>
            <td><?= h((string)$row['guest_count']) ?></td>
            <td><?= nl2br(h((string)$row['note'])) ?></td>
            <td><?= h((string)$row['submitted_at']) ?></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</body>
</html>
