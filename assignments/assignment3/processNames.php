<?php  



$names = $_POST["listOfNames"] ?? "";  




if (isset($_POST["add"])) { 
    $full = $_POST["enterNames"] ?? "";


    if ($full != "") {
        
        $space = strpos($full," ");
        $firstName = substr($full, 0, $space);
        $lastName = substr($full, $space + 1);

        $newName = $lastName .", ". $firstName;

        $names = $names . $newName . "\n";




    }



} else if (isset($_POST["clear"])) {

    $names = "";

    }




?>
