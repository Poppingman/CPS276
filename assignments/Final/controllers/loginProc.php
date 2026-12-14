<?php
session_start();
require_once __DIR__ . '/../classes/Validation.php';
require_once __DIR__ . '/../classes/Pdo_methods.php';

// Tell the browser the response is JSON, not HTML. Must happen before any output.
header('Content-Type: application/json');

// Opening this URL in a browser is a GET. Add only works with POST from Fetch.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'error' => true,
        'message' => 'Use POST to log in.'
    ]);
    exit; // Stop so we do not print a second JSON object later.
}

// JSON bodies do NOT land in $_POST. php://input is the raw request body (Chapter 13).
$raw = file_get_contents('php://input');
$data = json_decode($raw, true); // true = associative array, like $data['email']

// json_decode failed or the body was empty / not an object.
if (!is_array($data)) {
    echo json_encode([
        'error' => true,
        'message' => 'Invalid JSON.'
    ]);
    exit;
}


$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';
if ($email === '' || $password === '') {
    echo json_encode([
        'error' => true,
        'message' => 'Invalid email or password.'
    ]);
    exit;
}

$pdo = new PdoMethods();


$sql = "SELECT * FROM admins WHERE email = :email";

$bindings = [
    [':email', $email, 'str']
];
$records = $pdo->selectBinded($sql, $bindings);
if ($records === 'error') {
    echo json_encode([
        'error' => true,
        'message' => 'There was a database error.'
    ]);
    exit;
}

if (count($records) === 0) {
    echo json_encode([
        'error' => true,
        'message' => 'Invalid email or password.'
    ]);
    exit;
}$user = $records[0];

if (!password_verify($password, $user['password'])) {
    echo json_encode([
        'error' => true,
        'message' => 'Invalid email or password.'
    ]);
    exit;
}

session_regenerate_id(true);

$_SESSION['id'] = $user['id'];
$_SESSION['fname'] = $user['fname'];
$_SESSION['lname'] = $user['lname'];
$_SESSION['status'] = $user['status'];
echo json_encode(['error' => false]);