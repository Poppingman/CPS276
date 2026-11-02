<?php 

require_once "../classes/Pdo_methods.php";

$pdo = new PdoMethods();

$fileName = $_POST["fileName"];
$pdf = $_FILES["pdf"];




if ($pdf["error"] == 0 && $pdf["size"] > 200000) {
    $message = "The file is too large";
}
else if ($pdf["error"] == 0) {
    
$type = mime_content_type($pdf["tmp_name"]);

   if ($type != "application/pdf") {
    $message = "PDF files only only!";}
    else {
    if (move_uploaded_file($pdf["tmp_name"], "../files/" . basename($pdf["name"]))) {
        $sql = "INSERT INTO files (fileName, filePath) VALUES (:fileName, :filePath)";
        $filePath = "files/" . basename($pdf["name"]);

        $bindings = [
            [":fileName", $fileName, "str"],
            [":filePath", $filePath, "str"]
        ];

            $result = $pdo->otherBinded($sql, $bindings);
            if ($result == "noerror") {
                $message = "File has been added";
}
    }
    
}

}
else if ($pdf["error"]== 4 ){
    $message = "No file was uploaded. Make sure you choose a file to upload.";
}
else if ($pdf["error"]== 1 || $pdf["error"] == 2){
    $message = "The file is too large";
}
header("Location: ../index.php?message=" . urlencode($message));
exit;


?>