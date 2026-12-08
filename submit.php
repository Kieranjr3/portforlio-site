<?php
declare(strict_types=1);
session_start();

function redirectWith(string $status): never
{
    header('Location: index.php?status=' . rawurlencode($status) . '#contact', true, 303);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Method not allowed');
}

$token = (string)($_POST['csrf_token'] ?? '');
if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
    redirectWith('error');
}
// Quietly discard bot submissions caught by the hidden honeypot field.
if (trim((string)($_POST['website'] ?? '')) !== '') {
    redirectWith('sent');
}

$name = trim((string)($_POST['name'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));
if ($name === '' || mb_strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 254 || $message === '' || mb_strlen($message) > 5000) {
    redirectWith('error');
}

try {
    $configPath = __DIR__ . '/config/database.php';
    if (!is_file($configPath)) {
        throw new RuntimeException('Database config missing');
    }
    $config = require $configPath;
    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $config['host'], $config['port'], $config['database']);
    $pdo = new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $statement = $pdo->prepare('INSERT INTO contact_messages (name, email, message) VALUES (:name, :email, :message)');
    $statement->execute(['name' => $name, 'email' => $email, 'message' => $message]);
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    redirectWith('sent');
} catch (Throwable $exception) {
    error_log('Portfolio contact form error: ' . $exception->getMessage());
    redirectWith('error');
}
