<?php
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../classes/Pdo_methods.php';

header('Content-Type: application/json');
if (!isset($_SESSION["id"]) || !in_array($_SESSION["status"] ?? "", ["staff", "admin"])) {
    echo json_encode([
        'error' => true,
        'message' => 'Access denied.'
    ]);
    exit;
}

$pdo = new PdoMethods();
// No user values in this SQL, so selectNotBinded is the right Chapter 9 method.
$rows = $pdo->selectNotBinded('SELECT * FROM contacts');

// PdoMethods returns the string "error" when the query fails (not an array).
if ($rows === 'error') {
    echo json_encode([
        'error' => true,
        'message' => 'Could not load contacts',
        'contacts' => []
    ]);
    exit;
}

// Convert each MySQL row into the JSON shape contacts.js expects.
// Database: firstName, zip   JSON: first_name, zip_code
$contacts = [];
foreach ($rows as $row) {
    $contacts[] = [
        'id' => (int)$row['id'],
        'first_name' => $row['fname'],
        'last_name' => $row['lname'],
        'address' => $row['address'],
        'city' => $row['city'],
        'state' => $row['state'],
        'zip_code' => $row['zip'],
        'phone' => $row['phone'],
        'email' => $row['email']
    ];
}

// Empty table is still success: error false and contacts: []
echo json_encode([
    'error' => false,
    'message' => 'OK',
    'contacts' => $contacts
]);