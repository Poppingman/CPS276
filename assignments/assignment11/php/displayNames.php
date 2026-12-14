<?php
//WRITE YOUR CODE HERE

require_once "../classes/Pdo_methods.php";

$pdo = new pdoMethods();

$sql = "select name from names order by name";



$records = $pdo->selectNotBinded($sql);




if ($records == "error"){
    echo json_encode(["masterstatus" => "error", "msg" => "There was an error"]);
}
else {
    $names = "";
    if (count($records) == 0){
    $names = "No names to display";}

    foreach ($records as $record){
        $names .= htmlspecialchars($record["name"]) . "<br>";
    }

    echo json_encode(["masterstatus" => "success", "names" => $names]);
}

?>