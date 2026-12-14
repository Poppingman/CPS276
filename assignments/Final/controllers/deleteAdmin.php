<?php
require_once __DIR__ . '/../classes/Pdo_methods.php';
require_once __DIR__ . '/../includes/security.php';
header('Content-Type: application/json');

if (!isset($_SESSION["id"]) || ($_SESSION["status"] ?? "") != "admin") {
    echo json_encode([
        'error' => true,
        'message' => 'Access denied.'
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'error' => true,
        'message' => 'Use POST to delete a admin.'
    ]);
    exit;
}

// Same pattern as add/update: JSON is in php://input, not $_POST.
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data)) {
    echo json_encode([
        'error' => true,
        'message' => 'Invalid JSON.'
    ]);
    exit;
}

$id = (int)($data['id'] ?? 0);
if ($id < 1) {
    echo json_encode([
        'error' => true,
        'message' => 'Invalid admin id.'
    ]);
    exit;
}


$pdo = new PdoMethods();
$sql = 'DELETE FROM admins WHERE id=:id';
$bindings = [
    [':id', $id, 'int'], // bound parameter — user input is not glued into the SQL
];
$result = $pdo->otherBinded($sql, $bindings);

if ($result === 'error') {
    echo json_encode([
        'error' => true,
        'message' => 'There was a problem deleting this admin.'
    ]);
    exit;
}

echo json_encode([
    'error' => false,
    'message' => 'Admin deleted successfully'
]);