
<?php

require_once __DIR__ . "/../classes/Pdo_methods.php";

$pdo = new PdoMethods();

$sql = "SELECT * FROM files";

$files = $pdo->selectNotBinded($sql);

foreach ($files as $file) {

     echo "<li><a href='" . htmlspecialchars($file["filePath"]) . "' target='_blank'>" . htmlspecialchars($file["fileName"]) . "</a></li>";

}

?>
