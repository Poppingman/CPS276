<?php
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../classes/Pdo_methods.php';

header('Content-Type: application/json');
if (!isset($_SESSION["id"]) || ($_SESSION["status"] ?? "") != "admin") {
    echo json_encode([
        'error' => true,
        'message' => 'Access denied.'
    ]);
    exit;
}

$pdo = new PdoMethods();
// No user values in this SQL, so selectNotBinded is the right Chapter 9 method.
$rows = $pdo->selectNotBinded('SELECT id, fname, lname, email, status FROM admins');

// PdoMethods returns the string "error" when the query fails (not an array).
if ($rows === 'error') {
    echo json_encode([
        'error' => true,
        'message' => 'Could not load admins',
        'admins' => []
    ]);
    exit;
}

// Convert each MySQL row into the JSON shape contacts.js expects.
// Database: firstName, zip   JSON: first_name, zip_code
$admins = [];
foreach ($rows as $row) {
    $admins[] = [
        'id' => (int)$row['id'],
        'first_name' => $row['fname'],
        'last_name' => $row['lname'],
        'email' => $row['email'],
        'status' => $row['status']
    ];
}


// Empty table is still success: error false and contacts: []
echo json_encode([
    'error' => false,
    'message' => 'OK',
    'admins' => $admins
]);