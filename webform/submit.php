<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');

function respond(bool $success, string $message, array $errors = [], int $code = 200): never {
    http_response_code($code);
    echo json_encode(['success' => $success, 'message' => $message, 'errors' => $errors]);
    exit;
}

// 1. Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Invalid request method.', [], 405);
}

// 2. CSRF check
$token = $_POST['csrf'] ?? '';
if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
    respond(false, 'Security token invalid. Please refresh the page and try again.', [], 403);
}

// 3. Honeypot (bots fill it, humans don't)
if (!empty($_POST['website'])) {
    respond(true, 'Thank you! Your enquiry has been received.'); // silently ignore bots
}

// 4. Collect and sanitize
$name    = trim((string)($_POST['full_name'] ?? ''));
$email   = trim((string)($_POST['email'] ?? ''));
$phone   = trim((string)($_POST['phone'] ?? ''));
$course  = trim((string)($_POST['course'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));
$consent = !empty($_POST['consent']);

// 5. Server-side validation (never trust client-side checks alone)
$allowedCourses = ['web', 'data', 'design', 'cloud'];
$errors = [];

if ($name === '' || mb_strlen($name) < 2 || mb_strlen($name) > 100) {
    $errors['full_name'] = 'Enter a name between 2 and 100 characters.';
} elseif (!preg_match("/^[\p{L} .'-]+$/u", $name)) {
    $errors['full_name'] = 'Name contains invalid characters.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
    $errors['email'] = 'Enter a valid email address.';
}

if (!preg_match('/^\+?[0-9 ()-]{7,20}$/', $phone)) {
    $errors['phone'] = 'Enter a valid phone number.';
}

if (!in_array($course, $allowedCourses, true)) {
    $errors['course'] = 'Please select a valid course.';
}

if (mb_strlen($message) < 10 || mb_strlen($message) > 500) {
    $errors['message'] = 'Message must be 10 to 500 characters.';
}

if (!$consent) {
    $errors['consent'] = 'You must agree to continue.';
}

if ($errors) {
    respond(false, 'Please correct the errors and try again.', $errors, 422);
}

// 6. Store using a prepared statement (prevents SQL injection)
try {
    $pdo = getPDO();

    $dup = $pdo->prepare(
        'SELECT 1 FROM submissions
         WHERE email = :email AND message = :message
           AND created_at > datetime(\'now\', \'-1 minute\') LIMIT 1'
    );
    $dup->execute([':email' => $email, ':message' => $message]);
    if ($dup->fetch()) {
        respond(false, 'This enquiry was already submitted. Please wait a moment.', [], 429);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO submissions (full_name, email, phone, course, message, ip_address)
         VALUES (:name, :email, :phone, :course, :message, :ip)'
    );
    $stmt->execute([
        ':name'    => $name,
        ':email'   => $email,
        ':phone'   => $phone,
        ':course'  => $course,
        ':message' => $message,
        ':ip'      => $_SERVER['REMOTE_ADDR'] ?? null,
    ]);

    $_SESSION['csrf'] = bin2hex(random_bytes(32));

    respond(true, 'Thank you, ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '! Your enquiry has been received.');
} catch (Throwable $e) {
    error_log('Form submit error: ' . $e->getMessage());   // log details, don't expose them
    respond(false, 'Something went wrong on our side. Please try again later.', [], 500);
}