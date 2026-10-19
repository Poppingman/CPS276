<?php  

$outcome = "";

require_once "classes/Directories.php";

$directory = new Directories();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

$folderName = $_POST["folderName"] ?? "";
$fileContent = $_POST["fileContent"] ?? "";

$outcome = $directory->createDirectory($folderName, $fileContent);

}




?>


<!DOCTYPE html>
<html>
<head>
    <title>My Webpage</title>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body class="container">
    

        
            <h1>File and Directory Assignment</h1>
            <p>Enter a folder name and the contents of a file, Folder names should contain alpha numeric characters only.</p>
            
            <p><?php echo $outcome; ?></p>
            
            <form method="POST">


            <label for="folderName" class="form-label">Folder name</label>
            <input type="text" id="folderName" name="folderName" class="form-control">

            <label for="fileContent">File Content</label>
            <textarea id="fileContent" name="fileContent" class="form-control" rows="5"></textarea>

            <button type="submit" class="btn btn-primary mt-3">Submit</button>

            </form>
      






</body>
</html>