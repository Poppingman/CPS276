<?php

class Directories {

public function createDirectory($folderName, $fileContent) {

if (!ctype_alnum($folderName)) {
    return "Folder names can only contain letters and numbers.";
}


$path = __DIR__ . "/../directories/" . $folderName;

if (is_dir($path)) {
    return "A directory already exists with that name.";
}

else {
    if (!mkdir($path, 0755, true)) {
    return "Folder could not be created.";
    }
    $file = fopen($path . "/readme.txt", "w");
    if ($file === false) {
    return "File could not be opened.";
        }
    fwrite($file, $fileContent);
    fclose($file);
    return '<a href="directories/' . $folderName . '/readme.txt">Path where file is located</a>';
    }


}

}

?>