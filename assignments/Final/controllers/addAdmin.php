<?php
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../classes/Validation.php';
require_once __DIR__ . '/../classes/Pdo_methods.php';

// Tell the browser the response is JSON, not HTML. Must happen before any output.
header('Content-Type: application/json');

if (!isset($_SESSION["id"]) || ($_SESSION["status"] ?? "") != "admin") {
    echo json_encode([
        'error' => true,
        'message' => 'Access denied.'
    ]);
    exit;
}
// Opening this URL in a browser is a GET. Add only works with POST from Fetch.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'error' => true,
        'message' => 'Use POST to add a admin.'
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

// Copy each field. ?? '' means: if the key is missing, use an empty string.
// trim() removes extra spaces even if JavaScript already trimmed (never trust the browser).
$values = [
    'first_name' => trim($data['first_name'] ?? ''),
    'last_name' => trim($data['last_name'] ?? ''),
    'email' => trim($data['email'] ?? ''),
    'password' => $data['password'] ?? '',
    'status' => trim($data['status'] ?? '')
];

// Field-keyed errors become the JSON "errors" object JavaScript reads (errors.email, etc.).
$errors = [];
$validator = new Validation();

// Empty OR bad format both fail. checkFormat uses regex from Validation.php.
if ($values['first_name'] === '' || !$validator->checkFormat($values['first_name'], 'name', 'You must enter a valid first name')) {
    $errors['first_name'] = 'You must enter a valid first name';
}
if ($values['last_name'] === '' || !$validator->checkFormat($values['last_name'], 'name', 'You must enter a valid last name.')) {
    $errors['last_name'] = 'You must enter a valid last name.';
}
if ($values['email'] === '' || !$validator->checkFormat($values['email'], 'email', 'You must enter a valid email address.')) {
    $errors['email'] = 'You must enter a valid email address.';
}
if ($values['password'] === '' || !$validator->checkFormat($values['password'], 'password')) {
    $errors['password'] = 'Password must have at least 8 characters, 1 uppercase letter, 1 number, and 1 symbol.';
}
if ($values['status'] != 'admin' && $values['status'] != 'staff') {
    $errors['status'] = 'You must select a status.';
}

// Do NOT insert if anything failed. JavaScript will highlight the fields from "errors".
if (count($errors) > 0) {
    echo json_encode([
        'error' => true,
        'message' => 'Please correct the highlighted fields',
        'errors' => $errors
    ]);
    exit;
}

// Validation passed. Now talk to MySQL through the Chapter 9 PdoMethods class.
$pdo = new PdoMethods();
$sql = "SELECT id FROM admins WHERE email = :email";

$bindings = [
    [':email', $values['email'], 'str']
];
$records = $pdo->selectBinded($sql, $bindings);


if ($records === 'error') {
    echo json_encode([
        'error' => true,
        'message' => 'There was a database error.'
    ]);
    exit;
}


if (count($records) > 0) {
    echo json_encode([
        'error' => true,
        'message' => 'Email already exists.',
        'errors' => ['email' => 'Someone with that email already exists']
    ]);
    exit;
}
$sql = "INSERT INTO admins (fname, lname, email, password, status) VALUES (:fname, :lname, :email, :password, :status)";
// Each binding is [placeholder, value, type]. User text never concatenates into the SQL string.
$bindings = [
    [':fname', $values['first_name'], 'str'],
    [':lname', $values['last_name'], 'str'],
    [':email', $values['email'], 'str'],
    [':password', password_hash($values['password'], PASSWORD_DEFAULT), 'str'],
    [':status', $values['status'], 'str'],
];
$result = $pdo->otherBinded($sql, $bindings); // returns "noerror" or "error"

if ($result === 'error') {
    echo json_encode([
        'error' => true,
        'message' => 'There was an error adding the admin'
    ]);
    exit;
}

echo json_encode([
    'error' => false,
    'message' => 'Admin Information Added'
]);