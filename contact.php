<?php
require_once __DIR__ . '/config.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
	exit; // Preflight
}

function read_input(): array {
	$raw = file_get_contents('php://input');
	if ($raw) {
		$data = json_decode($raw, true);
		if (json_last_error() === JSON_ERROR_NONE && is_array($data)) {
			return $data;
		}
	}
	return [
		'name' => $_POST['name'] ?? null,
		'email' => $_POST['email'] ?? null,
		'message' => $_POST['message'] ?? null,
	];
}

$input = read_input();
$name = trim((string)($input['name'] ?? ''));
$email = trim((string)($input['email'] ?? ''));
$message = trim((string)($input['message'] ?? ''));

$errors = [];
if ($name === '') { $errors['name'] = 'Name is required'; }
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors['email'] = 'Valid email is required'; }
if ($message === '') { $errors['message'] = 'Message is required'; }

header('Content-Type: application/json');

if (!empty($errors)) {
	http_response_code(400);
	echo json_encode(['success' => false, 'errors' => $errors]);
	exit;
}

$db = get_db_connection();

$stmt = $db->prepare('INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)');
if (!$stmt) {
	http_response_code(500);
	echo json_encode(['success' => false, 'error' => 'Failed to prepare statement']);
	exit;
}
$stmt->bind_param('sss', $name, $email, $message);
$ok = $stmt->execute();

if (!$ok) {
	http_response_code(500);
	echo json_encode(['success' => false, 'error' => 'Failed to save message']);
	$stmt->close();
	$db->close();
	exit;
}

$stmt->close();
$db->close();

echo json_encode(['success' => true, 'message' => 'Message received']); 