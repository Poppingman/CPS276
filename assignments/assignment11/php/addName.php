<?php

require_once "../classes/Pdo_methods.php";

$pdo = new pdoMethods();
$data = json_decode(file_get_contents("php://input"), true);
$name = trim($data["name"]);



$names = explode(" ", $name);


if (count($names) != 2){
     echo json_encode(["masterstatus" => "error", "msg" => "You must enter a name"]);
        exit;
}



$fullName = $names[1] . ", " . $names[0];

$sql = "Insert into names (name) values (:name)";

$vals = [[":name", $fullName, "str"]];


$result = $pdo->otherBinded($sql, $vals);


if ($result == "error"){
    echo json_encode(["masterstatus" => "error", "msg" => "there was a error" ]);
}
else {
    echo json_encode(["masterstatus" => "success", "msg" => "Name has been added"]);
}


?>