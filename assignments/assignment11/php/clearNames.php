<?php

require_once "../classes/Pdo_methods.php";

$pdo = new pdoMethods();

$sql = "delete from names";

$result = $pdo->otherNotBinded($sql);


if ($result == "error"){
    echo json_encode(["masterstatus" => "error", "msg" => "There was an error"]);
}
else {
    echo json_encode(["masterstatus" => "success", "msg" => ""]);
}

?>