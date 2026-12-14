<?php
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../classes/Validation.php';
require_once __DIR__ . '/../classes/Pdo_methods.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'error' => true,
        'message' => 'Use POST to update a admin.'
    ]);
    exit;
}

if (!isset($_SESSION["id"]) || ($_SESSION["status"] ?? "") != "admin") {
    echo json_encode([
        'error' => true,
        'message' => 'Access denied.'
    ]);
    exit;
}

// JSON is in php://input, not $_POST (Chapter 13).
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data)) {
    echo json_encode([
        'error' => true,
        'message' => 'Invalid JSON.'
    ]);
    exit;
}

// Which row to update. Garbage like "abc" becomes 0 and is rejected.
$id = (int)($data['id'] ?? 0);
if ($id < 1) {
    echo json_encode([
        'error' => true,
        'message' => 'Invalid admin id.'
    ]);
    exit;
}

$values = [
    'first_name' => trim($data['first_name'] ?? ''),
    'last_name' => trim($data['last_name'] ?? ''),
    'email' => trim($data['email'] ?? ''),
    'status' => trim($data['status'] ?? '')
];

// Same field rules as addContact.php. Database write happens only after these pass.
$errors = [];
$validator = new Validation();

if ($values['first_name'] === '' || !$validator->checkFormat($values['first_name'], 'name', 'You must enter a valid first name')) {
    $errors['first_name'] = 'You must enter a valid first name';
}
if ($values['last_name'] === '' || !$validator->checkFormat($values['last_name'], 'name', 'You must enter a valid last name.')) {
    $errors['last_name'] = 'You must enter a valid last name.';
}
if ($values['email'] === '' || !$validator->checkFormat($values['email'], 'email', 'You must enter a valid email address.')) {
    $errors['email'] = 'You must enter a valid email address.';
}
if ($values['status'] != 'admin' && $values['status'] != 'staff') {
    $errors['status'] = 'You must select a status.';
}

if (count($errors) > 0) {
    echo json_encode([
        'error' => true,
        'message' => 'Please correct the highlighted fields',
        'errors' => $errors
    ]);
    exit; // Do not UPDATE.
}

$pdo = new PdoMethods();
$sql = "SELECT id FROM admins WHERE email = :email AND id != :id";

$bindings = [
    [':email', $values['email'], 'str'],
    [':id', $id, 'int']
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
$sql = "UPDATE admins SET fname = :fname, lname = :lname, email = :email, status = :status WHERE id = :id";
$bindings = [
    [':fname', $values['first_name'], 'str'],
    [':lname', $values['last_name'], 'str'],
    [':email', $values['email'], 'str'],
    [':status', $values['status'], 'str'],
    [':id', $id, 'int'],
];
$result = $pdo->otherBinded($sql, $bindings); // same method as INSERT and DELETE

if ($result === 'error') {
    echo json_encode([
        'error' => true,
        'message' => 'There was an error updating the admin'
    ]);
    exit;
}

echo json_encode([
    'error' => false,
    'message' => 'Admin updated successfully',
    'admin' => [
        'id' => $id,
        'first_name' => $values['first_name'],
        'last_name' => $values['last_name'],
        'email' => $values['email'],
        'status' => $values['status']
    ]
]);