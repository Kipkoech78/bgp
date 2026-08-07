<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

require __DIR__ . '/db_config.php';

if (!defined('DB_CONFIG_READY') || DB_CONFIG_READY !== true) {
    http_response_code(503);
    echo json_encode([
        'success' => false,
        'message' => 'Server is not configured yet. Please set DB credentials and ADMIN_KEY in db_config.php.'
    ]);
    exit;
}

$raw = file_get_contents('php://input');
$payload = json_decode($raw ?: '', true);
if (!is_array($payload)) {
    $payload = $_POST;
}

$fullName = trim((string)($payload['fullName'] ?? ''));
$attendance = trim((string)($payload['attendance'] ?? ''));
$guestCount = (int)($payload['guestCount'] ?? 1);
$note = trim((string)($payload['note'] ?? ''));

if ($fullName === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Full name is required']);
    exit;
}

if ($attendance === '') {
    $attendance = 'Joyfully yes';
}

if ($guestCount < 1 || $guestCount > 20) {
    $guestCount = 1;
}

$mysqli = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli->connect_error) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

$mysqli->set_charset('utf8mb4');

$createSql = "
CREATE TABLE IF NOT EXISTS rsvps (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(140) NOT NULL,
  attendance VARCHAR(60) NOT NULL,
  guest_count TINYINT UNSIGNED NOT NULL,
  note TEXT NULL,
  submitted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

if (!$mysqli->query($createSql)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not initialize storage']);
    $mysqli->close();
    exit;
}

$stmt = $mysqli->prepare(
    'INSERT INTO rsvps (full_name, attendance, guest_count, note) VALUES (?, ?, ?, ?)'
);

if (!$stmt) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not save RSVP']);
    $mysqli->close();
    exit;
}

$stmt->bind_param('ssis', $fullName, $attendance, $guestCount, $note);
$ok = $stmt->execute();
$stmt->close();
$mysqli->close();

if (!$ok) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not save RSVP']);
    exit;
}

echo json_encode(['success' => true]);
